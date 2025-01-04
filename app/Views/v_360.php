<div class="hero page-inner overlay" style="background-image: url('<?= base_url('web_naila_residence') ?>/images/tes.jpg')">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center mt-5">
            <h1 class="heading" data-aos="fade-up" style="color: #d1a04b;">360° View</h1>

            <nav aria-label="breadcrumb"data-aos="fade-up" data-aos-delay="200">
              <ol class="breadcrumb text-center justify-content-center">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">360° View</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <div class="section mt-1">
      <div class="container">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-lg-5">
            <h1 class="display-5 mb-5">360° View</h1>  
          </div>
        </div>
        <div class="col-lg-12">
          <div class="row g-2 justify-content-around">
            <div class="card-360 border-primary col-md-12 mb-3">
              <div class="card-360">
                <h4 class="text-center text-white">Klik Panah Untuk Merasakan Sensasi 360° View</h4>
              </div>
              <div id="halaman_depan" class="card-body-360" style="height: 600px;background-image: url(<?= base_url('web_naila_residence') ?>/images/feature12.jpg);"></div>
          </div>
          </div>
        </div>
      </div>
  </div>

<script>
  pannellum.viewer('halaman_depan', {   
    "default": {
        "firstScene": "halaman_depan",
        "autoLoad": false,
        "autoRotate": -5,
        "sceneFadeDuration": 1000
    },

    "scenes": {
        "halaman_depan": {
            "title": "Halaman Depan",
            "hfov": 110,
            "pitch": -3,
            "yaw": 182,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/halaman_depan.jpg",
            "hotSpots": [
                {
                    "pitch": -2.1,
                    "yaw": 209,
                    "type": "scene",
                    "text": "Ruang Tamu",
                    "sceneId": "ruang_tamu"
                }
            ]
        },

        "ruang_tamu": {
            "title": "Ruang Tamu",
            "hfov": 110,
            "yaw": 120,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/ruang_tamu.jpg",
            "hotSpots": [
                {
                    "pitch": -0.6,
                    "yaw": 335,
                    "type": "scene",
                    "text": "Halaman Utama",
                    "sceneId": "halaman_depan",
                    "targetYaw": -10,
                    "targetPitch": 2
                },

                {
                  "pitch": -0.6,
                    "yaw": 155,
                    "type": "scene",
                    "text": "Ruang Tengah",
                    "sceneId": "ruang_tengah",
                    "targetYaw": -10,
                    "targetPitch": 2
                }
            ]
        },

        "ruang_tengah": {
            "title": "Ruang Tengah",
            "hfov": 110,
            "pitch": -3,
            "yaw": 175,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/ruang_tengah.jpg",
            "hotSpots": [
                {
                    "pitch": -2.1,
                    "yaw": 153,
                    "type": "scene",
                    "text": "Ruang Tamu",
                    "sceneId": "ruang_tamu"
                },

                {
                  "pitch": -2.1,
                  "yaw": 176,
                  "type": "scene",
                  "text": "Kamar Anak",
                  "sceneId": "kamar_anak"
                },

                {
                "pitch": -2.1,
                "yaw": 138,
                "type": "scene",
                "text": "Kamar Utama",
                "sceneId": "kamar_utama"
                },

                {
                "pitch": -2.1,
                "yaw": 62,
                "type": "scene",
                "text": "WC Utama",
                "sceneId": "wc_utama"
                },

                {
                "pitch": -2.1,
                "yaw": 17,
                "type": "scene",
                "text": "Halaman Belakang",
                "sceneId": "halaman_belakang"
                },
            ]
        },

        "kamar_anak": {
            "title": "Kamar anak",
            "hfov": 110,
            "yaw": 180,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/kamar_anak.jpg",
            "hotSpots": [
                {
                  "pitch": -0.6,
                    "yaw": 205,
                    "type": "scene",
                    "text": "Ruang Tengah",
                    "sceneId": "ruang_tengah",
                    "targetYaw": -10,
                    "targetPitch": 2
                }
            ]
        },

        "kamar_utama": {
            "title": "Kamar Utama",
            "hfov": 110,
            "yaw": 120,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/kamar_utama.jpg",
            "hotSpots": [
                {
                  "pitch": -0.6,
                    "yaw": 138,
                    "type": "scene",
                    "text": "Ruang Tengah",
                    "sceneId": "ruang_tengah",
                    "targetYaw": -10,
                    "targetPitch": 2
                },

                {
                  "pitch": -2.1,
                  "yaw": 306,
                  "type": "scene",
                  "text": "WC Kamar Utama",
                  "sceneId": "wc_kamar_utama"
                },
            ]
        },

        "wc_kamar_utama": {
            "title": "WC Kamar Utama",
            "hfov": 110,
            "yaw": 100,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/wc_kamar_utama.jpg",
            "hotSpots": [
                {
                  "pitch": -2.1,
                  "yaw": 73,
                  "type": "scene",
                  "text": "Kamar Utama",
                  "sceneId": "kamar_utama"
                },
            ]
        },

        "wc_utama": {
            "title": "WC Utama",
            "hfov": 110,
            "yaw": 80,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/wc_utama.jpg",
            "hotSpots": [
                {
                  "pitch": -2.1,
                  "yaw": 50,
                  "type": "scene",
                  "text": "Ruang Tengah",
                  "sceneId": "ruang_tengah"
                },
            ]
        },

        "halaman_belakang": {
            "title": "Halaman Belakang",
            "hfov": 110,
            "yaw": 120,
            "type": "equirectangular",
            "panorama": "<?= base_url('web_naila_residence') ?>/360_images/halaman_belakang.jpg",
            "hotSpots": [
                {
                  "pitch": 7,
                  "yaw": 93,
                  "type": "scene",
                  "text": "Ruang Tengah",
                  "sceneId": "ruang_tengah"
                },
            ]
        },

        
    }
});
document.addEventListener("DOMContentLoaded", () => {
    // Pilih elemen tombol berdasarkan kelas
    const loadButton = document.querySelector(".pnlm-load-button p");

    // Ubah teks dalam elemen
    if (loadButton) {
    loadButton.innerHTML = "Klik untuk Memulai<br>360° View!";
  }
});

</script>