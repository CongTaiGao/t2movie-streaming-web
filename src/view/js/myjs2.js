
$(document).ready(function() {
    
    function loadEpisodes(season, movieId) {

        $.ajax({
            url: base_url+"/view/episodes.php",
            type: "POST",
            data: { movieId: movieId, season: season },
            success: function(response) {
                $("#episodeList").html(response); // Hiển thị danh sách tập phim
            }
        });
    }

    // Gọi khi trang tải lần đầu
    let selectedValue = $("#seasonSelect").val();
    let parts = selectedValue.split("|");
    let defaultMovieId = parts[0]; 
    let defaultSeason = parts[1];
    loadEpisodes(defaultMovieId, defaultSeason);

    // Khi chọn season khác
    $("#seasonSelect").change(function() {
        let selectedValue = $(this).val();
        let parts = selectedValue.split("|");
        let movieId = parts[0];
        let season = parts[1];

        loadEpisodes(movieId, season);
    });
});


function playEpisode(idmovie, season, episode) {
    // Dữ liệu gửi đi
    let formData = new FormData();
    formData.append("idmovie", idmovie);
    formData.append("season", season);
    formData.append("episode", episode);

    // Gửi AJAX POST request đến PHP
    fetch(base_url+"/view/episodes.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text()) // Nhận dữ liệu từ PHP
    .then(videoHtml => {
        // Xóa video cũ và thay bằng video mới
        document.getElementById("video-play").innerHTML = videoHtml;
    })
    // .catch(error => console.error("Lỗi:", error));
}
