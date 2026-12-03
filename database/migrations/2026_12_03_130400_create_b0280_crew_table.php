<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0280_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->string('badge_code');
            $table->string('shift_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0280_crew');
    }
};
