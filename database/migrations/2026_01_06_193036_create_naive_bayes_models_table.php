<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('naive_bayes_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('kelas');
            $table->json('means'); // Mean untuk setiap fitur
            $table->json('variances'); // Variance untuk setiap fitur
            $table->decimal('probabilitas_kelas', 5, 3);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('naive_bayes_models');
    }
};