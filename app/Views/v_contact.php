<div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">Contact Us</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Contact</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($data_contact as  $value) : ?>
            <div class="contact-info">
              <div class="address mt-2">
                <i class="icon-room"></i>
                <h4 class="mb-2">Location:</h4>
                <p><?= $value['alamat']; ?></p>
              </div>

              <div class="open-hours mt-4">
                <i class="icon-clock-o"></i>
                <h4 class="mb-2">Open Hours:</h4>
                <p>
                  Sunday-Saturday:<br/>
                  <?= $value['jam_buka']; ?> AM - <?= $value['jam_tutup']; ?> PM
                </p>
              </div>

              <div class="email mt-4">
                <i class="icon-envelope"></i>
                <h4 class="mb-2">Email:</h4>
                <p><?= $value['email']; ?></p>
              </div>

              <div class="phone mt-4">
                <i class="icon-phone"></i>
                <h4 class="mb-2">Call:</h4>
                <p><a href="https://wa.me/+<?= $value['no_telp_1']; ?>" target="_blank">+<?= $value['no_telp_1']; ?> -Moh Nadin</a></p>
                <p><a href="https://wa.me/+<?= $value['no_telp_2']; ?>" target="_blank">+<?= $value['no_telp_2']; ?> -Ahmat Fauzy</a></p>
              </div>
            </div>
          </div>
          <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
            <iframe src="<?= $value['link_maps']; ?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
