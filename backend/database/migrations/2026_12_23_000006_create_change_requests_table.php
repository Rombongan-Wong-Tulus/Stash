<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('change_requests', function (Blueprint $table) {
            $table->id();
            $table->string('division_id', 20);
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->enum('action', ['UPDATE', 'STATUS_CHANGE', 'DELETE', 'REPLACE_QR']);
            $table->json('payload_json');
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED', 'CANCELLED'])->default('PENDING')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['division_id', 'status']);

            $table->foreign('division_id')->references('code')->on('divisions')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_requests');
    }
};
