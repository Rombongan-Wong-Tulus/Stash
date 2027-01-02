<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    private Item $itemTi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

      $this->itemTi = Item::where('code', 'TI-001-0001')->firstOrFail();
    }

    public function test_user_divisi_lain_tidak_bisa_melihat_barang(): void
    {
        $userKeu = User::where('email', 'user.keu@stash.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($userKeu)->denies('view', $this->itemTi));
    }

    public function test_user_tidak_bisa_mengubah_barang_langsung(): void
    {
        $userTi = User::where('email', 'user.ti@stash.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($userTi)->denies('update', $this->itemTi));
    }

    public function test_user_bisa_mengajukan_perubahan_untuk_barang_divisinya(): void
    {
        $userTi = User::where('email', 'user.ti@stash.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($userTi)->allows('requestChange', $this->itemTi));
    }

    public function test_admin_divisi_lain_tidak_bisa_mengubah_barang(): void
    {
        $adminKeu = User::where('email', 'admin.keu@stash.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($adminKeu)->denies('update', $this->itemTi));
    }

    public function test_admin_divisi_sendiri_bisa_mengubah_barang(): void
    {
        $adminTi = User::where('email', 'admin.ti@stash.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($adminTi)->allows('update', $this->itemTi));
    }

    public function test_super_admin_terakhir_tidak_bisa_dihapus(): void
    {
        $superAdmin = User::where('email', 'superadmin@stash.test')->firstOrFail();
        $actor = $superAdmin;

        $this->assertTrue(Gate::forUser($actor)->denies('delete', $superAdmin));
    }
}
