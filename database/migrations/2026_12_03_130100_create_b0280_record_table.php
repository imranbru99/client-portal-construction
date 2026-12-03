<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0280_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_code');
            $table->string('site_name');
            $table->decimal('cost_to_date', 12, 2)->default(0);
            $table->boolean('safe_to_work')->default(false);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0280_record');
    }
};
