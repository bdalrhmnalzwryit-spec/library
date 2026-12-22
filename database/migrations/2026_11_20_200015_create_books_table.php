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
        if (Schema::hasTable('books')) {
            return;
        }

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn', 30)->unique();
            $table->string('category')->nullable();
            $table->string('publisher')->nullable();
            $table->unsignedSmallInteger('publish_year')->nullable();
            $table->unsignedInteger('copies')->default(1);
            $table->unsignedInteger('available_copies')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (
            Schema::hasColumn('books', 'category_id')
            || Schema::hasColumn('books', 'publication_year')
            || Schema::hasColumn('books', 'total_copies')
        ) {
            return;
        }

        Schema::dropIfExists('books');
    }
};
