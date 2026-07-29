const toggleBtn = document.getElementById('toggleSidebarBtn');
const sidebar = document.getElementById('sidebar');
const content = document.getElementById('mainContent');

toggleBtn.addEventListener('click', function () {
  sidebar.classList.toggle('collapsed');
  content.classList.toggle('collapsed');
  if (sidebar.classList.contains('collapsed')) {
    document.querySelectorAll('.collapse.show').forEach(el => {
      bootstrap.Collapse.getOrCreateInstance(el).hide();
    });
  }
});

// Mở rộng sidebar nếu submenu được bấm khi đang collapsed
document.querySelectorAll('.nav-link[data-bs-toggle="collapse"]').forEach(link => {
  link.addEventListener('click', () => {
    if (sidebar.classList.contains('collapsed')) {
      sidebar.classList.remove('collapsed');
      content.classList.remove('collapsed');
    }
  });
});


$('#changepass').click(function() {
  let newpass = $('#newpass').val();
  let confirmpass = $('#confirmpass').val();

  $.ajax({
    url: 'model/user.php', // Đường dẫn đến file xử lý PHP
    type: 'POST',
    data: { npass: newpass , cfpass: confirmpass}, // Dữ liệu gửi lên server
    success: function(response) {
      $('#errorpass').html(response); // Hiển thị kết quả trả về
      if ($('#errorpass').html().trim().include('')) {
        // $('#passModal').removeClass('fade').modal('show');
        // $('#passModal').fadeOut();
        // $('#passModal').css('display', 'none');
        // $('#passModal').modal('hide');
        
      }
    },
    error: function(xhr, status, error) {
      $('#errorpass').html('Có lỗi xảy ra: ' + error);
    }
  });
});



$('#changlogname').click(function() {
  let newname = $('#newname').val();

  $.ajax({
    url: 'model/user.php', // Đường dẫn đến file xử lý PHP
    type: 'POST',
    data: { nname: newname}, // Dữ liệu gửi lên server
    success: function(response) {
      $('#errorlogname').html(response); // Hiển thị kết quả trả về
      if ($('#errorlogname').html().trim() === '') {
        // $('#passModal').removeClass('fade').modal('show');
        // $('#passModal').fadeOut();
        // $('#passModal').css('display', 'none');
        // $('#usernameModal').modal('hide');
        
      }
    },
    error: function(xhr, status, error) {
      $('#errorlogname').html('Có lỗi xảy ra: ' + error);
    }
  });
});