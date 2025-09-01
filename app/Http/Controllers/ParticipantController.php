<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Participant;
use PDF;
use Excel;
use App\Exports\DefaultExport;
use App\Helpers\Constant;
use App\Imports\ParticipantImport;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ParticipantController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'Participant';
        $this->generalUri = 'participant';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_qrcode', 'btn_feedback', 'btn_quiz', 'btn_certificate', 'btn_destroy'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'Code', 'column' => 'code', 'order' => true],
            ['name' => 'Name', 'column' => 'name', 'order' => true],
            ['name' => 'Event', 'column' => 'event_name', 'order' => true],
            ['name' => 'Schedule', 'column' => 'event_start', 'order' => true],
            // ['name' => 'Event End', 'column' => 'event_end', 'order' => true],
            // ['name' => 'Department', 'column' => 'department', 'order' => true],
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

        $permissions = (new Constant())->permissionByMenu($this->generalUri);
        $data['permissions'] = $permissions;
        $data['more_actions'] = $moreActions;
        $data['table_headers'] = $this->tableHeaders;
        $data['title'] = $this->title;
        $data['uri_key'] = $this->generalUri;
        $data['uri_list_api'] = route($this->generalUri . '.listapi').$params;
        $data['uri_create'] = route($this->generalUri . '.create');
        $data['url_store'] = route($this->generalUri . '.store');
        $data['fields'] = $this->createFields(request('event_id'));
        $data['edit_fields'] = $this->fields();
        $data['actionButtonViews'] = [
            'backend.idev.buttons.delete','backend.idev.buttons.qrcode', 'backend.idev.buttons.edit', 'backend.idev.buttons.show', 'backend.idev.buttons.import_default',
        ];
        $data['templateImportExcel'] = "#";
        $data['filters'] = $this->filters();
        $data['drawerExtraClass'] = 'idev-offcanvas';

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
        $permission[] =  'qrcode';
        $permission[] =  'quiz';
        $permission[] =  'certificate';
        $permission[] =  'feedback';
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

        $dataQueries = Participant::join('events', 'events.id', 'participants.event_id')
            ->join('users', 'users.id', 'participants.user_id')
            ->where($filters)
            ->where(function ($query) use ($orThose) {
                $query->where('participants.code', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('participants.name', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('participants.department', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('check_in_at', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('check_out_at', 'LIKE', '%' . $orThose . '%');
            })
            ->orderBy($orderBy, $orderState)
            ->select('participants.id', 'participants.code', 'participants.name', 'events.name as event_name', 'events.start_at as event_start', 
                'events.end_at as event_end','participants.department','users.email as email', 'check_in_at', 'check_out_at', 'participants.created_at', 
                'participants.updated_at');

        return $dataQueries;
    }


    private function createFields($eventId)
    {
        if(isset($eventId)){
            $event = Event::where('id', $eventId)->first();
            $fields = [
                [
                    'type' => 'onlyview',
                    'label' => 'Event',
                    'name' => 'event',
                    'class' => 'col-md-12 my-2',
                    'value' => $event ? $event->name : ''
                ],
                [
                    'type' => 'hidden',
                    'label' => 'Event',
                    'name' => 'event_id',
                    'class' => 'col-md-12 my-2',
                    'value' => $event ? $event->id : ''
                ],
                [
                    'type' => 'bulktable_ajax',
                    'label' => 'Peserta',
                    'name' => 'participants',
                    'class' => 'col-md-12 my-2',
                    'key' => 'id',
                    'ajaxUrl' => url('participant-ajax'),
                    'table_headers' => ['Nama']
                ],
            ];
        }else{
            $events = Event::get(['id as value', 'name as text']);

            $fields = [
                [
                    'type' => 'select2',
                    'label' => 'Event',
                    'name' => 'event_id',
                    'class' => 'col-md-12 my-2',
                    'options' => $events,
                    'value' => ''
                ],
                [
                    'type' => 'bulktable_ajax',
                    'label' => 'Peserta',
                    'name' => 'participants',
                    'class' => 'col-md-12 my-2',
                    'key' => 'id',
                    'ajaxUrl' => url('participant-ajax'),
                    'table_headers' => ['Nama']
                ],
            ];
        }

        return $fields;
    }


    private function fields($mode = "create", $id = '-')
    {
        $edit = null;
        if ($id != '-') {
            $edit = Participant::where('id', $id)->first();
        }

        $fields = [
            [
                'type' => 'onlyview',
                'label' => 'Code',
                'name' => 'code',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->code : ''
            ],
            [
                'type' => 'text',
                'label' => 'Name',
                'name' => 'name',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->name : ''
            ],
            [
                'type' => 'text',
                'label' => 'Department',
                'name' => 'department',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->department : ''
            ],
            [
                'type' => 'datetime',
                'label' => 'Check in at',
                'name' => 'check_in_at',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->check_in_at : ''
            ],
            [
                'type' => 'datetime',
                'label' => 'Check out at',
                'name' => 'check_out_at',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->check_out_at : ''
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
        $strParticipants = $request->participants;
        $eventId = $request->event_id;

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

            $arrParticipant = json_decode($strParticipants, true);

            $users = User::whereIn('id', $arrParticipant)->get();

            foreach($users as $key => $user){
                $insert = new Participant();
                $insert->code = $eventId.time().rand(0,9).$key;
                $insert->event_id = $eventId;
                $insert->user_id = $user->id;
                $insert->name = $user->name;
                $insert->department = "-"; //$user->department;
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
        $name = $request->name;
        $department = $request->department;
        $checkInAt = $request->check_in_at;
        $checkOutAt = $request->check_out_at;

        DB::beginTransaction();

        try {
            $change = Participant::where('id', $id)->first();
            $change->name = $name;
            $change->department = $department;
            $change->check_in_at = $checkInAt;
            $change->check_out_at = $checkOutAt;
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
        Participant::where('id', $id)->delete();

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


    public function certificate()
    {
        $participant = Participant::where('id', request('participant_id'))->whereNotNull('check_out_at')->first();
        // $participant = Participant::where('id', request('participant_id'))->first();

        if (!$participant) {
            abort(404);
        }

        if (!in_array(Auth::user()->role->name,['admin'])) {
            if(Auth::user()->id != $participant->user_id){
                abort(404);
            }
        }        
        $event = Event::where('id', $participant->event_id)->first();

        $datas['title'] = $this->title;
        $datas['event'] = $event;
        $datas['participant'] = $participant;

        $pdf = PDF::loadView('pdf.certificate', $datas);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream($this->title . '.pdf');
    }
    
    
    public function feedback(Request $request)
    {
        $feedback = $request->feedback;
        $id = $request->id;

        DB::beginTransaction();

        try {
            $change = Participant::where('id', $id)->first();
            $change->feedback = $feedback;
            $change->save();

            DB::commit();

            return response()->json([
                'status' => true,
                'alert' => 'success',
                'message' => 'Thank you for your feedback!',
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
