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
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->string('nis');
            $table->unsignedBigInteger('id_ujian');
            $table->integer('nilai');
            $table->boolean('status_lulus');

            $table->foreign('nis')
                ->references('nis')
                ->on('siswas')
                ->cascadeOnDelete();

            $table->foreign('id_ujian')
                ->references('id_ujian')
                ->on('ujians')
                ->cascadeOnDelete();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
