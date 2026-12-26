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
    </style>
    <?php if ($page === 'v_peta_gis'): ?>
    <link rel="stylesheet" href="<?= base_url('gis/vendor/leaflet/leaflet.css') ?>">
    <link rel="stylesheet" href="<?= base_url('gis/css/gis.css') ?>?v=<?= filemtime(FCPATH . 'gis/css/gis.css') ?>">
    <?php endif; ?>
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
            <a href="<?= base_url('/') ?>" class="logo m-0 float-start" style="font-weight: bold;">
               <img src="<?= base_url('web_naila_residence') ?>/images/logo-web.png" alt="" style="height:40px;">&nbsp; Naila<span style="color: #d1a04b;font-weight: bold;"> Residence</span>
            </a>
            <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
                <li class="<?= (uri_string() == '') ? 'active' : ''; ?>"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="<?= (uri_string() == 'about') ? 'active' : ''; ?>"><a href="<?= base_url('about') ?>">About</a></li>
                <li class="<?= (uri_string() == 'feature') ? 'active' : ''; ?>"><a href="<?= base_url('feature') ?>">Feature</a></li>
                <li class="<?= (uri_string() == '360View') ? 'active' : ''; ?>"><a href="<?= base_url('360View') ?>">360° View</a></li>
                <li class="<?= (uri_string() == 'price') ? 'active' : ''; ?>"><a href="<?= base_url('price') ?>">Price</a></li>
                <li class="<?= (uri_string() == 'peta-gis') ? 'active' : ''; ?>"><a href="<?= base_url('peta-gis') ?>">Peta GIS</a></li>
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
              <li><a href="<?= base_url('peta-gis') ?>">Peta GIS</a></li>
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
        <a class='close-chat' href='#whatsapp-chat'>×</a>
      </div>
  <a class='blantershow-chat' href='#whatsapp-chat' title='Show Chat'><i class='fab fa-whatsapp'></i>Hallo, ada yang bisa saya bantu?</a>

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
  <script src="<?= base_url('web_naila_residence') ?>/js/app.js"></script>

  <?php if ($page === 'v_peta_gis'): ?>
  <?= view('gis/v_skrip', ['skrip' => ['gis-publik.js'], 'geoman' => false]) ?>
  <?php endif; ?>
  <?php if ($page === 'v_booking-tour'): ?>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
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
                selectedTimeSlot = null;
                document.getElementById('bookingForm').style.display = 'none';
                document.getElementById('timeSlotsCard').style.display = 'none';
                if (dateStr) loadTimeSlots(dateStr);
            }
        });

        // Load available time slots
        function loadTimeSlots(date) {
            fetch(`<?= base_url('get-available-slots') ?>?date=${date}`)
                .then(response => response.json())
                .then(data => {
                    if (date !== selectedDate) return;
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    
                    displayTimeSlots(data.slots);
                    document.getElementById('timeSlotsCard').style.display = 'block';
                })
                .catch(error => {
                    if (date !== selectedDate) return;
                    console.error('Error:', error);
                    alert('Gagal memuat slot waktu');
                });
        }

        // Display time slots
        function displayTimeSlots(slots) {
            const container = document.getElementById('timeSlots');
            container.innerHTML = '';
            
            const allSlots = <?= json_encode($slots) ?>;
            allSlots.forEach(slot => {
                const isAvailable = slots.some(availableSlot => 
                    availableSlot.start === slot.start && availableSlot.end === slot.end
                );
                
                const slotElement = document.createElement('div');
                slotElement.className = `time-slot ${isAvailable ? 'available' : 'unavailable'}`;
                slotElement.innerHTML = `
                    <strong>${slot.start} - ${slot.end}</strong>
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
                    alert(data.errors ? Object.values(data.errors).join('\n') : data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan booking');
            });
        });

        document.getElementById('customer_phone').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').replace(/^08/, '628');
        });
    </script>
  <?php endif; ?>
  </body>
</html>
