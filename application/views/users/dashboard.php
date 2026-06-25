<?= $this->load->view('components/sidebar'); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
</head>
<body>
    <main class='main-content'>

        <!-- Top Header -->
        <header class="top-header">
            <div>
                <h1 class="header-title">Dashboard</h1>
            </div>
            <div class="user-info">
                <div class="user-details">
                    <span class="user-name"><?= $this->session->userdata('nama') ?></span>
                    <span class="user-email"><?= $this->session->userdata('email') ?></span>
                </div>
                <div class="user-avatar">AD</div>
            </div>
        </header>
    
        <div class='content'>

            <!-- Stats -->
            <div class="stats">
                <div class="card">
                    <h3>Total Akun</h3>
                    <p><?= $total ?></p>
                </div>
        
                <div class="card active">
                    <h3>Akun Aktif</h3>
                    <p><?= $active ?></p>
                </div>
        
                <div class="card inactive">
                    <h3>Akun Nonaktif</h3>
                    <p><?= $inactive ?></p>
                </div>
            </div>
        
            <!-- Table -->
            <div class="table-container">
                <h2>Data Pengguna</h2>
        
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach($users as $u): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $u->Nama ?></td>
                                <td><?= $u->Email ?></td>
                                <td><?= $u->Role ?></td>
                                <td><?= $u->Status == 1 ? 'Aktif' : 'Nonaktif' ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>