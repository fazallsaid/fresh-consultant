<?php
/**
 * Seeder otomatis konten awal saat tema diaktifkan.
 * Membuat taxonomy, halaman pendukung navigasi, dan 28 data pelatihan (Sertifikasi & Non-Sertifikasi).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_run_initial_seeder() {
	$pages = array(
		'pendaftaran'  => array(
			'title'    => 'Pendaftaran Pelatihan',
			'template' => 'page-pendaftaran.php',
			'content'  => 'Formulir pendaftaran kebutuhan pelatihan korporat dan individu FRESH Consultant.',
		),
		'tentang-kami' => array(
			'title'    => 'Tentang Kami',
			'template' => '',
			'content'  => '<p>PT FRESH Galang Mandiri (FRESH Consultant) adalah lembaga pembinaan dan konsultasi Keselamatan dan Kesehatan Kerja (K3) yang berbasis di Yogyakarta. Kami menyelenggarakan program pelatihan sertifikasi KEMNAKER RI maupun pelatihan teknis non-sertifikasi bagi perusahaan di seluruh Indonesia.</p>',
		),
		'artikel'      => array(
			'title'    => 'Artikel',
			'template' => '',
			'content'  => '<p>Kumpulan panduan regulasi K3, keselamatan kerja di ketinggian, serta wawasan peningkatan kompetensi tenaga kerja profesional.</p>',
		),
		'aktivitas'    => array(
			'title'    => 'Aktivitas',
			'template' => '',
			'content'  => '<p>Dokumentasi kegiatan pembinaan, ujian evaluasi kompetensi, dan pelaksanaan in-house training bersama mitra industri.</p>',
		),
		'kontak'       => array(
			'title'    => 'Kontak',
			'template' => '',
			'content'  => '<p><strong>PT FRESH GALANG MANDIRI</strong><br>No. 41/B1, Perum Nitikan Jaya Residence, Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, DIY 55162<br>Telepon: (0274) 422-1986<br>Email: fresh_consultant@yahoo.com</p><section id="sosial-media"><h2>Kanal Komunikasi Resmi</h2><p>Hubungi tim konsultan kami melalui telepon kantor atau email resmi di atas untuk penjadwalan in-house training dan pendaftaran peserta korporat.</p></section>',
		),
	);

	foreach ( $pages as $slug => $data ) {
		if ( ! get_page_by_path( $slug ) ) {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);
			if ( $page_id && ! is_wp_error( $page_id ) && ! empty( $data['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}
		}
	}

	$seed_terms = array(
		'kategori_pelatihan'    => array( 'K3 & Safety', 'Lingkungan & Mutu', 'Teknis Industri' ),
		'metode_pelatihan'      => array( 'Online', 'Tatap Muka (Offline)', 'Blended Learning' ),
		'sertifikasi_pelatihan' => array(
			array( 'name' => 'Sertifikasi', 'slug' => 'sertifikasi' ),
			array( 'name' => 'Non Sertifikasi', 'slug' => 'non-sertifikasi' ),
		),
		'lokasi_pelatihan'      => array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Semarang' ),
	);

	foreach ( $seed_terms as $taxonomy => $terms ) {
		foreach ( $terms as $term ) {
			if ( is_array( $term ) ) {
				if ( ! term_exists( $term['slug'], $taxonomy ) ) {
					wp_insert_term( $term['name'], $taxonomy, array( 'slug' => $term['slug'] ) );
				}
			} elseif ( ! term_exists( $term, $taxonomy ) ) {
				wp_insert_term( $term, $taxonomy );
			}
		}
	}

	$existing = get_posts(
		array(
			'post_type'      => 'pelatihan',
			'posts_per_page' => 1,
			'post_status'    => 'any',
		)
	);
	if ( ! empty( $existing ) ) {
		flush_rewrite_rules();
		return;
	}

	$tkbt_content = 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan lainnya di mana pekerja dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap serta di atas tangki, lubang, dan struktur bangunan. Pelatihan Kesadaran Bekerja di Ketinggian dirancang untuk membekali personel dengan kemampuan mengenali potensi cedera serius serta menentukan metode kerja aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik karena meningkatkan produktivitas sekaligus menekan risiko denda dan klaim kompensasi.';

	$programs = array(
		array(
			'title'         => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'content'       => $tkbt_content,
			'kategori'      => 'K3 & Safety',
			'metode'        => 'Tatap Muka (Offline)',
			'sertifikasi'   => 'sertifikasi',
			'lokasi'        => 'Yogyakarta',
			'tanggal_sort'  => '2026-09-02',
			'tanggal_lbl'   => '2 - 4 September 2026',
			'tempat'        => 'Training Center Yogyakarta',
			'badge'         => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'modul_dasar'   => 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)',
			'modul_inti'    => "Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (2 JP)
Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (2 JP)
Prinsip Penerapan Faktor Jatuh (2 JP)
Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4 JP)
Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Posisi Miring (4 JP)
Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (2 JP)",
			'modul_tunjang' => 'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2 JP)',
			'persyaratan'   => "Berpendidikan sekurang-kurangnya SD atau sederajat
Sehat jasmani dan rohani (dibuktikan surat keterangan dokter)
Surat tugas dari perusahaan atau instansi terkait
Bekerja aktif pada instansi yang bersangkutan",
			'fasilitas'     => "Handout dan Modul Pelatihan
Sertifikat & Lisensi KEMNAKER RI
1x Makan Siang & 2x Coffee Break
Souvenir & Training Kit",
			'method'        => "Presentation
Discussion
Case Study
Praktek Lapangan
Post Test
Evaluation",
			'jadwal'        => "12 - 16 Agustus 2026 | Hotel Grand Rohan | Yogyakarta
2 - 4 September 2026 | Training Center FRESH | Yogyakarta",
		),
	);

	$sertifikasi_titles = array(
		'Pelatihan Ahli K3 Umum',
		'Pembinaan dan Sertifikasi Ahli K3 Konstruksi Muda',
		'Pelatihan K3 Listrik Teknisi & Ahli KEMNAKER RI',
		'Pembinaan Operator Forklift Kelas 2 KEMNAKER RI',
		'Pelatihan Petugas P3K di Tempat Kerja',
		'Pembinaan dan Sertifikasi Auditor SMK3',
		'Pelatihan K3 Ruang Terbatas (Confined Space)',
		'Pembinaan Petugas Pemadam Kebakaran Kelas D',
		'Pelatihan Operator Crane & Pesawat Angkat Angkut',
		'Pembinaan Ahli K3 Kimia KEMNAKER RI',
		'Pelatihan K3 Lingkungan Kerja & Higiene Industri',
		'Pembinaan Teknisi Perancah (Scaffolding) KEMNAKER',
		'Pelatihan Ahli K3 Umum Batch Khusus Korporat',
	);

	$lokasi_pool = array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Semarang' );
	$metode_pool = array( 'Online', 'Tatap Muka (Offline)', 'Blended Learning' );

	foreach ( $sertifikasi_titles as $idx => $judul ) {
		$day        = str_pad( (string) ( 10 + $idx ), 2, '0', STR_PAD_LEFT );
		$programs[] = array(
			'title'         => $judul,
			'content'       => 'Program pembinaan dan sertifikasi resmi untuk meningkatkan kompetensi tenaga kerja di bidang Keselamatan dan Kesehatan Kerja (K3) sesuai regulasi terbaru.',
			'kategori'      => ( 0 === $idx % 3 ) ? 'K3 & Safety' : ( ( 1 === $idx % 3 ) ? 'Teknis Industri' : 'Lingkungan & Mutu' ),
			'metode'        => $metode_pool[ $idx % 3 ],
			'sertifikasi'   => 'sertifikasi',
			'lokasi'        => $lokasi_pool[ $idx % 4 ],
			'tanggal_sort'  => '2026-09-' . $day,
			'tanggal_lbl'   => ( 10 + $idx ) . ' September 2026',
			'tempat'        => ( 0 === $idx % 3 ) ? 'Zoom Meeting Interaktif' : 'Training Center ' . $lokasi_pool[ $idx % 4 ],
			'badge'         => 'Termasuk Sertifikat Kompetensi Resmi (Lulus Ujian Evaluasi)',
			'modul_dasar'   => "Kebijakan dan Peraturan Perundang-Undangan K3 Nasional (2 JP)
Dasar-Dasar Keselamatan dan Kesehatan Kerja (2 JP)",
			'modul_inti'    => "Identifikasi Bahaya, Penilaian Risiko, dan Pengendalian (HIRADC) (4 JP)
Prosedur Inspeksi dan Pengawasan K3 di Lokasi Kerja (4 JP)
Studi Kasus Investigasi Kecelakaan Kerja (4 JP)",
			'modul_tunjang' => 'Evaluasi Pemahaman dan Simulasi Tanggap Darurat (2 JP)',
			'persyaratan'   => "Minimal lulusan SMA/SMK atau D3/S1 sesuai skema
Fotokopi KTP dan pas foto terbaru
Surat rekomendasi perusahaan (untuk utusan korporat)",
			'fasilitas'     => "E-Modul & Handout Pelatihan
Sertifikat Pembinaan Resmi
Konsultasi Pasca Pelatihan
Akses Rekaman Materi (untuk kelas Online)",
			'method'        => "Presentation
Interactive Discussion
Case Study
Post Test
Evaluation",
			'jadwal'        => ( 10 + $idx ) . ' - ' . ( 12 + $idx ) . ' September 2026 | ' . $lokasi_pool[ $idx % 4 ] . ' Center | ' . $lokasi_pool[ $idx % 4 ],
		);
	}

	$non_sertifikasi_titles = array(
		'Pelatihan Dasar HIRADC & Job Safety Analysis (JSA)',
		'Workshop Safety Leadership untuk Supervisor Lapangan',
		'Pelatihan Investigasi Kecelakaan Kerja & Root Cause Analysis',
		'Manajemen Tanggap Darurat dan Evakuasi Gedung',
		'Pelatihan Ergonomi Kerja Perkantoran & Manufaktur',
		'Awareness ISO 45001:2018 Sistem Manajemen K3',
		'Awareness ISO 14001:2015 Sistem Manajemen Lingkungan',
		'Pelatihan Pengelolaan Limbah B3 Industri',
		'Workshop Behavior Based Safety (BBS) Terapan',
		'Pelatihan Lock Out Tag Out (LOTO) Keselamatan Energi',
		'Manajemen Keselamatan Berkendara (Defensive Driving)',
		'Pelatihan Basic Fire Fighting untuk Tim Tanggap Darurat',
		'Workshop Contractor Safety Management System (CSMS)',
		'Pelatihan Audit Internal K3 Perusahaan',
	);

	foreach ( $non_sertifikasi_titles as $idx => $judul ) {
		$day        = str_pad( (string) ( 12 + ( $idx % 15 ) ), 2, '0', STR_PAD_LEFT );
		$programs[] = array(
			'title'         => $judul,
			'content'       => 'Pelatihan praktis berbasis studi kasus lapangan untuk membangun budaya kerja aman, efisien, dan patuh regulasi di lingkungan perusahaan Anda.',
			'kategori'      => ( 0 === $idx % 2 ) ? 'K3 & Safety' : 'Lingkungan & Mutu',
			'metode'        => ( 0 === $idx % 2 ) ? 'Online' : 'Tatap Muka (Offline)',
			'sertifikasi'   => 'non-sertifikasi',
			'lokasi'        => $lokasi_pool[ $idx % 4 ],
			'tanggal_sort'  => '2026-09-' . $day,
			'tanggal_lbl'   => '12 September 2026',
			'tempat'        => ( 0 === $idx % 2 ) ? 'Live Online Class' : 'Hotel & Training Center ' . $lokasi_pool[ $idx % 4 ],
			'badge'         => 'Termasuk Sertifikat Kehadiran Resmi PT FRESH Galang Mandiri',
			'modul_dasar'   => 'Pengantar Konsep dan Standar Praktik Terbaik Industri (2 JP)',
			'modul_inti'    => "Implementasi Teknis dan Pemetaan Risiko Operasional (4 JP)
Penyusunan Dokumen Kerja dan Checklist Evaluasi (4 JP)",
			'modul_tunjang' => 'Simulasi Kasus dan Penyusunan Rencana Tindak Lanjut (2 JP)',
			'persyaratan'   => "Terbuka untuk praktisi K3, HRD, supervisor, dan staf operasional
Membawa laptop untuk sesi praktik penyusunan dokumen",
			'fasilitas'     => "Softcopy Materi & Template Kerja
Sertifikat Kehadiran Resmi
Sesi Tanya Jawab Bersama Praktisi",
			'method'        => "Presentation
Case Study
Workshop
Evaluation",
			'jadwal'        => '12 - 13 September 2026 | Ruang Pelatihan Utama | ' . $lokasi_pool[ $idx % 4 ],
		);
	}

	foreach ( $programs as $item ) {
		$post_id = wp_insert_post(
			array(
				'post_title'   => $item['title'],
				'post_content' => $item['content'],
				'post_status'  => 'publish',
				'post_type'    => 'pelatihan',
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			wp_set_object_terms( $post_id, $item['kategori'], 'kategori_pelatihan' );
			wp_set_object_terms( $post_id, $item['metode'], 'metode_pelatihan' );
			wp_set_object_terms( $post_id, $item['sertifikasi'], 'sertifikasi_pelatihan' );
			wp_set_object_terms( $post_id, $item['lokasi'], 'lokasi_pelatihan' );

			update_post_meta( $post_id, '_fc_badge_sertifikat', $item['badge'] );
			update_post_meta( $post_id, '_fc_tanggal_mulai', $item['tanggal_sort'] );
			update_post_meta( $post_id, '_fc_tanggal_label', $item['tanggal_lbl'] );
			update_post_meta( $post_id, '_fc_tempat', $item['tempat'] );
			update_post_meta( $post_id, '_fc_modul_dasar', $item['modul_dasar'] );
			update_post_meta( $post_id, '_fc_modul_inti', $item['modul_inti'] );
			update_post_meta( $post_id, '_fc_modul_penunjang', $item['modul_tunjang'] );
			update_post_meta( $post_id, '_fc_persyaratan', $item['persyaratan'] );
			update_post_meta( $post_id, '_fc_fasilitas', $item['fasilitas'] );
			update_post_meta( $post_id, '_fc_training_method', $item['method'] );
			update_post_meta( $post_id, '_fc_jadwal_json', $item['jadwal'] );
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_run_initial_seeder' );
