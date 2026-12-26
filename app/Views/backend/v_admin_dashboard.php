<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('content') ?>
           <section class="section">
                    <!-- <div class="page-heading">
                        <h2 class="mb-0 lh-sm text-primary"><span class="bi bi-house-door-fill text-primary" style="height: 70px; width: 60px;"></span> <?= $title ?></h2>
                    </div> -->
                    
                <div class="card-body py-5 px-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="<?= base_url('backEnd_template') ?>/assets/foto_user/<?= $data_admin['foto_user']; ?>" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">Nama : <?= $data_admin['nama_user']; ?></h5>
                            <h6 class="text-muted mb-0">Username :  <?= $data_admin['username']; ?></h6>
                        </div>
                    </div>
                </div>
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldShow"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Website Views</h6>
                                    <h6 class="font-extrabold mb-0">112.000</h6>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card"> 
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldProfile"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Cta Click</h6>
                                    <h6 class="font-extrabold mb-0">18.000</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldAdd-User"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Following</h6>
                                    <h6 class="font-extrabold mb-0">80.000</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldBookmark"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Saved Post</h6>
                                    <h6 class="font-extrabold mb-0">112</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-heading">
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Daftar Booking Tour</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="table1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Customer</th>
                                            <th>Telepon</th>
                                            <th>Tanggal Tour</th>
                                            <th>Waktu</th>
                                            <th>Status</th>
                                            <th>Tanggal Booking</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; foreach ($bookings as $booking): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= esc($booking['customer_name']) ?></td>
                                            <td><?= esc($booking['customer_phone']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($booking['booking_date'])) ?></td>
                                            <td><?= $booking['booking_time_start'] ?> - <?= $booking['booking_time_end'] ?></td>
                                            <td>
                                                <?php 
                                                $badgeClass = '';
                                                switch($booking['status']) {
                                                    case 'pending': $badgeClass = 'bg-light-warning'; break;
                                                    case 'approved': $badgeClass = 'badge bg-light-success'; break;
                                                    case 'rejected': $badgeClass = 'badge bg-light-danger'; break;
                                                }
                                                ?>
                                                <span class="badge <?= $badgeClass ?>"><?= ucfirst($booking['status']) ?></span>
                                            </td>
                                            <td><?= date('d/m/Y H:i', strtotime($booking['created_at'])) ?></td>
                                            <td>
                                                <?php if ($booking['status'] === 'pending'): ?>
                                                <button class="btn btn-success btn-sm" onclick="updateStatus(<?= $booking['id'] ?>, 'approved')"><i class="fa fa-check" aria-hidden="true"></i> Setujui</button>
                                                <button class="btn btn-danger btn-sm" onclick="updateStatus(<?= $booking['id'] ?>, 'rejected')"><i class="fa fa-times" aria-hidden="true"></i> Tolak</button>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
            function updateStatus(id, status) {
            const statusText = status === 'approved' ? 'menyetujui' : 'menolak';

            Swal.fire({
                title: `Yakin ingin ${statusText} booking ini?`,
                icon: 'question',
                type: "warning",
                showCancelButton: true,
                confirmButtonText: 'Ya, setujui!',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn-confirm',
                    cancelButton: 'btn-cancel'
                },
                buttonsStyling: false
                
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url('admin/booking-tour/update-status') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: `id=${id}&status=${status}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message,
                                customClass: {
                                    confirmButton: 'btn-confirm',
                                },
                                buttonsStyling: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message || 'Gagal mengupdate status',
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: 'Terjadi kesalahan pada server atau jaringan.',
                        });
                    });
                }
            });
            }
            </script>
        </section>
<?= $this->endSection() ?>        