<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MasterFeedback;
use App\Models\Participant;
use PDF;

class ReportEvaluasiController extends Controller
{
    private $title;
    private $generalUri;
    private $arrPermissions;
    private $tableHeaders;
    private $actionButtons;

    public function __construct()
    {
        $this->title = 'LAPORAN PELATIHAN INTERNAL';
        $this->title2 = 'SURAT PERINTAH PELATIHAN';
        $this->title3 = 'EVALUASI PELATIHAN';
        $this->generalUri = 'user';
        $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_show', 'btn_destroy'];

        $this->tableHeaders = [];
    }


    public function exportPdf($id)
    {
        $event = Event::where('id',$id)->first();

        $datas['title'] = $this->title;
        $datas['title2'] = $this->title2;
        $datas['title3'] = $this->title3;
        $datas['enable_number'] = true;
        $datas['data_headers'] = $this->tableHeaders;
        $datas['exclude_columns'] = ['id', '#'];

        $datas['event'] = $event;
        $datas['masterFeedback'] = MasterFeedback::get();
        $datas['participants'] = Participant::where('event_id',$event->id)->get();
        
        $pdf = PDF::loadView('pdf.report-evaluasi', $datas);

        // Add header
        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isPhpEnabled' => true]);
        $pdf->setOption('header-html', view('pdf.report-evaluasi'));
        $pdf->setOption('header-spacing', 10);

        // Add footer
        $pdf->setOption('footer-html', view('pdf.report-evaluasi'));
        $pdf->setOption('footer-spacing', 10);

        // Set paper orientation to portrait
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream($this->title . '.pdf');
    }
}
