
// Không hiện thông báo phiên bản cũ
document.addEventListener('DOMContentLoaded', function() {
  if (window.CKEDITOR) {
    document.querySelectorAll('textarea.ckeditor').forEach(el => {
      CKEDITOR.replace(el.id);
    });
  }
});
