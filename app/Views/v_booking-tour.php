
    <div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-9 text-center mt-5">
                    <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">Booking Tour</h1>
                    <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                        <ol class="breadcrumb text-center justify-content-center">
                            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                            <li class="breadcrumb-item active text-white-50" aria-current="page">Booking Tour</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center mb-4">Pilih Tanggal & Waktu Tour</h2>
                    
                    <!-- Date Picker -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>Pilih Tanggal</h5>
                            <small class="text-muted">Tour tersedia setiap hari dari hari ini hingga 30 hari ke depan</small>
                        </div>
                        <div class="card-body">
                            <input type="text" id="datePicker" class="form-control" placeholder="Pilih tanggal tour">
                        </div>
                    </div>

                    <!-- Time Slots -->
                    <div class="card mb-4" id="timeSlotsCard" style="display: none;">
                        <div class="card-header">
                            <h5>Pilih Waktu Tour</h5>
                            <small class="text-muted">Pilih salah satu slot waktu yang tersedia</small>
                        </div>
                        <div class="card-body" id="timeSlots">
                            <!-- Time slots akan dimuat via AJAX -->
                        </div>
                    </div>

                    <!-- Booking Form -->
                    <div class="card booking-form" id="bookingForm">
                        <div class="card-header">
                            <h5>Data Booking</h5>
                        </div>
                        <div class="card-body">
                            <form id="bookingFormData">
                                <input type="hidden" id="booking_date" name="booking_date">
                                <input type="hidden" id="booking_time_start" name="booking_time_start">
                                <input type="hidden" id="booking_time_end" name="booking_time_end">
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="customer_name" class="form-label">Nama Lengkap *</label>
                                            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="customer_phone" class="form-label">Nomor WhatsApp *</label>
                                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" 
                                                   placeholder="628xxxxxxxxx" pattern="628[0-9]{8,12}" required>
                                            <small class="text-muted">Format: 628xxxxxxxxx (dimulai dengan 628)</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="customer_email" class="form-label">Email (Opsional)</label>
                                    <input type="email" class="form-control" id="customer_email" name="customer_email">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" 
                                              placeholder="Tambahkan catatan khusus jika ada"></textarea>
                                </div>
                                
                                <div class="alert alert-info">
                                    <strong>Detail Booking:</strong><br>
                                    <span id="booking-summary"></span>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100">Konfirmasi Booking</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
  