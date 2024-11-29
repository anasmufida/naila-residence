
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Aplikasi Absensi</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/css/bootstrap.css">

    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/vendors/iconly/bold.css">
    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/vendors/fontawesome/all.min.css">

    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/vendors/bootstrap-icons/bootstrap-icons.css">
     
    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/vendors/choices.js/choices.min.css" />
    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/css/app.css">
    <link rel="stylesheet" href="<?= base_url('backEnd_template') ?>/assets/css/mycss.css">
    <link rel="shortcut icon" href="<?= base_url('backEnd_template') ?>/assets/images/favicon.svg" type="image/x-icon">\
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <!-- Toastify -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script> 
    <!-- autonumeric.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/autonumeric/4.10.7/autoNumeric.min.js" integrity="sha512-PeXqWg6jrDiMcCruPw4Xr59oeIzqHlD2z7ffueHcWQE7+1DuzPAQz1ywu3gfCHAPXxHE6RejKe2DlhjYTmQgLw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/autonumeric/4.10.7/autoNumeric.js" integrity="sha512-+TD1crYQC9Nz7fwpqyNFx2bUUmqLuV+H3lanJbWAy2i4MFcBMDmiixepJvC++HmBRsIzDljVlxzUwEKlTSlynw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- leaflet maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
        
        <?= $this->include('backend/menu') ?>
        </div>
        
        <div id="main">
        <?= $this->renderSection('content') ?>
        <!-- <?php if (session()->getflashdata('success')) : ?>  
            <div class="swal" data-swal="<?= session()->getFlashdata('success'); ?>">
        </div>
        <?php endif; ?>
        <?php if (session()->getflashdata('failed')) : ?>
            <div class="failed" data-swal="<?= session()->getFlashdata('failed'); ?>">
        </div>
        <?php endif; ?> -->

            <!-- <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading fas fa-user">
                <h3>Dashboard</h3>
            </div>
            
            <div class="page-content">
         
                    </div>
                    <div class="col-12 col-lg-3">
                       
                        </div>
                        <div class="card">
                           
                    </div> -->
                </section>
            </div>


            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2024 &copy; Anas Mufida</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/js/bootstrap.bundle.min.js"></script>

    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/apexcharts/apexcharts.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/fontawesome/all.min.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/js/pages/dashboard.js"></script>

    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/js/bootstrap.bundle.min.js"></script>

    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/simple-datatables/simple-datatables.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/choices.js/choices.min.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/choices.js/choices.min.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/vendors/toastify/toastify.js"></script>
    <script src="<?= base_url('backEnd_template') ?>/assets/js/main.js"></script>
    <!-- sweetalert -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
    <!-- my js -->
    <script src="<?= base_url('backEnd_template') ?>/assets/js/app.js"></script>
    
    <script>
        // Simple Datatable
        // let table1 = document.querySelector('#table1');
        // let dataTable = new simpleDatatables.DataTable(table1); 
    </script>
    <script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        <?php if (session()->getFlashdata('success')) : ?>
            Toastify({
                text: "<?= session()->getFlashdata('success'); ?>",
                duration: 3000,
                gravity: "top", // Posisi atas
                position: "center", // Posisi kanan
                backgroundColor: "linear-gradient(90deg, rgba(0,96,65,1) 0%, rgba(10,228,158,1) 50%, rgba(0,96,65,1) 100%)",
                // backgroundColor: "#435ebe",
            }).showToast();
        <?php endif; ?>
        <?php if (session()->get('failed')) : ?>
            Toastify({
                text: "<?= session()->get('failed'); ?>",
                duration: 6000,
                gravity: "top", // Posisi atas
                position: "center", // Posisi kanan
                backgroundColor: "#dc3545",
            }).showToast();
        <?php endif; ?>         
        <?php if (session()->getFlashdata('delete-success')) : ?>
            Toastify({
                text: "<?= session()->getFlashdata('delete-success'); ?>",
                duration: 3000,
                gravity: "top", // Posisi atas
                position: "center", // Posisi kanan
                backgroundColor: "#dc3545",
            }).showToast();
        <?php endif; ?>   
    });
</script>
</body>
</html>