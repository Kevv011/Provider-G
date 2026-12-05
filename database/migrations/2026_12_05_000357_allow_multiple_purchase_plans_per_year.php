<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Una unidad puede tener varios planes por año; la unicidad pasa al producto (unidad + año).
     */
    public function up(): void
    {
        Schema::table('purchase_plans', function (Blueprint $table) {
            // Índice normal primero: la FK de organizational_unit_id lo necesita.
            $table->index(['organizational_unit_id', 'fiscal_year']);
            $table->dropUnique(['organizational_unit_id', 'fiscal_year']);
        });
    }

    /**
     * Falla si ya existen planes repetidos por unidad y año.
     */
    public function down(): void
    {
        Schema::table('purchase_plans', function (Blueprint $table) {
            $table->unique(['organizational_unit_id', 'fiscal_year']);
            $table->dropIndex(['organizational_unit_id', 'fiscal_year']);
        });
    }
};
