<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carbon_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->text('text');
            $table->timestamps();
            
            $table->unique(['user_id', 'date']); // Each user has one plan per date
        });
    }

    public function down()
    {
        Schema::dropIfExists('carbon_plans');
    }
};
