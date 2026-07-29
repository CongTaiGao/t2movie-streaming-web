



$(document).ready(function() {

  $('#upcomment input').keypress(function(e) {
    if (e.key === 'Enter'){
      e.preventDefault(); 
        var formData = $('#upcomment').serialize(); // Serialize toàn bộ form thành chuỗi query string
        $('#com_place').val('');
      // Gửi AJAX
      $.ajax({
        url: base_url+'view/comment.php', // Đường dẫn tới file PHP xử lý
        type: 'POST',
        data: formData, // Gửi dữ liệu serialized từ form
        success: function(response) {
          $('#com_show').html(response); // Hiển thị kết quả trả về
        },
        error: function() {
          $('#com_show').html('Có lỗi xảy ra.');
        }
        });
    }
    

    
  });
});




function deletecomment(commentId, movieId,profileId) {
  if(confirm('Are you sure want to delete this comment?')){
    $.ajax({
        url: base_url+"/view/comment.php",
        type: "POST",
        data: { comment_del: commentId, id_movie: movieId, proid: profileId},
        success: function(response) {
            $("#com_show").html(response); 
        },
      error: function() {
      $('#com_show').html('Có lỗi xảy ra.');
      }
    });
  }
}


