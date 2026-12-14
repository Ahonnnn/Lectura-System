<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'attended_at')) {
                $table->date('attended_at')->after('course_id')->default(now()->toDateString());
            }

            if (! Schema::hasColumn('attendances', 'status')) {
                $table->string('status', 20)->after('attended_at')->default('present');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['attended_at', 'status']);
        });
    }
};
