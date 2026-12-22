<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('books')) {
            return;
        }

        $addAuthor = ! Schema::hasColumn('books', 'author');
        $addCategory = ! Schema::hasColumn('books', 'category');
        $addPublishYear = ! Schema::hasColumn('books', 'publish_year');
        $addCopies = ! Schema::hasColumn('books', 'copies');
        $addAvailableCopies = ! Schema::hasColumn('books', 'available_copies');

        Schema::table('books', function (Blueprint $table) use (
            $addAuthor,
            $addCategory,
            $addPublishYear,
            $addCopies,
            $addAvailableCopies
        ): void {
            if ($addAuthor) {
                $table->string('author')->nullable();
            }

            if ($addCategory) {
                $table->string('category')->nullable();
            }

            if ($addPublishYear) {
                $table->unsignedSmallInteger('publish_year')->nullable();
            }

            if ($addCopies) {
                $table->unsignedInteger('copies')->default(1);
            }

            if ($addAvailableCopies) {
                $table->unsignedInteger('available_copies')->default(1);
            }
        });

        if ($addPublishYear && Schema::hasColumn('books', 'publication_year')) {
            DB::table('books')->update(['publish_year' => DB::raw('publication_year')]);
        }

        if ($addCopies && Schema::hasColumn('books', 'total_copies')) {
            DB::table('books')->update(['copies' => DB::raw('total_copies')]);
        }
    }

    public function down(): void
    {
        // Existing library installations may already have these columns and data.
    }
};
