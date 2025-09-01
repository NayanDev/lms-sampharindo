<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ReportParticipant extends Model
{
    use HasFactory;

    protected $table = 'participants';
    protected $primaryKey = 'id';
    protected $fillable = ['code','event_id','user_id','name','department','check_in_at','check_out_at',];
    protected $appends = ['btn_evaluation', 'total_score_p1', 'total_score_p2'];
    

    public function getBtnEvaluationAttribute()
    {
        $html = "<a href='".url('evaluation-form?participant_id='.$this->id)."' title='Evaluation' class='btn btn-outline-primary btn-sm radius-6' style='margin:1px;'>
                    <i class='ti ti-book'></i>
                </a>";

        return $html;
    }


    public function getTotalScoreP1Attribute()
    {
        $totalScore = 0;
        $summaryEvent = SummaryEventEvaluation::where('evaluation_for_id', $this->id)
        ->where('evaluator_type', 'admin')
        ->first();

        if($summaryEvent){
            $totalScore = $summaryEvent->score;
        }

        return $totalScore;
    }


    public function getTotalScoreP2Attribute()
    {
        $totalScore = 0;
        $summaryEvent = SummaryEventEvaluation::where('evaluation_for_id', $this->id)
        ->where('evaluator_type', 'pembicara')
        ->first();

        if($summaryEvent){
            $totalScore = $summaryEvent->score;
        }
        
        return $totalScore;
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