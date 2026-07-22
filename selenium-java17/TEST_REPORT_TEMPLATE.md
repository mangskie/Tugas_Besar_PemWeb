# Contoh Laporan Hasil Testing

## Summary
- Objective: Validasi login dan dashboard OrangeHRM demo.
- Environment: Chrome, QA.
- Test type: Functional regression, automation.

## Jumlah Test
- Total: 30
- Passed: 27
- Failed: 3
- Skipped: 0

## Execution Time
- Start: 2026-07-22 20:00
- End: 2026-07-22 20:20
- Duration: 20 minutes

## Bug List
| ID | Summary | Severity | Priority | Status | Notes |
|----|---------|----------|----------|--------|-------|
| BUG_001 | Login gagal dengan valid credentials | Critical | High | Open | Investigasi environment dan session | 
| BUG_002 | Pesan error tidak muncul untuk username kosong | High | High | Open | Validasi form client-side | 
| BUG_003 | Menu Admin tidak clickable | Medium | Medium | Open | Elemen overlay muncul |

## Recommendation
- Perbaiki handling validasi login.
- Tambahkan shared step login di Testim.
- Jalankan regression penuh setiap sprint.

## Evidence Screenshot
- `test-output/screenshots/*`
- Tangkapan layar sebelum dan sesudah setiap aksi kritis.

## Evidence Video
- `test-output/videos/*`
- Rekaman run setiap test utama.

## Automation Report
- `test-output/reports/AutomationReport.html`

## Manual Report
- `MANUAL_TESTING_GUIDE.md`
