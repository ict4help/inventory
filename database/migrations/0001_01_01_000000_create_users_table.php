<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('role_id');
            $table->string('username', 10);
            $table->string('name', 45);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 100);
            $table->rememberToken();
            $table->string('language', 45);
            $table->string('status', 8);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('users')->insert(
            array(
                [
                'id' => '1',
                'role_id' => '1',
                'name' => 'Admin',
                'username' => 'admin',
                'status' => 'Active',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin123456'),
                'language' => 'en',
                'created_by' => '2',
                'updated_by' => '2',
                ],
                [
                'id' => '2',
                'role_id' => '2',
                'name' => 'System',
                'username' => 'system',
                'status' => 'Inactive',
                'email' => 'system@admin.com',
                'password' => Hash::make(Str::random(100)),
                'language' => 'en',
                'created_by' => '2',
                'updated_by' => '2',
                ],
                [
                'id' => '3',
                'role_id' => '2',
                'name' => 'User',
                'username' => 'user',
                'status' => 'Active',
                'email' => 'user@admin.com',
                'password' => Hash::make('user123456'),
                'language' => 'en',
                'created_by' => '2',
                'updated_by' => '2',
                ],
            )
        );

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 45)->primary();
            $table->string('token', 100);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id', 100)->primary();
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
