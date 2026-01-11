<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemohons', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemohon');
            $table->string('nama_lembaga')->nullable();
            $table->text('alamat');
            $table->string('no_hp');
            $table->enum('jenis_pemohon', ['masyarakat', 'lembaga']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemohons');
    }
};
