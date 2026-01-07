<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Now Playing - Music</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="player-container">
        <!-- Header -->
        <div class="player-header">
            <button class="player-back" onclick="window.history.back()">
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>


        <!-- Player Content -->
        <div class="player-content"> 
        <audio id="audioPlayer" preload="metadata"></audio>
            <!-- Album Art -->

            <div class="album-art">
                <i class="fas fa-music" id="albumIcon"></i>
            </div>


            <!-- Song Details -->
            <div class="song-details">
                <h2 class="current-song-title" id="songTitle">Peaceful Morning</h2>
                <p class="current-song-artist" id="songArtist">Meditation</p>
            </div>

            <!-- Progress Bar -->
            <div class="progress-section">
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <div class="progress-time">
                    <span id="currentTime">0:00</span>
                    <span id="totalTime">14:60</span>
                </div>
            </div>

            <!-- Player Controls -->
            <div class="player-controls">
                <button class="control-btn" id="prevBtn">
                    <i class="fas fa-backward"></i>
                </button>
                <button class="control-btn play-pause" id="playPauseBtn">
                    <i class="fas fa-play" id="playIcon"></i>
                </button>
                <button class="control-btn" id="nextBtn">
                    <i class="fas fa-forward"></i>
                </button>
            </div>

            <!-- Player Actions -->
            <div class="player-actions">
                <button class="action-btn" id="shuffleBtn">
                    <i class="fas fa-random"></i>
                    <span>Shuffle</span>
                </button>
                <button class="action-btn" id="repeatBtn">
                    <i class="fas fa-redo"></i>
                    <span>Repeat</span>
                </button>
                <button class="action-btn" id="shareBtn">
                    <i class="fas fa-share-alt"></i>
                    <span>Share</span>
                </button>
            </div>
        </div>
    </div>

    <div class="volume-control">
    <i class="fas fa-volume-up" id="volumeIcon"></i>
    <input type="range" id="volumeSlider" min="0" max="1" step="0.01" value="1">
</div>


<script>
const urlParams = new URLSearchParams(window.location.search);
const songTitle = urlParams.get('song');
const category = urlParams.get('category');

const audio = document.getElementById("audioPlayer");
const playPauseBtn = document.getElementById("playPauseBtn");
const playIcon = document.getElementById("playIcon");
const progressFill = document.getElementById("progressFill");
const currentTimeEl = document.getElementById("currentTime");
const totalTimeEl = document.getElementById("totalTime");
const volumeSlider = document.getElementById("volumeSlider");
const volumeIcon = document.getElementById("volumeIcon");

// 🔹 SET SONG DETAILS
document.getElementById("songTitle").innerText = songTitle || "Peaceful Morning";
document.getElementById("songArtist").innerText =
    category ? category.charAt(0).toUpperCase() + category.slice(1) : "Meditation";

// 🔹 SET AUDIO SOURCE (FROM DATABASE PATH)
audio.src = `../Meditation/${songTitle}.mp3`; // 🔥 IMPORTANT

// 🔹 PLAY / PAUSE
playPauseBtn.addEventListener("click", () => {
    if (audio.paused) {
        audio.play();
        playIcon.className = "fas fa-pause";
    } else {
        audio.pause();
        playIcon.className = "fas fa-play";
    }
});

// 🔹 UPDATE TIME & PROGRESS
audio.addEventListener("timeupdate", () => {
    const progress = (audio.currentTime / audio.duration) * 100;
    progressFill.style.width = progress + "%";
    currentTimeEl.textContent = formatTime(audio.currentTime);
});

// 🔹 TOTAL DURATION
audio.addEventListener("loadedmetadata", () => {
    totalTimeEl.textContent = formatTime(audio.duration);
});

// 🔹 SEEK ON CLICK
document.querySelector(".progress-bar").addEventListener("click", (e) => {
    const width = e.target.clientWidth;
    const clickX = e.offsetX;
    audio.currentTime = (clickX / width) * audio.duration;
});

// 🔹 VOLUME CONTROL
volumeSlider.addEventListener("input", () => {
    audio.volume = volumeSlider.value;

    volumeIcon.className =
        audio.volume == 0 ? "fas fa-volume-mute" :
        audio.volume < 0.5 ? "fas fa-volume-down" :
        "fas fa-volume-up";
});

// 🔹 PREVIOUS / NEXT (BASIC)
document.getElementById("prevBtn").onclick = () => {
    audio.currentTime = 0;
};

document.getElementById("nextBtn").onclick = () => {
    audio.currentTime = audio.duration;
};

// 🔹 FORMAT TIME
function formatTime(time) {
    const min = Math.floor(time / 60);
    const sec = Math.floor(time % 60);
    return `${min}:${sec < 10 ? "0" : ""}${sec}`;
}
</script>
</body>
</html>

