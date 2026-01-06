<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('data_spk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->decimal('fitur1', 10, 2);
            $table->decimal('fitur2', 10, 2);
            $table->decimal('fitur3', 10, 2);
            $table->decimal('fitur4', 10, 2);
            $table->decimal('fitur5', 10, 2);
            $table->string('kelas_asli')->nullable();
            $table->string('kelas_prediksi')->nullable();
            $table->decimal('probabilitas', 5, 2)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('data_spk');
    }
};