<?php

namespace App\Http\Controllers\FolderSpace;

use Exception;
use App\Helpers\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\FolderSpace\DefaultModel;
use PDF;
use Excel;
use App\Exports\DefaultExport;
use App\Helpers\Constant;
use App\Imports\DefaultImport;
use Throwable;

class DefaultController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'DefaultTitle';
        $this->generalUri = 'default-route';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_show', 'btn_destroy'];

    $this->tableHeaders = [/* table-header-section */];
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

        $layout = (request('from_ajax') && request('from_ajax') == true) ? 'backend.idev.list_drawer_ajax': 'backend.idev.list_drawer';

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
            if (in_array(str_replace("btn_", "", $ab),$permission)) {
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
        $orderBy = 'primaryKey';
        $orderState = 'DESC';
        if (request('search')) {
            $orThose = request('search');
        }
        if (request('order')) {
            $orderBy = request('order');
            $orderState = request('order_state');
        }

        $dataQueries = DefaultModel::where($filters)
        ->where(function ($query) use ($orThose) {
                /* loop-search-section */
            })
        ->orderBy($orderBy, $orderState);

        return $dataQueries;
    }


    private function fields($mode = "create", $id = '-')
    {
        $edit = null;
        if ($id != '-') {
            $edit = DefaultModel::where('primaryKey', $id)->first();
        }

        $fields = [
            /* field-section */
        ]; 

        return $fields;
    }


    public function show($id)
    {
        $data['detail'] = $this->defaultDataQuery()->where('primaryKey', $id)->first();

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
        return response()->json([
            'status' => true,
            'alert' => 'success',
            'message' => 'Data Was Created Successfully',
        ], 200);

        // $rules = $this->rules(); 
        // /* request-section */

        // $validator = Validator::make($request->all(), $rules);
        // if ($validator->fails()) {
        //     $messageErrors = (new Validation)->modify($validator, $rules);

        //     return response()->json([
        //         'status' => false,
        //         'alert' => 'danger',
        //         'message' => 'Required Form',
        //         'validation_errors' => $messageErrors,
        //     ], 200);
        // }

        // DB::beginTransaction();
       
        // try {
        //     $insert = new DefaultModel();
        //     /* loop-store-section */ $insert->save();

        //     DB::commit();

        //     return response()->json([
        //         'status' => true,
        //         'alert' => 'success',
        //         'message' => 'Data Was Created Successfully',
        //     ], 200);
        // } catch (Exception $e) {
        //     DB::rollBack();

        //     return response()->json([
        //         'status' => false,
        //         'message' => $e->getMessage(),
        //     ], 500);
        // }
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
        return response()->json([
            'status' => true,
            'alert' => 'success',
            'message' => 'Data Was Updated Successfully',
        ], 200);

        // /* request-section */
        // DB::beginTransaction();
       
        // try {
        //     $change = DefaultModel::where('primaryKey', $id)->first();
        //     /* loop-update-section */ $change->save();

        //     DB::commit();

        //     return response()->json([
        //         'status' => true,
        //         'alert' => 'success',
        //         'message' => 'Data Was Updated Successfully',
        //     ], 200);

        // } catch (Exception $e) {
        //     DB::rollBack();

        //     return response()->json([
        //         'status' => false,
        //         'message' => $e->getMessage(),
        //     ], 500);
        // }
    }


    public function destroy($id)
    {
        // DefaultModel::where('primaryKey', $id)->delete();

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

        return $pdf->stream($this->title.'.pdf');
    }
    

    public function exportExcel()
    {
        $dataQueries = $this->defaultDataQuery()->take(1000)->get();

        $attribute['data_queries'] = $dataQueries;
        $attribute['data_headers'] = $this->tableHeaders;
        $attribute['exclude_columns'] = ['id', '#'];

        return Excel::download(new DefaultExport($attribute), $this->title.'.xlsx');
    }


    public function importExcel(Request $request)
    {
        $fileExcel = $request->file('excel_file');

        DB::beginTransaction();
        try {

            $attr['section'] = [''];

            $import = new DefaultImport($attr);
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