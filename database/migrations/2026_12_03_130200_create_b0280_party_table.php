<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0280_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('contact_name');
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->text('account_note')->nullable();
            $table->string('location_name');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0280_party');
    }
};
