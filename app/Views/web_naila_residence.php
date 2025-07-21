<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Naila Residence</title>
    <link rel="icon" type="image/png" href="<?= base_url('web_naila_residence') ?>/images/logo-web.png" />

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
    <!-- Library faltpick css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .time-slot {
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin: 5px 0;
            cursor: pointer;
            transition: all 0.3s;
        }
        .time-slot.available {
            background-color: #d4edda;
            border-color: #28a745;
        }
        .time-slot.unavailable {
            background-color: #f8d7da;
            border-color: #dc3545;
            cursor: not-allowed;
            opacity: 0.6;
        }
        .time-slot.selected {
            background-color: #cce5ff;
            border-color: #007bff;
        }
        .booking-form {
            display: none;
        }

          /* Loading Screen Styles */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1B3C35;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.5s ease-in-out;
        }

        .loading-screen.fade-out {
            opacity: 0;
            pointer-events: none;
        }

        .loading-container {
            text-align: center;
            color: white;
            animation: bounceIn 1s ease-in-out;
        }

        .logo-preloder {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: pulse 2s infinite;
        }

        .logo-preloder img {
            font-size: 3rem;
            color: white;
        }

        .loading-text {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .loading-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        /* Spinner Styles */
        .spinner-container {
            position: relative;
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .progress-bar-container {
            width: 300px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
            overflow: hidden;
            margin: 20px auto;
        }

        .progress-bar {
            height: 100%;
            background: white;
            width: 0%;
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .percentage {
            font-size: 1.1rem;
            font-weight: 500;
            margin-top: 10px;
        }

        /* Floating particles */
        .particle {
            position: absolute;
            width: 8px;
            height: 8px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: float 3s infinite ease-in-out;
        }

        .particle:nth-child(1) {
            top: 20%;
            left: 20%;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            top: 60%;
            left: 80%;
            animation-delay: 0.5s;
        }

        .particle:nth-child(3) {
            top: 40%;
            left: 10%;
            animation-delay: 1s;
        }

        .particle:nth-child(4) {
            top: 80%;
            left: 40%;
            animation-delay: 1.5s;
        }

        .particle:nth-child(5) {
            top: 10%;
            left: 70%;
            animation-delay: 2s;
        }

        /* Animations */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }
            50% { 
                transform: scale(1.05);
                box-shadow: 0 0 0 20px rgba(255, 255, 255, 0);
            }
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.8;
            }
            70% {
                transform: scale(0.9);
                opacity: 0.9;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
                opacity: 0.7;
            }
            50% {
                transform: translateY(-20px);
                opacity: 1;
            }
        }

        /* Content after loading */
        .main-content {
            min-height: 100vh;
            background: #f8f9fa;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .welcome-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
        }

        .welcome-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .loading-container {
                padding: 20px;
            }
            
            .logo {
                width: 100px;
                height: 100px;
            }
            
            .logo img {
                font-size: 2.5rem;
            }
            
            .loading-text {
                font-size: 1.3rem;
            }
            
            .progress-bar-container {
                width: 250px;
            }
        }
    </style>
  </head>
  <body style="overflow: hidden;">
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
            <a href="<?= base_url('/') ?>" class="logo m-0 float-start" style="font-weight: bold;">
               <img src="<?= base_url('web_naila_residence') ?>/images/logo-web.png" alt="" style="height:40px;">&nbsp; Naila<span style="color: #d1a04b;font-weight: bold;"> Residence</span>
            </a>
            <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
                <li class="<?= (uri_string() == '') ? 'active' : ''; ?>"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="<?= (uri_string() == 'about') ? 'active' : ''; ?>"><a href="<?= base_url('about') ?>">About</a></li>
                <li class="<?= (uri_string() == 'feature') ? 'active' : ''; ?>"><a href="<?= base_url('feature') ?>">Feature</a></li>
                <li class="<?= (uri_string() == '360View') ? 'active' : ''; ?>"><a href="<?= base_url('360View') ?>">360° View</a></li>
                <li class="<?= (uri_string() == 'price') ? 'active' : ''; ?>"><a href="<?= base_url('price') ?>">Price</a></li>
                <?php $isActive = in_array(uri_string(), ['kpr', 'booking-tour']); ?>
                <li class="has-children <?= $isActive ? 'active' : ''; ?>">
                  <a href="#">Tour & KPR</a>
                  <ul class="dropdown">
                    <li><a href="<?= base_url('booking-tour') ?>">Booking Tour</a></li>
                    <li class=""><a href="<?= base_url('kpr') ?>" >Simulasi KPR</a></li>
                  </ul>
                </li>
                <li class="<?= (uri_string() == 'contact') ? 'active' : ''; ?>"><a href="<?= base_url('contact') ?>">Contact Us</a></li>
            </ul>

            <a href="#"class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none" 
              data-toggle="collapse" data-target="#main-navbar">
              <span></span>
            </a>
          </div>
        </div>
      </div>
    </nav>
   <!-- content render -->
    <?php if ($page) {
        echo view($page);
    } ?>
 
  <div class="site-footer">
    <div class="container text-light">
      <div class="row">
        <div class="col-lg-4">
          <div class="widget">
            <h3>Kontak Kami</h3>
            <address><a href="<?= base_url('contact') ?>"><?= $data_footer['alamat']; ?></a></address>
              <ul class="list-unstyled links">
                  <li><a href="https://wa.me/<?= $data_footer['no_telp1']; ?>" target="_blank"><?= $data_footer['no_telp1']; ?></a></li>
                  <li><a href="https://wa.me/<?= $data_footer['no_telp2']; ?>" target="_blank"><?= $data_footer['no_telp2']; ?></a></li>
                  <li><a href="https://nailaresidence.com/" target="_blank">nailaresidence.com</a></li>
              </ul>
          </div>
          <!-- /.widget -->
        </div>
        <!-- /.col-lg-4 -->
        <div class="col-lg-4">
          <div class="widget">
            <h3 >Menu</h3>
            <ul class="list-unstyled float-start links ">
              <li><a href="<?= base_url('/') ?>">Home</a></li>
              <li><a href="<?= base_url('about') ?>">About</a></li>
              <li><a href="<?= base_url('feature') ?>">Feature</a></li>
              <li><a href="<?= base_url('360View') ?>">360° View</a></li>
              <li><a href="<?= base_url('price') ?>">Price</a></li>
              <li><a href="<?= base_url('kpr') ?>">Simulasi KPR</a></li>
              <li><a href="<?= base_url('contact') ?>">Contact Us</a></li>
            </ul>
          </div>
          <!-- /.widget -->
        </div>
        <!-- /.col-lg-4 -->
        <div class="col-lg-4">
          <div class="widget">
            <h3 >Visi & Misi Kami</h3>
                <p><?= $data_footer['visi_misi']; ?></p>
            <ul class="list-unstyled social">
              <h3 >Ikuti Sosial Media Kami</h3>
                <li>
                  <a href="<?= $data_footer['link_ig']; ?>" target="_blank"> 
                    <span class="bi bi-instagram"></span>
                  </a>
                </li>
                <li>
                  <a href="<?= $data_footer['link_yt']; ?>" target="_blank">
                    <span class="bi bi-youtube"></span>
                  </a>
                </li>
                <li>
                  <a href="<?= $data_footer['link_fb']; ?>" target="_blank">
                    <span class="bi bi-facebook"></span>
                  </a>
                </li>
                <li>
                  <a href="<?= $data_footer['link_tiktok']; ?>" target="_blank">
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
          <p>Developed By &copy; by Anas Mufida 2024 &mdash;</p>
        </div>
      </div>
    </div>
    <!-- .container -->
  </div>
  <!-- .site-footer -->
  
  <!-- cta start -->
  <div id='whatsapp-chat' class='hide'>
      <div class='header-chat'>
          <div class='head-home'>
              <img src="<?= base_url('web_naila_residence') ?>/images/logo-web.png" alt="" style="height:40px; ">&nbsp; Naila<span style="color: #d1a04b;font-weight: bold;"> Residence</span>
          </div>
      </div>
      <?php foreach ($data_cta as $value) : ?>
        <div class='home-chat'>
          <a class='informasi' href='https://wa.me/<?= $value['no_telp']; ?>' target="_blank" title='Chat Whatsapp'>
              <div class='info-avatar'>
                  <img src="https://2.bp.blogspot.com/-y6xNA_8TpFo/XXWzkdYk0MI/AAAAAAAAA5s/RCzTBJ_FbMwVt5AEZKekwQqiDNqdNQJjgCLcBGAs/s70/supportmale.png"/>
              </div>
              <div class='info-chat'>
                  <span class='chat-label'>Tanya Tanya Bisa Disini Klik Disini</span>
                  <span class='chat-nama'><?= $value['nama']; ?></span>
                  <b class="wa-online">Online</b>
              </div>
          </a>
        </div>
        <?php endforeach; ?>
        <a class='close-chat' href='javascript:void'>×</a>
      </div>
  <a class='blantershow-chat' href='javascript:void' title='Show Chat'><i class='fab fa-whatsapp'></i>Hallo, ada yang bisa saya bantu?</a>

   <!-- Loading Screen -->
    <div id="mainContent"></div>

    <div class="loading-screen" id="loadingScreen">
        <!-- Floating Particles -->
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        
        <div class="loading-container">
            <!-- Logo -->
            <div class="logo-preloder">
               <img src="<?= base_url('web_naila_residence') ?>/images/logo-web.png" alt="" style="height:50px;"></span>
            </div>
            
            <!-- Loading Text -->
            <div class="loading-text">Loading</div>
            <div class="loading-subtitle">Please wait while we prepare everything...</div>
            
            <!-- Spinner -->
            <div class="spinner-container">
                <div class="spinner"></div>
            </div>
            
            <!-- Progress Bar -->
            <div class="progress-bar-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            
            <!-- Percentage -->
            <div class="percentage" id="percentage">0%</div>
        </div>
    </div>

  <!-- Lightbox JS --> 
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox-plus-jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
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
  <!-- booking tour js -->
  <script>
        let selectedDate = null;
        let selectedTimeSlot = null;

        // Initialize date picker
        const datePicker = flatpickr("#datePicker", {
            locale: "id",
            minDate: "today",
            maxDate: new Date().fp_incr(30),
            dateFormat: "Y-m-d",
            onChange: function(selectedDates, dateStr, instance) {
                selectedDate = dateStr;
                loadTimeSlots(dateStr);
            }
        });

        // Load available time slots
        function loadTimeSlots(date) {
            fetch(`<?= base_url('get-available-slots') ?>?date=${date}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    
                    displayTimeSlots(data.slots);
                    document.getElementById('timeSlotsCard').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal memuat slot waktu');
                });
        }

        // Display time slots
        function displayTimeSlots(slots) {
            const container = document.getElementById('timeSlots');
            container.innerHTML = '';
            
            const allSlots = [
                {start: '08:00', end: '10:00', label: '08:00 - 10:00'},
                {start: '10:00', end: '12:00', label: '10:00 - 12:00'},
                {start: '14:00', end: '16:00', label: '14:00 - 16:00'},
                {start: '16:00', end: '17:00', label: '16:00 - 17:00'}
            ];
            
            allSlots.forEach(slot => {
                const isAvailable = slots.some(availableSlot => 
                    availableSlot.start === slot.start && availableSlot.end === slot.end
                );
                
                const slotElement = document.createElement('div');
                slotElement.className = `time-slot ${isAvailable ? 'available' : 'unavailable'}`;
                slotElement.innerHTML = `
                    <strong>${slot.label}</strong>
                    <small class="d-block">${isAvailable ? 'Tersedia' : 'Tidak Tersedia'}</small>
                `;
                
                if (isAvailable) {
                    slotElement.addEventListener('click', () => selectTimeSlot(slot, slotElement));
                }
                
                container.appendChild(slotElement);
            });
        }

        // Select time slot
        function selectTimeSlot(slot, element) {
            // Remove previous selection
            document.querySelectorAll('.time-slot.selected').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Add selection to current element
            element.classList.add('selected');
            selectedTimeSlot = slot;
            
            // Update form
            document.getElementById('booking_date').value = selectedDate;
            document.getElementById('booking_time_start').value = slot.start;
            document.getElementById('booking_time_end').value = slot.end;
            
            // Update summary
            updateBookingSummary();
            
            // Show booking form
            document.getElementById('bookingForm').style.display = 'block';
            document.getElementById('bookingForm').scrollIntoView({behavior: 'smooth'});
        }

        // Update booking summary
        function updateBookingSummary() {
            const summary = `
                Tanggal: ${formatDate(selectedDate)}<br>
                Waktu: ${selectedTimeSlot.start} - ${selectedTimeSlot.end}
            `;
            document.getElementById('booking-summary').innerHTML = summary;
        }

        // Format date for display
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }

        // Handle form submission
        document.getElementById('bookingFormData').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            // Validate phone number
            const phone = formData.get('customer_phone');
            if (!/^628[0-9]{8,12}$/.test(phone)) {
                alert('Nomor WhatsApp harus dimulai dengan 628 dan berisi 11-15 digit');
                return;
            }
            
            fetch('<?= base_url('submit-booking') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = `<?= base_url('booking-success') ?>/${data.booking_id}`;
                } else {
                    alert(data.message || 'Gagal menyimpan booking');
                    if (data.errors) {
                        console.log('Validation errors:', data.errors);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan booking');
            });
        });

         // Validasi nomor HP
        document.getElementById('customer_phone').addEventListener('input', function(e) {
            let value = e.target.value;
            if (!value.startsWith('628') && value.length > 0) {
                e.target.value = '628' + value.replace(/^628/, '');
            }
        });
    </script>
    <!-- Loading functionality -->
    <script>
    class LoadingScreen {
        constructor() {
            this.loadingScreen = document.getElementById('loadingScreen');
            this.mainContent = document.getElementById('mainContent');
            this.progressBar = document.getElementById('progressBar');
            this.percentage = document.getElementById('percentage');
            this.currentProgress = 0;
            this.targetProgress = 0;
            this.isLoading = false;
        }

        
        // Start loading process
        startLoading() {
            this.isLoading = true;
            this.currentProgress = 0;
            this.targetProgress = 0;

            // Prevent scrolling during loading
            document.body.style.overflow = 'hidden';

            // Show loading screen
            this.loadingScreen.classList.remove('fade-out');
            this.loadingScreen.style.display = 'flex';
            this.mainContent.style.display = 'none';

            // Update progress bar
            this.updateProgressBar();

            // Simulate loading steps
            this.simulateLoading();
        }

        // Simulate loading process
        simulateLoading() {
            const steps = [
                { progress: 20, delay: 300, message: 'Initializing...' },
                { progress: 45, delay: 200, message: 'Loading resources...' },
                { progress: 70, delay: 400, message: 'Processing data...' },
                { progress: 90, delay: 500, message: 'Finalizing...' },
                { progress: 100, delay: 300, message: 'Complete!' }
            ];

            let currentStep = 0;

            const processStep = () => {
                if (currentStep < steps.length && this.isLoading) {
                    const step = steps[currentStep];
                    this.targetProgress = step.progress;

                    // Update subtitle text
                    const subtitle = document.querySelector('.loading-subtitle');
                    subtitle.textContent = step.message;

                    setTimeout(() => {
                        currentStep++;
                        processStep();
                    }, step.delay);
                } else if (this.isLoading) {
                    // Loading complete
                    setTimeout(() => {
                        this.completeLoading();
                    }, 500);
                }
            };

            processStep();
        }

        // Update progress bar animation
        updateProgressBar() {
            const animate = () => {
                if (this.currentProgress < this.targetProgress) {
                    this.currentProgress += 1;
                    this.progressBar.style.width = this.currentProgress + '%';
                    this.percentage.textContent = this.currentProgress + '%';

                    // Add some randomness to make it more natural
                    const delay = Math.random() * 20 + 10;
                    setTimeout(animate, delay);
                } else if (this.isLoading) {
                    // Continue checking for updates
                    setTimeout(animate, 50);
                }
            };

            animate();
        }

        // Complete loading process
        completeLoading() {
            this.isLoading = false;

            // Fade out loading screen
            this.loadingScreen.classList.add('fade-out');

            // Allow scrolling again
            document.body.style.overflow = 'hidden';

            // Show main content after fade out
            setTimeout(() => {
                this.loadingScreen.style.display = 'none';
                this.mainContent.style.display = 'flex';
            }, 500);
        }

        // Stop loading (for manual control)
        stopLoading() {
            this.isLoading = false;
            this.completeLoading();
        }
    }

    // Initialize loading screen
    const loader = new LoadingScreen();

    // Auto start loading on DOM ready (faster than full window load)
    document.addEventListener('DOMContentLoaded', () => {
        loader.startLoading();
    });

    // Function to show loading again (for demo)
    function showLoading() {
        loader.startLoading();
    }

    // Additional utility functions
    function showLoadingWithCustomDuration(duration) {
        loader.startLoading();
        setTimeout(() => {
            loader.stopLoading();
        }, duration);
    }

    // Add some interactive effects
    document.addEventListener('DOMContentLoaded', () => {
        // Add click effect to logo
        const logo = document.querySelector('.logo');
        logo.addEventListener('click', () => {
            logo.style.animation = 'none';
            setTimeout(() => {
                logo.style.animation = 'pulse 2s infinite';
            }, 10);
        });

        // Add keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.key === 'l' || e.key === 'L') {
                showLoading();
            }
            if (e.key === 'Escape') {
                loader.stopLoading();
            }
        });
    });
</script>

</html>
