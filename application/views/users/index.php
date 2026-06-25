<?= $this->load->view('components/sidebar'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('assets/css/index.css') ?>">
    <title>Document</title>
</head>
<body>
    <main class="main-content">
         <!-- Top Header -->
        <header class="top-header">
            <div>
                <h1 class="header-title">Manajemen Pengguna</h1>
            </div>
            <div class="user-info">
                <div class="user-details">
                    <span class="user-name"><?= $this->session->userdata('nama') ?></span>
                    <span class="user-email"><?= $this->session->userdata('email') ?></span>
                </div>
                <div class="user-avatar">AD</div>
            </div>
        </header>

        <div class="content">
            <div class="content-wrapper">

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-error"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>
                <!-- Toolbar -->
                <div class="toolbar-container">
                    <div class="action-buttons">
                        <button class="btn-dark" onclick="openAddModal()">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                </div>
    
                <!-- Table -->
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th width="50px">ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php $no = 1; ?>
                            <?php foreach($users as $u): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $u->Nama ?></td>
                                    <td><?= $u->Email ?></td>
                                    <td><?= $u->Role ?></td>
                                    <td><?= $u->Status == 1 ? 'Aktif' : 'Nonaktif' ?></td>
                                    <td class="aksi">
                                        <button class="btn-action edit"
                                            onclick="openEditModal(
                                                '<?= $u->id ?>',
                                                '<?= $u->Nama ?>',
                                                '<?= $u->Email ?>',
                                                '<?= $u->Role ?>',
                                                '<?= $u->Status ?>'
                                            )">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <a href="<?= base_url('users/delete/'.$u->id) ?>" 
                                            class="btn-action delete"
                                            title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <script>
        const BASE_URL = "<?= base_url() ?>";
    </script>
    <script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>

<!-- Modal -->
<div class="modal" id="dataModalAdd">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Tambah Pengguna</h3>
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="userForm" method="POST" action="<?= base_url('users/store'); ?>" enctype="multipart/form-data">
                <input type="hidden" name="id" id="userId">
                <div class="form-group">
                    <label for="namaInput">Nama</label>
                    <input type="text" id="namaInput" name="name" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="emailInput">Email</label>
                    <input type="email" id="emailInput" name="email" placeholder="contoh@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="passwordInput" name="password">
                    <p class="text-warning" id="passwordNote" style="display:none;">
                        Kosongkan jika tidak ingin mengubah password
                    </p>
                </div>

                <div class="form-group">
                    <label for="roleInput">Role</label>
                    <select id="roleInput" name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="Admin">Admin</option>
                        <option value="Guru">Guru</option>
                        <option value="Orang Tua">Orang Tua</option>
                        <option value="Siswa">Siswa</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="statusInput">Status</label>
                    <select id="statusInput" name="status" required>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fileToUpload">Pilih gambar </label>
                    <input type="file" id="fileToUpload" name="fileToUpload" accept="image/*">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <input class="btn btn-primary" type="submit" value="Simpan"></input>
                </div>
            </form>
        </div>
    </div>
</div>
</html>