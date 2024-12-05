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
                                            <form action="<?= base_url('admin/price/cardOne/update') ?>" method="post" class="form form-horizontal">
                                                <div class="form-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Judul Price Card :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="judul_card" value="<?= $data_card_one['judul_card']; ?>" 
                                                                    placeholder="Contoh : Rumah Tipe 45">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-house-door-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Harga Cash :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group ">
                                                                <div class="position-relative">
                                                                    <div class="input-group">  
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input class="form-control" type="text" name="harga_cash" id="rupiah1" value="<?= format_rupiah($data_card_one['harga_cash']); ?>"  
                                                                        placeholder="Contoh : 400.000.000 , Rp Otomatis Terisi">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Harga Kredit :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group ">
                                                                <div class="position-relative">
                                                                    <div class="input-group">  
                                                                        <span class="input-group-text">Rp</span>
                                                                        <input class="form-control" type="text" id="rupiah2" name="harga_kredit" value="<?= format_rupiah($data_card_one['harga_kredit']); ?>" 
                                                                        placeholder="Contoh : 420.000.000 , Rp Otomatis Terisi">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                     
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Rumah Tersedia :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group ">
                                                                <div class="position-relative">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">Unit</span>
                                                                        <input class="form-control" type="text" name="rumah_tersedia" value="<?= $data_card_one['rumah_tersedia']; ?>" 
                                                                        placeholder="Contoh : 10, Unit Otomatis Terisi">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                        
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Luas Tanah :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <div class="position-relative">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">M<sup>2</sup></span>   
                                                                        <input class="form-control" type="number" name="luas_tanah" value="<?= $data_card_one['luas_tanah']; ?>" 
                                                                        placeholder="Contoh : 100 , m2 Otomatis Terisi">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>  
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Luas Bangunan :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group ">
                                                                <div class="position-relative">
                                                                    <div class="input-group">
                                                                        <span class="input-group-text">M <sup>2</sup></span>   
                                                                        <input class="form-control" type="number" name="luas_bangunan" value="<?= $data_card_one['luas_bangunan']; ?>" 
                                                                        placeholder="Contoh : 70 , m2 Otomatis Terisi">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>   
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>No Telp Admin :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="no_telp" value="<?= $data_card_one['no_telp']; ?>" placeholder="Contoh : +6280000000000">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-telephone-outbound-fill"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>                                                      
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Deskripsi :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group has-icon-left">
                                                                <div class="position-relative">
                                                                    <input class="form-control" type="text" name="deskripsi" value="<?= $data_card_one['deskripsi']; ?>"  placeholder="Contoh : Rumah Bagian...">
                                                                    <div class="form-control-icon">
                                                                        <i class="bi bi-list-check"></i>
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