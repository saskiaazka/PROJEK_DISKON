<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 20)->unique(); // unik dan tidak boleh null
            $table->dateTime('tgl'); // pakai datetime agar bisa simpan jam juga
            $table->decimal('total', 10, 2)->default(0);
            $table->integer('diskon')->default(0);
            $table->integer('total_diskon')->default(0);
            $table->decimal('bayar', 10, 2)->default(0);
            $table->decimal('kembali', 10, 2)->default(0);
            $table->boolean('status')->default(false); // ubah jadi boolean agar logis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
