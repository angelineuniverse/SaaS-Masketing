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
        Schema::create('t_company_transaction_tabs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('t_company_tabs_id');
            $table->bigInteger('bill');
            $table->bigInteger('payment');
            $table->integer('m_status_tabs_id');
            $table->timestamps();
            $table->foreign('t_company_tabs_id')->on('t_company_tabs')->references('id')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_company_transaction_tabs');
    }
};
