# Naskah Video: Simulasi Segmentasi Jaringan FT UNSOED

Game: Tower Networking Inc. | IPv4 | Video wajib tampak muka | Durasi target: 5 sampai 8 menit

**Cara pakai:** teks dalam tanda kutip (> ...) dibaca lisan. Blok kode diketik di terminal netshell. Ubah kalimat sesuai gaya bicara kamu.

> Catatan: perintah di bawah ditulis tanpa `using 59025` karena sudah diset otomatis di terminal. Kalau belum, tambahkan `using 59025` di akhir tiap perintah.

---

## Persiapan sebelum rekam

- [ ] Wajah tampak jelas dan suara terdengar sepanjang video.
- [ ] Terminal netshell dan layar rack (floor 0) kelihatan di rekaman.
- [ ] Jalankan `vlan clear on @ft/dc/sw` supaya mulai dari kondisi awal.
- [ ] Siapkan tabel pemetaan di bawah (boleh ditampilkan di layar lain).

### Tabel pemetaan

| Floor di game | Gedung FT UNSOED | Tower Link | Port switch dc | VLAN | Rencana IPv4 |
|---|---|---|---|---|---|
| Floor 2 | Gedung A lantai 1 | EPDP | port2 | #vlan10 | 192.168.10.0/24 |
| Floor 3 | Gedung A lantai 2 | TJLM | port3 | #vlan20 | 192.168.20.0/24 |
| Floor 4 | Gedung B lantai 1 | CWGW | port4 | #vlan30 | 192.168.30.0/24 |

Perangkat di data center (floor 0): switch `@ft/dc/sw` (port0 DHCP server, port1 debugger, port14 router).

---

## Bagian 1: Pembukaan (sekitar 30 detik)

> "Halo, saya Aqil Fachri Al Habsy, NIM H1D025053, Informatika Universitas Jenderal Soedirman. Pada video ini saya akan mensimulasikan segmentasi jaringan di setiap lantai pada masing-masing gedung Fakultas Teknik UNSOED, menggunakan game Tower Networking Inc. dan pengalamatan IP versi 4."

---

## Bagian 2: Penjelasan topologi (sekitar 1 menit)

*Tunjukkan layar rack floor 0.*

> "Floor 0 saya jadikan data center. Floor 1 dipakai untuk recycle, jadi simulasi dimulai dari floor 2. Floor 2 saya analogikan sebagai gedung A lantai 1, floor 3 sebagai gedung A lantai 2, dan floor 4 sebagai gedung B lantai 1."
>
> "Tiap lantai punya switch sendiri dan terhubung ke data center lewat Tower Link. Di data center ada switch utama, router, dan DHCP server. DHCP server memakai program dnsmasq dengan prefix alamat `@ft/`."
>
> "Tiap lantai nanti jadi satu segmen sendiri: VLAN 10, 20, dan 30. Sebagai rencana IPv4, VLAN 10 dipetakan ke 192.168.10.0/24, VLAN 20 ke 192.168.20.0/24, dan VLAN 30 ke 192.168.30.0/24, masing-masing dengan gateway di alamat .1."

---

## Bagian 3: Kenapa perlu segmentasi (sekitar 30 detik)

> "Alasan segmentasi ada tiga. Pertama, broadcast satu lantai tidak bocor ke lantai lain. Kedua, lebih aman, karena masalah atau serangan di satu lantai tidak langsung menyebar ke lantai lain. Ketiga, lebih mudah ditelusuri kalau ada gangguan, karena masalahnya terbatas di satu segmen."

---

## Bagian 4: Kondisi awal sebelum segmentasi (sekitar 1 menit)

> "Sekarang saya tunjukkan kondisi awal. Belum ada konfigurasi VLAN sama sekali."

```
vlan show on @ft/dc/sw
```

> "Hasilnya kosong, artinya tidak ada VLAN di switch utama. Saya cek apakah ketiga lantai masih satu jaringan."

```
ping @ft/a/lt1/sw
ping @ft/a/lt2/sw
ping @ft/b/lt1/sw
```

> "Ketiganya dibalas. Jadi sebelum segmentasi, semua lantai masih bisa dijangkau dari data center, atau dengan kata lain masih satu jaringan datar."

*(Opsional, untuk bukti trafik per port:)*

```
dstat clear @ft/dc/sw
ping @ft/a/lt1/sw
dstat @ft/dc/sw
```

> "Di statistik port, port 2, 3, dan 4 yang menuju lantai masih ada trafik keluar."

---

## Bagian 5: Konfigurasi segmentasi (sekitar 1,5 menit)

> "Sekarang saya pasang segmentasi. Di switch utama, port 2 menuju Tower Link EPDP untuk gedung A lantai 1, port 3 ke TJLM untuk gedung A lantai 2, dan port 4 ke CWGW untuk gedung B lantai 1. Masing-masing saya beri VLAN sendiri."

```
vlan tag port2 with #vlan10 on @ft/dc/sw
vlan tag port3 with #vlan20 on @ft/dc/sw
vlan tag port4 with #vlan30 on @ft/dc/sw
vlan show on @ft/dc/sw
```

> "Hasilnya port 2 masuk VLAN 10, port 3 masuk VLAN 20, dan port 4 masuk VLAN 30. Port 0, 1, dan 14 untuk DHCP server, debugger, dan router sengaja tidak saya ubah supaya akses manajemen tetap aman."

---

## Bagian 6: Pembuktian (sekitar 1,5 menit)

```
ping @ft/a/lt1/sw
ping @ft/a/lt2/sw
ping @ft/b/lt1/sw
```

> "Sekarang ketiga ping ke switch lantai tidak dibalas atau timeout. Ini membuktikan tiap lantai sudah terpisah menjadi segmen sendiri dan tidak lagi satu jaringan datar."

```
ping @ft/dc/dhcp
ping @ft/dc/rout
```

> "Sementara DHCP server dan router di data center tetap bisa dijangkau, karena port-nya tidak saya ubah."

```
dstat @ft/dc/sw
```

> "Statistik port juga menunjukkan port 2, 3, dan 4 sekarang tidak ada trafik sama sekali, sedangkan sebelumnya ada. Itu bukti isolasi di level switch."

---

## Bagian 7: Penutup dan keterbatasan (sekitar 45 detik)

> "Kesimpulannya, segmentasi per lantai berhasil: tiap lantai berada di VLAN sendiri dan terisolasi dari lantai lain."
>
> "Ada keterbatasan yang perlu saya sampaikan. Pertama, floor 2 sampai 4 belum berpenghuni di simulasi, jadi DHCP belum bisa saya uji ke perangkat pengguna. Kedua, di dalam game alamat jaringan berbentuk nama seperti `@ft/a/lt1/sw`, sehingga pemetaan ke IPv4 saya sajikan sebagai rencana pengalamatan pada tabel tadi. Ketiga, di simulasi ini belum ada perangkat firewall, jadi isolasi saya capai lewat VLAN."
>
> "Demikian simulasi segmentasi jaringan dari saya. Terima kasih."

---

## Cadangan: kalau ada yang salah saat rekam

| Masalah | Solusi |
|---|---|
| Mau ulang dari awal | `vlan clear on @ft/dc/sw`, lalu mulai dari Bagian 4 |
| DHCP atau router tidak bisa di-ping | Pastikan port0 dan port14 tidak punya tag: `vlan untag port0 port14 on @ft/dc/sw` |
| Perintah tidak dikenali | Cek ejaan nama perangkat (`@ft/dc/sw`, bukan `eft/...`) |

## Jika alamat diganti ke format IPv4 sebelum rekam

Setelah `net address` diganti, nama `@ft/...` tidak berlaku lagi. Pakai hardware address di perintah:

| Perangkat | Hardware address |
|---|---|
| Debugger | 59025 |
| Switch data center | 35326 |
| DHCP server | 72645 |
| Router | 15269 |
| Switch gedung A lantai 1 | 10476 |
| Switch gedung A lantai 2 | 45397 |
| Switch gedung B lantai 1 | 34263 |

Contoh: `ping 10476`. Sesuaikan juga kalimat di naskah agar nama yang disebut sama dengan yang tampil di layar.
