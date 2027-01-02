<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('qr_codes')) {
            return;
        }

        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('token', 32)->unique();
            $table->string('batch_code', 30)->index();
            $table->string('division_id', 20);
            $table->enum('status', ['UNCLAIMED', 'ACTIVE', 'RUSAK', 'REVOKED'])->default('UNCLAIMED')->index();
            $table->foreignId('claimed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('claimed_at')->nullable();
            $table->timestamps();

            $table->foreign('division_id')->references('code')->on('divisions')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
