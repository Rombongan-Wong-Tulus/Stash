<?php

namespace Database\Seeders;

use App\Enums\ChangeAction;
use App\Enums\ItemStatus;
use App\Enums\QrStatus;
use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ChangeRequest;
use App\Models\Division;
use App\Models\Item;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->akun('Super Admin', 'superadmin@stash.test', Role::SuperAdmin, null);

            $kategori = collect(['Elektronik', 'Furnitur'])
                ->mapWithKeys(fn ($nama) => [$nama => Category::create(['name' => $nama])->id]);

            $divisi = [
                [
                    'name' => 'Teknologi Informasi', 'code' => 'TI-001', 'slug' => 'ti',
                    'barang' => 'Proyektor Epson', 'kategori' => 'Elektronik',
                ],
                [
                    'name' => 'Keuangan', 'code' => 'KEU-001', 'slug' => 'keu',
                    'barang' => 'Lemari Arsip', 'kategori' => 'Furnitur',
                ],
            ];

            foreach ($divisi as $data) {
                $division = Division::create(['name' => $data['name'], 'code' => $data['code']]);
                $batch = 'BATCH-DEMO-'.strtoupper($data['slug']);

                $this->akun("Admin {$data['code']}", "admin.{$data['slug']}@stash.test", Role::Admin, $division->code);
                $user = $this->akun("User {$data['code']}", "user.{$data['slug']}@stash.test", Role::User, $division->code);

                // 1 QR aktif dengan barang milik user
                $qr = $this->buatQr($division, $batch, QrStatus::Active, $user);

                $item = Item::forceCreate([
                    'qr_code_id' => $qr->id,
                    'division_id' => $division->code,
                    'created_by' => $user->id,
                    'code' => "{$data['code']}-0001",
                    'name' => $data['barang'],
                    'category_id' => $kategori[$data['kategori']],
                    'quantity' => 1,
                    'status' => ItemStatus::Tersedia,
                    'location' => "Ruang {$data['slug']}",
                    'description' => 'Data contoh dari seeder.',
                    'is_public' => true,
                ]);

                // Contoh pengajuan: user melapor barang rusak, belum diproses
                ChangeRequest::create([
                    'division_id' => $division->code,
                    'item_id' => $item->id,
                    'requested_by' => $user->id,
                    'action' => ChangeAction::StatusChange,
                    'payload_json' => ['status' => ItemStatus::Rusak->value, 'reason' => 'Contoh laporan dari seeder.'],
                ]);

                AuditLog::create([
                    'actor_user_id' => $user->id,
                    'action' => 'CLAIM',
                    'target_type' => 'item',
                    'target_id' => $item->id,
                    'after_json' => $item->toArray(),
                ]);

                // 2 QR belum diklaim untuk diuji klaim
                $this->buatQr($division, $batch, QrStatus::Unclaimed);
                $this->buatQr($division, $batch, QrStatus::Unclaimed);
            }
        });
    }

    private function buatQr(Division $division, string $batch, QrStatus $status, ?User $claimer = null): QrCode
    {
        $qr = QrCode::create([
            'token' => Str::random(32),
            'batch_code' => $batch,
            'division_id' => $division->code,
        ]);

        $qr->forceFill([
            'status' => $status,
            'claimed_by' => $claimer?->id,
            'claimed_at' => $claimer ? now() : null,
        ])->save();

        return $qr;
    }

    private function akun(string $name, string $email, Role $role, ?string $divisionCode): User
    {
        return User::forceCreate([
            'name' => $name,
            'email' => $email,
            'password' => 'password', // otomatis di-hash oleh cast
            'role' => $role,
            'division_id' => $divisionCode,
        ]);
    }
}
