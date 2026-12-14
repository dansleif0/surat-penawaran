<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['offers', 'invoices', 'recaps', 'skps', 'products'] as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'edited_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->timestamp('edited_at')->nullable()->after('updated_at');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['offers', 'invoices', 'recaps', 'skps', 'products'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'edited_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('edited_at');
                });
            }
        }
    }
};
