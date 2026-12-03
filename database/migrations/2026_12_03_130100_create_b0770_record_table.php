<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0770_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_card');
            $table->string('plate_no');
            $table->date('due_on')->nullable();
            $table->dateTime('window_end')->nullable();
            $table->string('source_name');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0770_record');
    }
};
