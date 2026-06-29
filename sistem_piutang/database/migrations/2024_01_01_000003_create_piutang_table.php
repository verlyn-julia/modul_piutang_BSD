<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('piutang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_konsumen')->constrained('konsumen')->onDelete('restrict');
            $table->string('no_faktur', 50)->unique();
            $table->decimal('total_piutang', 15, 2);
            $table->decimal('sisa_piutang', 15, 2);
            $table->date('jatuh_tempo');
            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas'])->default('belum_bayar');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('piutang');
    }
};
