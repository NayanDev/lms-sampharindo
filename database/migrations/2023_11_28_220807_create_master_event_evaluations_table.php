<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterEventEvaluationsTable extends Migration
{
    public function up()
    {
        Schema::create('master_event_evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('aspect');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_event_evaluations');
    }
}