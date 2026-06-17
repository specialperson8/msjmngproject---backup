# INSTRUKSI KERJA
## Fitur-Fitur Baru & Revisi pada Modul Kanban Board
### Aplikasi: MSJMNG Project - Project Management System
### Pengembang: Tegar Alam Qushoyyi

---

## DAFTAR ISI

1. [Enhanced Image Preview dengan Zoom/Pan/Drag](#1-enhanced-image-preview-dengan-zoompandrag)
2. [Fitur Mention (Tag) pada Edit Komentar](#2-fitur-mention-tag-pada-edit-komentar)
3. [Fitur Reaksi Emotikon pada Komentar](#3-fitur-reaksi-emotikon-pada-komentar)
4. [Autocomplete pada Field Kustom](#4-autocomplete-pada-field-kustom)
5. [Label Overdue dengan Warna Hitam](#5-label-overdue-dengan-warna-hitam)
6. [Fitur Pindah Card ke Board Lain](#6-fitur-pindah-card-ke-board-lain)
7. [Fitur Salin Card ke Board Lain](#7-fitur-salin-card-ke-board-lain)
8. [Perbaikan Bug Dropdown Aksi Card](#8-perbaikan-bug-dropdown-aksi-card)
9. [Filter Custom Field Berdasarkan User](#9-filter-custom-field-berdasarkan-user)
10. [Tambah Deadline pada Checklist Item](#10-tambah-deadline-pada-checklist-item)
11. [Sorting List Berdasarkan Kriteria](#11-sorting-list-berdasarkan-kriteria)
12. [Perbaikan Bug View Desktop & Mobile](#12-perbaikan-bug-view-desktop--mobile)
13. [Perbaikan Bug Add Card](#13-perbaikan-bug-add-card)

---

## 1. Enhanced Image Preview dengan Zoom/Pan/Drag

### Deskripsi
Fitur preview gambar yang ditingkatkan dengan kemampuan zoom in/out, pan (geser), dan drag untuk melihat gambar dengan lebih detail (mirip seperti Trello).

### Lokasi File
- `resources/views/pages/boards/modals/view-card.blade.php`

### Cara Penggunaan

#### A. Membuka Preview Gambar
1. Buka **detail card** yang memiliki lampiran gambar
2. Pada bagian **Lampiran**, klik gambar yang ingin dilihat
3. Modal preview akan muncul dalam mode fullscreen dengan latar belakang gelap

#### B. Fungsi Zoom
| Aksi | Cara |
|------|------|
| **Zoom In** | Klik gambar sekali untuk memperbesar |
| **Zoom Out** | Klik gambar lagi untuk kembali ke ukuran normal |
| **Toggle Zoom** | Klik tombol zoom di bottom bar |

#### C. Fungsi Pan/Drag (saat Zoom)
| Aksi | Cara |
|------|------|
| **Geser Gambar** | Drag/seret gambar ke arah yang diinginkan |
| **Reset Posisi** | Klik di area kosong di luar gambar |

#### D. Aksi Lainnya
| Tombol | Fungsi |
|--------|--------|
| **Open in new tab** | Membuka gambar di tab baru browser |
| **Download** | Mengunduh file gambar ke komputer |
| **Klik area gelap** | Menutup preview modal |

### Screenshot
```
┌─────────────────────────────────────────┐
│     🖼️  PREVIEW GAMBAR (Fullscreen)    │
│                                         │
│   ┌─────────────────────────────────┐   │
│   │                                 │   │
│   │        [Gambar Preview]         │   │
│   │      (Klik untuk zoom in)       │   │
│   │                                 │   │
│   └─────────────────────────────────┘   │
│                                         │
├─────────────────────────────────────────┤
│ filename.jpg          [New Tab][Download]│
│ Added Dec 18, 2025                       │
└─────────────────────────────────────────┘
```

---

## 2. Fitur Mention (Tag) pada Edit Komentar

### Deskripsi
Fitur untuk menandai (mention) anggota board saat mengedit komentar. User yang di-mention akan mendapat notifikasi.

### Lokasi File
- `resources/views/pages/boards/modals/view-card.blade.php`
- `app/Http/Controllers/BoardsController.php`

### Cara Penggunaan

#### A. Melakukan Mention saat Edit Komentar
1. Pada card, klik ikon **Edit** (pensil) di komentar yang ingin diedit
2. Mode edit akan aktif pada komentar tersebut
3. Ketik karakter `@` untuk memunculkan dropdown anggota
4. Pilih nama anggota yang ingin di-mention atau lanjutkan mengetik untuk filter
5. Klik **Simpan** untuk menyimpan komentar

#### B. Format Mention
| Input | Hasil |
|-------|-------|
| `@nama` | Dropdown muncul dengan filter nama |
| Klik nama | @NamaUser ditambahkan ke komentar |
| `@all` | Mention semua anggota board |

#### C. Tampilan Mention
- Mention ditampilkan dengan warna **biru** dan **bold**
- User yang di-mention akan menerima notifikasi

### Screenshot
```
┌─────────────────────────────────────────┐
│ 💬 Komentar                             │
├─────────────────────────────────────────┤
│ [Avatar] John Doe                       │
│ Hai @Ahmad tolong cek bagian ini ya     │
│                        ┌───────────────┐│
│ Ketik @...            │ 👤 Ahmad Reza  ││
│                        │ 👤 Ahmad Yani  ││
│                        │ 👤 All Members ││
│                        └───────────────┘│
│                    [Batal] [Simpan]     │
└─────────────────────────────────────────┘
```

---

## 3. Fitur Reaksi Emotikon pada Komentar

### Deskripsi
Fitur untuk memberikan reaksi emotikon pada komentar, mirip seperti fitur reaksi di Slack atau Teams.

### Lokasi File
- `resources/views/pages/boards/modals/view-card.blade.php`
- `app/Http/Controllers/BoardsController.php`
- `database/migrations/xxxx_create_comment_reactions_table.php`

### Daftar Emoji yang Tersedia
| Emoji | Makna |
|-------|-------|
| 👍 | Like/Setuju |
| ❤️ | Love |
| 😊 | Senang |
| 😂 | Lucu |
| 😮 | Terkejut |
| 😢 | Sedih |
| 👏 | Apresiasi |
| 🎉 | Celebration |

### Cara Penggunaan

#### A. Menambah Reaksi
1. Pada komentar, klik ikon **😊** (smiley) di sebelah kanan
2. Pilih emoji yang diinginkan dari emoji picker
3. Reaksi akan muncul di bawah komentar dengan counter

#### B. Menghapus Reaksi
1. Klik emoji yang sudah Anda berikan (yang ter-highlight biru)
2. Reaksi Anda akan dihapus

#### C. Melihat Siapa yang Bereaksi
1. Arahkan kursor (hover) ke badge reaksi
2. Tooltip akan menampilkan daftar nama user yang bereaksi

### Screenshot
```
┌─────────────────────────────────────────┐
│ 💬 Komentar                             │
├─────────────────────────────────────────┤
│ [Avatar] John Doe                       │
│ Bagus sekali kerjaannya!                │
│                                         │
│ [👍 3] [❤️ 2] [😊 1]  [+😊]            │
│                        ┌───────────────┐│
│                        │ 👍 ❤️ 😊 😂   ││
│                        │ 😮 😢 👏 🎉   ││
│                        └───────────────┘│
└─────────────────────────────────────────┘
```

---

## 4. Autocomplete pada Field Kustom

### Deskripsi
Fitur autocomplete/suggestion pada input nama field kustom berdasarkan field yang sudah pernah dibuat sebelumnya di board tersebut.

### Lokasi File
- `resources/views/pages/boards/modals/view-card.blade.php`
- `app/Http/Controllers/BoardsController.php` (method: `getCustomFieldSuggestions`)

### Cara Penggunaan

#### A. Menambah Field Kustom dengan Autocomplete
1. Pada detail card, klik tombol **+ Tambah** di bagian Field Kustom
2. Mulai mengetik nama field di input "Nama field"
3. Suggestion dropdown akan muncul dengan field yang cocok
4. Klik suggestion untuk menggunakan nama field tersebut
5. Isi nilai field dan klik **Tambah**

#### B. Filter Suggestion
| Ketikan | Hasil Suggestion |
|---------|------------------|
| `PIC` | PIC, PIC Testing, PIC Development |
| `Tan` | Tanggal Review, Tanggal Deploy |
| `No` | No. Tiket, Nomor Issue |

### Screenshot
```
┌─────────────────────────────────────────┐
│ Field Kustom                   [+Tambah]│
├─────────────────────────────────────────┤
│ Nama field: [PIC_________]              │
│             ┌──────────────────────┐    │
│             │ 📝 PIC               │    │
│             │ 📝 PIC Testing       │    │
│             │ 📝 PIC Development   │    │
│             └──────────────────────┘    │
│ Nilai: [________________]               │
│                    [Batal] [Tambah]     │
└─────────────────────────────────────────┘
```

---

## 5. Label Overdue dengan Warna Hitam

### Deskripsi
Penambahan indikator visual untuk card yang sudah melewati deadline (overdue) dengan border warna hitam, membedakan dari card urgent (merah) dan normal (biru).

### Lokasi File
- `resources/views/pages/boards/show.blade.php`
- `app/Http/Controllers/BoardsController.php`
- `app/Http/Controllers/ArchivesController.php`

### Aturan Warna Label
| Kondisi | Warna Border | Keterangan |
|---------|--------------|------------|
| **Overdue** | ⬛ Hitam | Deadline sudah lewat |
| **Urgent** | 🟥 Merah | Deadline ≤ 7 hari |
| **Normal** | 🟦 Biru | Deadline > 7 hari |
| **Tanpa Deadline** | 🟦 Biru | Default |

### Cara Kerja
- Sistem otomatis menghitung selisih hari antara tanggal sekarang dengan deadline
- Jika `daysUntilDue < 0` → **OVERDUE (Hitam)**
- Jika `daysUntilDue <= 7` → **URGENT (Merah)**
- Jika `daysUntilDue > 7` → **NORMAL (Biru)**

### Filter Berdasarkan Label
1. Klik tombol **Filter** (ikon funnel) di board header
2. Centang checkbox **Overdue** untuk menampilkan hanya card overdue
3. Klik **Terapkan Filter**

### Screenshot
```
┌─────────────────────────────────────────┐
│ 📋 BOARD: Sprint 1                      │
├─────────────────────────────────────────┤
│ TO DO          │ IN PROGRESS │ DONE    │
│ ┌────────────┐ │             │         │
│ │⬛ Task A   │ │ ┌─────────┐ │         │
│ │ Overdue!   │ │ │🟥Task B │ │         │
│ │ 📅 Jan 20  │ │ │Urgent   │ │         │
│ └────────────┘ │ │📅 Jan 30│ │         │
│ ┌────────────┐ │ └─────────┘ │         │
│ │🟦 Task C   │ │             │         │
│ │ Normal     │ │             │         │
│ └────────────┘ │             │         │
└─────────────────────────────────────────┘
```

---

## 6. Fitur Pindah Card ke Board Lain

### Deskripsi
Fitur untuk memindahkan card dari board saat ini ke board lain (dimana user memiliki akses).

### Lokasi File
- `resources/views/pages/boards/show.blade.php`
- `app/Http/Controllers/BoardsController.php` (method: `moveCardToBoard`)

### Cara Penggunaan

#### A. Memindahkan Card
1. Pada card, klik ikon **⋯** (titik tiga) di pojok kanan atas card
2. Pilih menu **"Pindahkan ke Board Lain"**
3. Modal pemindahan akan muncul
4. Pilih **Board tujuan** dari dropdown
5. Pilih **List tujuan** dari dropdown (setelah memilih board)
6. Klik tombol **Pindahkan**

#### B. Catatan Penting
- ⚠️ Card akan **dipindahkan** (tidak disalin), card asli akan hilang dari board asal
- ⚠️ Member card yang tidak ada di board tujuan akan dihapus dari card
- ⚠️ Hanya board dimana user memiliki akses yang akan muncul di dropdown

### Screenshot
```
┌─────────────────────────────────────────┐
│ Pindah Card ke Board Lain         [X]   │
├─────────────────────────────────────────┤
│ Card: Task A - Fix Bug Login            │
│                                         │
│ Board tujuan:                           │
│ [▼ Pilih board tujuan...            ]   │
│   ├── Project Alpha                     │
│   ├── Project Beta                      │
│   └── Project Gamma                     │
│                                         │
│ List tujuan:                            │
│ [▼ Pilih list tujuan...             ]   │
│   ├── To Do                             │
│   ├── In Progress                       │
│   └── Done                              │
│                                         │
│              [Batal] [Pindahkan]        │
└─────────────────────────────────────────┘
```

---

## 7. Fitur Salin Card ke Board Lain

### Deskripsi
Fitur untuk menyalin (duplikasi) card ke board lain dengan opsi untuk menyertakan atau tidak menyertakan komponen tertentu.

### Lokasi File
- `resources/views/pages/boards/show.blade.php`
- `app/Http/Controllers/BoardsController.php` (method: `copyCardToBoard`)

### Cara Penggunaan

#### A. Menyalin Card
1. Pada card, klik ikon **⋯** (titik tiga) di pojok kanan atas card
2. Pilih menu **"Salin ke Board Lain"**
3. Modal penyalinan akan muncul
4. **Pilih card** yang ingin disalin (bisa multiple selection)
5. Pilih **Board tujuan** dari dropdown
6. Pilih **List tujuan** dari dropdown
7. Centang/uncentang komponen yang ingin disertakan:
   - ☑️ Sertakan komentar
   - ☑️ Sertakan lampiran
   - ☑️ Sertakan checklist
   - ☑️ Sertakan deadline
8. Klik tombol **Salin**

#### B. Warning Modal
- Jika board tujuan memiliki lebih sedikit member, sistem akan menampilkan **peringatan**
- Peringatan berisi daftar member yang tidak akan disalin karena belum terdaftar di board tujuan

### Screenshot
```
┌─────────────────────────────────────────┐
│ Salin Card ke Board Lain          [X]   │
├─────────────────────────────────────────┤
│ Card yang akan disalin:     [Pilih Semua]
│ ┌─────────────────────────────────────┐ │
│ │ ☑️ Task A - Fix Bug Login          │ │
│ │ ☑️ Task B - Add Feature            │ │
│ │ ☐ Task C - Update UI               │ │
│ └─────────────────────────────────────┘ │
│ 2 card dipilih                          │
│                                         │
│ Board tujuan: [▼ Project Beta       ]   │
│ List tujuan:  [▼ To Do              ]   │
│                                         │
│ Opsi:                                   │
│ ☑️ Sertakan komentar                   │
│ ☑️ Sertakan lampiran                   │
│ ☑️ Sertakan checklist                  │
│ ☑️ Sertakan deadline                   │
│                                         │
│ ⚠️ Member berikut tidak akan disalin:  │
│    Ahmad Reza, Budi Santoso             │
│                                         │
│               [Batal] [Salin]           │
└─────────────────────────────────────────┘
```

---

## 8. Perbaikan Bug Dropdown Aksi Card

### Deskripsi
Perbaikan penempatan dropdown aksi card yang sebelumnya ada di modal header (gear icon), sekarang dipindahkan ke card langsung dengan ikon titik tiga (⋯) agar lebih mudah diakses.

### Lokasi File
- `resources/views/pages/boards/show.blade.php`

### Perubahan

#### Sebelum (Bug)
- Aksi card (arsip, pindah, salin) ada di dalam modal view card
- User harus membuka modal dulu untuk mengakses aksi
- Menggunakan ikon gear (⚙️)

#### Sesudah (Fixed)
- Aksi card muncul langsung di card dengan ikon **⋯** (ellipsis)
- Tidak perlu membuka modal untuk aksi cepat
- Dropdown muncul saat klik ikon ⋯

### Menu Dropdown Aksi Card
| Menu | Fungsi |
|------|--------|
| **Pindahkan ke Board Lain** | Memindahkan card ke board lain |
| **Salin ke Board Lain** | Menyalin card ke board lain |
| **Arsipkan Card** | Mengarsipkan card |

### Screenshot
```
┌────────────────────────┐
│ Task A           [⋯]  │ ← Ikon titik tiga
│ Fix Bug Login         │
│ 📅 Jan 25       💬 3  │
└────────────────────────┘
         │
         ▼
    ┌─────────────────────┐
    │ Aksi Card           │
    │─────────────────────│
    │ 🔗 Pindahkan ke... │
    │ 📋 Salin ke...      │
    │─────────────────────│
    │ 🗑️ Arsipkan Card   │
    └─────────────────────┘
```

---

## 9. Filter Custom Field Berdasarkan User

### Deskripsi
Fitur suggestion pada custom field yang menampilkan field berdasarkan user yang membuat field tersebut.

### Lokasi File
- `app/Http/Controllers/BoardsController.php` (method: `getCustomFieldSuggestions`)

### Cara Kerja
- Saat user mengetik nama field, sistem akan:
  1. Mencari field yang cocok dari board saat ini
  2. Memprioritaskan field yang dibuat oleh user yang sedang login
  3. Menampilkan hasil dalam dropdown suggestion

### Endpoint API
```
GET /boards/{board_id}/custom-field-suggestions?q={query}
```

### Response
```json
{
  "suggestions": [
    {"name": "PIC", "created_by": "John Doe", "count": 5},
    {"name": "PIC Testing", "created_by": "Ahmad", "count": 3}
  ]
}
```

---

## 10. Tambah Deadline pada Checklist Item

### Deskripsi
Fitur untuk menambahkan deadline pada setiap item checklist dalam card.

### Lokasi File
- `resources/views/pages/boards/modals/view-card.blade.php`
- `app/Http/Controllers/BoardsController.php`

### Cara Penggunaan

#### A. Menambah Deadline pada Checklist Item
1. Buka detail card yang memiliki checklist
2. Pada item checklist, klik ikon **📅** (kalender) di sebelah kanan item
3. Pilih tanggal deadline dari date picker
4. Deadline akan disimpan dan ditampilkan di bawah nama item

#### B. Menghapus Deadline
1. Klik ikon **📅** pada item yang sudah memiliki deadline
2. Kosongkan tanggal atau klik tombol **Hapus**
3. Deadline akan dihapus dari item

### Screenshot
```
┌─────────────────────────────────────────┐
│ ✅ Checklist                     [+]    │
├─────────────────────────────────────────┤
│ ☑️ Review code                   [📅]   │
│    📅 Due: 25 Jan 2026                  │
│ ☐ Testing                        [📅]   │
│    📅 Due: 26 Jan 2026                  │
│ ☐ Deploy                         [📅]   │
│                                         │
│ Progress: ████████░░ 33%               │
└─────────────────────────────────────────┘
```

---

## 11. Sorting List Berdasarkan Kriteria

### Deskripsi
Fitur untuk mengurutkan card dalam list berdasarkan berbagai kriteria.

### Lokasi File
- `resources/views/pages/boards/show.blade.php`
- `app/Http/Controllers/BoardsController.php`

### Cara Penggunaan

#### A. Mengurutkan Card dalam List
1. Klik ikon **⋯** (titik tiga) pada header list
2. Pilih menu **"Urutkan list berdasarkan..."**
3. Modal sorting akan muncul
4. Pilih kriteria pengurutan:
   - **Judul** (A-Z / Z-A)
   - **Tanggal Dibuat** (Terlama/Terbaru)
   - **Deadline** (Terdekat/Terjauh)
   - **Jumlah Komentar** (Terbanyak/Tersedikit)
   - **Pembuat Card** (A-Z)
5. Klik **Terapkan**

### Kriteria Sorting
| Kriteria | Ascending | Descending |
|----------|-----------|------------|
| Judul | A → Z | Z → A |
| Tanggal Dibuat | Terlama dulu | Terbaru dulu |
| Deadline | Terdekat dulu | Terjauh dulu |
| Jumlah Komentar | Tersedikit | Terbanyak |
| Pembuat | A → Z | Z → A |

### Screenshot
```
┌─────────────────────────────────────────┐
│ Urutkan List                      [X]   │
├─────────────────────────────────────────┤
│ Pilih kriteria pengurutan:              │
│                                         │
│ ○ Judul (A-Z)                          │
│ ○ Judul (Z-A)                          │
│ ● Deadline (Terdekat)                  │
│ ○ Deadline (Terjauh)                   │
│ ○ Tanggal dibuat (Terlama)             │
│ ○ Tanggal dibuat (Terbaru)             │
│ ○ Jumlah komentar                      │
│ ○ Pembuat card (A-Z)                   │
│                                         │
│              [Batal] [Terapkan]         │
└─────────────────────────────────────────┘
```

---

## 12. Perbaikan Bug View Desktop & Mobile

### Deskripsi
Perbaikan tampilan dan scroll behavior pada view desktop dan mobile untuk card dan list.

### Lokasi File
- `resources/views/pages/boards/show.blade.php`
- `resources/views/pages/boards/modals/view-card.blade.php`
- `resources/views/pages/boards/modals/add-card.blade.php`

### Perbaikan yang Dilakukan

#### A. Desktop View
| Bug | Fix |
|-----|-----|
| List tidak bisa di-scroll horizontal | Diperbaiki dengan CSS overflow-x |
| Card content terpotong | Menyesuaikan max-height container |
| Modal terlalu sempit | Penyesuaian max-width modal |

#### B. Mobile View
| Bug | Fix |
|-----|-----|
| Cards tidak bisa di-scroll | Fixed dengan touch-scroll CSS |
| Add card dari mobile error | Diperbaiki JavaScript handler |
| UI terlalu kecil | Responsive font & padding |

### Commit Related
```
- 5331783 Tegar - Fix bug desktop view scroll card & list card
- d58f2e8 Tegar - Fix bug mobile view & add card from mobile
```

---

## 13. Perbaikan Bug Add Card

### Deskripsi
Perbaikan bug saat menambah card baru pada board.

### Lokasi File
- `resources/views/pages/boards/modals/add-card.blade.php`
- `resources/views/pages/boards/show.blade.php`

### Perbaikan yang Dilakukan
| Bug | Fix |
|-----|-----|
| Form tidak reset setelah submit | Menambahkan reset form handler |
| Validasi tidak berjalan | Memperbaiki validation script |
| Card tidak langsung muncul | Menambahkan DOM refresh |

### Commit Related
```
- 0b1d2e4 Tegar - Fix bug add card
```

---

## RINGKASAN COMMIT HISTORY

| No | Commit | Deskripsi |
|----|--------|-----------|
| 1 | `0b1d2e4` | Fix bug add card |
| 2 | `5331783` | Fix bug desktop view scroll card & list card |
| 3 | `d58f2e8` | Fix bug mobile view & add card from mobile |
| 4 | `b66c937` | FIX bug modal aksi card |
| 5 | `f706481` | Update revisi fitur notifikasi & salin board |
| 6 | `cd45b90` | Update label card color & move card |
| 7 | `2ed0dd3` | Implementation suggest comment, suggest custom field, comment reaction/emoticon |
| 8 | `172a360` | Sorting List |
| 9 | `b6a3b76` | FIX Enhanced image preview modal with zoom toggle and download |
| 10 | `5f09cfa` | FIX Enhanced image preview modal with zoom toggle and download |

---

## CATATAN TEKNIS

### Database Changes
- Tabel baru: `comment_reactions` untuk menyimpan reaksi emotikon
- Collation: `utf8mb4_bin` untuk proper emoji grouping

### Dependencies
- Bootstrap 5.x
- Font Awesome 5.x
- jQuery (optional)

### Browser Support
- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

---

**Dokumen ini dibuat oleh:** Tegar Alam Qushoyyi  
**Tanggal:** 29 Januari 2026  
**Versi:** 1.0

