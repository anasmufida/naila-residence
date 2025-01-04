 //video
const videoModal = document.getElementById('videoModal');
const videoPlayer = document.getElementById('ytplayer');

// Event ketika modal dibuka
videoModal.addEventListener('shown.bs.modal', function () {
  videoPlayer.play(); // Mulai pemutaran video
});

// Event ketika modal ditutup
videoModal.addEventListener('hidden.bs.modal', function () {
  videoPlayer.pause(); // Hentikan video
  videoPlayer.currentTime = 0; // Reset waktu ke awal
});


// notes jika dibutuhkan

//video

//  // Cek apakah halaman ini diakses pertama kali
// const hasVisited = localStorage.getItem('hasVisitedWelcomePage');
// if (!hasVisited) {
//     // Jika belum pernah diakses, mainkan audio
//     const audio = document.getElementById('welcomeAudio');
//     audio.play();

//     // Tandai bahwa halaman sudah pernah diakses
//     localStorage.setItem('hasVisitedWelcomePage', 'true');
// }