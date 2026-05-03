<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('school_settings') && !Schema::hasColumn('school_settings', 'school_id')) {
            Schema::table('school_settings', function (Blueprint $table) {
                $table->unsignedBigInteger('school_id')->nullable()->after('id');
            });
        }
    }
    public function down(): void {
        if (Schema::hasColumn('school_settings', 'school_id')) {
            Schema::table('school_settings', fn(Blueprint $t) => $t->dropColumn('school_id'));
        }
    }
};
