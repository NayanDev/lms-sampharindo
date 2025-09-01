<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportEvent extends Model
{
    use HasFactory;

    protected $table = 'events';
    protected $primaryKey = 'id';
    protected $fillable = ['code','name','description','image','participant','start_at','end_at','department','topic','timer','created_by','updated_by',];
    // protected $appends = ['btn_destroy', 'btn_edit', 'btn_show','btn_question','btn_participant', 'btn_check_in', 'btn_check_out'];
    protected $appends = ['btn_participant','btn_export_pdf'];


    public function getBtnParticipantAttribute()
    {
        $html = "<a href='".url('report-participant?event_id='.$this->id)."' title='participant' class='btn btn-outline-secondary btn-sm radius-6' style='margin:1px;'>
                    <i class='ti ti-users'></i>
                </a>";
        return $html;
    }


    public function getBtnExportPdfAttribute()
    {
        $html = "<a href='".url('report-evaluasi-export-pdf/'.$this->id)."' title='pdf' class='btn btn-outline-secondary btn-sm radius-6' style='margin:1px;'>
                    <i class='ti ti-files'></i>
                </a>";
        return $html;
    }


    public function getUpdatedAtAttribute($value)
    {
        return $value ? date("Y-m-d H:i:s", strtotime($value)) : "-";
    }


    public function getCreatedAtAttribute($value)
    {
        return $value ? date("Y-m-d H:i:s", strtotime($value)) : "-";
    }
}