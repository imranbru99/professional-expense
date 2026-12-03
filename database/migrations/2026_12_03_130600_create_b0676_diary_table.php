<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0676_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->text('entry_body')->nullable();
            $table->string('witness_name');
            $table->string('next_step');
            $table->text('diary_note')->nullable();
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0676_diary');
    }
};
