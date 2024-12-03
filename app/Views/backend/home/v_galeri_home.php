<?= $this->extend('backend/v_template_backend') ?>
<?= $this->section('content') ?>
           <section class="section">
                    <div class="page-heading">
                        <h2 class="mb-3 lh-sm text-primary"><span class="bi bi-house-door-fill text-primary" style="height: 60px; width: 60px;"></span> <?= $title ?> </h2>
                    </div>
                    <section id="basic-horizontal-layouts">
                        <div class="row match-height">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Form Ubah Data Galeri Home</h4>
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
                                            <form action="<?= base_url('admin/home/galeri/update') ?>" method="post" class="form form-horizontal" enctype="multipart/form-data">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="rumah_depan_Lama" value="<?= $data_galeri['fotorumah_depan']; ?>">
                                                <input type="hidden" name="rumah_halaman_Lama" value="<?= $data_galeri['fotorumah_halaman']; ?>">
                                                <input type="hidden" name="rumah_samping_Lama" value="<?= $data_galeri['fotorumah_samping']; ?>">
                                                <input type="hidden" name="rumah_belakang_Lama" value="<?= $data_galeri['fotorumah_belakang']; ?>">
                                                <input type="hidden" name="perumahan_depan_Lama" value="<?= $data_galeri['fotoperumahan_depan']; ?>">
                                                <input type="hidden" name="perumahan_dalam_Lama" value="<?= $data_galeri['fotoperumahan_dalam']; ?>">
                                                <input type="hidden" name="perumahan_belakang_Lama" value="<?= $data_galeri['fotoperumahan_belakang']; ?>">
                                                <input type="hidden" name="perumahan_keseluruhan_Lama" value="<?= $data_galeri['fotoperumahan_keseluruhan']; ?>">
                                                <div class="form-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Foto Depan Rumah :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri1" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotorumah_depan']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile1">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotorumah_depan" accept="image/*" id="customFile1" onchange="displaySelectedImage(event, 'selectedGaleri1')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Foto Halaman Rumah :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri2" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotorumah_halaman']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile2">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotorumah_halaman" accept="image/*" id="customFile2" onchange="displaySelectedImage(event, 'selectedGaleri2')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Foto Samping Rumah :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri3" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotorumah_samping']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile3">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotorumah_samping" accept="image/*" id="customFile3" onchange="displaySelectedImage(event, 'selectedGaleri3')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Foto Belakang Rumah :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri4" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotorumah_belakang']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile4">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotorumah_belakang" accept="image/*" id="customFile4" onchange="displaySelectedImage(event, 'selectedGaleri4')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Tampak Depan Perumahan :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri5" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotoperumahan_depan']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile5">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotoperumahan_depan" accept="image/*" id="customFile5" onchange="displaySelectedImage(event, 'selectedGaleri5')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Tampak Dalam Perumahan :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri6" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotoperumahan_dalam']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile6">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotoperumahan_dalam" accept="image/*" id="customFile6" onchange="displaySelectedImage(event, 'selectedGaleri6')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Tampak Belakang Perumahan :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri7" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotoperumahan_belakang']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile7">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotoperumahan_belakang" accept="image/*" id="customFile7" onchange="displaySelectedImage(event, 'selectedGaleri7')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Tampak Keseluruhan Perumahan :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedGaleri8" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_galeri['fotoperumahan_keseluruhan']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile8">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none" name="fotoperumahan_keseluruhan" accept="image/*" id="customFile8" onchange="displaySelectedImage(event, 'selectedGaleri8')" />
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
