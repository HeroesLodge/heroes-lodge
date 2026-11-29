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
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'first_name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['dev', 'admin', 'head', 'user'])->default('user')->after('id');
            $table->boolean('can_gm')->default(false)->after('role');
            $table->enum('view_mode', ['player', 'gm', 'both'])->default('both')->after('can_gm');
            $table->string('last_name')->after('first_name');
            $table->string('username')->unique()->after('last_name');
            $table->boolean('mail_list')->default(false)->after('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'can_gm',
                'view_mode',
                'last_name',
                'username',
                'mail_list',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('first_name', 'name');
        });
    }
};
