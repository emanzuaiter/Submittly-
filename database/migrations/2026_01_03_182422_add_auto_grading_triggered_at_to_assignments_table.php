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
        Schema::table('assignments', function (Blueprint $table) {
        $table->timestamp('auto_grading_triggered_at')->nullable()->after('is_ai');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('assignments', function (Blueprint $table) {
        $table->dropColumn('auto_grading_triggered_at');
    });
    }
};
