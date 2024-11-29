pannellum.viewer('halaman_depan', {   
    "default": {
        "firstScene": "halaman_depan",
        "autoLoad": true,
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
            "panorama": "../360_images/halaman_depan.jpg",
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
            "panorama": "../360_images/ruang_tamu.jpg",
            "hotSpots": [
                {
                    "pitch": -0.6,
                    "yaw": 335,
                    "type": "scene",
                    "text": "Halaman Utama",
                    "sceneId": "circle",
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
            "panorama": "../360_images/ruang_tengah.jpg",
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
            "panorama": "../360_images/kamar_anak.jpg",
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
            "panorama": "../360_images/kamar_utama.jpg",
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
            "panorama": "../360_images/wc_kamar_utama.jpg",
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
            "panorama": "../360_images/wc_utama.jpg",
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
            "panorama": "../360_images/halaman_belakang.jpg",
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