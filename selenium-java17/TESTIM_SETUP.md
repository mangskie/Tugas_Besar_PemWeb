# Testim.io Setup and Best Practices

## Struktur Folder Testim
- `Testim Project`
  - `Tests`
  - `Shared Steps`
  - `Components`
  - `Groups`
  - `Environments`
  - `Variables`
  - `Reports`

## Project Setup
1. Daftar atau login ke Testim.io.
2. Buat project baru.
3. Pilih browser Chrome.
4. Tambahkan environment `QA` dengan URL target.

## Workspace
- Buat folder `Regression`, `Smoke`, `Sanity`.
- Simpan tests di dalam folder yang tepat.

## Test Collections
- Organisasi test berdasarkan fitur: `Authentication`, `Dashboard`, `PIM`, `Admin`.
- Gunakan `Groups` untuk menjalankan test berulang.

## Shared Steps
- Buat shared step `Login with valid credentials`.
- Buat shared step `Validate error message`.

## Reusable Components
- Komponen `TextInput`, `ButtonClick`, `DropdownSelect`.
- Gunakan kembali komponen untuk mengurangi duplikasi.

## Parameter
- Gunakan parameter untuk username, password, dan pesan error.

## Dynamic Locator
- Gunakan locator berbasis `data-test-id` jika tersedia.
- Contoh: `xpath=//button[contains(@class,'submit') and normalize-space()='Login']`.

## Smart Locator
- Gunakan Smart Locators Testim untuk lokasi tahan lama yang dimanipulasi otomatis.

## Assertions dan Validations
- Verifikasi teks halaman.
- Asersi visible/hidden elements.
- Validasi status tombol `enabled/disabled`.

## API Testing
- Jika diperlukan, gunakan Testim `API` step untuk memanggil endpoint.

## Data Driven Test
- Gunakan CSV / Excel di Testim.
- Impor data driver ke test case.

## Scheduler dan Parallel Execution
- Gunakan Scheduler Testim untuk eksekusi harian.
- Aktifkan Parallel Execution untuk run cepat di beberapa worker.

## Environment dan Variables
- Definisikan `QA`, `STAGING`, `PROD` environment.
- Gunakan variable global untuk URL dan user.

## Custom JavaScript Step
- Tambahkan langkah `Custom JavaScript` untuk manipulasi data khusus.

## Report, Screenshot, Video
- Aktifkan screenshot otomatis.
- Aktifkan video recording pada run.
- Unduh report PDF atau HTML.

## Export Test
- Ekspor test ke JSON/ZIP bila perlu.

## GitHub Integration
- Integrasi repository dan sync branch.
- Konfigurasi webhook untuk status build.

## Jenkins Integration
- Gunakan Testim CLI atau REST API untuk menjalankan Testim dari Jenkins.
- Parameter pipeline: environment, suite, branch.
- Simpan artifacts report dan video.
