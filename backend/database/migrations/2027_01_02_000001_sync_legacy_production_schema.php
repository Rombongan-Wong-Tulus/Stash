<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('qr_codes')) {
            Schema::table('qr_codes', function (Blueprint $table): void {
                if (! Schema::hasColumn('qr_codes', 'division_id')) {
                    $table->string('division_id', 20)->nullable()->after('batch_code');
                }
            });

            DB::statement("ALTER TABLE qr_codes MODIFY status ENUM('UNCLAIMED','ACTIVE','RUSAK','REVOKED') NOT NULL DEFAULT 'UNCLAIMED'");
        }

        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table): void {
                if (! Schema::hasColumn('items', 'category_id')) {
                    $table->unsignedBigInteger('category_id')->nullable()->after('name');
                }
                if (! Schema::hasColumn('items', 'quantity')) {
                    $table->unsignedInteger('quantity')->default(1)->after('category_id');
                }
                if (! Schema::hasColumn('items', 'status')) {
                    $table->string('status', 20)->default('TERSEDIA')->after('quantity');
                }
                if (! Schema::hasColumn('items', 'is_public')) {
                    $table->boolean('is_public')->default(false)->after('image_url');
                }
            });

            if (Schema::hasColumn('items', 'condition') && Schema::hasColumn('divisions', 'id')) {
                DB::statement("UPDATE items i LEFT JOIN divisions d ON d.id = i.division_id SET i.division_id = d.code");
            }
            if (Schema::hasColumn('items', 'category') && Schema::hasColumn('items', 'category_id')) {
                DB::statement("UPDATE items i LEFT JOIN categories c ON c.name = i.category SET i.category_id = c.id WHERE i.category_id IS NULL");
            }
            if (Schema::hasColumn('items', 'condition')) {
                DB::statement("UPDATE items SET status = CASE UPPER(condition) WHEN 'RUSAK' THEN 'RUSAK' WHEN 'DIPINJAM' THEN 'DIPINJAM' WHEN 'HILANG' THEN 'HILANG' ELSE 'TERSEDIA' END");
            }
        }

        if (! Schema::hasTable('change_requests')) {
            Schema::create('change_requests', function (Blueprint $table): void {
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
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('change_requests');
    }
};
