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
        Schema::create('m_role_permission_tabs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('m_menu_id');
            $table->unsignedBigInteger('m_role_id');
            $table->foreign('m_menu_id')->on('m_menu_tabs')->references('id')->cascadeOnDelete();
            $table->foreign('m_role_id')->on('m_role_tabs')->references('id')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_role_permission_tabs');
    }
};
