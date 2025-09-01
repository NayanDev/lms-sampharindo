<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Event;
use PDF;
use Excel;
use App\Exports\DefaultExport;
use App\Helpers\Constant;
use App\Imports\EventImport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Throwable;

class EventController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'Event';
        $this->generalUri = 'event';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_multilink', 'btn_destroy'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'Code', 'column' => 'code', 'order' => true],
            ['name' => 'Name', 'column' => 'name', 'order' => true],
            ['name' => 'Description', 'column' => 'description', 'order' => true],
            // ['name' => 'Image', 'column' => 'image', 'order' => true],
            ['name' => 'Participant', 'column' => 'participant', 'order' => true],
            ['name' => 'Start at', 'column' => 'start_at', 'order' => true],
            ['name' => 'End at', 'column' => 'end_at', 'order' => true],
            ['name' => 'Department', 'column' => 'department', 'order' => true],
            ['name' => 'Topic', 'column' => 'topic', 'order' => true],
            ['name' => 'Timer (Minute)', 'column' => 'timer', 'order' => true],
            ['name' => 'Pembicara', 'column' => 'pembicara', 'order' => true],
            ['name' => 'Penyelenggara', 'column' => 'penyelenggara', 'order' => true],
            ['name' => 'Jenis Pelatihan', 'column' => 'jenis_pelatihan', 'order' => true],
            ['name' => 'Tempat', 'column' => 'tempat', 'order' => true],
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
            'backend.idev.buttons.multilink', 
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
        $permission[] = 'multilink';
        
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
        $orderBy = 'id';
        $orderState = 'DESC';
        if (request('search')) {
            $orThose = request('search');
        }
        if (request('order')) {
            $orderBy = request('order');
            $orderState = request('order_state');
        }

        $dataQueries = Event::where($filters)
            ->where(function ($query) use ($orThose) {
                $query->where('code', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('name', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('description', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('image', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('participant', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('start_at', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('end_at', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('department', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('topic', 'LIKE', '%' . $orThose . '%');
                $query->orWhere('timer', 'LIKE', '%' . $orThose . '%');
                // $query->orWhere('created_by', 'LIKE', '%' . $orThose . '%');
                // $query->orWhere('updated_by', 'LIKE', '%' . $orThose . '%');
            })
            ->orderBy($orderBy, $orderState);

        return $dataQueries;
    }


    private function fields($mode = "create", $id = '-')
    {
        $pembicara = User::join('roles', 'roles.id', 'users.role_id')
                        ->where('roles.name', 'pembicara')
                        ->get(['users.id as value', 'users.name as text']);

        $penyelengara = User::join('roles', 'roles.id', 'users.role_id')
                        ->where('roles.name', 'penyelenggara')
                        ->get(['users.id as value', 'users.name as text']);

        $edit = null;
        if ($id != '-') {
            $edit = Event::where('id', $id)->first();
        }
        

        $fields = [
            [
                'type' => 'text',
                'label' => 'Name',
                'name' => 'name',
                'class' => 'col-md-12 my-2',
                'required' => true,
                'value' => (isset($edit)) ? $edit->name : ''
            ],
            [
                'type' => 'text',
                'label' => 'Description',
                'name' => 'description',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->description : ''
            ],
            [
                'type' => 'number',
                'label' => 'Participant',
                'name' => 'participant',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->participant : ''
            ],
            [
                'type' => 'datetime',
                'label' => 'Start at',
                'name' => 'start_at',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->start_at : ''
            ],
            [
                'type' => 'datetime',
                'label' => 'End at',
                'name' => 'end_at',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->end_at : ''
            ],
            [
                'type' => 'text',
                'label' => 'Department',
                'name' => 'department',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->department : ''
            ],
            [
                'type' => 'text',
                'label' => 'Topic',
                'name' => 'topic',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->topic : ''
            ],
            [
                'type' => 'text',
                'label' => 'Jenis Pelatihan',
                'name' => 'jenis_pelatihan',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->jenis_pelatihan : ''
            ],
            [
                'type' => 'text',
                'label' => 'Tempat',
                'name' => 'tempat',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->tempat : ''
            ],
            [
                'type' => 'number',
                'label' => 'Timer',
                'name' => 'timer',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->timer : ''
            ],
            [
                'type' => 'select2',
                'label' => 'Penyelenggara',
                'name' => 'penyelenggara',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->penyelenggara_id : '',
                'options' => $penyelengara
            ],
            [
                'type' => 'select2',
                'label' => 'Pembicara',
                'name' => 'pembicara',
                'class' => 'col-md-12 my-2',
                'value' => (isset($edit)) ? $edit->pembicara_id : '',
                'options' => $pembicara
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
        $code = "EV-".time();
        $name = $request->name;
        $description = $request->description;
        $participant = $request->participant;
        $startAt = $request->start_at;
        $endAt = $request->end_at;
        $department = $request->department;
        $topic = $request->topic;
        $timer = $request->timer;
        $penyelenggara = $request->penyelenggara;
        $pembicara = $request->pembicara;
        $jenisPelatihan = $request->jenis_pelatihan;
        $tempat = $request->tempat;
        $createdBy = Auth::user()->id;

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
            $insert = new Event();
            $insert->code = $code;
            $insert->name = $name;
            $insert->description = $description;
            $insert->participant = $participant;
            $insert->start_at = $startAt;
            $insert->end_at = $endAt;
            $insert->department = $department;
            $insert->topic = $topic;
            $insert->timer = $timer;
            $insert->penyelenggara_id = $penyelenggara;
            $insert->pembicara_id = $pembicara;
            $insert->pembicara = User::where('id', $pembicara)->first()->name;
            $insert->penyelenggara = User::where('id', $penyelenggara)->first()->name;
            $insert->tempat = $tempat;
            $insert->jenis_pelatihan = $jenisPelatihan;
            $insert->created_by = $createdBy;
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
        $rules = [
            'name' => 'required|string',
            'penyelenggara' => 'required|string',
            'pembicara' => 'required|string',
            'jenis_pelatihan' => 'required|string',
            'tempat' => 'required|string',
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
        $name = $request->name;
        $description = $request->description;
        $image = $request->image;
        $participant = $request->participant;
        $startAt = $request->start_at;
        $endAt = $request->end_at;
        $department = $request->department;
        $topic = $request->topic;
        $timer = $request->timer;
        $penyelenggara = $request->penyelenggara;
        $pembicara = $request->pembicara;
        $jenisPelatihan = $request->jenis_pelatihan;
        $tempat = $request->tempat;

        $updatedBy = Auth::user()->id;

        DB::beginTransaction();

        try {
            $change = Event::where('id', $id)->first();
            $change->name = $name;
            $change->description = $description;
            $change->image = $image;
            $change->participant = $participant;
            $change->start_at = $startAt;
            $change->end_at = $endAt;
            $change->department = $department;
            $change->topic = $topic;
            $change->timer = $timer;
            $change->penyelenggara_id = $penyelenggara;
            $change->pembicara_id = $pembicara;
            $change->pembicara = User::where('id', $pembicara)->first()->name;
            $change->penyelenggara = User::where('id', $penyelenggara)->first()->name;
            $change->tempat = $tempat;
            $change->jenis_pelatihan = $jenisPelatihan;
            $change->updated_by = $updatedBy;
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
        Event::where('id', $id)->delete();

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

            $import = new EventImport($attr);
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
