<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('general_settings', 'auto_fraud_check')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $table->boolean('auto_fraud_check')->default(false)->after('fraud_api_key');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('general_settings', 'auto_fraud_check')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $table->dropColumn('auto_fraud_check');
            });
        }
    }
};
