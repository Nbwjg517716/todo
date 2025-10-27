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
        Schema::create('table_activitie', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task');
        $table->id();
        $table->timestamps();
        $table->string('name');
        $table->unsignedBigInteger('user_id');
        $table->string('descrição');
        $table->enum('status', ['done', 'not_done'])->default('not_done');
        foreign('user_id')->references('id')->on('table_user')->onDelete('cascade');

    }
};
