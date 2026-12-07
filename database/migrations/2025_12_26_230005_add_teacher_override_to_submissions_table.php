<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->integer('final_score')->nullable();
            $table->text('teacher_note')->nullable();
            $table->boolean('reviewed_by_teacher')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'final_score',
                'teacher_note',
                'reviewed_by_teacher',
            ]);
        });
    }
};
