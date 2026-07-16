<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('promises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->text('content');
            $table->timestamps();
            
            $table->unique(['user_id', 'date']); // Each user can only have one promise per date
        });
    }

    public function down()
    {
        Schema::dropIfExists('promises');
    }
};
