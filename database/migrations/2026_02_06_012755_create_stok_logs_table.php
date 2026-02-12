<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStokLogsTable extends Migration
{
    public function up()
    {
        Schema::create('stok_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('barang_id');
            $table->unsignedBigInteger('user_id');

            $table->integer('jumlah');
            $table->enum('tipe', ['masuk', 'keluar']);

            $table->timestamps();

            $table->foreign('barang_id')
                ->references('BarangID')
                ->on('barangs')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('stok_logs');
    }
}
