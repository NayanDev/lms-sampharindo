<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Assesment;
use PDF;
use Excel;
use App\Exports\DefaultExport;
use App\Helpers\Constant;
use App\Imports\AssesmentImport;
use App\Models\Answer;
use App\Models\Participant;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AssesmentController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'Assesment';
        $this->generalUri = 'assesment';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_show', 'btn_destroy'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'Event', 'column' => 'event_name', 'order' => true],
            ['name' => 'Participant', 'column' => 'participant_name', 'order' => true],
            // ['name' => 'Point', 'column' => 'point', 'order' => true],
            ['name' => 'Start at', 'column' => 'start_at', 'order' => true],
            ['name' => 'End at', 'column' => 'end_at', 'order' => true],
        ];
    }


    public function index()
    {
        $moreActions = [
            [
                'key' => 'import-excel-default',
                'name' => 'Import Excel',
                'html_button' => "<button id='import-excel' type='button' class='btn btn-sm btn-info radius-6' href='#' data-bs-toggle='modal' data-bs-target='#modalImportDefault' title='Import Excel' ><i class='ti ti-upload'></i></button>"
            ],
            [
                'key' => 'export-excel-default',
                'name' => 'Export Excel',
                'html_button' => "<a id='export-excel' class='btn btn-sm btn-success radius-6' target='_blank' href='" . url($this->generalUri . '-export-excel-default') . "'  title='Export Excel'><i class='ti ti-cloud-download'></i></a>"
            ],
            [
                'key' => 'export-pdf-default',
                'name' => 'Export Pdf',
                'html_button' => "<a id='export-pdf' class='btn btn-sm btn-danger radius-6' target='_blank' href='" . url($this->generalUri . '-export-pdf-default') . "' title='Export PDF'><i class='ti ti-file'></i></a>"
            ],
        ];

        $permissions = (new Constant())->permissionByMenu($this->generalUri);
        $data['permissions'] = $permissions;
        $data['more_actions'] = $moreActions;
        $data['table_headers'] = $this->tableHeaders;
        $data['title'] = $this->title;
        $data['uri_key'] = $this->generalUri;
        $data['uri_list_api'] = route($this->generalUri . '.listapi');
        $data['uri_create'] = route($this->generalUri . '.create');
        $data['url_store'] = route($this->generalUri . '.store');
        $data['fields'] = $this->fields();
        $data['edit_fields'] = $this->fields();
        $data['actionButtonViews'] = [
            'backend.idev.buttons.delete', 'backend.idev.buttons.edit', 'backend.idev.buttons.show', 'backend.idev.buttons.import_default',
        ];
        $data['templateImportExcel'] = "#";
        $data['filters'] = $this->filters();

        $layout = (request('from_ajax') && request('from_ajax') == true) ? 'backend.idev.list_drawer_ajax' : 'backend.idev.list_drawer';

        return view($layout, $data);
    }


    private function filters()
    {
        $fields = [];

        return $fields;
    }


    public function indexApi()
    {
        $permission = (new Constant)->permissionByMenu($this->generalUri);
        $eb = [];
        $data_columns = [];
        foreach ($this->tableHeaders as $key => $col) {
            if ($key > 0) {
                $data_columns[] = $col['column'];
            }
        }

        foreach ($this->actionButtons as $key => $ab) {
            if (in_array(str_replace("btn_", "", $ab), $permission)) {
                $eb[] = $ab;
            }
        }

        $dataQueries = $this->defaultDataQuery()->paginate(10);

        $datas['extra_buttons'] = $eb;
        $datas['data_columns'] = $data_columns;
        $datas['data_queries'] = $dataQueries;
        $datas['data_permissions'] = $permission;
        $datas['uri_key'] = $this->generalUri;

        return $datas;
    }


    public function showQuiz()
    {
        $participant = Participant::join('events', 'events.id', 'participants.event_id')
                        ->where('participants.id','=', request('participant_id'))
                        ->where('user_id','=', Auth::user()->id)
                        ->whereNotNull('check_in_at')
                        ->where('events.start_at', '<=', date('Y-m-d H:i:s'))
                        ->where('events.end_at', '>=', date('Y-m-d H:i:s'))
                        ->select('participants.id', 'events.name as event_name', 'timer', 'event_id')
                        ->first();
        
        if(!$participant){
            return view('backend.idev.error_404');
        }

        $assesment = Assesment::where('participant_id',$participant->id)->first();
        if($assesment){
            return view('backend.idev.error_404');
        }

        $qas = Answer::join('questions', 'questions.id', 'answers.question_id')
                ->where('questions.event_id',  $participant->event_id)
                ->get(['answers.id as id', 'questions.content as question_text', 'answers.content as answer_text', 'question_id']);

        $arrQuiz = [];
        $saveKey = [];
        foreach($qas as $key => $question){
            if(!in_array($question->question_id, $saveKey)){
                $arrQuiz['id'][] = $question->question_id;
            }
            $arrQuiz['question'][$question->question_id] = $question->question_text;
            $arrQuiz['answers'][$question->question_id][] = ['content' => $question->answer_text, 'id' => $question->id];

            $saveKey[] = $question->question_id;
        }

        $startTime = date('Y-m-d H:i:s');
        if(session()->has('current_start_time')){
            $startTime = session()->get('current_start_time');
        }else{
            session()->put('current_start_time', date('Y-m-d H:i:s'));
        }

        $data['title'] = $this->title;
        $data['arrQuiz'] = $arrQuiz;
        $data['participant'] = $participant;
        $data['startTime'] = $startTime;
        $data['endTime'] = date("Y-m-d H:i:s", strtotime($startTime." +{$participant->timer} minutes"));

        return view('backend.idev.answerquiz', $data);
    }


    public function submitQuiz(Request $request){
        $userId = Auth::user()->id;
        $questions = $request->questions;
        $startTime = $request->start_time;
        $participantId = $request->participant_id;

        session()->forget('current_start_time');

        $answers = Answer::whereIn('id', $questions)->get();

        $totalPoint = 0;

        $arrDetails = [];
        foreach ($answers as $key => $answer) {
            $arrDetails[] = [
                'id' => $key,
                'answer' => $answer->content,
                'point' => $answer->point
            ];

            $totalPoint += $answer->point;
        }

        DB::beginTransaction();

        try {
            $insert = new Assesment();
            $insert->participant_id = $participantId;
            $insert->user_id = $userId;
            $insert->start_at = $startTime;
            $insert->end_at = now();
            $insert->details = json_encode($arrDetails);
            $insert->point = $totalPoint;
            $insert->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => 'Data Was Created Successfully',
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    private function defaultDataQuery()
    {
        $filters = [];
        $orThose = null;
        $orderBy = 'assesments.id';
        $orderState = 'DESC';
        if (request('search')) {
            $orThose = request('search');
        }
        if (request('order')) {
            $orderBy = request('order');
            $orderState = request('order_state');
        }

        $dataQueries = Assesment::join('participants', 'participants.id','assesments.participant_id')
            ->join('events', 'events.id','participants.event_id')
            ->where($filters)
            ->where(function ($query) use ($orThose) {
                $query->where('participants.name', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('events.name', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('point', 'LIKE', '%' . $orThose . '%');
            })
            ->select('assesments.id', 'participants.name as participant_name', 'events.name as event_name', 'point', 
                'assesments.start_at', 'assesments.end_at')
            ->orderBy($orderBy, $orderState);

        return $dataQueries;
    }


    private function fields($mode = "create", $id = '-')
    {
        $edit = null;
        if ($id != '-') {
            $edit = Assesment::where('id', $id)->first();
        }

        $fields = [
            [
                'type' => 'number',
                'label' => 'Participant id',
                'name' => 'participant_id',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->participant_id : ''
            ],
            [
                'type' => 'number',
                'label' => 'User id',
                'name' => 'user_id',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->user_id : ''
            ],
            [
                'type' => 'number',
                'label' => 'Answer id',
                'name' => 'answer_id',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->answer_id : ''
            ],
            [
                'type' => 'number',
                'label' => 'Question id',
                'name' => 'question_id',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->question_id : ''
            ],
            [
                'type' => 'number',
                'label' => 'Point',
                'name' => 'point',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->point : ''
            ],

        ];

        return $fields;
    }


    public function show($id)
    {
        $data['detail'] = $this->defaultDataQuery()->where('id', $id)->first();

        return view('backend.idev.show-default', $data);
    }


    public function create()
    {
        abort(404);

        $data['fields'] = $this->fields();
        $data['title'] = $this->title;
        $data['url_store'] = route($this->generalUri . '.store');

        return view('backend.idevcrud.create', $data);
    }

    public function store(Request $request)
    {
        $rules = $this->rules();
        $participantId = $request->participant_id;
        $userId = $request->user_id;
        $answerId = $request->answer_id;
        $questionId = $request->question_id;
        $point = $request->point;


        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messageErrors = (new Validation)->modify($validator, $rules);

            return response()->json([
                'status' => false,
                'alert' => 'danger',
                'message' => 'Required Form',
                'validation_errors' => $messageErrors,
            ], 200);
        }

        DB::beginTransaction();

        try {
            $insert = new Assesment();
            $insert->participant_id = $participantId;
            $insert->user_id = $userId;
            $insert->answer_id = $answerId;
            $insert->question_id = $questionId;
            $insert->point = $point;
            $insert->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => 'Data Was Created Successfully',
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    private function rules($id = null)
    {
        $rules = [];

        return $rules;
    }

    public function edit($id)
    {
        $data['fields'] = $this->fields('edit', $id);

        return $data;
    }


    public function update(Request $request, $id)
    {
        $participantId = $request->participant_id;
        $userId = $request->user_id;
        $answerId = $request->answer_id;
        $questionId = $request->question_id;
        $point = $request->point;

        DB::beginTransaction();

        try {
            $change = Assesment::where('id', $id)->first();
            $change->participant_id = $participantId;
            $change->user_id = $userId;
            $change->answer_id = $answerId;
            $change->question_id = $questionId;
            $change->point = $point;
            $change->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => 'Data Was Updated Successfully',
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function destroy($id)
    {
        Assesment::where('id', $id)->delete();

        return response()->json([
            'status' => true,
            'alert' => 'success',
            'message' => 'Data Was Deleted Successfully',
        ], 200);
    }


    public function exportPdf()
    {
        $dataQueries = $this->defaultDataQuery()->take(1000)->get();

        $datas['title'] = $this->title;
        $datas['enable_number'] = true;
        $datas['data_headers'] = $this->tableHeaders;
        $datas['data_queries'] = $dataQueries;
        $datas['exclude_columns'] = ['id', '#'];

        $pdf = PDF::loadView('pdf.default', $datas);

        return $pdf->stream($this->title . '.pdf');
    }


    public function exportExcel()
    {
        $dataQueries = $this->defaultDataQuery()->take(1000)->get();

        $attribute['data_queries'] = $dataQueries;
        $attribute['data_headers'] = $this->tableHeaders;
        $attribute['exclude_columns'] = ['id', '#'];

        return Excel::download(new DefaultExport($attribute), $this->title . '.xlsx');
    }


    public function importExcel(Request $request)
    {
        $fileExcel = $request->file('excel_file');

        DB::beginTransaction();
        try {

            $attr['section'] = [''];

            $import = new AssesmentImport($attr);
            // $import->queue($fileExcel); // php artisan queue:listen --timeout=500
            $import->import($fileExcel);

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => 'Data Was Import Successfully',
                'redirect_to' => route($this->generalUri . '.index'),
                'validation_errors' => []
            ], 200);
        } catch (Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'alert' => 'danger',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
