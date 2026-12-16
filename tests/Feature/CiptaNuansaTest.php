<?php
namespace Tests\Feature;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CiptaNuansaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email','admin@ciptanuansa.id')->firstOrFail();
    }

    private function customer(array $override = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Sinta Dewi',
            'email' => 'sinta@example.com',
            'phone' => '0812-3456-7890',
            'password' => 'password-pelanggan',
            'role' => User::ROLE_CUSTOMER,
            'is_admin' => false,
        ], $override));
    }

    private function reservationPayload(array $override = []): array
    {
        return array_merge([
            'customer_name' => 'Sinta Dewi',
            'email' => 'sinta@example.com',
            'phone' => '0812-3456-7890',
            'reservation_date' => today()->addDay()->toDateString(),
            'reservation_time' => '12:30',
            'guest_count' => 4,
            'area' => 'indoor',
            'table_capacity' => 4,
            'notes' => 'Dekat jendela',
            'proof_image' => UploadedFile::fake()->image('bukti.jpg', 600, 400),
            'sender_name' => 'Sinta Dewi',
            'amount' => 150000,
        ], $override);
    }

    public function test_beranda_dan_menu_tampil_dengan_data_seed_figma(): void
    {
        $this->get('/')->assertOk()->assertSee('Selamat Datang di')->assertSee('Gurame Bakar Madu')->assertSee('Menu Favorit');
        $this->get('/menu')->assertOk()->assertSee('Daftar Menu')->assertSee('Paket Nasi Liwet Keluarga')->assertSee('Rp195.000');
        $this->get('/menu?category=minuman')->assertOk()->assertSee('Es Cendol Dawet Gula Aren')->assertDontSee('Sate Maranggi Cipta Nuansa');
        $this->assertSame(10, Menu::count());
        $this->assertSame('habis', Menu::where('slug','pisang-goreng-keju-klepon')->value('status'));
    }

    public function test_reservasi_berhasil_dan_kode_terbentuk(): void
    {
        Storage::fake('public');
        $customer = $this->customer();
        $response = $this->actingAs($customer)->post('/reservasi', $this->reservationPayload());
        $reservation = Reservation::where('email','sinta@example.com')->firstOrFail();
        $response->assertRedirect(route('reservations.status',['code'=>$reservation->code]));
        $this->assertMatchesRegularExpression('/^CN-\d{4}-\d{4}$/', $reservation->code);
        $this->assertSame(Reservation::STATUS_MENUNGGU, $reservation->status);
        $this->assertSame($customer->id, $reservation->user_id);
        $this->assertSame(Payment::STATUS_MENUNGGU, $reservation->payment->status);
        Storage::disk('public')->assertExists($reservation->payment->proof_image);
    }

    public function test_konflik_area_tanggal_jam_yang_sama_ditolak(): void
    {
        Storage::fake('public');
        // Seed CN-2026-0412: hari ini 18:30 area lesehan, status menunggu verifikasi.
        $this->actingAs($this->customer())->post('/reservasi', $this->reservationPayload([
            'reservation_date' => today()->toDateString(),
            'reservation_time' => '18:30',
            'area' => 'lesehan',
            'guest_count' => 4,
            'table_capacity' => 6,
        ]))->assertSessionHasErrors('reservation_time');
        $this->assertSame(6, Reservation::count());
    }

    public function test_validasi_reservasi_dan_nominal_dp(): void
    {
        Storage::fake('public');
        $this->actingAs($this->customer())->post('/reservasi', $this->reservationPayload([
            'amount' => 100000,
            'guest_count' => 8,
            'table_capacity' => 4,
        ]))->assertSessionHasErrors(['amount','guest_count']);
    }

    public function test_status_hanya_menampilkan_reservasi_milik_pelanggan(): void
    {
        $owner = $this->customer();
        $otherCustomer = $this->customer([
            'name' => 'Pelanggan Lain',
            'email' => 'lain@example.com',
        ]);

        // Dua reservasi contoh dihubungkan ke pemilik untuk menguji daftar,
        // detail, dan QR. Reservasi contoh lain tetap tanpa user_id.
        Reservation::whereIn('code', ['CN-2026-0411', 'CN-2026-0412'])
            ->update(['user_id' => $owner->id]);

        // Tamu tidak lagi dapat membuka halaman status atau detail kode.
        $this->get('/status-reservasi')->assertRedirect(route('login'));
        $this->get('/status-reservasi?code=CN-2026-0411')->assertRedirect(route('login'));

        // Jika pemilik memiliki lebih dari satu reservasi, halaman menampilkan
        // pilihan reservasinya sendiri dan detail baru tampil setelah dipilih.
        $this->actingAs($owner)->get('/status-reservasi')
            ->assertOk()
            ->assertSee('Pilih reservasi Anda:')
            ->assertSee('Cari Reservasi')
            ->assertSee('CN-2026-0411')
            ->assertSee('CN-2026-0412')
            ->assertDontSee('CN-2026-0410')
            ->assertDontSee('CN-2026-0409')
            ->assertDontSee('Bapak Hendra Wijaya')
            ->assertDontSee('Ibu Ratna Sari')
            ->assertDontSee('Nadia Kusuma')
            ->assertDontSee('Dimas Prasetyo');

        // Jika pelanggan hanya memiliki satu reservasi, detail dan QR langsung
        // tampil tanpa kolom pencarian atau tombol Cari Reservasi.
        $singleCustomer = $this->customer([
            'name' => 'Pelanggan Satu Reservasi',
            'email' => 'satu@example.com',
        ]);
        Reservation::where('code', 'CN-2026-0408')
            ->update(['user_id' => $singleCustomer->id]);
        $this->actingAs($singleCustomer)->get('/status-reservasi')
            ->assertOk()
            ->assertSee('CN-2026-0408')
            ->assertSee('Keluarga Besar Santoso')
            ->assertSee('Dikonfirmasi')
            ->assertSee('alt="QR Code check-in reservasi CN-2026-0408"', false)
            ->assertDontSee('Cari Reservasi')
            ->assertDontSee('Pilih reservasi Anda:');

        $this->actingAs($owner)->get('/status-reservasi?code=CN-2026-0412')
            ->assertOk()->assertSee('Ibu Ratna Sari')->assertSee('Menunggu Verifikasi')
            ->assertDontSee('alt="QR Code check-in');
        $this->actingAs($owner)->get('/status-reservasi?code=CN-2026-0411')
            ->assertOk()->assertSee('Bapak Hendra Wijaya')->assertSee('Lunas DP')
            ->assertSee('alt="QR Code check-in reservasi CN-2026-0411"', false)
            ->assertSee('data:image/svg+xml;base64,', false);

        // Pelanggan lain tidak melihat daftar, detail, nama, atau QR pemilik.
        // Kode yang sebenarnya ada diperlakukan sama seperti tidak ditemukan.
        $this->actingAs($otherCustomer)->get('/status-reservasi')
            ->assertOk()
            ->assertSee('Belum ada reservasi pada akun ini.')
            ->assertDontSee('Cari Reservasi')
            ->assertDontSee('CN-2026-0411')
            ->assertDontSee('CN-2026-0412')
            ->assertDontSee('Bapak Hendra Wijaya')
            ->assertDontSee('Ibu Ratna Sari');
        $this->actingAs($otherCustomer)->get('/status-reservasi?code=CN-2026-0411')
            ->assertOk()
            ->assertSee('tidak ditemukan pada akun Anda')
            ->assertDontSee('Bapak Hendra Wijaya')
            ->assertDontSee('alt="QR Code check-in reservasi CN-2026-0411"', false)
            ->assertDontSee('data:image/svg+xml;base64,', false);

        // Reservasi lama/contoh tanpa pemilik juga tidak bocor ke pelanggan.
        $this->actingAs($owner)->get('/status-reservasi?code=CN-2026-0410')
            ->assertOk()
            ->assertSee('tidak ditemukan pada akun Anda')
            ->assertDontSee('Nadia Kusuma');
        $this->actingAs($owner)->get('/status-reservasi?code=TIDAK-ADA')
            ->assertOk()->assertSee('tidak ditemukan pada akun Anda');
    }

    public function test_tamu_tidak_bisa_akses_admin_dan_login_admin_berhasil(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/menus')->assertRedirect(route('login'));
        $this->get('/admin/login')->assertRedirect(route('login'));
        $this->post('/login', ['email'=>'admin@ciptanuansa.id','password'=>'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin());
        $this->get('/admin/dashboard')->assertOk()->assertSee('Selamat Bertugas, Raka!')->assertSee('Grafik Reservasi Bulanan');
    }

    public function test_admin_verifikasi_dp_mengonfirmasi_dan_qr_tampil(): void
    {
        Storage::fake('public');
        $customer = $this->customer();
        $this->actingAs($customer)->post('/reservasi', $this->reservationPayload());
        $reservation = Reservation::where('email','sinta@example.com')->firstOrFail();
        $this->actingAs($this->admin())
            ->post(route('admin.reservations.approve-payment',$reservation))
            ->assertRedirect();
        $reservation->refresh();
        $this->assertSame(Reservation::STATUS_DIKONFIRMASI, $reservation->status);
        $this->assertSame(Payment::STATUS_LUNAS, $reservation->payment->status);
        $this->actingAs($customer)->get('/status-reservasi?code='.$reservation->code)
            ->assertOk()->assertSee('data:image/svg+xml;base64,', false);
    }

    public function test_admin_tolak_dp_dan_transisi_status(): void
    {
        $waiting = Reservation::where('code','CN-2026-0413')->firstOrFail();
        $this->actingAs($this->admin())
            ->post(route('admin.reservations.reject-payment',$waiting), ['rejection_note'=>'Nominal tidak sesuai'])
            ->assertRedirect();
        $this->assertSame(Reservation::STATUS_DIBATALKAN, $waiting->fresh()->status);
        $this->assertSame(Payment::STATUS_DITOLAK, $waiting->fresh()->payment->status);

        $confirmed = Reservation::where('code','CN-2026-0411')->firstOrFail();
        $this->actingAs($this->admin())
            ->patch(route('admin.reservations.update-status',$confirmed), ['status'=>'selesai'])
            ->assertRedirect();
        $this->assertSame(Reservation::STATUS_SELESAI, $confirmed->fresh()->status);
    }

    public function test_crud_menu_dasar_oleh_admin(): void
    {
        Storage::fake('public');
        $category = Category::where('slug','makanan')->firstOrFail();
        $this->actingAs($this->admin())->post('/admin/menus', [
            'category_id'=>$category->id,'name'=>'Nasi Timbel Komplet','description'=>'Nasi timbel dengan lauk komplet.',
            'price'=>52000,'status'=>'tersedia','badge'=>'best_seller','is_featured'=>1,'sort_order'=>11,
            'image'=>UploadedFile::fake()->image('menu.jpg',800,500),
        ])->assertRedirect(route('admin.menus.index'));
        $menu = Menu::where('slug','nasi-timbel-komplet')->firstOrFail();
        Storage::disk('public')->assertExists($menu->image);

        $this->actingAs($this->admin())->get('/admin/menus/'.$menu->id)->assertOk()->assertSee('Nasi Timbel Komplet');
        $this->actingAs($this->admin())->put('/admin/menus/'.$menu->id, [
            'category_id'=>$category->id,'name'=>'Nasi Timbel Spesial','description'=>'Deskripsi baru.',
            'price'=>55000,'status'=>'habis','badge'=>null,'is_featured'=>0,'sort_order'=>11,
        ])->assertRedirect(route('admin.menus.index'));
        $this->assertSame('Nasi Timbel Spesial', $menu->fresh()->name);
        $this->assertSame('habis', $menu->fresh()->status);

        $image = $menu->fresh()->image;
        $this->actingAs($this->admin())->delete('/admin/menus/'.$menu->id)->assertRedirect(route('admin.menus.index'));
        $this->assertDatabaseMissing('menus',['id'=>$menu->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_kelola_reservasi_admin_tampil_dengan_filter(): void
    {
        $this->actingAs($this->admin())->get('/admin/reservations')
            ->assertOk()->assertSee('Daftar Reservasi Pelanggan')->assertSee('CN-2026-0412')->assertSee('Lunas DP');
        $this->actingAs($this->admin())->get('/admin/reservations?status=dibatalkan')
            ->assertOk()->assertSee('Dimas Prasetyo')->assertDontSee('Bapak Hendra Wijaya');
    }

    public function test_admin_bisa_ganti_password_dan_password_lama_ditolak(): void
    {
        $this->get('/admin/ganti-password')->assertRedirect(route('login'));
        $this->actingAs($this->admin())->get('/admin/ganti-password')
            ->assertOk()->assertSee('Ganti Password Admin');
        $this->actingAs($this->admin())->put('/admin/ganti-password', [
            'current_password'=>'salah',
            'password'=>'password-baru-aman',
            'password_confirmation'=>'password-baru-aman',
        ])->assertSessionHasErrors('current_password');
        $this->actingAs($this->admin())->put('/admin/ganti-password', [
            'current_password'=>'password',
            'password'=>'password-baru-aman',
            'password_confirmation'=>'password-baru-aman',
        ])->assertRedirect(route('admin.password.edit'))->assertSessionHas('success');
        $this->assertTrue(Hash::check('password-baru-aman', $this->admin()->password));
        $this->assertFalse(Hash::check('password', $this->admin()->password));

        // Regression: password hasil ganti password harus bisa dipakai
        // login ulang, sedangkan password lama harus ditolak.
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
        $this->post('/login', [
            'email' => 'admin@ciptanuansa.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', [
            'email' => 'admin@ciptanuansa.id',
            'password' => 'password-baru-aman',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin());
    }

    public function test_pengunjung_bisa_lihat_publik_tetapi_reservasi_dan_status_wajib_login(): void
    {
        $this->get('/')->assertOk();
        $this->get('/menu')->assertOk();
        $this->get('/status-reservasi')->assertRedirect(route('login'));
        $this->get('/reservasi')->assertRedirect(route('login'));
        $this->post('/reservasi', [])->assertRedirect(route('login'));
        foreach (['/login', '/register'] as $path) {
            $response = $this->get($path)->assertOk()
                ->assertSee('Sekilas Pengalaman Cipta Nuansa')
                ->assertDontSee('name="role"', false);
            foreach ([
                'images/menus/gurame-bakar-madu.jpg',
                'images/menus/es-cendol.jpg',
                'images/suasana-1.jpg',
                'images/galeri-lesehan.jpg',
                'images/menus/paket-nasi-liwet-keluarga.jpg',
            ] as $image) {
                $response->assertSee($image, false);
            }
        }
        $this->get('/login')->assertOk()
            ->assertSee('Login')
            ->assertSee('Admin akan diarahkan ke dashboard')
            ->assertSee('Belum memiliki akun pelanggan?')
            ->assertSee('Registrasi di sini');
        $this->get('/register')->assertOk()
            ->assertSee('Registrasi Pelanggan')
            ->assertSee('Nomor Telepon')
            ->assertSee('Konfirmasi Password');
    }

    public function test_registrasi_pelanggan_otomatis_role_customer_dan_lanjut_reservasi(): void
    {
        $this->get('/reservasi')->assertRedirect(route('login'));

        $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'phone' => '0812-9999-8888',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
            'role' => 'admin',
            'is_admin' => 1,
        ])->assertRedirect(route('reservations.create'));

        $customer = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $customer->role);
        $this->assertFalse((bool) $customer->is_admin);
        $this->assertAuthenticatedAs($customer);
        $this->get('/reservasi')->assertOk()
            ->assertSee('value="Pelanggan Baru"', false)
            ->assertSee('value="baru@example.com"', false)
            ->assertSee('value="0812-9999-8888"', false);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        // Regression: akun yang baru registrasi harus bisa login lagi
        // dengan email dan password yang sama setelah logout.
        $this->post('/login', [
            'email' => 'baru@example.com',
            'password' => 'password-baru',
        ])->assertRedirect(route('reservations.create'));
        $this->assertAuthenticatedAs($customer);
        $this->get('/reservasi')->assertOk()
            ->assertSee('value="baru@example.com"', false);
    }

    public function test_login_gabungan_mengarahkan_berdasarkan_role_dan_batas_akses(): void
    {
        $customer = $this->customer();

        $this->get('/status-reservasi')->assertRedirect(route('login'));
        $this->post('/login', [
            'email' => 'sinta@example.com',
            'password' => 'password-pelanggan',
        ])->assertRedirect(route('reservations.status'));
        $this->assertAuthenticatedAs($customer);
        $this->get('/status-reservasi')->assertOk()->assertSee('Belum ada reservasi pada akun ini.');
        $this->get('/admin/dashboard')->assertForbidden();
        $this->post('/logout')->assertRedirect(route('home'));

        // Halaman login yang sama menerima akun admin yang sudah terdaftar
        // dan mengarahkannya ke dashboard berdasarkan role.
        $this->post('/login', [
            'email' => 'admin@ciptanuansa.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin());
        $this->get('/reservasi')->assertRedirect(route('admin.dashboard'));
        $this->get('/status-reservasi')->assertRedirect(route('admin.dashboard'));
        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_registrasi_menolak_email_duplikat_dan_konfirmasi_salah(): void
    {
        $this->customer();

        $this->post('/register', [
            'name' => 'Sinta Lain',
            'email' => 'sinta@example.com',
            'phone' => '0812-1111-2222',
            'password' => 'password-baru',
            'password_confirmation' => 'tidak-sama',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertSame(1, User::where('email', 'sinta@example.com')->count());
        $this->assertGuest();
    }
}
