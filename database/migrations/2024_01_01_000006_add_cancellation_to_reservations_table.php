<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('cancellation_reason')->nullable()->after('status');
            $table->string('cancelled_by')->nullable()->after('cancellation_reason'); // 'user', 'shop_admin', 'super_admin'
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('cancellation_reason');
            $table->dropColumn('cancelled_by');
        });
    }
};
