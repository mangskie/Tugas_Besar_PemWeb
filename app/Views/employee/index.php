<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
  :root{
    --brand:#4f46e5; /* indigo-600 */
    --brand-700:#4338ca; /* indigo-700 */
  }
  .page-bg{ 
    background:
      radial-gradient(900px 600px at 110% 10%, rgba(34,197,94,.15), transparent 60%),
      radial-gradient(900px 900px at -10% 110%, rgba(14,165,233,.14), transparent 60%);
  }
  .card-glass{
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,.9);
    border: 1px solid rgba(0,0,0,.06);
    border-radius: 18px;
    box-shadow: 0 18px 50px rgba(0,0,0,.12);
  }
  .btn-brand{ 
    background: linear-gradient(135deg, var(--brand), var(--brand-700));
    border: 0; color: #fff; font-weight:600; border-radius:12px;
  }
  .btn-brand:hover{ filter:brightness(1.05) }
  .table thead th{ font-weight:700; color:#111827; background:#f8fafc; }
  .badge-soft{ background: #eef2ff; color: var(--brand); font-weight:600 }
  .toolbar{ gap:.5rem }
  @media (max-width: 576px){ .toolbar{ flex-direction:column; align-items:stretch } }
</style>

<div class="container page-bg py-4">
  <div class="card-glass p-3 p-md-4">
    <div class="d-flex align-items-center justify-content-between toolbar mb-3">
      <h5 class="mb-0">Daftar Karyawan</h5>
      <div class="d-flex align-items-center gap-2">
        <input id="tableSearch" type="search" class="form-control" placeholder="Cari nama, posisi, gender" style="border-radius:12px; max-width:260px" />
        <a href="/employee/create" class="btn btn-brand d-flex"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>Fullname</th>
            <th>Position</th>
            <th style="width:140px">Gender</th>
            <th style="width:160px" class="text-end">Action</th>
          </tr>
        </thead>
        <tbody id="empTableBody">
          <?php foreach ($employees as $emp): ?>
            <?php 
              $gender = strtolower(trim($emp['gender'] ?? ''));
              $genderBadge = $gender === 'male' || $gender === 'laki-laki' ? 'bg-primary-subtle text-primary' : ($gender === 'female' || $gender === 'perempuan' ? 'bg-pink text-dark' : 'badge-soft');
            ?>
            <tr>
              <td class="fullname"><?= esc($emp['fullname']) ?></td>
              <td class="position"><?= esc($emp['position']) ?></td>
              <td class="gender">
                <span class="badge <?= $genderBadge ?> rounded-pill px-3 py-2">
                  <?= esc($emp['gender']) ?>
                </span>
              </td>
              <td class="text-end">
                <div class="btn-group" role="group">
                  <a href="/employee/edit/<?= $emp['id'] ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="<?= $emp['id'] ?>">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 small text-muted">
      <div id="rowCount"></div>
      <div>
        <span class="me-1">Tips:</span>
        <span>Gunakan kotak pencarian untuk memfilter cepat.</span>
      </div>
    </div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Bootstrap Icons (optional if already in layout) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

<script>
  // Flash success via SweetAlert (if you still echo CI alert, you can remove it or keep both)
  <?php if (session()->getFlashdata('success')) : ?>
  Swal.fire({
    icon: 'success', title: 'Berhasil', text: '<?= session()->getFlashdata('success') ?>',
    timer: 1600, showConfirmButton: false
  });
  <?php endif; ?>

  // Delete confirmation
  document.addEventListener('click', function(e){
    const btn = e.target.closest('.btn-delete');
    if(!btn) return;
    const id = btn.getAttribute('data-id');
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: 'Data akan dihapus!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#ef4444'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = '/employee/delete/' + id;
      }
    });
  });

  // Simple client-side search filter
  const searchInput = document.getElementById('tableSearch');
  const tbody = document.getElementById('empTableBody');
  const rowCount = document.getElementById('rowCount');

  function updateCount(){
    const total = tbody.querySelectorAll('tr').length;
    const visible = Array.from(tbody.querySelectorAll('tr')).filter(r => r.style.display !== 'none').length;
    rowCount.textContent = visible + ' / ' + total + ' baris tampil';
  }

  function normalize(str){ return (str||'').toString().toLowerCase(); }

  function filterTable(){
    const q = normalize(searchInput.value);
    Array.from(tbody.querySelectorAll('tr')).forEach(tr => {
      const name = normalize(tr.querySelector('.fullname')?.textContent);
      const pos  = normalize(tr.querySelector('.position')?.textContent);
      const gen  = normalize(tr.querySelector('.gender')?.textContent);
      const hit = name.includes(q) || pos.includes(q) || gen.includes(q);
      tr.style.display = hit ? '' : 'none';
    });
    updateCount();
  }

  searchInput?.addEventListener('input', filterTable);
  updateCount();
</script>

<?= $this->endSection() ?>