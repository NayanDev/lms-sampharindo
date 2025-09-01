<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('participant')->default(0);
            $table->datetime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->string('department')->nullable();
            $table->string('topic')->nullable();
            $table->integer('timer')->default(0);
            $table->string('pembicara')->nullable();
            $table->integer('pembicara_id')->default(0);
            $table->string('penyelenggara')->nullable();
            $table->integer('penyelenggara_id')->default(0);
            $table->string('jenis_pelatihan')->nullable();
            $table->string('tempat')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->text('certificate_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
