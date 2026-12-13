<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\Loan;
use App\Models\Role;
use App\Models\RestockOrder;
use App\Models\RestockOrderItem;
use App\Models\StockMutation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BackendManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_and_delete_a_user_without_history(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $user = $this->makeUser('siswa', 'old-student');

        $this->actingAs($admin)
            ->get('/preview/users')
            ->assertOk()
            ->assertSee($user->nama)
            ->assertSee(route('preview.users.edit', $user->id_user));

        $this->put("/preview/users/{$user->id_user}", [
            'nama' => 'Nama Baru',
            'username' => 'new-student',
            'role_id' => $user->role_id,
            'password' => '',
            'kelas' => 'XI IPA 2',
            'nip' => '',
        ])->assertRedirect(route('preview.users'));

        $this->assertDatabaseHas('users', [
            'id_user' => $user->id_user,
            'nama' => 'Nama Baru',
            'username' => 'new-student',
        ]);

        $this->delete("/preview/users/{$user->id_user}")
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id_user' => $user->id_user]);
    }

    public function test_public_registration_creates_and_logs_in_a_student_only(): void
    {
        $adminRole = Role::firstOrCreate(['nama_role' => 'admin']);
        $studentRole = Role::firstOrCreate(['nama_role' => 'siswa']);

        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Buat akun siswa');

        $this->post('/daftar', [
            'nama' => 'Siswa Baru',
            'username' => 'siswa-baru',
            'kelas' => 'XI IPA 2',
            'password' => 'password-aman',
            'password_confirmation' => 'password-aman',
            'role_id' => $adminRole->id_role,
        ])->assertRedirect(route('preview.dashboard'));

        $student = User::where('username', 'siswa-baru')->firstOrFail();

        $this->assertSame($studentRole->id_role, $student->role_id);
        $this->assertTrue(Hash::check('password-aman', $student->password));
        $this->assertAuthenticatedAs($student);
    }

    public function test_user_with_activity_cannot_be_deleted(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $student = $this->makeUser('siswa', 'student');

        Loan::create([
            'id_siswa' => $student->id_user,
            'tanggal_ajuan' => today()->toDateString(),
            'tanggal_pinjam' => today()->toDateString(),
            'tanggal_kembali_rencana' => today()->addDay()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->delete("/preview/users/{$student->id_user}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id_user' => $student->id_user]);
    }

    public function test_item_edit_updates_item_and_refuses_stock_below_active_loans(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $student = $this->makeUser('siswa', 'student');
        $item = $this->makeItem();
        $loan = Loan::create([
            'id_siswa' => $student->id_user,
            'tanggal_ajuan' => today()->toDateString(),
            'tanggal_pinjam' => today()->toDateString(),
            'tanggal_kembali_rencana' => today()->addDay()->toDateString(),
        ]);
        $loan->forceFill(['status' => 'dipinjam'])->save();
        $loan->loanItems()->create(['id_barang' => $item->id_barang, 'jumlah_pinjam' => 3]);

        $this->actingAs($admin)
            ->put("/preview/items/{$item->id_barang}", [
                'kode_barang' => $item->kode_barang,
                'nama_barang' => 'Barang Diperbarui',
                'kategori' => 'Lab',
                'stok_total' => 2,
                'stok_minimum' => 0,
                'satuan' => 'unit',
                'kondisi' => 'baik',
            ])
            ->assertSessionHasErrors('stok_total');

        $this->assertDatabaseHas('items', [
            'id_barang' => $item->id_barang,
            'nama_barang' => $item->nama_barang,
            'stok_total' => 5,
        ]);

        $this->put("/preview/items/{$item->id_barang}", [
            'kode_barang' => $item->kode_barang,
            'nama_barang' => 'Barang Diperbarui',
            'kategori' => 'Lab',
            'stok_total' => 4,
            'stok_minimum' => 0,
            'satuan' => 'unit',
            'kondisi' => 'baik',
        ])->assertRedirect(route('preview.items'));

        $this->assertDatabaseHas('items', [
            'id_barang' => $item->id_barang,
            'nama_barang' => 'Barang Diperbarui',
            'stok_total' => 4,
        ]);
    }

    public function test_item_with_stock_history_cannot_be_deleted(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $item = $this->makeItem();

        StockMutation::create([
            'id_barang' => $item->id_barang,
            'id_user' => $admin->id_user,
            'jumlah' => 5,
            'tipe' => 'MASUK',
            'keterangan' => 'Stok awal',
        ]);

        $this->actingAs($admin)
            ->delete("/preview/items/{$item->id_barang}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('items', ['id_barang' => $item->id_barang]);
    }

    public function test_stock_mutations_update_inventory_and_cannot_consume_reserved_stock(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $student = $this->makeUser('siswa', 'student');
        $item = $this->makeItem();

        $this->actingAs($admin)
            ->post('/preview/stock-mutations', [
                'id_barang' => $item->id_barang,
                'tipe' => 'KELUAR',
                'jumlah' => 2,
                'keterangan' => 'Dipindahkan',
            ])
            ->assertRedirect(route('preview.stock-mutations'));

        $this->assertDatabaseHas('items', ['id_barang' => $item->id_barang, 'stok_total' => 3]);
        $this->assertDatabaseHas('stock_mutations', [
            'id_barang' => $item->id_barang,
            'id_user' => $admin->id_user,
            'jumlah' => 2,
            'tipe' => 'KELUAR',
        ]);

        $loan = Loan::create([
            'id_siswa' => $student->id_user,
            'tanggal_ajuan' => today()->toDateString(),
            'tanggal_pinjam' => today()->toDateString(),
            'tanggal_kembali_rencana' => today()->addDay()->toDateString(),
        ]);
        $loan->forceFill(['status' => 'disetujui'])->save();
        $loan->loanItems()->create(['id_barang' => $item->id_barang, 'jumlah_pinjam' => 2]);

        $this->post('/preview/stock-mutations', [
            'id_barang' => $item->id_barang,
            'tipe' => 'KELUAR',
            'jumlah' => 2,
        ])->assertSessionHasErrors('jumlah');

        $this->assertDatabaseHas('items', ['id_barang' => $item->id_barang, 'stok_total' => 3]);

        $this->post('/preview/stock-mutations', [
            'id_barang' => $item->id_barang,
            'tipe' => 'MASUK',
            'jumlah' => 4,
        ])->assertRedirect(route('preview.stock-mutations'));

        $this->assertDatabaseHas('items', ['id_barang' => $item->id_barang, 'stok_total' => 7]);
    }

    public function test_student_cannot_attach_complaint_to_another_students_loan(): void
    {
        $student = $this->makeUser('siswa', 'student');
        $otherStudent = $this->makeUser('siswa', 'other-student');
        $loan = Loan::create([
            'id_siswa' => $otherStudent->id_user,
            'tanggal_ajuan' => today()->toDateString(),
            'tanggal_pinjam' => today()->toDateString(),
            'tanggal_kembali_rencana' => today()->addDay()->toDateString(),
        ]);

        $this->actingAs($student)
            ->post('/preview/complaints', [
                'id_peminjaman' => $loan->id_peminjaman,
                'judul' => 'Masalah barang',
                'isi' => 'Barang tidak berfungsi.',
                'prioritas' => 'sedang',
            ])
            ->assertSessionHasErrors('id_peminjaman');

        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_student_can_submit_complaint_for_item_with_selected_priority(): void
    {
        $student = $this->makeUser('siswa', 'student');
        $item = $this->makeItem();

        $this->actingAs($student)
            ->post('/preview/complaints', [
                'id_barang' => $item->id_barang,
                'judul' => 'Proyektor bermasalah',
                'isi' => 'Proyektor tidak menyala.',
                'prioritas' => 'rendah',
            ])
            ->assertRedirect(route('preview.complaints'));

        $this->assertDatabaseHas('complaints', [
            'id_siswa' => $student->id_user,
            'id_barang' => $item->id_barang,
            'prioritas' => 'rendah',
        ]);

        $this->get('/preview/complaints')
            ->assertOk()
            ->assertSee($item->nama_barang)
            ->assertSee($item->kode_barang);
    }

    public function test_student_can_submit_a_loan_using_quantities_from_the_form(): void
    {
        $student = $this->makeUser('siswa', 'student');
        $item = $this->makeItem();

        $this->actingAs($student)
            ->post('/preview/loans', [
                'tanggal_pinjam' => today()->addDay()->toDateString(),
                'tanggal_kembali_rencana' => today()->addDays(2)->toDateString(),
                'tujuan' => 'Kegiatan kelas',
                'items' => [$item->id_barang => 2],
            ])
            ->assertRedirect(route('preview.loans'));

        $loan = Loan::firstOrFail();
        $this->assertSame('diajukan', $loan->status);
        $this->assertDatabaseHas('loan_items', [
            'id_peminjaman' => $loan->id_peminjaman,
            'id_barang' => $item->id_barang,
            'jumlah_pinjam' => 2,
        ]);
    }

    public function test_restock_order_accepts_formatted_quantities(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $item = $this->makeItem();

        $this->actingAs($admin)
            ->post('/preview/restocks', [
                'sumber_barang' => 'Vendor',
                'metode_pengiriman' => 'Kurir',
                'tenggat_waktu' => today()->toDateString(),
                'items' => [
                    ['id_barang' => $item->id_barang, 'jumlah' => '1.000'],
                ],
            ])
            ->assertRedirect(route('preview.restocks'));

        $this->assertDatabaseHas('restock_order_items', [
            'id_barang' => $item->id_barang,
            'jumlah_dipesan' => 1000,
        ]);
    }

    public function test_restock_order_form_prefills_item_request_values(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $item = $this->makeItem();

        $this->actingAs($admin)
            ->get("/preview/restocks/create?item_id={$item->id_barang}&qty=12")
            ->assertOk()
            ->assertViewHas('prefillItemId', $item->id_barang)
            ->assertViewHas('prefillQuantity', 12);
    }

    public function test_restock_order_cannot_receive_more_than_ordered(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $item = $this->makeItem();
        $order = RestockOrder::create([
            'sumber_barang' => 'Vendor',
            'metode_pengiriman' => 'Kurir',
            'tenggat_waktu' => today()->toDateString(),
            'status' => 'pending',
        ]);
        $orderItem = RestockOrderItem::create([
            'id_order' => $order->id_order,
            'id_barang' => $item->id_barang,
            'jumlah_dipesan' => 2,
        ]);

        $this->actingAs($admin)
            ->post("/preview/restocks/{$order->id_order}/receive", [
                'jumlah_diterima' => [$orderItem->id_item_order => 3],
                'kondisi' => [$orderItem->id_item_order => 'baik'],
            ])
            ->assertSessionHasErrors("jumlah_diterima.{$orderItem->id_item_order}");

        $this->assertDatabaseHas('items', [
            'id_barang' => $item->id_barang,
            'stok_total' => 5,
        ]);
        $this->assertDatabaseHas('restock_orders', [
            'id_order' => $order->id_order,
            'status' => 'pending',
        ]);
    }

    public function test_item_request_rejects_unknown_status_values(): void
    {
        $admin = $this->makeUser('admin', 'admin');
        $teacher = $this->makeUser('guru', 'teacher');
        $item = $this->makeItem();
        $itemRequest = ItemRequest::create([
            'id_user' => $teacher->id_user,
            'id_barang' => $item->id_barang,
            'jumlah_diminta' => 1,
            'catatan' => 'Kebutuhan kelas',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch("/preview/requests/{$itemRequest->id_request}/status", [
                'status' => 'tidak-valid',
            ])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('item_requests', [
            'id_request' => $itemRequest->id_request,
            'status' => 'pending',
        ]);
    }

    private function makeUser(string $roleName, string $username): User
    {
        $role = Role::firstOrCreate(['nama_role' => $roleName]);

        return User::create([
            'role_id' => $role->id_role,
            'nama' => ucfirst($username),
            'username' => $username,
            'password' => 'password',
        ]);
    }

    private function makeItem(): Item
    {
        return Item::create([
            'kode_barang' => 'ITEM-001',
            'nama_barang' => 'Barang Contoh',
            'kategori' => 'Elektronik',
            'stok_total' => 5,
            'stok_minimum' => 0,
            'satuan' => 'unit',
            'kondisi' => 'baik',
        ]);
    }
}
