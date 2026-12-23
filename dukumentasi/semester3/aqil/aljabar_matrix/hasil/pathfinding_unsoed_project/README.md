# Implementasi Aljabar Linear Berbasis Matriks untuk Penentuan Rute Terpendek

**Studi Kasus:** Fakultas Teknik Unsoed (Blater, Purbalingga) → Kampus Utama Unsoed (Grendeng, Purwokerto)  
**Metode Matematis:** Matriks Ketetanggaan Berbobot Berarah & Algoritma Floyd–Warshall (Aljabar Min-Plus)  
**Sumber Jaringan Jalan:** OpenStreetMap via OSMnx (`© OpenStreetMap contributors`, lisensi ODbL)

## Cara Menjalankan (Arch Linux)

```bash
python -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt

# 1. Unduh jaringan jalan OSM, hitung matriks Floyd-Warshall, dan ekspor hasil ke folder hasil_rute/
python pathfinding_unsoed.py

# 2. Perbarui file PowerPoint dengan angka aktual, tabel segmen jalan, dan gambar peta rute
python build_presentation.py
```

## Daftar File
- `Pathfinding_Unsoed_Floyd_Warshall.pptx` — Presentasi 14 slide (otomatis diperbarui dengan hasil aktual setelah menjalankan `build_presentation.py`).
- `pathfinding_unsoed.py` — Program utama akuisisi jaringan jalan OSM, pembentukan matriks `W`, komputasi Floyd–Warshall, validasi segmen, dan visualisasi peta.
- `build_presentation.py` — Generator otomatis presentasi `.pptx` dari folder `hasil_rute/`.
- `requirements.txt` — Daftar pustaka Python yang diperlukan.
