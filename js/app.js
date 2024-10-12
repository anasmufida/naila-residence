    var videoSrc = $("#ytplayer").attr("src");
        
    // Saat modal ditutup
    $("#videoModal").on('hidden.bs.modal', function (e) {
        $("#ytplayer").attr("src", "");
    });
        
    // Saat modal dibuka kembali
    $("#videoModal").on('show.bs.modal', function (e) {
        $("#ytplayer").attr("src", videoSrc);
        });