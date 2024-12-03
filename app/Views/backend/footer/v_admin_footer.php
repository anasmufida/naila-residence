<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('content') ?>
<section class="section">
                    <div class="page-heading">
                        <h2 class="mb-3 lh-sm text-primary"><span class="fas fa-shoe-prints text-primary" style="height: 60px; width: 60px;"></span> <?= $title ?> </h2>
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
                                            <form action="<?= base_url('admin/footer/update') ?>" method="post" class="form form-horizontal">
                                                <div class="form-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Alamat :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="alamat" value="<?= $data_footer['alamat']; ?>" placeholder="Example : Jl . Ayani 2 ...">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-geo-alt-fill"></i>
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
                                                                    <input class="form-control" name="no_telp1" value="<?= $data_footer['no_telp1']; ?>" type="text" placeholder="Example : +6280000000000">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-telephone-outbound-fill"></i>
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
                                                                    <input class="form-control" type="text" name="no_telp2" value="<?= $data_footer['no_telp2']; ?>" placeholder="Example : +6280000000000">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-telephone-outbound-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                     
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Link Ig :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="link_ig" value="<?= $data_footer['link_ig']; ?>" placeholder="Example : https://www.youtube.com/channel/UCXXXXX">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-instagram"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Link Tiktok :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="link_tiktok" value="<?= $data_footer['link_tiktok']; ?>" placeholder="Example : https://www.tiktok.com/@username">
                                                                    <div class="form-control-icon">
                                                                        <i class="fab fa-tiktok"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>  
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Link Youtube :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="link_yt" value="<?= $data_footer['link_yt']; ?>" placeholder="Example : https://www.instagram.com/username">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-youtube"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Link Facebook :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="link_fb" value="<?= $data_footer['link_fb']; ?>" placeholder="Example : https://www.facebook.com/username">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-facebook"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Visi & Misi :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <textarea class="form-control" id="exampleFormControlTextarea1" type="text" name="visi_misi" rows="3"  placeholder="Example : Visi Misi Kami ...."
                                                                    ><?= $data_footer['visi_misi']; ?></textarea>
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-building"></i>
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