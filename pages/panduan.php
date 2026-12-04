<?php
declare(strict_types=1);
?>

<?php Component::flush() ?>
<link rel="stylesheet" href="<?= asset('css/support.css') ?>">
<?php $styles = Component::endFlush() ?>

<?php Component::include('user/header', [
    'title' => 'Panduan Keamanan COD',
    'styles' => $styles,
]); ?>

<main class="container py-4 py-lg-5">
    <?php Component::include('common/flasher'); ?>

    <?php Component::include("common/banner", [
        "title" => "Panduan Keamanan COD (Cash On Delivery)",
        "subtitle" => "Panduan resmi serah terima barang langsung dengan aman, nyaman, dan transparan di lingkungan kampus"
    ]); ?>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="d-flex flex-column gap-4">
                <!-- Highlight Banner COD -->
                <div class="card border-0 rounded-4 text-white p-4" style="background: linear-gradient(135deg, #1D356D 0%, #2563EB 100%);">
                    <div class="d-flex align-items-start gap-3">
                        <i data-lucide="shield" class="pk-icon pk-icon--lg flex-shrink-0" aria-hidden="true"></i>
                        <div>
                            <h2 class="h5 fw-bold mb-1">Pengingat Transaksi COD</h2>
                            <p class="small text-white mb-0">
                                <em>Pembayaran dilakukan langsung saat <b>serah terima</b>. Periksa barang sebelum membayar.</em> Seluruh transaksi pembayaran dan penyerahan dilakukan mandiri antar-mahasiswa secara tatap muka (hyper-local).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Langkah 1: Koordinasi WhatsApp -->
                <div class="card pk-support-card pk-support-section" id="koordinasi">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">1</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Koordinasi Langsung Melalui WhatsApp</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Setelah pengajuan pembelian dikirimkan, sistem akan memunculkan tautan kontak WhatsApp penjual yang dilengkapi dengan pesan otomatis (<em>autofill message</em>) berisi identitas pengaju, nama barang, dan ID pengajuan.
                        </p>
                        <p class="mb-0">
                            Gunakan pesan tersebut untuk menyepakati waktu dan lokasi titik temu (COD) di sekitar kampus. Pastikan kedua belah pihak merespons dengan sopan dan jelas.
                        </p>
                    </div>
                </div>

                <!-- Langkah 2: Titik Temu Ramai -->
                <div class="card pk-support-card pk-support-section" id="titik-temu">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">2</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Pilih Titik Temu Ramai di Lingkungan Kampus</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Selalu sepakati lokasi pertemuan di area publik kampus yang terang, terbuka, dan memiliki petugas keamanan. Rekomendasi lokasi:
                        </p>
                        <div class="row g-2 mb-3">
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Perpustakaan Pusat Kampus
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Kantin Utama Mahasiswa
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Lobi Fakultas / Student Center
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-2 border rounded-3 bg-light small">
                                    <i data-lucide="check" class="pk-icon text-success me-1"></i>
                                    Gedung Kuliah Bersama (GKB)
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning border-0 rounded-3 mb-0">
                            <strong>Peringatan Keamanan:</strong> Dilarang keras melakukan transaksi di tempat sepi, lorong terpencil, atau kamar kos pihak yang belum dikenal secara pribadi.
                        </div>
                    </div>
                </div>

                <!-- Langkah 3: Jam Operasional -->
                <div class="card pk-support-card pk-support-section" id="jam-operasional">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">3</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Lakukan Transaksi Pada Jam Operasional Kampus</h2>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            Jadwalkan pertemuan pada rentang jam perkuliahan aktif kampus (disarankan pukul <strong>08.00 - 17.00 WIB</strong>) di saat aktivitas kampus ramai. Hindari janji temu larut malam untuk meminimalisir potensi risiko kejahatan.
                        </p>
                    </div>
                </div>

                <!-- Langkah 4: Cek Kualitas Barang -->
                <div class="card pk-support-card pk-support-section" id="cek-barang">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">4</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Periksa Kondisi Fisik &amp; Kelengkapan Barang</h2>
                    </div>
                    <div class="card-body">
                        <p>
                            Sebelum menyerahkan pembayaran, pembeli berhak memeriksa barang secara menyeluruh:
                        </p>
                        <ul class="mb-3">
                            <li><strong>Buku &amp; Catatan:</strong> Pastikan keutuhan halaman, jilid, dan tingkat kebersihan coretan.</li>
                            <li><strong>Perangkat Elektronik:</strong> Nyalakan perangkat, uji layar, tombol, port, dan pengisi daya (charger).</li>
                            <li><strong>Kesesuaian Deskripsi:</strong> Pastikan kondisi barang sesuai dengan skala kondisi (1-4) yang dicantumkan pada listing PasarKampus.</li>
                        </ul>
                    </div>
                </div>

                <!-- Langkah 5: Pembayaran & Selesai -->
                <div class="card pk-support-card pk-support-section" id="pembayaran">
                    <div class="card-header d-flex align-items-center gap-3">
                        <span class="pk-step-badge">5</span>
                        <h2 class="h5 fw-bold text-primary mb-0">Pembayaran dan Konfirmasi Transaksi</h2>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            Setelah kedua belah pihak sepakat, lakukan pembayaran tunai (disarankan uang pas) atau transfer langsung di tempat. Penjual kemudian mengonfirmasi status transaksi menjadi <strong>Selesai (Done)</strong> di sistem PasarKampus agar data rekapitulasi penjualan tercatat rapi.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="pk-support-sidebar d-flex flex-column gap-4">
                <?php Component::include('common/support-contact'); ?>
                <?php Component::include('common/support-nav', ['active' => 'panduan']); ?>
            </div>
        </div>
    </div>
</main>

<?php Component::include('user/footer'); ?>
