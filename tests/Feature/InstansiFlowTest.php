<?php

namespace Tests\Feature;

use App\Models\BuktiPenanganan;
use App\Models\Instansi;
use App\Models\Laporan;
use App\Models\PenugasanLaporan;
use App\Models\User;
use App\Models\WilayahKecamatan;
use App\Models\WilayahKota;
use App\Models\WilayahProvinsi;
use App\Services\LaporanStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstansiFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $instansiUser1;
    protected Instansi $instansi1;
    protected User $instansiUser2;
    protected Instansi $instansi2;
    protected User $pelapor;
    protected WilayahProvinsi $provinsi;
    protected WilayahKota $kota;
    protected WilayahKecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Data Wilayah
        $this->provinsi = WilayahProvinsi::create(['kode' => '31', 'nama' => 'DKI JAKARTA']);
        $this->kota = WilayahKota::create(['kode' => '3171', 'provinsi_kode' => '31', 'nama' => 'KOTA JAKARTA PUSAT']);
        $this->kecamatan = WilayahKecamatan::create(['kode' => '317101', 'kota_kode' => '3171', 'nama' => 'GAMBIR']);

        // 2. User Admin
        $this->adminUser = User::factory()->create([
            'nama' => 'Admin Utama',
            'email' => 'admin@ruangpuan.test',
            'role' => 'admin',
            'status' => 'aktif',
            'email_verified_at' => now(),
        ]);
        \App\Models\Admin::create([
            'user_id' => $this->adminUser->id,
            'email' => $this->adminUser->email,
            'password' => $this->adminUser->password,
        ]);

        // 3. User Instansi 1 (UPTD PPA)
        $this->instansiUser1 = User::factory()->create([
            'nama' => 'PIC UPTD PPA',
            'email' => 'uptd@instansi.test',
            'role' => 'instansi',
            'status' => 'aktif',
            'email_verified_at' => now(),
        ]);
        $this->instansi1 = Instansi::create([
            'user_id' => $this->instansiUser1->id,
            'nama' => 'UPTD PPA DKI Jakarta',
            'jenis' => 'uptd_ppa',
            'alamat' => 'Jl. Kebon Sirih No. 10',
            'no_telepon' => '021-12345678',
            'email_kontak' => 'uptd@dki.go.id',
            'nama_pic' => 'Ibu Siti',
            'status_verifikasi' => 'aktif',
        ]);
        $this->instansi1->wilayahCakupan()->create([
            'level' => 'kota',
            'wilayah_kode' => '3171',
        ]);

        // 4. User Instansi 2 (LBH Mitra)
        $this->instansiUser2 = User::factory()->create([
            'nama' => 'PIC LBH',
            'email' => 'lbh@instansi.test',
            'role' => 'instansi',
            'status' => 'aktif',
            'email_verified_at' => now(),
        ]);
        $this->instansi2 = Instansi::create([
            'user_id' => $this->instansiUser2->id,
            'nama' => 'LBH APIK',
            'jenis' => 'lbh',
            'alamat' => 'Jl. Salemba Raya',
            'no_telepon' => '021-87654321',
            'email_kontak' => 'lbh@apik.org',
            'nama_pic' => 'Bapak Budi',
            'status_verifikasi' => 'aktif',
        ]);

        // 5. User Pelapor
        $this->pelapor = User::factory()->create([
            'nama' => 'Siti Pelapor',
            'email' => 'siti@warga.test',
            'no_hp' => '081234567890',
            'role' => 'pengguna',
            'status' => 'aktif',
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Helper untuk membuat laporan terverifikasi.
     */
    protected function createLaporan(bool $anonim = false): Laporan
    {
        return Laporan::create([
            'user_id' => $this->pelapor->id,
            'kode_pelacakan' => 'LP-' . strtoupper(\Illuminate\Support\Str::random(8)),
            'jenis_kasus' => 'kekerasan_fisik',
            'kronologi' => 'Telah terjadi tindak kekerasan fisik pada tanggal 10.',
            'waktu_kejadian' => now()->subDays(2),
            'lokasi_kejadian' => 'Gambir, Kota Jakarta Pusat',
            'provinsi_kode' => '31',
            'kota_kode' => '3171',
            'kecamatan_kode' => '317101',
            'alamat_detail' => 'Komplek Perumahan Indah No 12',
            'anonim' => $anonim,
            'status' => 'diverifikasi',
        ]);
    }

    /**
     * Test Alur Inti Lengkap:
     * Admin meneruskan -> Instansi menerima -> Unggah bukti -> Tandai selesai -> Admin setujui -> Status selesai.
     */
    public function test_alur_lengkap_penanganan_laporan_sampai_selesai(): void
    {
        Storage::fake('local');

        $laporan = $this->createLaporan(false);

        // 1. Admin meneruskan ke Instansi 1
        $responseTeruskan = $this->actingAs($this->adminUser)->post(route('admin.laporan.teruskan', $laporan->id), [
            'instansi_id' => $this->instansi1->id,
            'catatan' => 'Mohon tindak lanjuti pendampingan korban segera.',
        ]);
        $responseTeruskan->assertRedirect();

        $laporan->refresh();
        $this->assertEquals('diteruskan', $laporan->status);

        $penugasan = PenugasanLaporan::where('laporan_id', $laporan->id)->first();
        $this->assertNotNull($penugasan);
        $this->assertEquals('menunggu', $penugasan->status);
        $this->assertEquals($this->instansi1->id, $penugasan->instansi_id);

        // 2. Instansi 1 menerima penugasan
        $responseTerima = $this->actingAs($this->instansiUser1)
            ->post(route('instansi.laporan.terima', $penugasan->id));
        $responseTerima->assertRedirect();

        $penugasan->refresh();
        $laporan->refresh();
        $this->assertEquals('diterima', $penugasan->status);
        $this->assertEquals('diterima_instansi', $laporan->status);

        // 3. Instansi 1 mengunggah catatan & bukti tindakan lapangan
        $dummyFile = UploadedFile::fake()->create('bukti_penanganan.pdf', 500, 'application/pdf');
        $responseUpdate = $this->actingAs($this->instansiUser1)
            ->post(route('instansi.laporan.update-penanganan', $penugasan->id), [
                'catatan' => 'Korban telah didampingi ke RSUD untuk visum dan asesmen psikologis.',
                'bukti' => [$dummyFile],
                'keterangan_bukti' => 'Berkas surat penerimaan rujukan RSUD',
            ]);
        $responseUpdate->assertRedirect();

        $penugasan->refresh();
        $laporan->refresh();
        $this->assertEquals('ditangani', $penugasan->status);
        $this->assertEquals('ditangani', $laporan->status);
        $this->assertCount(1, $penugasan->buktiPenanganans);

        // 4. Instansi 1 menandai selesai
        $responseSelesai = $this->actingAs($this->instansiUser1)
            ->post(route('instansi.laporan.tandai-selesai', $penugasan->id), [
                'catatan_final' => 'Pendampingan hukum dan medis telah tuntas.',
            ]);
        $responseSelesai->assertRedirect();

        $penugasan->refresh();
        $laporan->refresh();
        $this->assertEquals('menunggu_verifikasi', $penugasan->status);
        $this->assertEquals('menunggu_verifikasi', $laporan->status);

        // 5. Admin memeriksa bukti dan menyetujui
        $responseSetujui = $this->actingAs($this->adminUser)
            ->post(route('admin.laporan.setujui-bukti', $penugasan->id), [
                'catatan_admin' => 'Bukti lengkap dan valid. Laporan resmi ditutup tuntas.',
            ]);
        $responseSetujui->assertRedirect();

        $penugasan->refresh();
        $laporan->refresh();
        $this->assertEquals('selesai', $penugasan->status);
        $this->assertEquals('selesai', $laporan->status);
        $this->assertNotNull($penugasan->selesai_at);
    }

    /**
     * Test Otorisasi: Instansi lain tidak bisa membuka penugasan instansi lain.
     */
    public function test_instansi_lain_tidak_bisa_membuka_penugasan(): void
    {
        $laporan = $this->createLaporan(false);

        // Ditugaskan ke Instansi 1
        $penugasan = PenugasanLaporan::create([
            'laporan_id' => $laporan->id,
            'instansi_id' => $this->instansi1->id,
            'diteruskan_oleh' => $this->adminUser->id,
            'status' => 'menunggu',
            'batas_respons_at' => now()->addHours(48),
        ]);

        // Instansi 2 mencoba mengakses detail penugasan Instansi 1
        $response = $this->actingAs($this->instansiUser2)
            ->get(route('instansi.laporan.show', $penugasan->id));

        // Harus 403 Forbidden atau 404
        $this->assertTrue(in_array($response->status(), [403, 404]));
    }

    /**
     * Test Privasi: Pelapor anonim tidak terbuka identitasnya ke Instansi.
     */
    public function test_pelapor_anonim_tidak_terbuka_identitasnya(): void
    {
        $laporanAnonim = $this->createLaporan(true); // Anonim = true

        $penugasan = PenugasanLaporan::create([
            'laporan_id' => $laporanAnonim->id,
            'instansi_id' => $this->instansi1->id,
            'diteruskan_oleh' => $this->adminUser->id,
            'status' => 'menunggu',
            'batas_respons_at' => now()->addHours(48),
        ]);

        $response = $this->actingAs($this->instansiUser1)
            ->get(route('instansi.laporan.show', $penugasan->id));

        $response->assertStatus(200);
        $response->assertSee('Identitas Pelapor Dilindungi (Anonim)');
        $response->assertDontSee($this->pelapor->nama);
        $response->assertDontSee($this->pelapor->email);
        $response->assertDontSee($this->pelapor->no_hp);
    }

    /**
     * Test Penolakan Bukti oleh Admin:
     * Mengembalikan status laporan dan penugasan ke 'ditangani' dengan catatan Admin.
     */
    public function test_bukti_ditolak_mengembalikan_ke_ditangani(): void
    {
        Storage::fake('local');

        $laporan = $this->createLaporan(false);

        $penugasan = PenugasanLaporan::create([
            'laporan_id' => $laporan->id,
            'instansi_id' => $this->instansi1->id,
            'diteruskan_oleh' => $this->adminUser->id,
            'status' => 'menunggu_verifikasi',
            'batas_respons_at' => now()->addHours(48),
        ]);
        $laporan->update(['status' => 'menunggu_verifikasi']);

        $bukti = BuktiPenanganan::create([
            'penugasan_id' => $penugasan->id,
            'file_path' => 'bukti_penanganan/dummy.jpg',
            'nama_asli' => 'dummy.jpg',
            'keterangan' => 'Bukti awal',
            'status_verifikasi' => 'menunggu',
        ]);

        // Admin menolak bukti
        $responseTolak = $this->actingAs($this->adminUser)
            ->post(route('admin.laporan.tolak-bukti', $penugasan->id), [
                'catatan_admin' => 'Foto bukti kurang jelas dan belum melampirkan berita acara resmi.',
            ]);
        $responseTolak->assertRedirect();

        $penugasan->refresh();
        $laporan->refresh();
        $bukti->refresh();

        $this->assertEquals('ditangani', $penugasan->status);
        $this->assertEquals('ditangani', $laporan->status);
        $this->assertEquals('ditolak', $bukti->status_verifikasi);
        $this->assertEquals('Foto bukti kurang jelas dan belum melampirkan berita acara resmi.', $bukti->catatan_admin);
    }

    /**
     * Test Login Instansi:
     * User dengan role instansi berhasil login dengan opsi 'instansi' dan diarahkan ke dashboard instansi.
     */
    public function test_user_instansi_can_login_and_redirect_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => $this->instansiUser1->email,
            'password' => 'password',
            'role' => 'instansi',
        ]);

        $response->assertRedirect(route('instansi.dashboard'));
        $this->assertAuthenticatedAs($this->instansiUser1);
    }

    /**
     * Test Login Instansi dengan role salah:
     * Login gagal jika akun instansi memilih role lain (mis. pengguna).
     */
    public function test_user_instansi_cannot_login_with_wrong_role(): void
    {
        $response = $this->post('/login', [
            'email' => $this->instansiUser1->email,
            'password' => 'password',
            'role' => 'pengguna',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test Regresi:
     * Mengakses /instansi/laporan/{id} harus membuka PenugasanLaporan dengan id tersebut,
     * bukan penugasan lain yang kebetulan memiliki laporan_id sama dengan {id}.
     */
    public function test_detail_penugasan_memprioritaskan_id_penugasan_bukan_laporan_id(): void
    {
        $laporan1 = $this->createLaporan(false);
        $laporan2 = $this->createLaporan(false); // id = 2

        // Penugasan #1 (id = 1) untuk laporan #2 yang sudah selesai
        $penugasanLama = PenugasanLaporan::create([
            'laporan_id' => $laporan2->id,
            'instansi_id' => $this->instansi1->id,
            'diteruskan_oleh' => $this->adminUser->id,
            'status' => 'selesai',
            'selesai_at' => now()->subDays(5),
        ]);

        // Penugasan #2 (id = 2) untuk laporan #1 yang masih menunggu respons
        $penugasanBaru = PenugasanLaporan::create([
            'laporan_id' => $laporan1->id,
            'instansi_id' => $this->instansi1->id,
            'diteruskan_oleh' => $this->adminUser->id,
            'status' => 'menunggu',
            'batas_respons_at' => now()->addHours(48),
        ]);

        // Buka /instansi/laporan/2 (harus menampilkan penugasanBaru yang statusnya 'menunggu', bukan penugasanLama)
        $response = $this->actingAs($this->instansiUser1)
            ->get(route('instansi.laporan.show', $penugasanBaru->id));

        $response->assertStatus(200);
        $response->assertSee($laporan1->kode_pelacakan);
        $response->assertSee('Terima Kasus Ini');
        $response->assertDontSee('Penanganan Kasus Tuntas Disetujui');
    }

    /**
     * Test Penolakan Penugasan oleh Instansi:
     * Penugasan ditandai ditolak dan laporan kembali ke status diverifikasi agar Admin bisa meneruskan ulang.
     */
    public function test_instansi_dapat_menolak_penugasan_dan_laporan_kembali_diverifikasi(): void
    {
        $laporan = $this->createLaporan(false);

        $penugasan = PenugasanLaporan::create([
            'laporan_id' => $laporan->id,
            'instansi_id' => $this->instansi1->id,
            'diteruskan_oleh' => $this->adminUser->id,
            'status' => 'menunggu',
            'batas_respons_at' => now()->addHours(48),
        ]);
        $laporan->update(['status' => 'diteruskan']);

        $response = $this->actingAs($this->instansiUser1)
            ->post(route('instansi.laporan.tolak', $penugasan->id), [
                'alasan_tolak' => 'Lokasi kejadian berada di luar wilayah cakupan layanan kami.',
            ]);

        $response->assertRedirect(route('instansi.laporan.index'));

        $penugasan->refresh();
        $laporan->refresh();

        $this->assertEquals('ditolak', $penugasan->status);
        $this->assertEquals('Lokasi kejadian berada di luar wilayah cakupan layanan kami.', $penugasan->alasan_tolak);
        $this->assertEquals('diverifikasi', $laporan->status);
    }
}
