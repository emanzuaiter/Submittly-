<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        // course_id موجود أصلاً، لذلك لا نضيف أي شيء هنا
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ولا نحذف شيء
    }
};
