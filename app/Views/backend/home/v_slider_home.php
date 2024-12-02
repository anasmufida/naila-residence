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
                                        <h4 class="card-title">Ubah Data Slider Image Home</h4>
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
                                            <form action="<?= base_url('admin/home/slider/update') ?>" method="post" class="form form-horizontal" enctype="multipart/form-data">
                                                <?= csrf_field(); ?>
                                                <input type="hidden" name="image_slider_1Lama" value="<?= $data_slider['image_slider_1']; ?>">
                                                <input type="hidden" name="image_slider_2Lama" value="<?= $data_slider['image_slider_2']; ?>">
                                                <input type="hidden" name="image_slider_3Lama" value="<?= $data_slider['image_slider_3']; ?>">
                                                <div class="form-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="first-name-horizontal-icon"><b>Image Slider 1 :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedSlider1" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_slider['image_slider_1']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile1">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none <?= ($validation->hasError('image_slider_1')) ? 'is-invalid' : ''; ?>" name="image_slider_1" accept="image/*" id="customFile1" onchange="displaySelectedImage(event, 'selectedSlider1')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4">
                                                            <label for="email-horizontal-icon"><b>Image Slider 2 :</b></label>
                                                        </div>
                                                        <div class="col-md-8 mb-3">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedSlider2" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_slider['image_slider_2']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile2">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none <?= ($validation->hasError('image_slider_2')) ? 'is-invalid' : ''; ?>" name="image_slider_2" accept="image/*" id="customFile2" onchange="displaySelectedImage(event, 'selectedSlider2')" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="col-md-4 mb-3">
                                                            <label for="contact-info-horizontal-icon"><b>Image Slider 3 :</b></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="mb-4 d-flex justify-content-center">
                                                                <img id="selectedSlider3" src="<?= base_url('web_naila_residence') ?>/images_tes/<?= $data_slider['image_slider_3']; ?>"
                                                                alt="example placeholder" style="width: 300px;" />
                                                            </div>
                                                            <div class="d-flex justify-content-center">
                                                                <div data-mdb-ripple-init class="btn btn-primary btn-rounded">
                                                                    <label class="form-label text-white m-1" for="customFile3">Ubah Gambar</label>
                                                                    <input type="file" class="form-control d-none <?= ($validation->hasError('image_slider_3')) ? 'is-invalid' : ''; ?>" name="image_slider_3" accept="image/*" id="customFile3" onchange="displaySelectedImage(event, 'selectedSlider3')" />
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
