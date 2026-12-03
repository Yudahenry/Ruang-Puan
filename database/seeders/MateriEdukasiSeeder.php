<?php

namespace Database\Seeders;

use App\Models\MateriEdukasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriEdukasiSeeder extends Seeder
{
    public function run(): void
    {
        $existing = DB::table('materi_edukasis')->first();
        $adminId = $existing->dikelola_oleh ?? DB::table('users')->value('id') ?? 1;
        $jenisKonten = $existing->jenis_konten ?? 'artikel';
        $status = $existing->status ?? 'terbit';

        $materis = [
            // ==========================================
            // KATEGORI 1: HAK PEREMPUAN (3 ARTIKEL)
            // ==========================================
            [
                'kategori_id' => 1,
                'judul' => 'Memahami Kekerasan dalam Rumah Tangga (KDRT) dan Hak Korban',
                'tanggal_posting' => '2026-12-01',
                'isi' => <<<'HTML'
<p>Kekerasan dalam Rumah Tangga (<strong>KDRT</strong>) sering kali disalahpahami hanya sebagai tindak pemukulan atau kekerasan yang meninggalkan luka fisik. Padahal, menurut <strong>Undang-Undang Nomor 23 Tahun 2004 tentang Penghapusan Kekerasan dalam Rumah Tangga (UU PKDRT)</strong>, cakupan KDRT jauh lebih luas dan sering terjadi secara tersembunyi di balik ruang privat keluarga.</p>

<h3>Empat Bentuk KDRT yang Diakui Hukum</h3>
<p>Setiap perempuan maupun anggota keluarga perlu mengenali keempat bentuk kekerasan berikut agar tidak terjebak dalam normalisasi perilaku berbahaya:</p>
<ul>
    <li><strong>Kekerasan Fisik:</strong> Perbuatan yang mengakibatkan rasa sakit, jatuh sakit, atau luka berat, seperti memukul, mendorong, menampar, hingga menyekap.</li>
    <li><strong>Kekerasan Psikis:</strong> Perbuatan yang mengakibatkan ketakutan, hilangnya rasa percaya diri, hilangnya kemampuan untuk bertindak, rasa tidak berdaya, atau penderitaan psikis berat—termasuk <em>verbal abuse</em>, penghinaan terus-menerus, dan ancaman.</li>
    <li><strong>Kekerasan Seksual:</strong> Pemaksaan hubungan seksual yang dilakukan terhadap orang yang menetap dalam lingkup rumah tangga, atau pemaksaan hubungan seksual untuk tujuan komersial dan tujuan tertentu.</li>
    <li><strong>Penelantaran Rumah Tangga:</strong> Mengabaikan kewajiban memberikan kehidupan, perawatan, atau pemeliharaan kepada orang yang secara hukum wajib ditanggung, termasuk membatasi akses ekonomi sehingga korban bergantung sepenuhnya secara finansial (<em>economic abuse</em>).</li>
</ul>

<h3>Hak-Hak Hukum dan Pemulihan Korban</h3>
<p>Negara menjamin bahwa korban KDRT bukanlah pihak yang bersalah. Berdasarkan <strong>Pasal 10 UU PKDRT</strong>, korban berhak mendapatkan:</p>
<ol>
    <li><strong>Perlindungan sementara</strong> dari pihak keluarga, kepolisian, kejaksaan, pengadilan, advokat, maupun lembaga sosial dalam waktu 1x24 jam sejak laporan diterima.</li>
    <li><strong>Pelayanan kesehatan</strong> sesuai dengan kebutuhan medis, termasuk visum et repertum sebagai alat bukti sah di pengadilan.</li>
    <li><strong>Penanganan secara khusus</strong> yang berkaitan dengan kerahasiaan identitas korban agar terhindar dari stigma maupun ancaman lanjutan.</li>
    <li><strong>Pendampingan oleh pekerja sosial dan bantuan hukum</strong> pada setiap tingkat proses pemeriksaan, serta pelayanan bimbingan rohani dan psikologis.</li>
</ol>

<blockquote>“Rumah seharusnya menjadi ruang paling aman untuk pulang, bukan tempat di mana martabat dan keselamatanmu dipertaruhkan. Kamu berhak atas perlindungan dan pemulihan sepenuhnya.”</blockquote>
HTML,
            ],

            [
                'kategori_id' => 1,
                'judul' => 'Mengenal UU TPKS: Payung Hukum Perlindungan Korban Kekerasan Seksual',
                'tanggal_posting' => '2026-12-01',
                'isi' => <<<'HTML'
<p>Disahkannya <strong>Undang-Undang Nomor 12 Tahun 2022 tentang Tindak Pidana Kekerasan Seksual (UU TPKS)</strong> menjadi tonggak bersejarah dalam sistem hukum Indonesia. Sebelum undang-undang ini hadir, banyak bentuk kekerasan seksual—terutama yang terjadi di ruang digital maupun tanpa kontak fisik—sulit diproses karena keterbatasan definisi hukum lama.</p>

<h3>Sembilan Jenis Tindak Pidana Kekerasan Seksual</h3>
<p>UU TPKS secara tegas mengkategorikan sembilan bentuk kekerasan seksual yang dapat dipidana, di antaranya:</p>
<ul>
    <li><strong>Pelecehan Seksual Nonfisik:</strong> Pernyataan, gerak tubuh, atau aktivitas yang tidak patut dan mengarah kepada seksualitas dengan tujuan merendahkan atau mempermalukan (seperti <em>catcalling</em> atau candaan bernuansa seksual).</li>
    <li><strong>Pelecehan Seksual Fisik:</strong> Sentuhan fisik yang ditujukan terhadap tubuh, keinginan seksual, atau organ reproduksi tanpa persetujuan.</li>
    <li><strong>Kekerasan Seksual Berbasis Elektronik (KSBE):</strong> Perekaman, pengambilan gambar, atau penyebaran konten bernuansa seksual tanpa izin (<em>non-consensual intimate images</em>), serta penguntitan siber (<em>cyberstalking</em>).</li>
    <li><strong>Pemaksaan Kontrasepsi, Sterilisasi, Perkawinan, dan Eksploitasi Seksual:</strong> Segala bentuk pemaksaan yang merampas otonomi tubuh dan masa depan korban.</li>
</ul>

<h3>Terobosan Penting yang Berpihak pada Korban</h3>
<p>Salah satu keunggulan utama UU TPKS adalah perspektif <em>victim-centered</em> (berpusat pada korban). Pertama, <strong>keterangan saksi korban ditambah satu alat bukti lain</strong> (seperti tangkapan layar percakapan, rekam medis, atau keterangan psikolog) sudah cukup untuk membuktikan terjadinya tindak pidana.</p>
<p>Kedua, pelaku wajib membayar <strong>restitusi</strong> (ganti rugi) kepada korban atas kerugian materiel, biaya perawatan medis/psikologis, maupun penderitaan yang dialami. Ketiga, perkara kekerasan seksual tertentu <em>tidak dapat diselesaikan di luar proses peradilan</em> (damai paksa), sehingga korban terlindungi dari tekanan sosial untuk mencabut laporan.</p>

<blockquote>“Persetujuan tidak pernah bisa diasumsikan dari cara berpakaian, lokasi kejadian, atau diamnya seseorang. Tanpa persetujuan yang sadar dan sukarela, tindakan tersebut adalah pelanggaran hak.”</blockquote>
HTML,
            ],

            [
                'kategori_id' => 1,
                'judul' => 'Hak Pekerja Perempuan: Cuti Haid, Melahirkan, dan Perlindungan di Kantor',
                'tanggal_posting' => '2026-12-01',
                'isi' => <<<'HTML'
<p>Memasuki dunia profesional bukan berarti perempuan harus mengorbankan kesehatan reproduksi maupun keamanan dirinya. Peraturan ketenagakerjaan di Indonesia—melalui <strong>UU No. 13 Tahun 2003 tentang Ketenagakerjaan</strong> beserta pembaruannya—telah mengatur sejumlah hak normatif khusus bagi pekerja perempuan yang bersifat mengikat perusahaan.</p>

<h3>Hak Normatif yang Wajib Dipenuhi Perusahaan</h3>
<ul>
    <li><strong>Hak Cuti Haid:</strong> Pekerja perempuan yang dalam masa haid merasakan sakit dan memberitahukan kepada pengusaha, <em>tidak wajib bekerja pada hari pertama dan kedua</em> pada waktu haid dengan tetap mendapatkan upah penuh.</li>
    <li><strong>Hak Cuti Melahirkan dan Keguguran:</strong> Pekerja perempuan berhak memperoleh istirahat selama 1,5 bulan sebelum saatnya melahirkan anak dan 1,5 bulan sesudah melahirkan menurut perhitungan dokter kandungan atau bidan (total <strong>3 bulan</strong>). Apabila mengalami keguguran, pekerja berhak istirahat 1,5 bulan sesuai surat keterangan medis.</li>
    <li><strong>Fasilitas Menyusui (Ruang Laktasi):</strong> Pengusaha wajib memberikan kesempatan yang sepatutnya kepada pekerja perempuan untuk menyusui atau memerah ASI selama waktu kerja apabila hal itu harus dilakukan.</li>
    <li><strong>Perlindungan Kerja Malam:</strong> Pekerja perempuan yang bekerja antara pukul 23.00 hingga 07.00 berhak mendapatkan makanan dan minuman bergizi, penjagaan kesusilaan dan keamanan selama di tempat kerja, serta <em>antar-jemput</em> bagi yang berangkat dan pulang antara pukul 23.00 sampai 05.00.</li>
</ul>

<h3>Larangan Pemutusan Hubungan Kerja (PHK) Sepihak</h3>
<p>Perusahaan <strong>dilarang keras melakukan PHK</strong> terhadap pekerja perempuan dengan alasan menikah, hamil, melahirkan, gugur kandungan, atau menyusui bayinya. Jika terjadi pelanggaran hak atau tindakan intimidasi di tempat kerja, pekerja dapat mendokumentasikan bukti administratif dan melaporkannya kepada serikat pekerja, <strong>Dinas Ketenagakerjaan (Disnaker)</strong> setempat, maupun lembaga bantuan hukum.</p>
HTML,
            ],

            // ==========================================
            // KATEGORI 2: KESEHATAN REPRODUKSI (2 ARTIKEL)
            // ==========================================
            [
                'kategori_id' => 2,
                'judul' => 'Mengenal Siklus Menstruasi dan Kapan Harus Berkonsultasi ke Dokter',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p>Siklus menstruasi sering disebut sebagai <em>tanda vital kelima</em> bagi kesehatan perempuan. Perubahan pada pola, durasi, maupun tingkat nyeri saat menstruasi kerap menjadi sinyal awal dari kondisi hormonal, tingkat stres, hingga kesehatan organ reproduksi secara keseluruhan.</p>

<h3>Memahami Empat Fase dalam Siklus Bulanan</h3>
<p>Siklus menstruasi normal umumnya berlangsung antara <strong>21 hingga 35 hari</strong> (dihitung dari hari pertama haid hingga hari pertama haid berikutnya) dengan durasi perdarahan selama <strong>3 sampai 7 hari</strong>. Di dalamnya terjadi empat fase utama:</p>
<ol>
    <li><strong>Fase Menstruasi:</strong> Peluruhan dinding rahim (<em>endometrium</em>) karena tidak terjadi pembuahan, ditandai keluarnya darah haid.</li>
    <li><strong>Fase Folikuler:</strong> Hormon estrogen meningkat untuk mematangkan sel telur di ovarium dan kembali menebalkan dinding rahim; energi tubuh biasanya mulai pulih pada fase ini.</li>
    <li><strong>Fase Ovulasi:</strong> Pelepasan sel telur matang menuju tuba falopi (umumnya terjadi sekitar 14 hari sebelum siklus berikutnya).</li>
    <li><strong>Fase Luteal:</strong> Hormon progesteron mendominasi untuk mempersiapkan tubuh; penurunan hormon di akhir fase ini sering memicu gejala <em>Premenstrual Syndrome (PMS)</em> seperti perubahan suasana hati dan nyeri payudara.</li>
</ol>

<h3>Tanda Bahaya (Red Flags) yang Perlu Diperiksakan</h3>
<p>Kram perut ringan pada hari pertama hingga kedua haid tergolong wajar. Namun, segera konsultasikan ke dokter spesialis obstetri dan ginekologi apabila kamu mengalami gejala berikut:</p>
<ul>
    <li><strong>Nyeri haid ekstrem (<em>Dismenore berat</em>):</strong> Nyeri hebat hingga tidak bisa beraktivitas, pingsan, atau tidak mereda meski sudah mengonsumsi obat pereda nyeri standar.</li>
    <li><strong>Perdarahan sangat banyak (<em>Menoragia</em>):</strong> Harus mengganti pembalut setiap 1–2 jam sekali secara berturut-turut atau haid berlangsung lebih dari 7 hari.</li>
    <li><strong>Siklus tidak teratur atau terhenti (<em>Amenorea</em>):</strong> Tidak mendapatkan menstruasi selama 3 bulan berturut-turut tanpa adanya kehamilan.</li>
</ul>
HTML,
            ],

            [
                'kategori_id' => 2,
                'judul' => 'Otonomi Tubuh dan Konsep Persetujuan (Consent) dalam Kesehatan Reproduksi',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p><strong>Otonomi tubuh</strong> (<em>bodily autonomy</em>) adalah prinsip mendasar bahwa setiap individu memiliki hak penuh dan kendali mutlak atas tubuh, kesehatan, dan masa depannya sendiri—tanpa paksaan, manipulasi, maupun kekerasan dari siapa pun.</p>

<h3>Lima Prinsip Utama Persetujuan (FRIES)</h3>
<p>Dalam setiap interaksi fisik maupun medis yang berkaitan dengan tubuhmu, persetujuan atau <em>consent</em> hanya sah apabila memenuhi kelima unsur berikut:</p>
<ul>
    <li><strong>Freely Given (Diberikan Secara Bebas):</strong> Tanpa ancaman, tekanan emosional, paksaan finansial, ataupun pengaruh alkohol dan zat tertentu.</li>
    <li><strong>Reversible (Dapat Ditarik Kembali):</strong> Kamu berhak berubah pikiran dan mengatakan <em>“berhenti”</em> kapan saja, bahkan jika sebelumnya kamu sempat menyetujui.</li>
    <li><strong>Informed (Berdasarkan Informasi Utuh):</strong> Kamu mengetahui secara jelas apa yang akan terjadi dan konsekuensinya, termasuk dalam tindakan medis maupun kesehatan reproduksi.</li>
    <li><strong>Enthusiastic (Antusias dan Sadar):</strong> Persetujuan ditunjukkan dengan kesediaan yang jelas, bukan karena rasa takut, terpaksa, atau sekadar diam membeku (<em>freeze response</em>).</li>
    <li><strong>Specific (Spesifik):</strong> Menyetujui satu hal bukan berarti menyetujui hal lainnya secara otomatis.</li>
</ul>

<h3>Mengapa Literasi Otonomi Tubuh Penting?</h3>
<p>Memahami batasan dan hak atas tubuh sendiri membantu perempuan melindungi diri dari risiko kehamilan yang tidak direncanakan, infeksi menular seksual (IMS), serta relasi yang eksploitatif. Kamu juga berhak mendapatkan akses informasi kesehatan reproduksi yang akurat dan ramah dari tenaga medis profesional tanpa penghakiman.</p>

<blockquote>“Tubuhmu adalah milikmu sepenuhnya. Mengatakan ‘tidak’ adalah kalimat lengkap yang tidak memerlukan pembenaran kepada siapa pun.”</blockquote>
HTML,
            ],

            // ==========================================
            // KATEGORI 3: PENCEGAHAN KEKERASAN (3 ARTIKEL)
            // ==========================================
            [
                'kategori_id' => 3,
                'judul' => 'Mengenali Tanda-Tanda Kekerasan dalam Pacaran (Dating Violence)',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p>Kekerasan dalam pacaran (<em>dating violence</em>) jarang dimulai dengan pukulan pada hari pertama. Sebaliknya, pola ini sering tumbuh perlahan di balik topeng <em>“rasa sayang”</em>, <em>“cemburu tanda cinta”</em>, atau <em>“ingin melindungi”</em>, hingga perlahan mengikis ruang gerak dan kepercayaan diri korban.</p>

<h3>Tanda-Tanda Manipulasi yang Sering Disamarkan</h3>
<ul>
    <li><strong>Kontrol dan Isolasi Sosial:</strong> Mengatur dengan siapa kamu boleh berteman, melarangmu berinteraksi dengan keluarga atau sahabat, serta menuntut akses penuh atas kata sandi ponsel dan media sosialmu.</li>
    <li><strong>Gaslighting:</strong> Memutarbalikkan fakta sehingga kamu meragukan ingatan, kewarasan, dan perasaanmu sendiri—misalnya dengan berkata, <em>“Kamu terlalu sensitif”</em> atau <em>“Itu salahmu sendiri sampai aku marah”</em>.</li>
    <li><strong>Love Bombing ke Siklus Kekerasan:</strong> Memberikan perhatian berlebihan di awal, lalu meledak marah atau merendahkan, kemudian meminta maaf sambil berjanji berubah (fase bulan madu) agar kamu tidak pergi.</li>
    <li><strong>Ancaman Emosional:</strong> Mengancam akan menyakiti diri sendiri atau menyebarkan rahasia/foto pribadimu apabila kamu berniat mengakhiri hubungan.</li>
</ul>

<h3>Langkah Awal Jika Berada dalam Relasi Tidak Sehat</h3>
<p>Pertama, <strong>validasi perasaanmu sendiri</strong>: rasa takut, cemas berlebihan, dan berjalan di atas kulit telur (<em>walking on eggshells</em>) setiap kali bersama pasangan bukanlah ciri cinta yang sehat. Kedua, tetap jaga komunikasi dengan setidaknya satu orang terdekat yang kamu percaya (keluarga atau sahabat) agar kamu tidak terisolasi sepenuhnya.</p>
<p>Ketiga, simpan catatan atau bukti ancaman yang pernah terjadi di tempat aman, dan jangan ragu berkonsultasi dengan konselor profesional di <strong>Ruang Puan</strong> untuk menyusun rencana keluar dari hubungan secara aman.</p>
HTML,
            ],

            [
                'kategori_id' => 3,
                'judul' => 'Cara Mengamankan Bukti Kekerasan Berbasis Gender Online (KBGO)',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p>Ketika menerima ancaman penyebaran konten intim (<em>sextortion</em>), perundungan daring, atau pelecehan melalui pesan singkat, reaksi alami kebanyakan orang adalah panik lalu segera menghapus pesan dan memblokir akun pelaku. Padahal, <strong>menghapus jejak digital terlalu cepat justru dapat menghilangkan alat bukti hukum</strong>.</p>

<h3>Prosedur Pengamanan Bukti Digital yang Sah</h3>
<p>Sebelum melakukan blokir atau melaporkan akun ke pihak platform, lakukan empat langkah dokumentasi berikut secara berurutan:</p>
<ol>
    <li><strong>Ambil Tangkapan Layar (Screenshot) Utuh:</strong> Pastikan layar menampilkan isi percakapan/ancaman, <em>username</em> atau nomor telepon pelaku, foto profil, serta keterangan tanggal dan waktu pengiriman secara jelas tanpa dipotong (<em>crop</em>).</li>
    <li><strong>Salin Tautan (URL) Profil Pelaku:</strong> Klik titik tiga pada profil media sosial pelaku dan pilih <em>Copy Link</em>. Nama tampilan akun mudah diubah oleh pelaku, tetapi tautan ID profil tetap dapat dilacak.</li>
    <li><strong>Rekam Layar (Screen Recording):</strong> Buat rekaman layar singkat yang memperlihatkan proses membuka profil pelaku hingga masuk ke ruang percakapan untuk membuktikan keaslian bukti (bukan hasil rekayasa gambar).</li>
    <li><strong>Simpan Salinan di Penyimpanan Aman:</strong> Unggah seluruh bukti ke folder khusus di <em>Google Drive</em> atau penyimpanan awan terenkripsi yang hanya bisa diakses olehmu, lalu bagikan aksesnya hanya kepada pendamping hukum atau penyidik.</li>
</ol>

<h3>Perkuat Keamanan Akun Pribadi</h3>
<p>Setelah bukti tersimpan aman, aktifkan <strong>Autentikasi Dua Faktor (2FA)</strong> pada seluruh akun media sosial dan email, ubah kata sandi secara berkala, serta atur privasi akun agar tidak sembarang orang dapat mengirim pesan langsung atau mengunduh fotomu.</p>

<blockquote>“Jangan pernah menyalahkan dirimu atas kejahatan digital yang dilakukan orang lain. Dengan UU TPKS, pelaku penyebaran konten intim non-konsensual dapat dijerat pidana.”</blockquote>
HTML,
            ],

            [
                'kategori_id' => 3,
                'judul' => 'Membangun Batasan Diri (Personal Boundaries) yang Sehat dan Asertif',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p>Banyak perempuan dibesarkan dengan tuntutan untuk selalu bersikap <em>“ramah”</em>, <em>“mengalah”</em>, dan <em>“menjaga perasaan orang lain”</em>—bahkan ketika kenyamanan serta keselamatan dirinya sendiri sedang dilanggar. Di sinilah pentingnya membangun <strong>batasan diri (personal boundaries)</strong>.</p>

<h3>Jenis-Jenis Batasan Pribadi</h3>
<ul>
    <li><strong>Batasan Fisik:</strong> Ruang pribadi (<em>personal space</em>), sentuhan fisik, dan privasi atas tubuhmu. Kamu berhak menolak jabat tangan, pelukan, atau jarak bicara yang terlalu dekat.</li>
    <li><strong>Batasan Emosional:</strong> Memisahkan perasaan dan tanggung jawab emosionalmu dari milik orang lain, sehingga kamu tidak mudah dimanipulasi rasa bersalah (<em>guilt-tripping</em>).</li>
    <li><strong>Batasan Digital:</strong> Hak untuk tidak membalas pesan di luar jam kerja/istirahat, serta hak untuk menolak berbagi lokasi langsung (<em>live location</em>) atau kata sandi.</li>
</ul>

<h3>Teknik Komunikasi Asertif untuk Menyatakan Batasan</h3>
<p>Bersikap asertif berbeda dengan bersikap agresif. Komunikasi asertif menyampaikan kebutuhan dan ketidaknyamanan secara <strong>tenang, jelas, dan tegas</strong> tanpa menyerang karakter lawan bicara. Gunakan formula kalimat <em>“Saya merasa... ketika... dan saya membutuhkan...”</em>:</p>
<ul>
    <li><em>“Saya merasa tidak nyaman dengan candaan fisik seperti itu. Tolong jangan ulangi lagi.”</em></li>
    <li><em>“Saya tidak bersedia membagikan kata sandi akun pribadi saya karena itu adalah ruang privasi saya.”</em></li>
    <li><em>“Saya perlu waktu untuk berpikir sendiri dulu, kita bahas topik ini besok saat kondisi lebih tenang.”</em></li>
</ul>
<p>Ingatlah bahwa orang yang benar-benar menghormatimu akan menghargai batasanmu. Sebaliknya, pihak yang marah ketika kamu menetapkan batasan justru menunjukkan alasan mengapa batasan itu sangat kamu butuhkan.</p>
HTML,
            ],

            // ==========================================
            // KATEGORI 4: PENGEMBANGAN KARIER (2 ARTIKEL)
            // ==========================================
            [
                'kategori_id' => 4,
                'judul' => 'Menghadapi Pelecehan di Tempat Kerja: Langkah Profesional dan Jalur Pengaduan',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p>Pelecehan di lingkungan kerja—baik yang dilakukan oleh rekan sejawat, atasan, maupun klien—sering membuat korban berada dalam dilema berat antara menjaga keselamatan diri atau mempertahankan pekerjaan. Padahal, menciptakan lingkungan kerja yang aman dan bermartabat adalah kewajiban hukum setiap pemberi kerja.</p>

<h3>Langkah Taktis Menghadapi Pelecehan Profesional</h3>
<ol>
    <li><strong>Catat Log Kejadian Secara Rinci:</strong> Buat catatan kronologis pribadi setiap kali perilaku tidak pantas terjadi. Cantumkan <strong>tanggal, jam, lokasi spesifik, kutipan ucapan atau tindakan pelaku, serta nama saksi</strong> yang berada di sekitar lokasi.</li>
    <li><strong>Simpan Bukti Komunikasi Tertulis:</strong> Jika pelecehan terjadi melalui email, aplikasi pesan kantor, atau SMS, simpan tangkapan layar dan teruskan (<em>forward</em>) ke email pribadimu sebagai cadangan di luar server kantor.</li>
    <li><strong>Tegur Secara Tertulis Jika Memungkinkan:</strong> Mengirimkan pesan singkat seperti, <em>“Mohon pembahasan kita tetap fokus pada pekerjaan profesional,”</em> dapat menjadi bukti kuat bahwa perilaku pelaku tidak dikehendaki (<em>unwanted conduct</em>).</li>
    <li><strong>Ajukan Pengaduan Resmi:</strong> Laporkan beserta lampiran bukti kepada divisi <strong>Human Resources (HRD)</strong>, komite etik, atau satuan tugas pencegahan kekerasan di perusahaan.</li>
</ol>

<h3>Jika Institusi Mengabaikan Laporanmu</h3>
<p>Apabila pihak perusahaan bersikap abai, melindungi pelaku karena jabatan, atau justru melakukan tindakan balasan (<em>retaliasi</em>) seperti mutasi sepihak dan pemotongan hak, kamu berhak membawa kasus ini ke jalur eksternal melalui <strong>Pengawas Ketenagakerjaan (Disnaker)</strong>, <strong>Komnas Perempuan</strong>, atau lembaga pendamping hukum melalui layanan <strong>Ruang Puan</strong>.</p>
HTML,
            ],

            [
                'kategori_id' => 4,
                'judul' => 'Membangun Kepercayaan Diri dan Kemandirian Finansial bagi Perempuan',
                'tanggal_posting' => '2026-12-02',
                'isi' => <<<'HTML'
<p>Kemandirian finansial bukan sekadar soal memiliki penghasilan besar, melainkan tentang memiliki <strong>daya tawar, kebebasan memilih, dan jaring pengaman</strong> dalam hidup. Banyak penyintas kekerasan bertahan dalam situasi berbahaya semata-mata karena tidak memiliki sumber daya ekonomi untuk keluar dan memulai hidup baru.</p>

<h3>Empat Pilar Fondasi Kemandirian Finansial</h3>
<ul>
    <li><strong>Pisahkan Rekening Pribadi:</strong> Apa pun statusmu—lajang maupun menikah—pastikan kamu memiliki rekening bank atas namamu sendiri yang kontrol aksesnya kamu pegang penuh.</li>
    <li><strong>Bangun Dana Darurat Bertahap:</strong> Sisihkan minimal 10–15% dari setiap pemasukan ke instrumen yang mudah dicairkan (seperti tabungan terpisah atau reksa dana pasar uang) hingga terkumpul 3–6 kali pengeluaran bulanan.</li>
    <li><strong>Catat Arus Kas dan Pahami Aset:</strong> Pahami ke mana uangmu mengalir setiap bulan, hindari utang konsumtif berbunga tinggi, dan pastikan setiap aset berharga yang kamu beli tercatat atas namamu secara legal.</li>
    <li><strong>Investasi pada Keterampilan (Upskilling):</strong> Terus perbarui kompetensi digital, kemampuan negosiasi gaji, serta bangun jejaring profesional sesama perempuan yang saling mendukung.</li>
</ul>

<h3>Mengatasi Hambatan Psikologis dalam Karier</h3>
<p>Perempuan sering mengalami <em>impostor syndrome</em>—perasaan ragu terhadap kelayakan diri sendiri meski sebenarnya berkompeten. Biasakan mencatat setiap pencapaian dan kontribusi kerjamu dalam sebuah portofolio karier agar kamu memiliki dasar objektif saat mengajukan promosi maupun menegosiasikan kompensasi yang setara.</p>

<blockquote>“Kemandirian ekonomi memberi perempuan keberanian untuk berkata ‘cukup’ pada situasi yang menyakiti, dan berkata ‘ya’ pada masa depan yang ia pilih sendiri.”</blockquote>
HTML,
            ],
        ];

        foreach ($materis as $item) {
            $materi = MateriEdukasi::where('judul', $item['judul'])->first();

            if ($materi) {
                // Perbarui isi artikel tanpa menimpa gambar yang sudah kamu upload di Admin
                $materi->update([
                    'kategori_id' => $item['kategori_id'],
                    'isi' => $item['isi'],
                    'tanggal_posting' => $item['tanggal_posting'],
                ]);
            } else {
                MateriEdukasi::create([
                    'kategori_id' => $item['kategori_id'],
                    'dikelola_oleh' => $adminId,
                    'judul' => $item['judul'],
                    'isi' => $item['isi'],
                    'jenis_konten' => $jenisKonten,
                    'file_url' => null,
                    'status' => $status,
                    'tanggal_posting' => $item['tanggal_posting'],
                    'gambar' => null,
                ]);
            }
        }
    }
}