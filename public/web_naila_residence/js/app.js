    var videoSrc = $("#ytplayer").attr("src");

    // Saat modal ditutup
    $("#videoModal").on('hidden.bs.modal', function (e) {
        $("#ytplayer").attr("src", "");
    });

    // Saat modal dibuka kembali
    $("#videoModal").on('show.bs.modal', function (e) {
        $("#ytplayer").attr("src", videoSrc);
    });


    // notes jika dibutuhkan

    //  // Cek apakah halaman ini diakses pertama kali
    // const hasVisited = localStorage.getItem('hasVisitedWelcomePage');
    // if (!hasVisited) {
    //     // Jika belum pernah diakses, mainkan audio
    //     const audio = document.getElementById('welcomeAudio');
    //     audio.play();

    //     // Tandai bahwa halaman sudah pernah diakses
    //     localStorage.setItem('hasVisitedWelcomePage', 'true');
    // }