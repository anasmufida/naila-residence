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
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/fonts/icomoon/style.css" />
    <link rel="stylesheet" href="<?= base_url('web_naila_residence') ?>/fonts/flaticon/font/flaticon.css" />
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
                <li class="<?= $menu_active == 'home' ? 'active' : ''; ?>"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="<?= $menu_active == 'about' ? 'active' : ''; ?>"><a href="<?= base_url('about') ?>">About</a></li>
                <li class="<?= $menu_active == 'feature' ? 'active' : ''; ?>"><a href="<?= base_url('feature') ?>">Feature</a></li>
                <li class="<?= $menu_active == '360_view' ? 'active' : ''; ?>"><a href="<?= base_url('360View') ?>">360° View</a></li>
                <li class="<?= $menu_active == 'price' ? 'active' : ''; ?>"><a href="<?= base_url('price') ?>">Price</a></li>
                <li class="<?= $menu_active == 'kpr' ? 'active' : ''; ?>"><a href="<?= base_url('kpr') ?>" >Simulasi KPR</a></li>
                <li class="<?= $menu_active == 'contact' ? 'active' : ''; ?>"><a href="<?= base_url('contact') ?>">Contact Us</a></li>
            </ul>

            <a href="#"class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none" 
              data-toggle="collapse" data-target="#main-navbar">
              <span></span>
            </a>
          </div>
        </div>
      </div>
    </nav>
    <?php if ($page) {
        echo view($page);
    } ?>  
 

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
