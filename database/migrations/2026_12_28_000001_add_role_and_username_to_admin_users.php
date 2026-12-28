<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_users', function (Blueprint $t) {
            $t->string('username', 40)->nullable()->unique()->after('email');
            // Every account that existed before roles keeps full access.
            $t->string('role', 20)->default('admin')->after('password');
            $t->timestamp('last_login_at')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('admin_users', function (Blueprint $t) {
            $t->dropUnique(['username']);
            $t->dropColumn(['username', 'role', 'last_login_at']);
        });
    }
};
