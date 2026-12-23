#!/usr/bin/env python3
"""
Generator Presentasi PowerPoint (14 Slide)
- Jika folder hasil_rute/hasil_rute.json sudah tersedia, otomatis mengisi angka aktual,
  tabel segmen ruas jalan, dan peta rute_terpendek_osm.png.
- Jika dijalankan sebelum pengunduhan OSM, menghasilkan deck 14 slide lengkap dengan
  slot hasil eksperimen yang ditandai secara transparan (tanpa angka fiktif).
"""

import csv
import json
from collections import OrderedDict
from pathlib import Path

from pptx import Presentation
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import PP_ALIGN
from pptx.util import Inches, Pt


NAVY = RGBColor(27, 54, 93)       # #1B365D
TEAL = RGBColor(0, 119, 182)      # #0077B6
DARK_TEXT = RGBColor(30, 41, 59)  # #1E293B
MUTED = RGBColor(100, 116, 139)   # #64748B
LIGHT_BG = RGBColor(244, 246, 249)
CARD_BG = RGBColor(238, 242, 246)
WHITE = RGBColor(255, 255, 255)
AMBER_BG = RGBColor(254, 243, 199)
AMBER_TXT = RGBColor(146, 64, 14)


def set_slide_bg(slide, color=WHITE):
    bg = slide.background
    fill = bg.fill
    fill.solid()
    fill.fore_color.rgb = color


def add_header(slide, title_text: str, subtitle_text: str = "", page_num: int = 0):
    bar = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0), Inches(0), Inches(13.333), Inches(0.12))
    bar.fill.solid()
    bar.fill.fore_color.rgb = TEAL
    bar.line.fill.background()

    tb = slide.shapes.add_textbox(Inches(0.65), Inches(0.28), Inches(12.0), Inches(0.85))
    tf = tb.text_frame
    tf.word_wrap = True
    p = tf.paragraphs[0]
    r = p.add_run()
    r.text = title_text
    r.font.size = Pt(23)
    r.font.bold = True
    r.font.color.rgb = NAVY

    if subtitle_text:
        p2 = tf.add_paragraph()
        r2 = p2.add_run()
        r2.text = subtitle_text
        r2.font.size = Pt(13)
        r2.font.color.rgb = MUTED

    line = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.65), Inches(1.18), Inches(12.03), Inches(0.02))
    line.fill.solid()
    line.fill.fore_color.rgb = RGBColor(203, 213, 225)
    line.line.fill.background()

    if page_num > 0:
        ft = slide.shapes.add_textbox(Inches(0.65), Inches(7.05), Inches(12.03), Inches(0.3))
        ft_tf = ft.text_frame
        fp = ft_tf.paragraphs[0]
        fp.alignment = PP_ALIGN.RIGHT
        fr = fp.add_run()
        fr.text = f"Aljabar Linear Berbasis Matriks — Studi Kasus Unsoed  |  Slide {page_num} / 14"
        fr.font.size = Pt(10)
        fr.font.color.rgb = MUTED


def add_bullets(slide, left, top, width, height, items, font_size=15):
    tb = slide.shapes.add_textbox(Inches(left), Inches(top), Inches(width), Inches(height))
    tf = tb.text_frame
    tf.word_wrap = True
    for idx, item in enumerate(items):
        p = tf.paragraphs[0] if idx == 0 else tf.add_paragraph()
        p.space_after = Pt(11)
        if isinstance(item, tuple):
            lead, body = item
            r1 = p.add_run()
            r1.text = f"▪ {lead}: "
            r1.font.bold = True
            r1.font.size = Pt(font_size)
            r1.font.color.rgb = NAVY
            r2 = p.add_run()
            r2.text = body
            r2.font.size = Pt(font_size)
            r2.font.color.rgb = DARK_TEXT
        else:
            r = p.add_run()
            r.text = f"▪ {item}"
            r.font.size = Pt(font_size)
            r.font.color.rgb = DARK_TEXT


def aggregate_roads(csv_path: Path):
    grouped = OrderedDict()
    with open(csv_path, encoding="utf-8") as f:
        reader = csv.DictReader(f)
        for row in reader:
            road = row["nama_jalan"]
            length = float(row["panjang_m"])
            if road in grouped:
                grouped[road]["panjang_m"] += length
                grouped[road]["segmen"] += 1
            else:
                grouped[road] = {"panjang_m": length, "segmen": 1, "tipe": row["tipe_jalan"]}
    return list(grouped.items())


def main(output_filename: str = "Pathfinding_Unsoed_Floyd_Warshall.pptx"):
    hasil_dir = Path("hasil_rute")
    json_path = hasil_dir / "hasil_rute.json"
    seg_path = hasil_dir / "segmen_rute_terpilih.csv"
    img_path = hasil_dir / "rute_terpendek_osm.png"

    has_actual_data = json_path.exists()
    data = json.loads(json_path.read_text(encoding="utf-8")) if has_actual_data else None
    agg_roads = aggregate_roads(seg_path) if (has_actual_data and seg_path.exists()) else []

    prs = Presentation()
    prs.slide_width = Inches(13.333)
    prs.slide_height = Inches(7.5)
    blank = prs.slide_layouts[6]

    # --- SLIDE 1: JUDUL & STUDI KASUS ---
    s1 = prs.slides.add_slide(blank)
    set_slide_bg(s1, NAVY)
    accent = s1.shapes.add_shape(MSO_SHAPE.RECTANGLE, Inches(0.85), Inches(1.25), Inches(1.3), Inches(0.1))
    accent.fill.solid()
    accent.fill.fore_color.rgb = TEAL
    accent.line.fill.background()

    tb = s1.shapes.add_textbox(Inches(0.85), Inches(1.55), Inches(11.6), Inches(5.1))
    tf = tb.text_frame
    tf.word_wrap = True
    p1 = tf.paragraphs[0]
    r1 = p1.add_run()
    r1.text = "IMPLEMENTASI ALJABAR LINEAR BERBASIS MATRIKS\nDALAM PENENTUAN RUTE TERPENDEK"
    r1.font.size = Pt(33)
    r1.font.bold = True
    r1.font.color.rgb = WHITE

    p2 = tf.add_paragraph()
    p2.space_before = Pt(16)
    r2 = p2.add_run()
    r2.text = (
        "Algoritma Floyd–Warshall pada Jaringan Jalan Berarah Berbobot\n"
        "Studi Kasus: Fakultas Teknik Unsoed (Blater) → Kampus Utama Unsoed (Grendeng)"
    )
    r2.font.size = Pt(18)
    r2.font.color.rgb = RGBColor(186, 230, 253)

    p3 = tf.add_paragraph()
    p3.space_before = Pt(32)
    r3 = p3.add_run()
    r3.text = (
        "Tugas Kelompok Mata Kuliah Aljabar Linear  |  Batas Pengumpulan: 2 Desember 2026\n"
        "Anggota Kelompok: [Isi Nama Lengkap & NIM Seluruh Anggota Kelompok]"
    )
    r3.font.size = Pt(14)
    r3.font.color.rgb = RGBColor(226, 232, 240)

    # --- SLIDE 2: LOKASI ASAL & TUJUAN ---
    s2 = prs.slides.add_slide(blank)
    add_header(s2, "1. Lokasi Asal dan Titik Tujuan Studi Kasus", "Penetapan Titik Akses Gerbang Kendaraan Bermotor", 2)
    if has_actual_data:
        orig = data["titik_asal"]
        dest = data["titik_tujuan"]
        orig_desc = f"Fakultas Teknik Unsoed, Jl. Mayjen Sungkono Km 5, Blater, Purbalingga. Input: {orig['koordinat_input']} → Snap OSM Node {orig['osm_node_id']} (jarak snap {orig['jarak_snap_m']} m)."
        dest_desc = f"Kampus Utama Unsoed, Jl. Prof. Dr. HR Boenyamin No. 708, Grendeng, Purwokerto. Input: {dest['koordinat_input']} → Snap OSM Node {dest['osm_node_id']} (jarak snap {dest['jarak_snap_m']} m)."
    else:
        orig_desc = "Fakultas Teknik Unsoed, Jl. Mayjen Sungkono Km 5, Blater, Kalimanah, Purbalingga 53371. Koordinat akses gerbang jalan raya: (-7.42878, 109.33678) [Jarak snap dicatat saat eksekusi OSM]."
        dest_desc = "Kampus Utama Unsoed, Jl. Prof. Dr. HR Boenyamin No. 708, Grendeng, Purwokerto Utara 53122. Koordinat akses gerbang jalan raya: (-7.40385, 109.24775) [Jarak snap dicatat saat eksekusi OSM]."

    add_bullets(
        s2, 0.7, 1.45, 11.9, 5.2,
        [
            ("Titik Asal (Origin)", orig_desc),
            ("Titik Tujuan (Destination)", dest_desc),
            ("Validasi Gerbang Akses Kendaraan", "Koordinat ditempatkan pada segmen jalan raya gerbang masuk kampus, bukan centroid tengah gedung, dengan ambang validasi jarak snap ≤ 300 meter."),
            ("Moda Perjalanan", "Kendaraan bermotor roda dua / roda empat yang melewati jaringan jalan umum antarkabupaten Purbalingga – Banyumas."),
        ],
    )

    # --- SLIDE 3: RUMUSAN MASALAH ---
    s3 = prs.slides.add_slide(blank)
    add_header(s3, "2. Rumusan Masalah & Tujuan Penelitian", "Identifikasi Masalah Nyata ke dalam Formulasi Matriks", 3)
    add_bullets(
        s3, 0.7, 1.45, 11.9, 5.2,
        [
            ("Latar Belakang Masalah", "Mobilitas sivitas akademika antara Fakultas Teknik Unsoed (Blater) dan Kampus Utama Unsoed (Grendeng) melibatkan jaringan jalan dengan banyak percabangan dan aturan jalan satu arah."),
            ("Pertanyaan Pemodelan", "Bagaimana memodelkan jaringan jalan raya aktual menjadi matriks ketetanggaan berbobot berarah W dan menghitung rute dengan jarak terpendek menggunakan aljabar matriks?"),
            ("Tujuan Pemodelan", "Menyusun graf berarah berbobot dari jaringan jalan nyata, mengimplementasikan algoritma Floyd–Warshall berbasis operasi min-plus, dan memvalidasi lintasan optimal."),
            ("Objektif Matematis", "Meminimalkan total panjang geometris ruas jalan yang ditempuh (dalam satuan meter)."),
        ],
    )

    # --- SLIDE 4: BATASAN PENELITIAN ---
    s4 = prs.slides.add_slide(blank)
    add_header(s4, "3. Batasan dan Keputusan Metodologi", "Asumsi Formal Struktur Graf dan Bobot Ruas", 4)
    corridor_note = (
        f"Subgraf difokuskan pada irisan node yang dapat dijangkau dari asal dan dapat mencapai tujuan ({data['statistik_graf']['jumlah_node_V']} node, {data['statistik_graf']['jumlah_edge_E']} edge)."
        if has_actual_data
        else "Subgraf koridor difokuskan pada irisan simpul yang dapat dijangkau dari titik asal dan dapat mencapai titik tujuan (reachable ∩ ancestors) tanpa menghapus jalur valid."
    )
    add_bullets(
        s4, 0.7, 1.45, 11.9, 5.2,
        [
            ("Graf Berarah Berbobot", "Persimpangan direpresentasikan sebagai simpul (V) dan ruas jalan sebagai sisi berarah (E) mengikuti aturan satu arah (one-way) atau dua arah."),
            ("Bobot Statis Panjang Jalan", "Bobot edge adalah panjang ruas jalan dalam meter dari atribut length OpenStreetMap, bukan estimasi waktu tempuh atau konsumsi bahan bakar."),
            ("Kondisi di Luar Cakupan", "Kemacetan real-time, lampu lalu lintas, dan penutupan jalan sementara tidak dimasukkan ke dalam matriks bobot."),
            ("Efisiensi Ruang Pencarian", corridor_note),
        ],
    )

    # --- SLIDE 5: PEMISAHAN SUMBER DATA ---
    s5 = prs.slides.add_slide(blank)
    add_header(s5, "4. Pemisahan Sumber Data: OpenStreetMap vs Google Maps", "Transparansi Data & Kepatuhan Ketentuan Layanan", 5)
    add_bullets(
        s5, 0.7, 1.45, 11.9, 5.2,
        [
            ("Sumber Dataset Matriks (OpenStreetMap)", "Geometri simpul dan panjang ruas jalan diunduh secara terprogram melalui pustaka OSMnx (© OpenStreetMap contributors, lisensi ODbL). Tidak ada angka bobot asumsi manual."),
            ("Peran Google Maps (Pemeriksaan Visual Terpisah)", "Google Maps digunakan secara terpisah melalui Maps Directions URL di browser untuk memeriksa kewajaran rute secara visual."),
            ("Kepatuhan Google Maps Platform Terms", "Program tidak melakukan scraping antarmuka Google Maps maupun mengekspor data API Google ke dalam CSV/matriks."),
            ("Pernyataan Metodologis", "Hasil perhitungan merupakan solusi eksak algoritma Floyd–Warshall pada jaringan jalan OpenStreetMap, bukan tiruan algoritma internal Google Maps."),
        ],
    )

    # --- SLIDE 6: SKEMA DATASET NODE & EDGE ---
    s6 = prs.slides.add_slide(blank)
    add_header(s6, "5. Skema Dataset Jaringan Jalan (Node & Edge)", "Struktur Tabel Relasional Hasil Ekstraksi OSMnx", 6)
    add_bullets(
        s6, 0.7, 1.45, 11.9, 5.2,
        [
            ("Dataset Simpul (nodes_osm.csv)", "Memuat indeks_matriks (0 s.d. V-1), osm_node_id, latitude, dan longitude setiap simpang jalan."),
            ("Dataset Sisi Berarah (edges_osm.csv)", "Memuat node_asal, node_tujuan, panjang_m (meter), nama_jalan, tipe_jalan (highway), dan atribut satu_arah (oneway)."),
            ("Penyederhanaan Topologi", "Opsi simplify=True menggabungkan titik kelokan non-simpang agar setiap elemen matriks merepresentasikan persimpangan topologis yang relevan."),
            ("Metadata Ekstraksi", f"Diunduh pada {data['waktu_unduh_utc']} (OSMnx v{data['versi_osmnx']})." if has_actual_data else "Waktu pengunduhan UTC dan versi pustaka otomatis dicatat ke dalam berkas hasil_rute.json saat script dijalankan."),
        ],
    )

    # --- SLIDE 7: REPRESENTASI GRAF & MATRIKS BERBOBOT ---
    s7 = prs.slides.add_slide(blank)
    add_header(s7, "6. Representasi Graf ke Matriks Ketetanggaan Berbobot W", "Transformasi Topologi Jalan menjadi Struktur Matriks", 7)
    add_bullets(
        s7, 0.65, 1.4, 6.7, 5.3,
        [
            ("Matriks Persegi W (V × V)", "Setiap baris i mewakili simpang asal dan kolom j mewakili simpang tujuan."),
            ("Definisi Elemen w_ij", "w_ij = panjang ruas i → j (meter) jika terhubung langsung; w_ii = 0; w_ij = ∞ jika tidak ada sisi langsung."),
            ("Sifat Asimetris", "Keberadaan jalan satu arah menyebabkan w_ij ≠ w_ji sehingga matriks W tidak simetris."),
        ],
        font_size=14,
    )

    # Conceptual 4x4 illustration card (explicitly labeled as conceptual illustration, NOT actual data)
    card = s7.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(7.55), Inches(1.45), Inches(5.15), Inches(4.8))
    card.fill.solid()
    card.fill.fore_color.rgb = LIGHT_BG
    card.line.color.rgb = TEAL

    ctb = s7.shapes.add_textbox(Inches(7.75), Inches(1.6), Inches(4.8), Inches(0.8))
    ctf = ctb.text_frame
    ctf.word_wrap = True
    cp = ctf.paragraphs[0]
    cr = cp.add_run()
    cr.text = "Ilustrasi Struktur Matriks W (4 Simpul Contoh)\nCatatan: Ilustrasi konseptual, bukan data aktual OSM"
    cr.font.size = Pt(12)
    cr.font.bold = True
    cr.font.color.rgb = NAVY

    tbl_s = s7.shapes.add_table(5, 5, Inches(7.75), Inches(2.5), Inches(4.75), Inches(3.2))
    t = tbl_s.table
    labels = ["W", "v₀", "v₁", "v₂", "v₃"]
    matrix_demo = [
        ["v₀", "0", "420", "∞", "∞"],
        ["v₁", "420", "0", "310", "890"],
        ["v₂", "∞", "∞", "0", "250"],
        ["v₃", "∞", "∞", "250", "0"],
    ]
    for c_i, h in enumerate(labels):
        cell = t.cell(0, c_i)
        cell.fill.solid()
        cell.fill.fore_color.rgb = NAVY
        p = cell.text_frame.paragraphs[0]
        p.alignment = PP_ALIGN.CENTER
        r = p.add_run()
        r.text = h
        r.font.bold = True
        r.font.size = Pt(12)
        r.font.color.rgb = WHITE

    for r_i, row_data in enumerate(matrix_demo, start=1):
        for c_i, val in enumerate(row_data):
            cell = t.cell(r_i, c_i)
            cell.fill.solid()
            cell.fill.fore_color.rgb = CARD_BG if c_i == 0 else WHITE
            p = cell.text_frame.paragraphs[0]
            p.alignment = PP_ALIGN.CENTER
            r = p.add_run()
            r.text = val
            r.font.bold = (c_i == 0)
            r.font.size = Pt(12)
            r.font.color.rgb = NAVY if c_i == 0 else DARK_TEXT

    # --- SLIDE 8: RUMUS FLOYD-WARSHALL ---
    s8 = prs.slides.add_slide(blank)
    add_header(s8, "7. Rumus Algoritma Floyd–Warshall (Aljabar Min-Plus)", "Pembaruan Matriks Jarak Minimum Semua Pasangan Simpul", 8)
    box = s8.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.8), Inches(1.5), Inches(11.7), Inches(1.3))
    box.fill.solid()
    box.fill.fore_color.rgb = LIGHT_BG
    box.line.color.rgb = TEAL
    btf = box.text_frame
    bp = btf.paragraphs[0]
    bp.alignment = PP_ALIGN.CENTER
    br = bp.add_run()
    br.text = "D^(k)[i, j]  =  min( D^(k-1)[i, j] ,  D^(k-1)[i, k]  +  D^(k-1)[k, j] )"
    br.font.size = Pt(22)
    br.font.bold = True
    br.font.color.rgb = NAVY

    comp_note = (
        f"Kompleksitas waktu O(V³) dan ruang O(V²). Untuk V = {data['statistik_graf']['jumlah_node_V']}, waktu eksekusi tercatat {data['hasil_floyd_warshall']['waktu_eksekusi_detik']} detik."
        if has_actual_data
        else "Kompleksitas waktu O(V³) dan memori O(V²), diimplementasikan secara tervektorisasi pada NumPy."
    )
    add_bullets(
        s8, 0.7, 3.05, 11.9, 3.8,
        [
            ("Operasi Aljabar Min-Plus", "Floyd–Warshall menggantikan operasi perkalian matriks konvensional (+, ×) dengan operasi semiring tropis (min, +) pada matriks jarak D."),
            ("Interpretasi Iterasi k", "Pada tahap k = 0, 1, ..., V-1, setiap sel D[i, j] diperbarui jika lintasan i → k → j lebih pendek dibandingkan lintasan sebelumnya."),
            ("Matriks Rekonstruksi Jalur (Next)", "Matriks Next[i, j] mencatat simpul berikutnya setelah i menuju j sehingga urutan ruas jalan dapat direkonstruksi secara utuh."),
            ("Kompleksitas Algoritma", comp_note),
        ],
    )

    # --- SLIDE 9: PIPELINE PENGOLAHAN DATA ---
    s9 = prs.slides.add_slide(blank)
    add_header(s9, "8. Pipeline Pengolahan Data & Komputasi", "Alur Kerja End-to-End pada Program Python", 9)
    add_bullets(
        s9, 0.7, 1.45, 11.9, 5.2,
        [
            ("Langkah 1 — Akuisisi Graf & Snap Endpoint", "Mengunduh jaringan jalan kendaraan (network_type='drive') via OSMnx dan mencocokkan koordinat gerbang ke simpul terdekat."),
            ("Langkah 2 — Ekstraksi Subgraf Koridor", "Menyaring simpul pada irisan keterjangkauan (descendants(asal) ∩ ancestors(tujuan)) untuk memangkas jalan buntu tanpa mengubah rute terpendek."),
            ("Langkah 3 — Pembentukan Matriks W", "Mengonversi bobot ruas berarah menjadi matriks NumPy float64 berukuran V × V dengan nilai awal np.inf untuk pasangan tak terhubung."),
            ("Langkah 4 — Floyd–Warshall & Validasi", "Menjalankan iterasi min-plus, memverifikasi kecocokan total jarak matriks dengan penjumlahan bobot segmen, dan mengekspor artefak."),
        ],
    )

    # --- SLIDE 10: IMPLEMENTASI PYTHON & HASIL METRIK ---
    s10 = prs.slides.add_slide(blank)
    add_header(s10, "9. Implementasi Python & Ringkasan Metrik Hasil", "Verifikasi Konsistensi Matriks terhadap Penjumlahan Segmen", 10)
    if has_actual_data:
        fw = data["hasil_floyd_warshall"]
        gstat = data["statistik_graf"]
        items_s10 = [
            ("Total Jarak Terpendek (OSM)", f"{fw['jarak_terpendek_m']:,.2f} meter ({fw['jarak_terpendek_km']:.3f} km)"),
            ("Ukuran Matriks & Graf", f"V = {gstat['jumlah_node_V']} simpul, E = {gstat['jumlah_edge_E']} sisi berarah → Matriks {gstat['ukuran_matriks']}."),
            ("Komposisi Lintasan", f"Melewati {len(fw['rute_osm_node_ids'])} simpul persimpangan dengan {fw['jumlah_segmen_rute']} segmen jalan."),
            ("Validasi Penjumlahan Segmen", "Total panjang pada segmen_rute_terpilih.csv terbukti sama persis dengan nilai sel D[asal, tujuan] pada matriks."),
        ]
    else:
        items_s10 = [
            ("Status Eksperimen", "[Menunggu Eksekusi Data Aktual — Jalankan 'python pathfinding_unsoed.py' lalu 'python build_presentation.py']"),
            ("Target Metrik Utama", "Total jarak terpendek (meter & km), dimensi matriks V × V, jumlah simpul lintasan, serta waktu komputasi Floyd–Warshall."),
            ("Mekanisme Validasi Otomatis", "Program menyertakan assert abs(cum_dist - shortest_m) < 1e-5 untuk memastikan total bobot segmen identik dengan nilai matriks."),
            ("Keluaran Terstruktur", "Seluruh parameter dan metrik tersimpan otomatis di hasil_rute/hasil_rute.json."),
        ]
    add_bullets(s10, 0.7, 1.45, 11.9, 5.2, items_s10)

    # --- SLIDE 11: VISUALISASI RUTE / PROSEDUR PEMERIKSAAN ---
    s11 = prs.slides.add_slide(blank)
    add_header(s11, "10. Visualisasi Peta Rute Terpendek (Jaringan Jalan OSM)", "Pemetaan Lintasan Optimal dari Blater menuju Grendeng", 11)
    if has_actual_data and img_path.exists():
        s11.shapes.add_picture(str(img_path), Inches(1.5), Inches(1.32), width=Inches(10.3))
    else:
        placeholder = s11.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(1.1), Inches(1.65), Inches(11.1), Inches(4.7))
        placeholder.fill.solid()
        placeholder.fill.fore_color.rgb = AMBER_BG
        placeholder.line.color.rgb = AMBER_TXT
        ptf = placeholder.text_frame
        ptf.word_wrap = True
        pp = ptf.paragraphs[0]
        pp.alignment = PP_ALIGN.CENTER
        pr = pp.add_run()
        pr.text = (
            "SLOT VISUALISASI PETA AKTUAL (hasil_rute/rute_terpendek_osm.png)\n\n"
            "Jalankan 'python pathfinding_unsoed.py' untuk mengunduh peta OSM dan merender jalur merah,\n"
            "kemudian jalankan 'python build_presentation.py' agar gambar peta otomatis terpasang di slide ini."
        )
        pr.font.size = Pt(15)
        pr.font.bold = True
        pr.font.color.rgb = AMBER_TXT

    # --- SLIDE 12: ARTEFAK HASIL / TABEL SEGMEN JALAN ---
    s12 = prs.slides.add_slide(blank)
    add_header(s12, "11. Artefak Keluaran & Rincian Koridor Jalan Terpilih", "Dokumentasi Matriks, Daftar Simpul/Sisi, dan Segmen Lintasan", 12)
    if has_actual_data and agg_roads:
        top_roads = agg_roads[:8]
        rows_count = len(top_roads) + 1
        table_shape = s12.shapes.add_table(rows_count, 4, Inches(0.7), Inches(1.45), Inches(11.9), Inches(0.48 * rows_count))
        tbl = table_shape.table
        tbl.columns[0].width = Inches(1.0)
        tbl.columns[1].width = Inches(6.2)
        tbl.columns[2].width = Inches(2.2)
        tbl.columns[3].width = Inches(2.5)
        headers = ["No", "Nama Ruas Jalan (OSM)", "Jumlah Segmen", "Total Panjang (m)"]
        for c_idx, h_text in enumerate(headers):
            cell = tbl.cell(0, c_idx)
            cell.fill.solid()
            cell.fill.fore_color.rgb = NAVY
            p = cell.text_frame.paragraphs[0]
            r = p.add_run()
            r.text = h_text
            r.font.bold = True
            r.font.size = Pt(13)
            r.font.color.rgb = WHITE
        for r_idx, (road_name, info) in enumerate(top_roads, start=1):
            vals = [str(r_idx), road_name, str(info["segmen"]), f"{info['panjang_m']:,.2f}"]
            for c_idx, val in enumerate(vals):
                cell = tbl.cell(r_idx, c_idx)
                cell.fill.solid()
                cell.fill.fore_color.rgb = LIGHT_BG if r_idx % 2 == 1 else WHITE
                p = cell.text_frame.paragraphs[0]
                r = p.add_run()
                r.text = val
                r.font.size = Pt(12)
                r.font.color.rgb = DARK_TEXT
    else:
        add_bullets(
            s12, 0.7, 1.45, 11.9, 5.2,
            [
                ("nodes_osm.csv & edges_osm.csv", "Dataset simpul persimpangan (koordinat lat/lon) dan ruas jalan berarah (bobot panjang aktual dalam meter)."),
                ("matriks_jarak_terpendek_m.csv", "Matriks jarak minimum all-pairs berukuran V × V hasil iterasi Floyd–Warshall (nilai tak terhubung ditulis sebagai INF)."),
                ("segmen_rute_terpilih.csv", "Daftar berurutan setiap segmen jalan yang dilalui beserta panjang segmen dan jarak kumulatif (otomatis mengisi tabel slide ini setelah eksekusi)."),
                ("hasil_rute.json & rute_terpendek_osm.png", "Ringkasan metadata eksekusi UTC, jarak snap kedua gerbang, serta peta visualisasi jaringan jalan."),
            ],
        )

    # --- SLIDE 13: ANALISIS & PEMERIKSAAN VISUAL GOOGLE MAPS ---
    s13 = prs.slides.add_slide(blank)
    add_header(s13, "12. Analisis Metodologis & Pemeriksaan Google Maps", "Evaluasi Koridor Perjalanan dan Keterbatasan Model", 13)
    add_bullets(
        s13, 0.7, 1.45, 11.9, 5.2,
        [
            ("Prosedur Pemeriksaan Google Maps", "Rute dari Fakultas Teknik Unsoed (Blater) ke Kampus Utama Unsoed (Grendeng) diperiksa secara visual melalui Maps Directions URL dengan mode berkendara (driving)."),
            ("Perbedaan Fungsi Objektif", "Model Floyd–Warshall pada penelitian ini meminimalkan jarak geometris terpendek (meter), sedangkan sistem navigasi komersial mengoptimalkan waktu tempuh tercepat."),
            ("Pengaruh Arah Lalu Lintas", "Pemodelan graf berarah memastikan rute mematuhi aturan jalan satu arah di area perkotaan Purwokerto."),
            ("Keterbatasan Kelengkapan OSM", "Hasil komputasi bergantung pada akurasi pemetaan atribut jalan dan konektivitas simpang pada basis data OpenStreetMap."),
        ],
    )

    # --- SLIDE 14: KESIMPULAN & REFERENSI ---
    s14 = prs.slides.add_slide(blank)
    add_header(s14, "13. Kesimpulan dan Referensi", "Ringkasan Pemodelan Aljabar Linear & Atribusi Data", 14)
    hasil_kesimpulan = (
        f"Jarak terpendek dari gerbang Fakultas Teknik Unsoed menuju Kampus Utama Unsoed pada jaringan jalan OSM tercatat sebesar {data['hasil_floyd_warshall']['jarak_terpendek_km']:.3f} km ({data['hasil_floyd_warshall']['jarak_terpendek_m']:,.2f} m)."
        if has_actual_data
        else "Kerangka program dan matriks ketetanggaan berbobot siap menghasilkan jarak terpendek eksak segera setelah dataset jalan OSM diunduh pada lingkungan eksekusi."
    )
    add_bullets(
        s14, 0.7, 1.45, 11.9, 5.3,
        [
            ("Kesimpulan Utama", "Masalah penentuan rute terpendek berhasil direpresentasikan dalam matriks ketetanggaan berbobot berarah W dan diselesaikan melalui operasi aljabar matriks min-plus Floyd–Warshall."),
            ("Capaian Studi Kasus", hasil_kesimpulan),
            ("Referensi & Atribusi", "1) Anton, H. & Rorres, C. Elementary Linear Algebra; 2) Cormen, T. H. et al. Introduction to Algorithms; 3) Boeing, G. (2024) OSMnx; 4) Data Peta: © OpenStreetMap contributors (ODbL)."),
        ],
    )

    out_pptx = Path(output_filename)
    prs.save(out_pptx)
    print(f"Presentasi berhasil dibuat: {out_pptx.resolve()}")


if __name__ == "__main__":
    main()
