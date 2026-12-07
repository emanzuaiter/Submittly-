<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // نحذف العمود القديم
            $table->dropColumn('instructor');

            // نضيف عمود جديد مرتبط بجدول users
            $table->foreignId('instructor_id')->nullable()->constrained('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // نرجع العمود القديم
            $table->dropForeign(['instructor_id']);
            $table->dropColumn('instructor_id');

            $table->string('instructor')->nullable();
        });
    }
};
