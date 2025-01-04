<div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
        <div class="container">
          <div class="row justify-content-center align-items-center">
            <div class="col-lg-9 text-center mt-5">
              <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">Price</h1>
              <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
                <ol class="breadcrumb text-center justify-content-center">
                  <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                  <li class="breadcrumb-item active text-white-50" aria-current="page">Price</li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>

      <div class="section mt-5">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-5">
              <h2 class="font-weight-bold heading mb-5">Harga Rumah Siap Huni Tipe 65</h2>
            </div>
          </div>
          <div class="row justify-content-center mb-5">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
              <img src="<?= base_url('web_naila_residence') ?>/images/<?= $data_price_image['image_price_1']; ?>" loading="lazy" alt="Image Price 1" class="img-fluid-price" />
            </div>
            <div class="col-md-4 mt-lg-5" data-aos="fade-up" data-aos-delay="100">
              <img src="<?= base_url('web_naila_residence') ?>/images/<?= $data_price_image['image_price_2']; ?>" loading="lazy" alt="Image Price 2" class="img-fluid-price" />
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
              <img src="<?= base_url('web_naila_residence') ?>/images/<?= $data_price_image['image_price_3']; ?>" loading="lazy" alt="Image Price 3" class="img-fluid-price" />
            </div>          
            <div class="col-lg-5 plist mt-5">
                  <div class="itemplist">
                    <div class="innerplist">
                        <h3><?= $data_card_one['judul_card']; ?></h3>
                        <h5><?= $data_card_one['deskripsi']; ?></h5>
                        <h3 class="mt-2" style="font-size: 20px;">Harga Cash</h3>
                          <b>Rp<?= format_rupiah($data_card_one['harga_cash']); ?></b>
                        <h3 class="mt-2" style="font-size: 20px;">Harga Kredit/KPR</h3>
                          <b>Rp <?= format_rupiah($data_card_one['harga_kredit']); ?></b>
                        <ul>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Tersedia<span ><?= $data_card_one['rumah_tersedia']; ?> unit</span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Luas Tanah<span><?= $data_card_one['luas_tanah']; ?> M<sup>2</sup></span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Luas Bangunan<span><?= $data_card_one['luas_bangunan'] ?>M<sup>2</sup></span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Payment Cash<span>Cash/Cashless</span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Payment KPR<span>Semua Bank</span></li>
                            <li><img src="<?= base_url('web_naila_residence') ?>/images/logo-btn-syariah.png" loading="lazy" width="150px" height="37px"/><span>                     
                              <div class="text-lg-end mt-1">
                                <a href="<?= base_url('kpr') ?>" class="btn btn-warning text-white py-2 px-3">Lihat Simulasi KPR Btn Syariah</a>
                              </div>  
                              </span>
                            </li>
                        </ul>
                          <div class="actplist">
                              <span >Tertarik dengan tipe ini ?</span>
                              <a href="https://wa.me/<?= $data_card_one['no_telp']; ?>" class="btn-primary" target="_blank"><i class="fab fa-whatsapp"></i> Booking Sekarang</a>
                          </div>
                    </div>
                </div>
            </div>           
             <div class="col-lg-5 plist mt-5">
                  <div class="itemplist">
                    <div class="innerplist">
                        <h3><?= $data_card_two['judul_card']; ?></h3>
                        <h5><?= $data_card_two['deskripsi']; ?></h5>
                        <h3 class="mt-2" style="font-size: 20px;">Harga Cash</h3>
                         <b>Rp<?= format_rupiah($data_card_two['harga_cash']); ?></b>
                        <h3 class="mt-2" style="font-size: 20px;">Harga Kredit/KPR</h3>
                          <b>Rp <?= format_rupiah($data_card_two['harga_kredit']); ?></b>
                        <ul>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Tersedia<span ><?= $data_card_two['rumah_tersedia']; ?> unit</span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Luas Tanah<span><?= $data_card_two['luas_tanah']; ?> M<sup>2</sup></span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Luas Bangunan<span><?= $data_card_two['luas_bangunan']; ?> M<sup>2</sup></span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Payment Cash<span>Cash/Cashless</span></li>
                            <li><svg width="16" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                              Payment KPR<span>Semua Bank</span></li>
                            <li>
                              <img src="<?= base_url('web_naila_residence') ?>/images/logo-btn-syariah.png" loading="lazy" width="150px" height="37px"/><span>                     
                              <div class="text-lg-end mt-1">
                                <a href="<?= base_url('kpr') ?>" class="btn btn-warning text-white py-2 px-3">Lihat Simulasi KPR Btn Syariah</a>
                              </div>  
                              </span>
                            </li>
                        </ul>
                          <div class="actplist">
                              <span >Tertarik dengan tipe ini ?</span>
                              <a href="https://wa.me/<?= $data_card_two['no_telp']; ?>" class="btn-primary" target="_blank"><i class="fab fa-whatsapp"></i> Booking Sekarang</a>
                          </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
      </div>