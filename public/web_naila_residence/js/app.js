const videoModal = document.getElementById('videoModal');
const videoPlayer = document.getElementById('ytplayer');

if (videoModal && videoPlayer) {
  videoModal.addEventListener('shown.bs.modal', () => {
    videoPlayer.play().catch(() => {
      // Kontrol video tetap tersedia jika browser memblokir autoplay.
    });
  });
  videoModal.addEventListener('hidden.bs.modal', () => {
    videoPlayer.pause();
    videoPlayer.currentTime = 0;
  });
}

const whatsappChat = document.getElementById('whatsapp-chat');
if (whatsappChat) {
  document.querySelectorAll('.blantershow-chat, .close-chat').forEach(link => {
    link.addEventListener('click', event => {
      event.preventDefault();
      const open = link.classList.contains('blantershow-chat');
      whatsappChat.classList.toggle('show', open);
      whatsappChat.classList.toggle('hide', !open);
    });
  });
}
