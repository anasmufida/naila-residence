<div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-9 text-center mt-5">
                <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">Booking Berhasil!</h1>
            </div>
        </div>
    </div>
</div>

<div class="section">
    <div class="container">
        <div class="success-card">
            <div class="p-4 p-md-5">
                <!-- Success Icon -->
                <div class="text-center">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <h1 class="success-title">Booking Tour Berhasil!</h1>
                </div>
                
                <!-- Detail Booking -->
                <div class="detail-section">
                    <h4 class="detail-title">Detail Booking Anda:</h4>
                    
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Nama:</span>
                            <span class="detail-value"><?= esc($booking['customer_name']) ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Telepon:</span>
                            <span class="detail-value"><?= esc($booking['customer_phone']) ?></span>
                        </div>
                        <?php if ($booking['customer_email']): ?>
                        <div class="detail-item">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?= esc($booking['customer_email']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="detail-item">
                            <span class="detail-label">Tanggal:</span>
                            <span class="detail-value"><?= date('d/m/Y', strtotime($booking['booking_date'])) ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Waktu:</span>
                            <span class="detail-value"><?= $booking['booking_time_start'] ?> - <?= $booking['booking_time_end'] ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value">
                                <span class="status-badge"><?= esc(['pending' => 'Menunggu Review', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$booking['status']]) ?></span>
                            </span>
                        </div>
                    </div>
                    
                    <?php if ($booking['notes']): ?>
                    <div class="notes-section">
                        <span class="detail-label">Catatan:</span>
                        <span class="detail-value"><?= esc($booking['notes']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($booking['status'] === 'pending'): ?>
                <div class="waiting-alert">
                    <div class="waiting-content">
                        <div class="waiting-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="waiting-text">
                            <h6>Sedang Menunggu Review Admin</h6>
                            <p>Tim kami akan meninjau booking Anda dan mengirimkan konfirmasi melalui WhatsApp dalam 1x24 jam.</p>
                        </div>
                    </div>
                </div>
                
                <?php endif; ?>
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="<?= base_url('/') ?>" class="btn btn-primary-luxury btn-luxury">
                        <i class="fas fa-home me-2"></i>
                        Kembali ke Beranda
                    </a>
                    <a href="<?= base_url('contact') ?>" class="btn btn-outline-luxury btn-luxury">
                        <i class="fas fa-phone me-2"></i>
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>