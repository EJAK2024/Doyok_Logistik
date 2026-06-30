<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->string('resi_id')->unique(); // Contoh: #GP-98210-US
            $table->string('asal');              // Contoh: New York, USA
            $table->string('tujuan');            // Contoh: Jakarta, ID
            $table->enum('status', ['transit', 'delivered', 'issue'])->default('transit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};