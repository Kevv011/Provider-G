<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fecha en que compras marcó el plan como entregado.
     */
    public function up(): void
    {
        Schema::table('purchase_plans', function (Blueprint $table) {
            $table->timestamp('delivered_at')->nullable()->after('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_plans', function (Blueprint $table) {
            $table->dropColumn('delivered_at');
        });
    }
};
