<?php
// COMPONENTS PROPS //
$active = $active ?? "";
// END OF COMPONENTS PROPS //

// Every support page and the section titles it renders. The ids are the anchor
// targets on those section cards; keep them in step with the page markup.
$pages = [
	'kebijakan' => [
		'label' => 'Kebijakan Privasi',
		'icon' => 'shield-check',
		'sections' => [
			'data-verifikasi' => 'Privasi Data & Verifikasi Akun',
			'katalog' => 'Kebijakan Barang & Katalog',
			'proteksi' => 'Proteksi Sistem & Pembatasan',
			'laporan' => 'Laporan & Sanksi Pelanggaran',
		],
	],
	'panduan' => [
		'label' => 'Panduan Keamanan COD',
		'icon' => 'map-pin',
		'sections' => [
			'koordinasi' => 'Koordinasi via WhatsApp',
			'titik-temu' => 'Titik Temu Ramai',
			'jam-operasional' => 'Jam Operasional Kampus',
			'cek-barang' => 'Periksa Kondisi Barang',
			'pembayaran' => 'Pembayaran & Konfirmasi',
		],
	],
	'tos' => [
		'label' => 'Syarat & Ketentuan',
		'icon' => 'file-text',
		'sections' => [
			'peran-platform' => 'Peran Platform',
			'kewajiban-penjual' => 'Kewajiban Penjual',
			'kewajiban-pembeli' => 'Kewajiban Pembeli',
			'status-pengajuan' => 'Status Pengajuan & Otomatisasi',
			'pelaporan' => 'Pelaporan & Sanksi',
		],
	],
];
?>

<div class="card pk-support-card">
	<div class="card-body">
		<h3 class="h6 fw-bold text-primary mb-3">Menu Dukungan Lainnya</h3>
		<ul class="pk-support-nav__list">
			<?php foreach ($pages as $key => $page): ?>
				<?php if ($key === $active): ?>
					<li>
						<details open>
							<summary class="pk-support-nav__summary" aria-current="page">
								<span class="pk-support-nav__label">
									<i data-lucide="<?= esc($page['icon']) ?>" class="pk-icon text-primary" aria-hidden="true"></i>
									<?= esc($page['label']) ?>
								</span>
								<i data-lucide="chevron-right" class="pk-icon text-muted pk-support-nav__chevron" aria-hidden="true"></i>
							</summary>
							<ul class="pk-support-nav__sections">
								<?php foreach ($page['sections'] as $anchor => $title): ?>
									<li>
										<a href="<?= esc(route('/' . $key) . '#' . $anchor) ?>"><?= esc($title) ?></a>
									</li>
								<?php endforeach; ?>
							</ul>
						</details>
					</li>
				<?php else: ?>
					<li>
						<a class="pk-support-nav__link" href="<?= esc(route('/' . $key)) ?>">
							<span class="pk-support-nav__label">
								<i data-lucide="<?= esc($page['icon']) ?>" class="pk-icon text-primary" aria-hidden="true"></i>
								<?= esc($page['label']) ?>
							</span>
							<i data-lucide="chevron-right" class="pk-icon text-muted" aria-hidden="true"></i>
						</a>
					</li>
				<?php endif; ?>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
