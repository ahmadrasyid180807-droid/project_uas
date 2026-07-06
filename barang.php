<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Barang | Inventaris Laboratorium</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar">
      <a class="sidebar-brand" href="dashboard.html">
        <span><i class="bi bi-box-seam"></i></span><strong>LabInv</strong>
      </a>
      <nav class="nav flex-column gap-1">
        <a class="nav-link " href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link active" href="barang.php"><i class="bi bi-boxes"></i> Data Barang</a>
        <a class="nav-link" href="form-barang.php"><i class="bi bi-plus-circle"></i> Tambah Barang</a>
        <a class="nav-link" href="#"><i class="bi bi-box-arrow-left"></i> Keluar</a>
      </nav>
    </aside>

    <main class="content">
      <header class="topbar">
        <div>
          <p class="eyebrow mb-1">CRUD Barang</p>
          <h1 class="page-title">Data Barang Laboratorium</h1>
        </div>
        <a href="form-barang.html" class="btn btn-primary">
          <i class="bi bi-plus-lg me-2"></i>Tambah Barang
        </a>
      </header>

      <section class="panel mb-4">
        <form action="barang.html" method="get" class="row g-3 align-items-end">
          <div class="col-md-5">
            <label class="form-label">Pencarian Barang</label>
            <input type="search" name="q" class="form-control" placeholder="Cari kode atau nama barang">
          </div>
          <div class="col-md-3">
            <label class="form-label">Filter Kondisi</label>
            <select name="kondisi" class="form-select">
              <option value="">Semua Kondisi</option>
              <option>Baik</option>
              <option>Rusak Ringan</option>
              <option>Rusak Berat</option>
              <option>Hilang</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Stok Minimal</label>
            <input type="number" name="stok_min" class="form-control" min="0" placeholder="0">
          </div>
          <div class="col-md-2 d-grid">
            <button class="btn btn-dark" type="submit">Terapkan</button>
          </div>
        </form>
      </section>

      <section class="panel">
        <div class="panel-header">
          <div>
            <h2>Daftar Barang</h2>
            <p>Template tampilan untuk membaca, mengubah, dan menghapus data barang.</p>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Lokasi</th>
                <th>Jumlah</th><th>Kondisi</th><th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>LAB-001</td><td>Mikroskop Binokuler</td><td>Alat Praktikum</td><td>Lab Biologi</td>
                <td>2</td><td><span class="badge text-bg-success">Baik</span></td>
                <td class="text-end">
                  <a href="form-barang.html" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                  <a href="barang.html" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
              <tr>
                <td>LAB-031</td><td>Power Supply DC</td><td>Elektronik</td><td>Lab Fisika</td>
                <td>4</td><td><span class="badge text-bg-warning">Rusak Ringan</span></td>
                <td class="text-end">
                  <a href="form-barang.html" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                  <a href="barang.html" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
</body>
</html>