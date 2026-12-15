

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Kegiatan - SIMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/sima.css?v=6') ?>" rel="stylesheet">
</head>

<body>

<!-- SIDEBAR -->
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

<!-- KONTEN UTAMA -->
<div class="sima-main">

    <div class="sima-topbar">
        <h5 class="fw-bold mb-0">Edit Kegiatan</h5>
    </div>

    <div class="mb-4">
        <h2 class="sima-page-title">Edit Data Kegiatan</h2>
        <p class="text-muted">
            Perbarui informasi kegiatan mahasiswa.
        </p>
    </div>

    <div class="sima-form-card">

        <h5 class="fw-bold mb-4">Formulir Edit Kegiatan</h5>

        <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

        <?php if (isset($error_upload)): ?>
            <div class="alert alert-danger">
                <?= $error_upload ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('kegiatan/update/'.$kegiatan->id_kegiatan) ?>"
              method="post"
              enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Nama Kegiatan</label>
                <input type="text"
                    name="nama_kegiatan"
                    class="form-control"
                    value="<?= html_escape(set_value('nama_kegiatan', $kegiatan->nama_kegiatan)) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date"
                    name="tanggal"
                    class="form-control"
                    value="<?= html_escape(set_value('tanggal', $kegiatan->tanggal)) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text"
                    name="lokasi"
                    class="form-control"
                    value="<?= html_escape(set_value('lokasi', $kegiatan->lokasi)) ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control"
                    rows="4"
                    required><?= html_escape(set_value('deskripsi', $kegiatan->deskripsi)) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>

                <select name="status" class="form-select" required>

                    <option value="Aktif"
                        <?= set_select('status', 'Aktif', $kegiatan->status == 'Aktif') ?>>
                        Aktif
                    </option>

                    <option value="Selesai"
                        <?= set_select('status', 'Selesai', $kegiatan->status == 'Selesai') ?>>
                        Selesai
                    </option>

                    <option value="Ditunda"
                        <?= set_select('status', 'Ditunda', $kegiatan->status == 'Ditunda') ?>>
                        Ditunda
                    </option>

                </select>
            </div>

            <!-- FOTO LAMA -->
            <div class="mb-4">
                <label class="form-label fw-bold">Foto Kegiatan Saat Ini</label>
                <br>

                <?php if (!empty($kegiatan->foto)): ?>

                    <img src="<?= base_url('assets/uploads/kegiatan/'.$kegiatan->foto) ?>"
                         alt="Foto Kegiatan"
                         style="width: 220px; height: 150px; object-fit: cover; border-radius: 10px;">

                <?php else: ?>

                    <p class="text-muted">Belum ada foto kegiatan.</p>

                <?php endif; ?>
            </div>

            <!-- GANTI FOTO -->
            <div class="mb-4">
                <label class="form-label">Ganti Foto Kegiatan (Opsional)</label>

                <input type="file"
                       name="foto"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp">

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </small>
            </div>

            <button type="submit" class="btn-lavender">
                Simpan Perubahan
            </button>

            <a href="<?= site_url('kegiatan') ?>"
                class="btn btn-secondary ms-2">
                Kembali
            </a>

        </form>

    </div>

    <div class="sima-footer">
        © 2026 SIMA - Sistem Informasi Kegiatan Mahasiswa
    </div>

</div>

</body>
</html>
