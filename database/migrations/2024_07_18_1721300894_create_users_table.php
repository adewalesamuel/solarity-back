<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
			$table->string('profile_img_url')->nullable()->default('');
			$table->string('name');
			$table->string('phone_number')->unique()->nullable();
			$table->string('email')->unique();
			$table->string('address')->nullable()->default('');
			$table->string('street')->nullable()->default('');
			$table->string('postal_code')->nullable()->default('');
			$table->string('city')->nullable()->default('');
			$table->string('referral_code')->nullable()->default('');
			$table->enum('type', ['particulier', 'professionel'])->default('particulier');
			$table->boolean('is_active')->default(true);
			$table->boolean('can_receive_mail')->default(true);
			$table->string('password')->unique();
			$table->foreignId('city_id')
            ->nullable()
			->constrained()
			->nullOnDelete();
			$table->timestamp('email_verified_at')->nullable();
			$table->rememberToken();
			$table->softDeletes();
			$table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

