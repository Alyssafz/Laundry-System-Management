<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kasir');
            $t->string('nama_pelanggan');
            $t->dateTime('waktu_masuk');
            $t->decimal('total_kg', 8, 2);
            $t->unsignedTinyInteger('hari');
            $t->string('jenis');
            $t->unsignedBigInteger('total_harga');
            $t->dateTime('estimasi_selesai');
            $t->string('status')->default('proses'); // proses | selesai
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('transaksis'); }
};
