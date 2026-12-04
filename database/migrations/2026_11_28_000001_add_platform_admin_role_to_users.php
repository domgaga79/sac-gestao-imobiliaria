<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('platform_role', 30)->nullable()->after('role');
        });

        DB::table('users')
            ->whereRaw('LOWER(email) = ?', ['iuri@bacuridigital.com'])
            ->where('active', true)
            ->update(['platform_role' => 'super_admin', 'updated_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('platform_role');
        });
    }
};
