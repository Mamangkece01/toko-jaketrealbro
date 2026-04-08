<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sales', function (Blueprint $col) {
        $col->id();
        $col->foreignId('user_id')->constrained()->onDelete('cascade');
        $col->string('nama_produk');
        $col->string('ukuran');
        $col->integer('jumlah');
        $col->decimal('total_harga', 15, 2);
        $col->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
