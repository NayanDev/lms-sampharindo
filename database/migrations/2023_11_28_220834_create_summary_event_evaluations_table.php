<?php

// database/migrations/yyyy_mm_dd_hhmmss_create_summary_event_evaluations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryEventEvaluationsTable extends Migration
{
    public function up()
    {
        Schema::create('summary_event_evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('event_name');
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('evaluation_by_id');
            $table->unsignedBigInteger('evaluation_for_id');
            $table->string('evaluation_by_name');
            $table->string('evaluation_for_name');
            $table->string('evaluator_type');
            $table->foreign('event_id')->references('id')->on('events');
            $table->text('log_score');
            $table->double('score')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('summary_event_evaluations');
    }
}
