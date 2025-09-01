<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Question;
use PDF;
use Excel;
use App\Exports\DefaultExport;
use App\Helpers\Constant;
use App\Imports\QuestionImport;
use App\Models\Answer;
use App\Models\Event;
use Throwable;

class QuestionController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $tableHeadersWithCb;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'Question';
        $this->generalUri = 'question';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_answer', 'btn_destroy'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'Content', 'column' => 'content', 'order' => true],
            ['name' => 'Type', 'column' => 'type', 'order' => true],
            ['name' => 'Aspect', 'column' => 'aspect', 'order' => true],
            ['name' => 'Department', 'column' => 'department', 'order' => true],
            ['name' => 'Created at', 'column' => 'created_at', 'order' => true],
            ['name' => 'Updated at', 'column' => 'updated_at', 'order' => true],
        ];

        $this->tableHeadersWithCb = [
            ['name' => 'Content', 'column' => 'content', 'order' => true],
            ['name' => 'Type', 'column' => 'type', 'order' => true],
            ['name' => 'Aspect', 'column' => 'aspect', 'order' => true],
            ['name' => 'Event', 'column' => 'event_name', 'order' => true],
            ['name' => 'Department', 'column' => 'department', 'order' => true],
            ['name' => 'Created at', 'column' => 'created_at', 'order' => true],
            ['name' => 'Updated at', 'column' => 'updated_at', 'order' => true],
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
        $data['table_headers'] = (request('event_id')) ? $this->tableHeaders : $this->tableHeadersWithCb;
        $data['title'] = $this->title;
        $data['uri_key'] = $this->generalUri;
        $data['uri_list_api'] = route($this->generalUri . '.listapi') . "?event_id=" . request('event_id');
        $data['uri_create'] = route($this->generalUri . '.create');
        $data['url_store'] = route($this->generalUri . '.store') . "?event_id=" . request('event_id');
        $data['fields'] = $this->createFields(request('event_id'));
        $data['edit_fields'] = $this->fields();
        $data['actionButtonViews'] = [
            'backend.idev.buttons.delete', 'backend.idev.buttons.edit', 'backend.idev.buttons.show', 'backend.idev.buttons.import_default',
        ];
        $data['templateImportExcel'] = "#";
        $data['filters'] = request('event_id') ? [] : $this->filters();
        $data['drawerExtraClass'] = 'w-50';

        $layout = 'backend.idev.list_drawer';

        if (!request('event_id')) {
            $layout = 'backend.idev.list_drawer_with_checkbox';
        }


        return view($layout, $data);
    }


    private function filters()
    {
        $events = Event::get(['id as value', 'name as text']);

        $fields = [
            [
                'type' => 'select',
                'label' => 'Event',
                'name' => 'filter_event_id',
                'class' => 'col-md-3',
                'options' => $events,
            ],
        ];

        return $fields;
    }


    public function indexApi()
    {
        $permission = (new Constant)->permissionByMenu($this->generalUri);
        $permission[] = 'answer';

        $eb = [];
        $data_columns = [];
        if (request('event_id') != null) {
            foreach ($this->tableHeaders as $key => $col) {
                if ($key > 0) {
                    $data_columns[] = $col['column'];
                }
            }
        } else {
            $data_columns[] = 'cb_event';
            foreach ($this->tableHeadersWithCb as $key => $col) {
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


    private function defaultDataQuery()
    {
        $filters = [];
        $orThose = null;
        $orderBy = 'questions.id';
        $orderState = 'DESC';
        if (request('search')) {
            $orThose = request('search');
        }
        if (request('order')) {
            $orderBy = request('order');
            $orderState = request('order_state');
        }
        if (request('event_id')) {
            $filters[] = ['event_id', '=', request('event_id')];
        }
        if (request('filter_event_id')) {
            $filters[] = ['event_id', '=', request('filter_event_id')];
        }

        $dataQueries = Question::join('events', 'events.id', 'questions.event_id')->where($filters)
            ->where(function ($query) use ($orThose) {
                $query->where('content', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('type', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('aspect', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('questions.department', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('event_id', 'LIKE', '%' . $orThose . '%');
            })
            ->orderBy($orderBy, $orderState)
            ->select('questions.*', 'events.name as event_name');

        return $dataQueries;
    }


    private function createFields($eventId = null)
    {
        $events = Event::get(['id as value', 'name as text']);
        $fields = [];
        if ($eventId) {
            $event = Event::where('id', $eventId)->first();

            $fields[] = [
                'type' => 'onlyview',
                'label' => 'Event',
                'name' => 'event',
                'class' => 'col-md-12 my-2',
                'value' => $event->name
            ];
        } else {
            $fields[] = [
                'type' => 'select',
                'label' => 'Event',
                'name' => 'event_id',
                'class' => 'col-md-12 my-2',
                'required' => true,
                'value' => '',
                'options' => $events
            ];
        }

        $fields[] = [
            'type' => 'select',
            'label' => 'Tipe',
            'name' => 'type',
            'class' => 'col-md-12 my-2',
            'required' => true,
            'value' => '',
            'options' => [
                ['text' => 'Pilih Tipe', 'value' => ''],
                ['text' => 'Post Test', 'value' => 'posttest'],
                ['text' => 'Pre Test', 'value' => 'pretest'],
            ]
        ];
        $fields[] = [
            'type' => 'text',
            'label' => 'Aspect',
            'name' => 'aspect',
            'class' => 'col-md-12 my-2',
            'value' => '',
        ];
        $fields[] = [
            'type' => 'text',
            'label' => 'Department',
            'name' => 'department',
            'class' => 'col-md-12 my-2',
            'value' => '',
        ];
        $fields[] = [
            'type' => 'textarea',
            'label' => 'Question',
            'name' => 'content',
            'class' => 'col-md-12 my-2',
            'value' => '',
            'required' => true
        ];


        for ($i = 1; $i <= 4; $i++) {
            $arrAnswer = [
                'type' => 'text',
                'label' => 'Opsi ' . $i,
                'name' => 'answers[' . $i . ']',
                'class' => 'col-md-10 my-2',
                'value' => '',
                'required' => true,
            ];
            $arrPoint = [
                'type' => 'number',
                'label' => 'Poin',
                'name' => 'points[' . $i . ']',
                'class' => 'col-md-2 my-2',
                'value' => 0,
                'required' => true,
            ];

            $fields[] = $arrAnswer;
            $fields[] = $arrPoint;
        }

        return $fields;
    }


    private function fields($mode = "create", $id = '-')
    {
        $edit = null;
        if ($id != '-') {
            $edit = Question::where('id', $id)->first();
        }

        $fields = [
            [
                'type' => 'text',
                'label' => 'Content',
                'name' => 'content',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->content : ''
            ],
            [
                'type' => 'text',
                'label' => 'Type',
                'name' => 'type',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->type : ''
            ],
            [
                'type' => 'text',
                'label' => 'Aspect',
                'name' => 'aspect',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->aspect : ''
            ],
            [
                'type' => 'text',
                'label' => 'Department',
                'name' => 'department',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->department : ''
            ],
            [
                'type' => 'number',
                'label' => 'Event id',
                'name' => 'event_id',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->event_id : ''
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
        $content = $request->content;
        $type = $request->type;
        $aspect = $request->aspect;
        $department = $request->department;
        $eventId = request('event_id'); // $request->event_id;
        $answers = $request->answers;
        $points = $request->points;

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
            $insert = new Question();
            $insert->content = $content;
            $insert->type = $type;
            $insert->aspect = $aspect;
            $insert->department = $department;
            $insert->event_id = $eventId;
            $insert->save();

            foreach ($answers as $key => $answer) {
                $insertAnsw = new Answer();
                $insertAnsw->content = $answer;
                $insertAnsw->point = $points[$key];
                $insertAnsw->question_id = $insert->id;
                $insertAnsw->save();
            }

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
        $rules = [
            'content' => 'required',
            'type' => 'required'
        ];

        return $rules;
    }

    public function edit($id)
    {
        $data['fields'] = $this->fields('edit', $id);

        return $data;
    }


    public function update(Request $request, $id)
    {
        $content = $request->content;
        $type = $request->type;
        $aspect = $request->aspect;
        $department = $request->department;
        $eventId = $request->event_id;

        DB::beginTransaction();

        try {
            $change = Question::where('id', $id)->first();
            $change->content = $content;
            $change->type = $type;
            $change->aspect = $aspect;
            $change->department = $department;
            $change->event_id = $eventId;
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
        Answer::where('question_id', $id)->delete();

        Question::where('id', $id)->delete();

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

            $import = new QuestionImport($attr);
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


    public function bulkCreate(Request $request)
    {
        $eventId = $request->event_id;
        $questionIds = $request->question_ids;

        $arrQuestionIds = json_decode($questionIds, true);

        $questions = Question::whereIn('id', $arrQuestionIds)->get();

        try {
            DB::beginTransaction();
            
            $numb = 0;
            foreach ($questions as $key => $q) {

                $insert = new Question();
                $insert->content = $q->content;
                $insert->type = $q->type;
                $insert->aspect = $q->aspect;
                $insert->department = $q->department;
                $insert->event_id = $eventId;
                $insert->save();

                $answers = Answer::where('question_id', $q->id)->get();

                foreach ($answers as $key => $answer) {
                    $insertAnsw = new Answer();
                    $insertAnsw->content = $answer->content;
                    $insertAnsw->point = $answer->point;
                    $insertAnsw->question_id = $insert->id;
                    $insertAnsw->save();
                }
                $numb ++;
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => $numb.' Question(s) Was Created Successfully',
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
