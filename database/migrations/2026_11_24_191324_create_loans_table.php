<?php

use Illuminate\Database\Migrations\Migration;
return new class extends Migration
{
    public function up(): void
    {
        // The complete loans table is created by the earlier migration.
    }

    public function down(): void
    {
        // This no-op migration does not own the loans table.
    }
};
