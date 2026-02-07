<?php
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("DB Connection Failed: ".mysqli_connect_error()); }

$album_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$album_res = mysqli_query($conn, "SELECT * FROM albums WHERE id=$album_id");
$album = mysqli_fetch_assoc($album_res);

if(!$album){ die("Album not found!"); }

// Prepare songs array
$songs = [];
$db_thumb_path = $album['album_image']; 
$default_thumb = 'pages/uploads/thumbnails/default.png'; // FIX default path

for($i=1; $i<=5; $i++){
    $field = 'album_music_'.$i;
    $db_audio_path = $album[$field];
    
    if(!empty($db_audio_path)){
        
        // FIX: No '../' needed, DB path (pages/uploads/...) is used directly
        $final_audio_path = $db_audio_path; 
        
        $songs[] = [
            'title' => pathinfo($db_audio_path, PATHINFO_FILENAME),
            'artist'=> $album['album_artist'] ?? 'Unknown Artist',
            'duration'=> '3:30', // default
            // FIX: No '../' needed
            'thumb' => !empty($db_thumb_path) ? $db_thumb_path : $default_thumb, 
            'audio' => $final_audio_path
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $album['album_name']; ?> - Album</title>
<style>
body {margin:0;font-family: Arial,sans-serif;background:#121212;color:#fff;}
.album-header {display:flex;gap:20px;padding:30px;align-items:center;}
.album-cover {width:200px;height:200px;border-radius:8px;object-fit:cover;}
.album-info h1 {font-size:32px;margin:0;}
.album-info .artist,.album-info .year {color:#b3b3b3;margin-top:4px;}
.controls {margin-top:12px;}
.controls button {background:none;border:none;color:#fff;font-size:16px;margin-right:10px;cursor:pointer;}
.play-btn {background-color:#fff;color:#000;padding:6px 16px;border-radius:20px;font-weight:bold;}
.song-list {padding:0 30px;}
.song-row {display:flex;align-items:center;padding:10px 0;border-bottom:1px solid #282828;cursor:pointer;transition:background 0.2s;}
.song-row:hover {background-color:#282828;}
.song-row.active {background-color:#333;}
.thumb {width:40px;height:40px;border-radius:4px;flex-shrink:0;object-fit:cover;}
.track-info {flex:1;display:flex;align-items:center;margin-left:12px;}
.track-text {display:flex;flex-direction:column;}
.track-title {font-size:16px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.track-artist {font-size:14px;color:#b3b3b3;margin-top:2px;}
.track-duration {width:50px;text-align:right;color:#b3b3b3;margin-left:16px;}
.options {width:20px;text-align:center;color:#b3b3b3;margin-left:16px;cursor:pointer;}
.player-bar {position:fixed;bottom:0;left:0;width:100%;background-color:#181818;padding:10px 20px;display:flex;justify-content:space-between;align-items:center;}
.player-info {display:flex;align-items:center;}
.player-info img {width:40px;height:40px;border-radius:4px;margin-right:10px;}
.player-controls button {background:none;border:none;color:#fff;font-size:18px;margin:0 8px;cursor:pointer;}
@media(max-width:600px){
  .album-header {flex-direction:column;align-items:center;text-align:center;}
  .album-cover {width:150px;height:150px;}
  .album-info {margin-left:0;margin-top:12px;}
  .track-duration,.options{display:none;}
}
</style>
</head>
<body>

<div class="album-header">
  <img class="album-cover" src="<?php echo $songs[0]['thumb'] ?? 'pages/uploads/thumbnails/default.png'; ?>" alt="Album Cover">
  <div class="album-info">
    <h1><?php echo $album['album_name']; ?></h1>
    <div class="artist"><?php echo $album['album_artist'] ?? 'Unknown Artist'; ?></div>
    <div class="year"><?php echo date('Y', strtotime($album['created_at'])); ?> • <?php echo count($songs); ?> songs</div>
    <div class="controls">
      <button class="play-btn" id="play-btn">&#9654; Play</button>
      <button>&#10084;</button>
      <button>&#8942;</button>
    </div>
  </div>
</div>

<div class="song-list" id="song-list"></div>

<div class="player-bar">
  <div class="player-info">
    <img id="player-thumb" src="<?php echo $songs[0]['thumb'] ?? '../uploads/thumbnails/default.png'; ?>" alt="Now Playing">
    <div>
      <div id="now-title">Song Title</div>
      <div style="font-size:14px;color:#b3b3b3;" id="now-artist">Artist Name</div>
    </div>
  </div>
  <div class="player-controls">
    <button id="prev">&#9664;&#9664;</button>
    <button id="pause">&#10074;&#10074;</button>
    <button id="next">&#9654;&#9654;</button>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const songs = <?php echo json_encode($songs); ?>;
    const songList = document.getElementById("song-list");
    const nowTitle = document.getElementById("now-title");
    const nowArtist = document.getElementById("now-artist");
    const playerThumb = document.getElementById("player-thumb");
    const playBtn = document.getElementById("play-btn");
    const prevBtn = document.getElementById("prev");
    const nextBtn = document.getElementById("next");

    let current = 0;
    const audio = new Audio();

    function renderSongs() {
        songList.innerHTML = "";
        songs.forEach((s, i) => {
            const div = document.createElement("div");
            div.className = "song-row";
            div.innerHTML = `
                <img class="thumb" src="${s.thumb}" alt="${s.title}">
                <div class="track-info">
                    <div class="track-text">
                        <div class="track-title">${s.title}</div>
                        <div class="track-artist">${s.artist}</div>
                    </div>
                </div>
                <div class="track-duration">${s.duration}</div>
                <div class="options">&#8942;</div>
            `;
            div.addEventListener("click", () => playSong(i));
            songList.appendChild(div);
        });
    }

    function highlightCurrent() {
        const rows = document.querySelectorAll(".song-row");
        rows.forEach((row, i) => row.classList.toggle("active", i === current));
    }

    function playSong(index) {
        current = index;
        const song = songs[index];
        nowTitle.textContent = song.title;
        nowArtist.textContent = song.artist;
        playerThumb.src = song.thumb;
        if (audio.src !== song.audio) audio.src = song.audio;
        audio.play();
        highlightCurrent();
        playBtn.innerHTML = "&#10074;&#10074;";
    }

    function togglePlayPause() {
        if (audio.paused) audio.play(); 
        else audio.pause();
    }

    audio.addEventListener("play", () => playBtn.innerHTML = "&#10074;&#10074;");
    audio.addEventListener("pause", () => playBtn.innerHTML = "&#9654;");
    audio.addEventListener("ended", () => { 
        current = (current + 1) % songs.length; 
        playSong(current); 
    });

    playBtn.addEventListener("click", togglePlayPause);
    prevBtn.addEventListener("click", () => { 
        current = (current - 1 + songs.length) % songs.length; 
        playSong(current); 
    });
    nextBtn.addEventListener("click", () => { 
        current = (current + 1) % songs.length; 
        playSong(current); 
    });

    renderSongs();
    if(songs.length>0) playSong(0);
});
</script>

</body>
</html>
