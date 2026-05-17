<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('books')) {
            Schema::table('books', function (Blueprint $table) {
                if (!Schema::hasColumn('books','author')) {
                    $table->string('author')->nullable()->after('title');
                }
                if (!Schema::hasColumn('books','description')) {
                    $table->text('description')->nullable()->after('author');
                }
                if (!Schema::hasColumn('books','price')) {
                    $table->decimal('price',10,2)->default(0)->after('description');
                }
                if (!Schema::hasColumn('books','category_id')) {
                    $table->unsignedBigInteger('category_id')->nullable()->after('price');
                }
                if (!Schema::hasColumn('books','stock')) {
                    $table->integer('stock')->default(0)->after('category_id');
                }
            });

            // add foreign key if possible
            if (Schema::hasColumn('books','category_id')) {
                try {
                    Schema::table('books', function (Blueprint $table) {
                        $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
                    });
                } catch (\Exception $e) {
                    // ignore if FK already exists or cannot be created
                }
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('books')) {
            Schema::table('books', function (Blueprint $table) {
                if (Schema::hasColumn('books','author')) $table->dropColumn('author');
                if (Schema::hasColumn('books','description')) $table->dropColumn('description');
                if (Schema::hasColumn('books','price')) $table->dropColumn('price');
                if (Schema::hasColumn('books','category_id')) {
                    try { $table->dropForeign(['category_id']); } catch (\Exception $e) {}
                    $table->dropColumn('category_id');
                }
                if (Schema::hasColumn('books','stock')) $table->dropColumn('stock');
            });
        }
    }
};
