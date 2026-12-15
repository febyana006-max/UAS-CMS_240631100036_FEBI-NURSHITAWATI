

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Kegiatan - SIMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/sima.css?v=4') ?>" rel="stylesheet">

    <style>
        .foto-admin {
            width: 90px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="sima-sidebar">

    <div class="sima-brand">
        SI<span>MA</span>
    </div>

    <div class="sima-menu-title">MENU UTAMA</div>

    <a href="<?= site_url('home') ?>">
        🏠 &nbsp; Dashboard
    </a>

    <a href="<?= site_url('kegiatan') ?>" class="active">
        📅 &nbsp; Data Kegiatan
    </a>

    <div class="sima-menu-title">INFORMASI</div>

    <a href="<?= site_url('home') ?>">
        ℹ️ &nbsp; Tentang Aplikasi
    </a>

</div>

<div class="sima-main">

    <div class="sima-topbar d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Data Kegiatan</h5>
        <span>Selamat Datang di SIMA 💜</span>
    </div>

    <div class="mb-4">
        <h2 class="sima-page-title">Data Kegiatan Mahasiswa</h2>
        <p class="text-muted">
            Kelola seluruh informasi kegiatan mahasiswa.
        </p>
    </div>

    <?php if ($this->session->flashdata('pesan')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= html_escape($this->session->flashdata('pesan')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="sima-table-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Daftar Kegiatan</h5>

            <a href="<?= site_url('kegiatan/tambah') ?>" class="btn-lavender">
                + Tambah Kegiatan
            </a>
        </div>

        <div class="table-responsive">

            <table class="sima-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($kegiatan)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($kegiatan as $k): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <?php if (!empty($k->foto) &&
                                file_exists(FCPATH . 'assets/uploads/kegiatan/' . $k->foto)): ?>

                                <img
                                    src="<?= base_url('assets/uploads/kegiatan/' . $k->foto) ?>"
                                    class="foto-admin"
                                    alt="Foto Kegiatan">

                            <?php else: ?>

                                <span class="text-muted">Belum ada foto</span>

                            <?php endif; ?>
                        </td>

                        <td>
                            <strong>
                                <?= html_escape($k->nama_kegiatan) ?>
                            </strong>
                        </td>

                        <td><?= html_escape($k->tanggal) ?></td>

                        <td><?= html_escape($k->lokasi) ?></td>

                        <td><?= html_escape($k->deskripsi) ?></td>

                        <td>
                            <span class="sima-status">
                                <?= html_escape($k->status) ?>
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="<?= site_url('kegiatan/edit/'.$k->id_kegiatan) ?>"
                                   class="btn btn-sm btn-edit">
                                    Edit
                                </a>

                                <a href="<?= site_url('kegiatan/hapus/'.$k->id_kegiatan) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                    Hapus
                                </a>

                            </div>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center py-4">
                            Belum ada data kegiatan.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="sima-footer">
        © 2026 SIMA - Sistem Informasi Kegiatan Mahasiswa
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
