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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            // روابط للموديلات الأخرى
            $table->unsignedBigInteger('assignment_id');
            $table->unsignedBigInteger('student_id');

            // مسار ملف الطالب
            $table->string('file');

            // وقت التسليم
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            // العلاقات
            $table->foreign('assignment_id')
                ->references('id')
                ->on('assignments')
                ->onDelete('cascade');

            $table->foreign('student_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
