# Manual Testing Guide

## Summary
Dokumen ini mencakup 30 test case untuk aplikasi OrangeHRM Demo. Setiap test case menyertakan langkah, data, dan hasil yang diharapkan.

| No | Test ID | Module | Menu | Feature | Scenario | Pre-condition | Testing Step | Test Data | Expected Result | Actual Result | Status | Priority | Severity | Evidence Screenshot | Evidence Video | Notes |
|----|---------|--------|------|---------|----------|---------------|--------------|-----------|-----------------|---------------|--------|----------|----------|----------------------|---------------|-------|
| 1 | TC_LOGIN_01 | Authentication | Login | Login | Valid login dengan kredensial benar | Akses halaman login | Input username; input password; klik Login | Admin/admin123 | Dashboard muncul |  |  | High | Critical | Sebelum klik, setelah klik, setelah submit, saat berhasil | Sesudah login sukses |  |
| 2 | TC_LOGIN_02 | Authentication | Login | Login | Login invalid dengan username salah | Akses halaman login | Input wronguser; input admin123; klik Login | wronguser/admin123 | Pesan error "Invalid credentials" |  |  | High | High | Sebelum klik, setelah klik, saat gagal, error message | Sesudah gagal login |  |
| 3 | TC_LOGIN_03 | Authentication | Login | Login | Login invalid dengan password salah | Akses halaman login | Input Admin; input wrongpassword; klik Login | Admin/wrongpassword | Pesan error "Invalid credentials" |  |  | High | High | Sebelum klik, setelah klik, saat gagal, error message | Sesudah gagal login |  |
| 4 | TC_LOGIN_04 | Authentication | Login | Login | Login dengan username kosong | Akses halaman login | Kosongkan username; input password; klik Login | /admin123 | Pesan validasi required |  |  | Medium | Medium | Sebelum klik, setelah klik, error message | Sesudah gagal login |  |
| 5 | TC_LOGIN_05 | Authentication | Login | Login | Login dengan password kosong | Akses halaman login | Input username; kosongkan password; klik Login | Admin/ | Pesan validasi required |  |  | Medium | Medium | Sebelum klik, setelah klik, error message | Sesudah gagal login |  |
| 6 | TC_DASH_01 | Dashboard | Home | Navigation | Verifikasi tampilan Dashboard | Login valid | Login valid | Admin/admin123 | Header Dashboard tampil |  |  | High | Critical | Sebelum klik, setelah load, saat berhasil | Sesudah login sukses |  |
| 7 | TC_DASH_02 | Dashboard | Home | Navigation | Verifikasi menu Admin ditampilkan | Login valid | Login valid | Admin/admin123 | Menu Admin visible |  |  | High | High | Sebelum klik, setelah load, saat berhasil | Sesudah login sukses |  |
| 8 | TC_DASH_03 | Authentication | Logout | Logout | Logout dari aplikasi | Login valid | Klik avatar / logout |  | Login kembali dibutuhkan |  |  | High | High | Sebelum klik, sesudah klik, saat berhasil | Sesudah logout |  |
| 9 | TC_NAV_01 | Menu | Navigation | Navigation | Buka menu Admin | Login valid | Klik menu Admin |  | Halaman Admin terbuka |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 10 | TC_NAV_02 | Menu | Navigation | Navigation | Buka menu PIM | Login valid | Klik menu PIM |  | Halaman PIM terbuka |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 11 | TC_NAV_03 | Menu | Navigation | Navigation | Buka menu Leave | Login valid | Klik menu Leave |  | Halaman Leave terbuka |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 12 | TC_FORM_01 | Employee | Add Employee | Form validation | Validasi field required Add Employee | Login valid | Buka Add Employee; klik Save tanpa data |  | Validasi required muncul |  |  | Medium | Medium | Sebelum klik, setelah klik, error message |  |  |
| 13 | TC_FORM_02 | Employee | Add Employee | Form submission | Tambah employee valid | Login valid | Isi form valid; klik Save | Data employee valid | Employee tersimpan |  |  | High | High | Sebelum submit, setelah submit, saat berhasil |  |  |
| 14 | TC_SEARCH_01 | Employee | PIM | Search | Cari employee dengan nama | Login valid | Buka PIM; input nama; klik Search | John Doe | Daftar hasil berisi John Doe |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 15 | TC_SEARCH_02 | Employee | PIM | Search | Cari employee dengan NIK | Login valid | Buka PIM; input NIK; klik Search | 12345 | Data employee muncul |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 16 | TC_FILTER_01 | Reports | Time | Filter | Filter report dengan status | Login valid | Buka Report; pilih status; Apply |  | Hasil difilter |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 17 | TC_USER_01 | Admin | User Management | Add user | Tambah user baru | Login valid | Buka User Management; isi form; Save | Data user valid | User baru ditambahkan |  |  | High | High | Sebelum submit, setelah submit, saat berhasil |  |  |
| 18 | TC_USER_02 | Admin | User Management | Search user | Cari user | Login valid | Buka User Management; input username; Search | Admin | Hasil user ditampilkan |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 19 | TC_USER_03 | Admin | User Management | Delete user | Hapus user | Login valid | Pilih user; klik Delete; Confirm |  | User terhapus dari daftar |  |  | High | High | Sebelum klik, setelah klik, saat berhasil |  |  |
| 20 | TC_PROFILE_01 | My Info | Profile | View profile | Lihat data profil | Login valid | Klik My Info |  | Halaman profil tampil |  |  | Medium | Medium | Sebelum klik, setelah klik, saat berhasil |  |  |
| 21 | TC_PROFILE_02 | My Info | Profile | Edit profile | Edit data profil | Login valid | Klik Edit; update data; Save | Data perubahan valid | Perubahan tersimpan |  |  | Medium | Medium | Sebelum submit, setelah submit, saat berhasil |  |  |
| 22 | TC_PIM_01 | PIM | Employee List | Verify list | Melihat daftar employee | Login valid | Buka PIM > Employee List |  | Employee list muncul |  |  | Medium | Medium | Sebelum klik, setelah load, saat berhasil |  |  |
| 23 | TC_LEAVE_01 | Leave | Assign Leave | Form validation | Validasi assign leave | Login valid | Buka Assign Leave; isi data invalid; Save | Data invalid | Validasi error tampil |  |  | Medium | Medium | Sebelum submit, saat gagal, error message |  |  |
| 24 | TC_LEAVE_02 | Leave | Assign Leave | Assign valid leave | Login valid | Buka Assign Leave; isi data valid; Save | Data valid | Leave berhasil disimpan |  |  | Medium | Medium | Sebelum submit, setelah submit, saat berhasil |  |  |
| 25 | TC_REP_01 | Reports | Dashboard | Generate report | View report summary | Login valid | Buka Report module |  | Report summary tampil |  |  | Low | Low | Sebelum klik, setelah load, saat berhasil |  |  |
| 26 | TC_SECURITY_01 | Security | Password | Change password | Ubah password valid | Login valid | Buka Change Password; isi field; Submit | Data valid | Password berubah |  |  | Medium | Medium | Sebelum submit, setelah submit, saat berhasil |  |  |
| 27 | TC_SYSTEM_01 | System | Notifications | Notification banner | Login valid | Login valid |  | Notification visible |  |  | Low | Low | Setelah load, saat berhasil |  |  |
| 28 | TC_INPUT_01 | Authentication | Login | Input sanitation | Input script injection | Akses halaman login | Input `<script>` pada username |  | Harus ditolak / tidak eksekusi |  |  | High | High | Sebelum klik, setelah klik, error message |  |  |
| 29 | TC_UI_01 | UI | Layout | Visual layout | Halaman login tampil | Akses halaman login |  | Semua elemen tampil |  |  | Low | Low | Sebelum interaksi, saat halaman load |  |  |
| 30 | TC_PERF_01 | Performance | Login | Response time | Kecepatan login | Login valid | Login valid | Admin/admin123 | Login selesai dalam < 5s |  |  | Low | Medium | Sebelum submit, setelah submit, saat berhasil |  |  |

## Screenshot Requirements
- Sebelum klik: ambil screenshot sebelum aksi klik dilakukan.
- Sesudah klik: ambil screenshot segera setelah klik dilakukan.
- Setelah submit: ambil screenshot setelah formulir dikirim.
- Ketika berhasil: ambil screenshot saat layar sukses muncul.
- Ketika gagal: ambil screenshot saat error terjadi.
- Error Message: ambil screenshot pesan error yang ditampilkan.
