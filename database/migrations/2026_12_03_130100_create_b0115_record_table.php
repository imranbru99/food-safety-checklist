<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0115_record', function (Blueprint $table) {
            $table->id();
            $table->string('checklist_name');
            $table->string('site_name');
            $table->dateTime('checked_at')->nullable();
            $table->text('hazard_note')->nullable();
            $table->dateTime('fired_at')->nullable();
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0115_record');
    }
};
