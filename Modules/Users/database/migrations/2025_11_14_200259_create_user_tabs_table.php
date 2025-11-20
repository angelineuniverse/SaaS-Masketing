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
        Schema::create('user_tabs', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('t_company_tabs_id');
            $table->bigInteger('m_role_tabs_id');
            $table->string('email')->unique();
            $table->string('name');
            $table->string('password');
            $table->tinyInteger('isactive')->default(0)->comment('0 = not active');
            $table->tinyInteger('verify')->default(0)->comment('0 = not verify_date');
            $table->date('verify_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tabs');
    }
};
