


function play(){
    const video = document.getElementById("streaming");
    const playButton = document.getElementById("playStream");

    playButton.addEventListener("click", () => {
        if (video.paused) {
            video.play();
            playButton.style.display = "none"; // Ẩn nút khi video chạy
        }
    });

    // Khi video dừng, hiển thị lại nút play
    video.addEventListener("pause", () => {
        playButton.style.display = "flex";
    });

    video.addEventListener("play", () => {
        playButton.style.display = "none";
    });
}






