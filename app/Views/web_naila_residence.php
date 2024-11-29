<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Naila Residence</title>
    <link rel="icon"  type="image/png" href="<?= base_url('web_naila_residence') ?>/images/logo-web.png" />

    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap5" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <!-- libary flaticon CSS -->
    <link rel="stylesheet" href="fonts/icomoon/style.css" />
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css" />
     <!-- libary tiny slider CSS -->
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/css/tiny-slider.css" />
    
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/css/aos.css" />
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/css/style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- my CSS -->
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/css/custom.css">
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/css/app.css">
    <!-- Lightbox library CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet" />
    <!-- Library pannellumm 360 css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
    <!-- Library pannellum 360 js -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
  </head>
  <body>
    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
          <span class="icofont-close js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>
     
    <nav class="site-nav">
      <div class="container">
        <div class="menu-bg-wrap">
          <div class="site-navigation">
            <a href="index.html" class="logo m-0 float-start" style="font-weight: bold;">
               <img src="<?= base_url('web_naila_residence') ?>/images/logo-web.png" alt="" style="height:40px;">&nbsp; Naila<span style="color: #d1a04b;font-weight: bold;"> Residence</span>
            </a>
            <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
                <li class="active"><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="feature.html">Feature</a></li>
                <li><a href="360_view.html">360° View</a></li>
                <li><a href="price.html">Price</a></li>
                <li><a href="KPR.html" >Simulasi KPR</a></li>
                <li><a href="contact.html">Contact Us</a></li>
            </ul>

            <a href="#"class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none" 
              data-toggle="collapse" data-target="#main-navbar">
              <span></span>
            </a>
          </div>
        </div>
      </div>
    </nav>

    <div class="hero">
      <div class="hero-slide">
        <div class="img overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/naila1.jpg')"></div>
        <div class="img overlay"style="background-image: url('<?= base_url('web_naila_residence') ?>/images/naila2.jpg')"></div>
        <div class="img overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/naila3.jpg')"></div>
      </div>

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center">
            <h1 class="heading " data-aos="fade-up" style="color: #d1a04b;">Modern House, <span style="color: white;">Healthy Life</span></h1>
            
          </div>
        </div>
      </div>
    </div>
    <div class="section">
    <div class="container-fluid event py-6">
      <div class="container">
          <div class="text-center">
              <h1 class="display-5 mb-5">Galeri</h1>
          </div>
          <div class="tab-class text-center">
              
              <div class="tab-content">
                  <div id="tab-1" class="tab-pane fade show p-0 active">
                      <div class="row g-4">
                          <div class="col-lg-12">
                              <div class="row g-4">
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home1.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Depan Rumah</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home1.jpg" data-lightbox="home-1" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home2.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Halaman Rumah</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home2.jpg" data-lightbox="home-2" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home3.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Samping Rumah</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home3.jpg" data-lightbox="home-3" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home4.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Belakang Rumah</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home4.jpg" data-lightbox="home-4" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home5.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Depan Perumahan</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home5.jpg" data-lightbox="home-5" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home6.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Dalam Perumahan</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home6.jpg" data-lightbox="home-6" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home7.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Belakang Perumahan</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home7.jpg" data-lightbox="home-7" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-md-6 col-lg-3">
                                      <div class="event-img position-relative">
                                          <img class="img-fluid rounded w-100" src="<?= base_url('web_naila_residence') ?>/images/home8.jpg" alt="">
                                          <div class="event-overlay d-flex flex-column p-4">
                                              <h4 class="me-auto text-white">Tampak Keseluruhan Perumahan</h4>
                                              <a href="<?= base_url('web_naila_residence') ?>/images/home8.jpg" data-lightbox="event-8" class="my-auto"><i class="fas fa-search-plus text-white fa-2x"></i></a>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
          </div>
      </div>
    </div>
  </div>
</div>

<div class="video section">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 offset-lg-4">
        <div class="section-heading text-center">
          <h1 style="color: #1b3c35;">Video Dokumentasi</h1>
          <h2>Dapatkan Pandangan Lebih Dekat & Perasaan Berbeda</h2>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="video-content mb-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-10 offset-lg-1">
        <div class="video-frame">
          <img src="<?= base_url('web_naila_residence') ?>/images/home-1.png" alt="">
          <!-- <a href="https://youtube.com" target="_blank"><i class="fa fa-play"></i></a> -->
          <button type="button" class="btn btn-play" data-bs-toggle="modal" data-src="https://youtu.be/PD6j8Qb7a0U?si=_bsjeceIIFttOXK6" data-bs-target="#videoModal">
            <span></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content rounded-0">
          <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Youtube Video</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
          </div>
          <div class="modal-body">
              <!-- 16:9 aspect ratio -->
              <div class="ratio ratio-16x9">
                <iframe id="ytplayer" width="560" height="315" src="https://www.youtube.com/embed/PD6j8Qb7a0U?si=BcPqFkMJaU34zesm" title="YouTube video player" 
                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </div>
          </div>
      </div>
  </div>
</div>

<div class="section">
  <div class="container sec-cta overlay" style="background-image: url(<?= base_url('web_naila_residence') ?>/images/home-slide.png); border-radius: 20px;">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-5" data-aos="fade-up" data-aos-delay="0" style="padding: 25px 25px;">
        <h3 class="heading">Hunian Asri & Ramah Lingkungan, Temukan Sekarang!</h3>
        <p>Sudah Saatnya Anda dan Keluarga Punya Rumah Sendiri. Bersama Kami, Rumah Impian Anda Semakin Dekat. Tanya Konsultan Kami Gratis, Yuk Konsultasi Sekarang.</p>
      </div>
      <div class="col-lg-5 text-end" data-aos="fade-up" data-aos-delay="100" id="button-sec-cta">
        <a href="https://wa.me/+6285750911052" class="btn btn-outline-white-reverse"><i class="fab fa-whatsapp" style="padding-right: 10px;"></i>Chat Moh.Nadin</a>
        <a href="https://wa.me/+6285787763053" class="btn btn-outline-white-reverse"><i class="fab fa-whatsapp" style="padding-right: 10px;"></i>Chat Ahmat Fauzi</a>
      </div>
    </div>
  </div>
</div>

<div class="container-xxl py-6 mt-9 mb-2">
  <div class="container">
      <div class="row g-5">
          <div class="col-lg-6">
              <h4 class="section-title">Mengapa Memilih Kami!</h4>
              <h3 class="display-7 mb-4">Mengapa Anda Harus Mempercayai Kami! Pelajari Lebih Lanjut Tentang Kami!</h3>
              <p class="mb-4"><strong>Mengapa Memilih Kami?</strong> Karena kami menawarkan lebih dari sekedar rumah. Dapatkan hunian impian dengan desain modern, fasilitas lengkap, dan lingkungan yang asri. <strong>Mengapa Anda Harus Mempercayai Kami?</strong> Kami telah membangun ratusan rumah berkualitas dan mendapatkan kepercayaan dari ribuan keluarga. <strong>Pelajari Lebih Lanjut Tentang Kami!</strong> Temukan mengapa perumahan kami menjadi pilihan utama bagi keluarga muda. Nikmati kenyamanan hidup di tengah kota tanpa mengorbankan ketenangan</p>
              <div class="row g-4">
                  <div class="col-12">
                      <div class="d-flex align-items-start">
                          <img class="flex-shrink-0" src="<?= base_url('web_naila_residence') ?>/images/logo-home-1.png" alt="Icon">
                          <div class="ms-4">
                              <h3>Desain Arsitektur Modern</h3>
                              <p class="mb-0">Rasakan privasi dan keamanan di dalam cluster eksklusif kami. Setiap rumah dirancang dengan konsep modern yang minimalis.</p>
                          </div>
                      </div>
                  </div>
                  <div class="col-12">
                      <div class="d-flex align-items-start">
                          <img class="flex-shrink-0" src="<?= base_url('web_naila_residence') ?>/images/logo-home-2.png" alt="Icon">
                          <div class="ms-4">
                              <h3>Hunian Hijau, Hidup Sehat</h3>
                              <p class="mb-0">Tinggal di rumah yang ramah lingkungan dan hemat energi. Dapatkan udara bersih dan suasana yang tenang setiap hari.</p>
                          </div>
                      </div>
                  </div>
                  <div class="col-12">
                      <div class="d-flex align-items-start">
                          <img class="flex-shrink-0" src="<?= base_url('web_naila_residence') ?>/images/logo-home-3.png" alt="Icon">
                          <div class="ms-4">
                              <h3>Proses Pembangunan Transparan</h3>
                              <p class="mb-0">Kami berkomitmen untuk memberikan informasi yang transparan mengenai perkembangan proyek kepada Anda. Anda dapat memantau langsung proses pembangunan perumahan Anda.</p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <div class="col-lg-6">
              <div class="feature-img">
                  <img class="img-fluid" src="<?= base_url('web_naila_residence') ?>/images/about1.jpg" alt="">
                  <img class="img-fluid" src="<?= base_url('web_naila_residence') ?>/images/about2.jpg" alt="">
              </div>
          </div>
      </div>
  </div>
</div>


<div class="site-footer">
  <div class="container text-light">
    <div class="row">
      <div class="col-lg-4">
        <div class="widget">
          <h3>Kontak Kami</h3>
          <address><a href="#">Jalan. Ringin Sari.Kubu Raya , Kalimantan Barat</a></address>
            <ul class="list-unstyled links">
                <li><a href="https://wa.me/+6285750911052" target="_blank">+6285750911052</a></li>
                <li><a href="https://wa.me/+6285787763053" target="_blank">+6285787763053</a></li>
                <li><a href="#" >nailaresidence.com</a></li>
            </ul>
        </div>
        <!-- /.widget -->
      </div>
      <!-- /.col-lg-4 -->
      <div class="col-lg-4">
        <div class="widget">
          <h3 >Menu</h3>
          <ul class="list-unstyled float-start links ">
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="feature.html">Feature</a></li>
            <li><a href="360_view.html">360° View</a></li>
            <li><a href="price.html">Price</a></li>
            <li><a href="KPR.html">Simulasi KPR</a></li>
            <li><a href="contact.html">Contact Us</a></li>
          </ul>
        </div>
        <!-- /.widget -->
      </div>
      <!-- /.col-lg-4 -->
      <div class="col-lg-4">
        <div class="widget">
          <h3 >Visi & Misi Kami</h3>
              <p >Memuaskan Konsumen Dengan Kualitas Rumah Yang Bagus Dan Membuka 
                Lapangan Pekerjaan Bagi Masyarakat Lingkungan Setempat.</p>
          <ul class="list-unstyled social">
            <h3 >Ikuti Sosial Media Kami</h3>
              <li>
                <a href="https://www.instagram.com/nailaresidenceproperty?igsh=d3ZrYXl5Mzgxam4w&utm_source=qr" target="_blank"> 
                  <span class="bi bi-instagram"></span>
                </a>
              </li>
              <li>
                <a href="https://youtube.com/@nailaresidence-h6k?si=onzvXKpTg0Bxr3U5" target="_blank">
                  <span class="bi bi-youtube"></span>
                </a>
              </li>
              <li>
                <a href="https://www.facebook.com/share/y18ztd6WU51KpfNN/?mibextid=LQQJ4d" target="_blank">
                  <span class="bi bi-facebook"></span>
                </a>
              </li>
              <li>
                <a href="https://www.tiktok.com/@nailaresidence0?_t=8qVq84Om2Ee&_r=1" target="_blank">
                  <span class="bi bi-tiktok"></span>
                </a>
              </li>
          </ul>
        </div>
        <!-- /.widget -->
      </div>
    </div>
    <!-- .row -->
    <div class="row mt-4">
      <div class="col-12 text-center">
        <p>Copyright &copy; by Anas Mufida
          <script>
            document.write(new Date().getFullYear());
          </script>
           &mdash; Designed by Dyan Permana
        </p>
      </div>
    </div>
  </div>
  <!-- .container -->
</div>
<!-- .site-footer -->
  
           <!-- contact start -->
           <div id='whatsapp-chat' class='hide'>
            <div class='header-chat'>
                <div class='head-home'>
                    <img src="<?= base_url('web_naila_residence') ?>/images/logo-web.png" alt="" style="height:40px; ">&nbsp; Naila<span style="color: #d1a04b;font-weight: bold;"> Residence</span>
                </div>
            </div>
          <div class='home-chat'>
            <a class='informasi' href='https://wa.me/+6285750911052' target="_blank" title='Chat Whatsapp'>
                <div class='info-avatar'>
                    <img src='https://2.bp.blogspot.com/-y6xNA_8TpFo/XXWzkdYk0MI/AAAAAAAAA5s/RCzTBJ_FbMwVt5AEZKekwQqiDNqdNQJjgCLcBGAs/s70/supportmale.png'/>
                </div>
                <div class='info-chat'>
                    <span class='chat-label'>Tanya Tanya Bisa Disini Klik Disini</span>
                    <span class='chat-nama'>Moh. Nadin</span>
                    <b class="wa-online">Online</b>
                </div>
            </a>
            <a class='informasi' href='https://wa.me/+6285787763053' title='Chat Whatsapp'>
                <div class='info-avatar'>
                    <img src='https://4.bp.blogspot.com/-X1Xs2iRKabY/XXWzkqQ-iDI/AAAAAAAAA5w/HSyhR0gIXvUzlAx5XgaZzmlrCJkTgrOFQCLcBGAs/s70/supportfemale.png'/>
                </div>
                <div class='info-chat'>
                    <span class='chat-label'>Butuh Cepat? Langsung Order Disini</span>
                    <span class='chat-nama'>Ahmat Fauzi</span>
                    <b class="wa-online">Online</b>
                </div>
             </a>
         </div>
          <a class='close-chat' href='javascript:void'>×</a>
       </div>
      <a class='blantershow-chat' href='javascript:void' title='Show Chat'><i class='fab fa-whatsapp'></i>Hallo, ada yang bisa saya bantu?</a>

          <!-- Preloader -->
     <div id="overlayer"></div>
      <div class="loader">
      <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div>

    <!-- Lightbox JS --> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox-plus-jquery.min.js"></script>
    <!-- bootstrap libary JS -->
    <script src="<?= base_url('web_naila_residence') ?>/js/bootstrap.bundle.min.js"></script>
    <!-- slider JS -->
    <script src="<?= base_url('web_naila_residence') ?>/js/tiny-slider.js"></script>
    <script src="<?= base_url('web_naila_residence') ?>/js/aos.js"></script>
    <!-- navbar JS -->
    <script src="<?= base_url('web_naila_residence') ?>/js/navbar.js"></script>
    <script src="<?= base_url('web_naila_residence') ?>/js/counter.js"></script>
    <script src="<?= base_url('web_naila_residence') ?>/js/custom.js"></script>
    <!-- my JS -->
    <script src="<?= base_url('web_naila_residence') ?>/js/main.js"></script>
    <script src="<?= base_url('web_naila_residence') ?>/js/app.js"></script>

  </body>
  <script type="text/javascript">
    $(document).on("click",".show",function(){
      var a=document.getElementById("chat-input");
    if(""!=a.value){
      var b=$("#get-number").text(),value,d="https://web.whatsapp.com/send",e=b,f="&text="+c;if(/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent))var d="whatsapp://send";var g=d+"?phone="+e+f;window.open(g, '_blank')}}),$(document).on("click",".informasi",function(){document.getElementById("get-number").innerHTML=$(this).children(".my-number").text(),$(".start-chat,.get-new").addClass("show").removeClass("hide"),$(".home-chat,.head-home").addClass("hide").removeClass("show"),document.getElementById("get-nama").innerHTML=$(this).children(".info-chat").children(".chat-nama").text(),
      document.getElementById("get-label").innerHTML=$(this).children(".info-chat").children(".chat-label").text()}),$(document).on("click",".close-chat",function(){$("#whatsapp-chat").addClass("hide").removeClass("show")}),$(document).on("click",".blantershow-chat",function(){$("#whatsapp-chat").addClass("show").removeClass("hide")
    });
  </script>
</html>
