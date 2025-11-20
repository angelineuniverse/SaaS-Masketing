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
        Schema::create('t_company_tabs', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->integer('m_status_tabs_id');
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('email')->unique();
            $table->string('contact')->nullable();
            $table->date('verify_date')->nullable();
            $table->date('expired_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_company_tabs');
    }
};
