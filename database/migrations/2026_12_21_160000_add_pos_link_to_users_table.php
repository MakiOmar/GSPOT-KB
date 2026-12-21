<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('pos_user_id')->nullable()->after('remember_token');
            $table->string('pos_username')->nullable()->after('pos_user_id');
            $table->text('pos_token')->nullable()->after('pos_username');
            $table->timestamp('pos_token_expires_at')->nullable()->after('pos_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['pos_user_id', 'pos_username', 'pos_token', 'pos_token_expires_at']);
        });
    }
};
