<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('content') ?>
           <section class="section">
                    <div class="page-heading">
                        <h2 class="mb-0 lh-sm text-primary"><span class="bi bi-person-lines-fill text-primary" style="height: 70px; width: 60px;"></span> <?= $title ?></h2>
                    </div>
                    <section id="basic-horizontal-layouts">
                        <div class="row match-height">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Form Ubah Data Footer</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <?php
                                            if (session()->get('error')) {
                                                echo "<div class= 'alert alert-light-danger color-danger' role='alert'>" . session()->get('error') . "</div>";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form action="<?= base_url('admin/contact/update') ?>" method="post" class="form form-horizontal">
                                                <div class="form-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Alamat :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="alamat" value="<?= $data_contact['alamat']; ?>" placeholder="Contoh : Jl . Ayani 2 ...">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-geo-alt-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Nama Admin 1 :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="nama_admin1" value="<?= $data_contact['nama_admin1']; ?>" placeholder="Contoh :  Agus">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-person-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>No Telp Admin 1 :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" name="no_telp_1" value="<?= $data_contact['no_telp_1']; ?>" type="text" placeholder="Contoh : +6280000000000">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-telephone-outbound-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Nama Admin 2 :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="nama_admin2" value="<?= $data_contact['nama_admin2']; ?>" placeholder="Contoh :  Agus">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-people-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>No Telp Admin 2 :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="no_telp_2" value="<?= $data_contact['no_telp_2']; ?>" placeholder="Contoh : +6280000000000">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-telephone-outbound-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                     
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Jam Buka Kantor :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="time" step="2" name="jam_buka" value="<?= $data_contact['jam_buka']; ?>" >
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-clock"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Jam Tutup Kantor :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="time" step="2" name="jam_tutup" value="<?= $data_contact['jam_tutup']; ?>" >
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-clock"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>  
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Email Kantor :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="email" name="email" value="<?= $data_contact['email']; ?>" placeholder="Contoh : exampla@gmail.com">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-envelope"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Link Google Maps :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                        <textarea class="form-control" id="exampleFormControlTextarea1" type="text" name="link_maps" rows="3"  placeholder="Contoh : https://www.google.com/maps/embed?"
                                                                        ><?= $data_contact['link_maps']; ?></textarea>
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-map-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 d-flex justify-content-end mt-3">
                                                            <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                                            <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </section>
            </section>
<?= $this->endSection() ?>        