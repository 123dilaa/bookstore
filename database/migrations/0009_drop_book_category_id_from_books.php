<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('books') && Schema::hasColumn('books','book_category_id')) {
            // attempt to drop foreign key constraint by known name, then drop column
            try {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `books` DROP FOREIGN KEY `books_book_category_id_foreign`');
            } catch (\Exception $e) {
                // ignore if FK doesn't exist
            }

            try {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `books` DROP COLUMN `book_category_id`');
            } catch (\Exception $e) {
                // fallback: try via Schema builder
                try {
                    Schema::table('books', function (Blueprint $table) {
                        $table->dropColumn('book_category_id');
                    });
                } catch (\Exception $e) {
                    // give up if cannot drop
                }
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('books') && !Schema::hasColumn('books','book_category_id')) {
            Schema::table('books', function (Blueprint $table) {
                $table->unsignedBigInteger('book_category_id')->default(0)->after('id');
                try {
                    $table->foreign('book_category_id')->references('id')->on('book_categories')->onDelete('cascade');
                } catch (\Exception $e) {}
            });
        }
    }
};
