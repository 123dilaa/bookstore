<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('books') && !Schema::hasColumn('books', 'image_path')) {
            Schema::table('books', function (Blueprint $table) {
                $table->string('image_path')->nullable()->after('stock');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('books') && Schema::hasColumn('books', 'image_path')) {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('image_path');
            });
        }
    }
};
