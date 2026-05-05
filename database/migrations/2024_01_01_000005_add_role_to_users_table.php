<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role can be: user, shop_admin, super_admin
            $table->string('role')->default('user')->after('email');
            // shop_id is null for users and super_admin, set for shop_admin
            $table->unsignedBigInteger('shop_id')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            $table->dropColumn('shop_id');
        });
    }
};
