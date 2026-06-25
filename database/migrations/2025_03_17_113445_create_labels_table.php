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
        Schema::create('labels', function (Blueprint $table) {
            $table->id();
            $table->string('lname', 45);
            $table->string('lstart', 4);
            $table->string('lend', 4);
            $table->string('lmeasure', 2);
            $table->decimal('lheight', 5, 2);
            $table->decimal('lwidth', 5, 2);
            $table->decimal('lsbottom', 5, 2);
            $table->decimal('lsleft', 5, 2);
            $table->decimal('pheight', 5, 2);
            $table->decimal('pwidth', 5, 2);
            $table->decimal('padtop', 5, 2);
            $table->decimal('padbottom', 5, 2);
            $table->decimal('padleft', 5, 2);
            $table->decimal('padright', 5, 2);
            $table->string('status', 8);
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
        Schema::dropIfExists('labels');
    }
};
