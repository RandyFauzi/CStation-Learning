<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
        });

        Schema::create('user_oauth_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('provider', ['google', 'github', 'apple'])->default('google');
            $table->string('provider_user_id', 191);
            $table->string('avatar_url', 500)->nullable();
            $table->timestamps();

            $table->unique(['provider', 'provider_user_id'], 'uq_oauth_provider_uid');
            $table->index('user_id', 'idx_oauth_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_oauth_accounts');
    }
};
