<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $table = 'participants';
    protected $primaryKey = 'id';
    protected $fillable = ['code','event_id','user_id','name','department','check_in_at','check_out_at',];
    protected $appends = ['btn_destroy', 'btn_feedback', 'btn_edit', 'btn_show', 'btn_qrcode', 'btn_quiz', 'btn_certificate'];


    public function getBtnFeedbackAttribute()
    {
        $html = "<a href='".url('feedback-form?participant_id='.$this->id)."' title='Feedback' class='btn btn-outline-primary btn-sm radius-6' style='margin:1px;'>
                    <i class='ti ti-mail'></i>
                </a>";

        return $this->check_out_at ? $html : '';
    }


    public function getBtnCertificateAttribute()
    {
        $html = "<a href='".url('participant-certificate?participant_id='.$this->id)."' target='_blank' title='Certificate' class='btn btn-outline-primary btn-sm radius-6' style='margin:1px;'>
                    <i class='ti ti-certificate'></i>
                </a>";

        return $this->check_out_at ? $html : '';
    }


    public function getBtnQuizAttribute()
    {
        $html = "<a href='".url('assesment-show?participant_id='.$this->id)."' title='Quiz' class='btn btn-outline-primary btn-sm radius-6' style='margin:1px;'>
                    <i class='ti ti-puzzle'></i>
                </a>";

        return !$this->check_out_at ? $html : '';
    }


    public function getBtnDestroyAttribute()
    {
        $html = "<button type='button' class='btn btn-outline-danger btn-sm radius-6' style='margin:1px;' data-bs-toggle='modal' data-bs-target='#modalDelete' onclick='setDelete(" . json_encode($this->id) . ")'>
                    <i class='ti ti-trash'></i>
                </button>";

        return $html;
    }
    

    public function getBtnEditAttribute()
    {
        $html = "<button type='button' class='btn btn-outline-secondary btn-sm radius-6' style='margin:1px;' data-bs-toggle='offcanvas'  data-bs-target='#drawerEdit' onclick='setEdit(" . json_encode($this->id) . ")'>
                    <i class='ti ti-pencil'></i>
                </button>";

        return $html;
    }


    public function getBtnShowAttribute()
    {
        $html = "<button type='button' class='btn btn-outline-secondary btn-sm radius-6' style='margin:1px;' onclick='setShowPreview(" . json_encode($this->id) . ")'>
                    <i class='ti ti-eye'></i>
                </button>";
        return $html;
    }

    public function getBtnQrcodeAttribute()
    {
        $arrDatas = [
            'id' => $this->id,
            'code' => $this->code,
            'event_name' => $this->event_name,
            'name' => $this->name,
            'email' => $this->email,
            'schedule' => 'Minggu, 21 Januari 2024 Jam 10.00',
        ];

        $html = "<button type='button' class='btn btn-outline-primary btn-sm radius-6' style='margin:1px;' data-bs-toggle='modal' data-bs-target='#modalQrcode' onclick='setQrcode(" . json_encode($arrDatas) . ")'>
                    <i class='ti ti-qrcode'></i>
                </button>";

        return !$this->check_out_at ? $html : '';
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