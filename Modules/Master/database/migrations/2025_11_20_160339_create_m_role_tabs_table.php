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
        Schema::create('m_role_tabs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('t_company_tabs_id');
            $table->string('name');
            $table->tinyInteger('owner')->default(0)->comment('1 = owner');
            $table->timestamps();
            $table->foreign('t_company_tabs_id')->on('t_company_tabs')->references('id')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_role_tabs');
    }
};
