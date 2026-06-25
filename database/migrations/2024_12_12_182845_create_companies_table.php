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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->string('vatnr', 20);
            $table->string('cuinr', 20);
            $table->string('cifnr', 20);
            $table->string('country', 45);
            $table->string('city', 45);
            $table->string('zip', 15);
            $table->string('county', 45);
            $table->string('address', 150);
            $table->string('phonenumber', 19);
            $table->string('email', 45);
            $table->string('bank_name', 45);
            $table->string('bank_account', 45);
            $table->string('website', 150);
            $table->string('default_currency', 4);
            $table->string('status', 7);
            $table->text('company_note');
            $table->text('company_term');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
