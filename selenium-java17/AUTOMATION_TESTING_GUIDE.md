# Automation Testing Guide

## Project Setup
1. Pastikan Java 17 dan Maven telah terpasang.
2. Buka direktori `selenium-java17`.
3. Jalankan `mvn clean test`.

## Struktur Proyek
- `src/main/java/base` - driver dan hook.
- `src/main/java/pages` - Page Object Model.
- `src/main/java/utils` - utilitas umum.
- `src/test/java/tests` - kelas test.
- `src/test/java/runners` - test suite.
- `src/test/resources` - konfigurasi dan data.

## Test Execution
- Execution: `mvn clean test`
- Report HTML: `test-output/reports/AutomationReport.html`
- Screenshots: `test-output/screenshots`
- Video: `test-output/videos`
- Logs: `logs/automation.log`

## Report Generation
- ExtentReports menyimpan hasil ke `test-output/reports/AutomationReport.html`.
- Screenshot otomatis ditambahkan pada PASS/FAIL di report.

## Video Recording
- Perekaman dimulai sebelum browser dibuka melalui `VideoRecorderUtils.startRecording`.
- Perekaman berhenti di `VideoRecorderUtils.stopRecording` setelah tes selesai.
- Video disimpan di `test-output/videos`.

## GitHub Integration
- Commit `pom.xml`, `src/`, `README.md`, dan dokumentasi.
- Setup CI untuk menjalankan `mvn clean test` saat push.

## Jenkins Integration
- Buat Jenkins pipeline dengan langkah:
  1. Checkout repository.
  2. Jalankan `mvn clean test`.
  3. Publish laporan HTML dari `test-output/reports`.
  4. Archive artifacts: `test-output/screenshots`, `test-output/videos`, `logs/automation.log`.

## Best Practices
- Gunakan Page Object Model untuk memisahkan locator dan logika.
- Terapkan explicit wait untuk setiap aksi element.
- Simpan data uji di Excel untuk data-driven testing.
- Ambil screenshot di setiap langkah penting.
- Gunakan logging terpusat untuk audit.
- Jadikan tes bersih, konsisten, dan mudah diperluas.
