<?= $this->extend('backend/v_template_backend') ?>

<?= $this->section('content') ?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3><?= $title ?></h3>
            </div>
        </div>
    </div>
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
                                    <button class="btn btn-danger btn-sm" onclick="Swal.fire('Berhasil!', 'Ini tes manual', 'success')"> <i class="fa fa-times" aria-hidden="true"></i> Tes SweetAlert</button>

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
        showCancelButton: true,
        confirmButtonText: 'Ya, lanjutkan!',
        cancelButtonText: 'Batal',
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
<?= $this->endSection() ?>