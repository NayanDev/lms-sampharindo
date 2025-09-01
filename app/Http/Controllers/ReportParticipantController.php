<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\ReportParticipant;
use PDF;
use Excel;
use App\Exports\DefaultExport;
use App\Helpers\Constant;
use App\Imports\ParticipantImport;
use App\Models\Event;
use App\Models\MasterEventEvaluation;
use App\Models\MasterFeedback;
use App\Models\Participant;
use App\Models\SummaryEventEvaluation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ReportParticipantController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'Report Participant';
        $this->generalUri = 'report-participant';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_evaluation'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'Code', 'column' => 'code', 'order' => true],
            ['name' => 'Name', 'column' => 'name', 'order' => true],
            ['name' => 'Department', 'column' => 'department', 'order' => true],
            ['name' => 'Score', 'column' => 'score', 'order' => true],
            ['name' => 'P1', 'column' => 'total_score_p1', 'order' => true],
            ['name' => 'P2', 'column' => 'total_score_p2', 'order' => true],
            ['name' => 'Check in', 'column' => 'check_in_at', 'order' => true],
            ['name' => 'Check out', 'column' => 'check_out_at', 'order' => true],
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

        $params = "";
        if(request('event_id')){
            $params = "?event_id=".request('event_id');
        }

        $permissions = $this->arrPermissions; // (new Constant())->permissionByMenu($this->generalUri);
        $data['permissions'] = $permissions;
        $data['more_actions'] = $moreActions;
        $data['table_headers'] = $this->tableHeaders;
        $data['title'] = $this->title;
        $data['uri_key'] = $this->generalUri;
        $data['uri_list_api'] = route($this->generalUri . '.listapi').$params;
        $data['uri_create'] = route($this->generalUri . '.create');
        $data['url_store'] = route($this->generalUri . '.store');
        $data['fields'] = []; //$this->createFields(request('event_id'));
        $data['edit_fields'] = []; //$this->fields();
        $data['actionButtonViews'] = [];
        $data['templateImportExcel'] = "#";
        $data['filters'] = $this->filters();
        $data['drawerExtraClass'] = 'w-50';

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
        $permission[] =  'evaluation';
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


    private function defaultDataQuery()
    {
        $filters = [];
        $orThose = null;
        $orderBy = 'participants.id';
        $orderState = 'DESC';
        if (request('search')) {
            $orThose = request('search');
        }
        if (request('order')) {
            $orderBy = request('order');
            $orderState = request('order_state');
        }
        if(request('event_id')){
            $filters[] = ['event_id', '=', request('event_id')];
        }
        if(Auth::user()->role->name == 'peserta')
        {
            $filters[] = ['user_id', '=', Auth::user()->id];
        }

        $dataQueries = ReportParticipant::join('events', 'events.id', 'participants.event_id')
            ->leftJoin('assesments', 'assesments.participant_id', 'participants.id')
            ->where($filters)
            ->whereNotNull('check_in_at')
            ->where(function ($query) use ($orThose) {
                $query->where('participants.code', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('participants.name', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('participants.department', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('check_in_at', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('check_out_at', 'LIKE', '%' . $orThose . '%');
            })
            ->orderBy($orderBy, $orderState)
            ->groupBy('participants.code')
            ->select('participants.id', 'participants.code', 'participants.name', 'events.name as event_name', 'events.start_at as event_start', 
                'events.end_at as event_end','participants.department', 'check_in_at', 'check_out_at', 'participants.created_at', 
                'participants.updated_at', 'assesments.point as score');

        return $dataQueries;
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

            $import = new ParticipantImport($attr);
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


    public function participantAjax()
    {
        $filters = [];
        $orThose = null;
        if (request('search')) {
            $orThose = request('search');
        }

        $dataQueries = User::join('roles', 'roles.id', 'users.role_id')
            ->where($filters)
            ->where('roles.name', 'peserta')
            ->where(function ($query) use ($orThose) {
                $query->where('users.name', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('email', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('roles.name', 'LIKE', '%' . $orThose . '%');
            })
            ->select('users.id', 'users.name', 'users.email', 'roles.name as role_name')
            ->paginate(10);

        $data['header'] = ['name'];
        $data['body'] = $dataQueries;

        return $data;
    }


    public function evaluationForm()
    {
        $participantId = request('participant_id');

        $participant = Participant::where('id', $participantId)->first();
        
        $masterEvaluations = MasterEventEvaluation::get();

        $summaryEvent = SummaryEventEvaluation::where('event_id', $participant->event_id)
                        ->where('evaluation_for_id', $participantId)
                        ->where('evaluation_by_id', Auth::user()->id)
                        ->first();

        $arrAnswerLog = [];
        $totalScore = 0;
        if ($summaryEvent) {
            $arrAnswerLog = json_decode($summaryEvent->log_score, true);
            foreach ($arrAnswerLog as $key => $aal) {
                $totalScore += $aal;
            }
        }

        $data['title'] = 'Evaluation';
        $data['participant'] = $participant;
        $data['masterEvaluations'] = $masterEvaluations;
        $data['arrAnswerLog'] = $arrAnswerLog;
        $data['totalScore'] = $totalScore;
        
        return view('backend.idev.evaluation-form', $data);
    }


    public function evaluationFormSubmit(Request $request)
    {
        $participantId = $request->participant_id;
        $eventId = $request->event_id;
        $aspects = $request->aspect;

        DB::beginTransaction();

        $participant = Participant::where('id', $participantId)->first();
        $event = Event::where('id', $eventId)->first();

        $rules = [
            'event_id' => 'required',
            'participant_id' => 'required',
            'aspect.*' => 'required|numeric|min:0|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $messageErrors = (new Validation)->modify($validator, $rules);

            $strErrors = "";
            foreach ($messageErrors as $key => $me) {
                $strErrors .= "<li>".$me['message']."</li>";
            }
            return response()->json([
                'status' => false,
                'alert' => 'danger',
                'message' => $strErrors,
                'validation_errors' => $messageErrors,
            ], 200);
        }

        $totalScore = 0;
        foreach ($aspects as $key => $aspect) {
            $totalScore += $aspect;
        }

        try {
            $summaryEvent = SummaryEventEvaluation::where('event_id', $eventId)
                        ->where('evaluation_for_id', $participantId)
                        ->where('evaluation_by_id', Auth::user()->id)
                        ->first();

            if ($summaryEvent) {
                $summaryEvent->score = $totalScore;
                $summaryEvent->log_score = json_encode($aspects);
                $summaryEvent->save();
            }else{
                $insert = new SummaryEventEvaluation();
                $insert->event_id = $eventId;
                $insert->event_name = $event->name;
                $insert->evaluation_for_id = $participantId;
                $insert->evaluation_for_name = $participant->name;
                $insert->evaluation_by_id = Auth::user()->id;
                $insert->evaluation_by_name = Auth::user()->name;
                $insert->evaluator_type = Auth::user()->role->name;
                $insert->log_score = json_encode($aspects);
                $insert->score = $totalScore;
                $insert->save();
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


    public function feedbackForm()
    {
        $participantId = request('participant_id');

        $participant = Participant::join('events', 'events.id', 'participants.event_id')
                    ->where('participants.id', $participantId)
                    ->select('participants.id', 'participants.name as name', 'events.name as event_name', 'participants.feedback')
                    ->first();
        
        $masterFeedbacks = MasterFeedback::get();

        $arrAnswerLog = [];

        $data['title'] = 'Feedback';
        $data['participant'] = $participant;
        $data['masterFeedbacks'] = $masterFeedbacks;
        $data['arrAnswerLog'] = $arrAnswerLog;
        
        return view('backend.idev.feedback-form', $data);

    }


    public function feedbackFormSubmit(Request $request)
    {
        $feedback = $request->feedback;
        $id = $request->participant_id;

        DB::beginTransaction();

        try {
            $change = Participant::where('id', $id)->first();
            $change->feedback = $feedback;
            $change->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => "Thank's for your feedback!",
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
