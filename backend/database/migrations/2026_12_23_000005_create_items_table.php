<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            // unique: satu QR hanya untuk satu barang. null jika belum diklaim
            $table->foreignId('qr_code_id')->nullable()->unique()->constrained('qr_codes')->restrictOnDelete();
            $table->string('division_id', 20);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->enum('status', ['TERSEDIA', 'DIPINJAM', 'RUSAK', 'HILANG'])->default('TERSEDIA')->index();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('division_id')->references('code')->on('divisions')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
