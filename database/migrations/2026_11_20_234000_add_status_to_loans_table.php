<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('loans')) {
            return;
        }

        if (! Schema::hasColumn('loans', 'status')) {
            Schema::table('loans', function (Blueprint $table): void {
                $table->string('status', 20)->default('active')->index();
            });
        }

        DB::table('loans')
            ->whereNotNull('returned_at')
            ->update(['status' => 'returned']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('loans', 'status')) {
            Schema::table('loans', function (Blueprint $table): void {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            });
        }
    }
};
