<div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">Contact Us</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Contact</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="container">
          <iframe src="<?= $data_contact['link_maps']; ?>" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

    <div class="section">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-info">
              <div class="address mt-2">
                <i class="icon-room"></i>
                <h4 class="mb-2">Location:</h4>
                <p><?= $data_contact['alamat']; ?></p>
              </div>

              <div class="open-hours mt-4">
                <i class="icon-clock-o"></i>
                <h4 class="mb-2">Open Hours:</h4>
                <p>
                  Sunday-Saturday:<br/>
                  <?= $data_contact['jam_buka']; ?> AM - <?= $data_contact['jam_tutup']; ?> PM
                </p>
              </div>

              <div class="email mt-4">
                <i class="icon-envelope"></i>
                <h4 class="mb-2">Email:</h4>
                <p><?= $data_contact['email']; ?></p>
              </div>

              <div class="phone mt-4">
                <i class="icon-phone"></i>
                <h4 class="mb-2">Call:</h4>
                <p><a href="https://wa.me/<?= $data_contact['no_telp_1']; ?>" target="_blank"><?= $data_contact['no_telp_1']; ?> - <?= $data_contact['nama_admin1']; ?></a></p>
                <p><a href="https://wa.me/<?= $data_contact['no_telp_2']; ?>" target="_blank"><?= $data_contact['no_telp_2']; ?> - <?= $data_contact['nama_admin2']; ?></a></p>
              </div>
            </div>
          </div>
          <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
            <form action="<?= base_url('/') ?>">
              <div class="row">
                <div class="col-6 mb-3">
                  <input type="text" class="form-control" placeholder="Your Name"/>
                </div>
                <div class="col-6 mb-3">
                  <input type="email" class="form-control" placeholder="Your Email"/>
                </div>
                <div class="col-12 mb-3">
                  <input type="text" class="form-control" placeholder="Subject"/>
                </div>
                <div class="col-12 mb-3">
                  <textarea name="" id="" cols="30" rows="7" class="form-control"placeholder="Message"></textarea>
                </div>

                <div class="col-12">
                  <input type="submit" value="Send Message" class="btn btn-primary"/>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
   
