<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Spotify Album Page Fully Functional</title>
<style>
body {margin:0;font-family: Arial,sans-serif;background-color:#121212;color:#fff;}
.album-header {display:flex;gap:20px;padding:30px;align-items:center;}
.album-cover {width:200px;height:200px;border-radius:8px;}
.album-info h1 {font-size:32px;margin:0;}
.album-info .artist,.album-info .year {color:#b3b3b3;margin-top:4px;}
.controls {margin-top:12px;}
.controls button {background:none;border:none;color:#fff;font-size:16px;margin-right:10px;cursor:pointer;}
.play-btn {background-color:#fff;color:#000;padding:6px 16px;border-radius:20px;font-weight:bold;}
.song-list {padding:0 30px;}
.song-row {display:flex;align-items:center;padding:10px 0;border-bottom:1px solid #282828;cursor:pointer;transition:background 0.2s;}
.song-row:hover {background-color:#282828;}
.song-row.active {background-color:#333;}
.thumb {width:40px;height:40px;border-radius:4px;flex-shrink:0;}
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
  <img class="album-cover" src="img/kaifi khalil.jpg" alt="Album Cover">
  <div class="album-info">
    <h1>Greatest Hits</h1>
    <div class="artist">Kaifi Khalil</div>
    <div class="year">2023 • 12 songs</div>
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
    <img id="player-thumb" src="img/kaifi khalil.jpg" alt="Now Playing">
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
// Song Data
const songs=[
  {title:"Song One",artist:"Artist Name",duration:"3:45",thumb:"img/kaifi khalil.jpg",audio:"https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"},
  {title:"Second Song",artist:"Artist Name",duration:"4:12",thumb:"img/talwinder.jpg",audio:"https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3"},
  {title:"Third Track",artist:"Artist Name",duration:"2:58",thumb:"img/young stunners.jpg",audio:"https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3"},
  {title:"Fourth Song",artist:"Artist Name",duration:"5:01",thumb:"img/bg-img/a2.jpg",audio:"https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3"},
  {title:"Fifth Song",artist:"Artist Name",duration:"3:30",thumb:"img/bg-img/a4.jpg",audio:"https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3"}
];

const songList=document.getElementById("song-list");
const nowTitle=document.getElementById("now-title");
const nowArtist=document.getElementById("now-artist");
const playerThumb=document.getElementById("player-thumb");
const playBtn=document.getElementById("play-btn");
const pauseBtn=document.getElementById("pause");
const prevBtn=document.getElementById("prev");
const nextBtn=document.getElementById("next");

let current=0;
const audio=new Audio();

// Render Song List
function renderSongs(){
  songList.innerHTML="";
  songs.forEach((s,i)=>{
    const div=document.createElement("div");
    div.className="song-row";
    div.innerHTML=`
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
    div.addEventListener("click",()=>playSong(i));
    songList.appendChild(div);
  });
}

// Highlight currently playing
function highlightCurrent(){
  const rows=document.querySelectorAll(".song-row");
  rows.forEach((row,i)=>{
    row.classList.toggle("active",i===current);
  });
}

// Play a song
function playSong(index){
  current=index;
  const song=songs[index];
  nowTitle.textContent=song.title;
  nowArtist.textContent=song.artist;
  playerThumb.src=song.thumb;
  if(audio.src !== song.audio){audio.src=song.audio;}
  audio.play();
  highlightCurrent();
}

// Update both buttons
function updatePlayPauseButtons(){
  const symbol = audio.paused ? "&#9654;" : "&#10074;&#10074;"; // ► / ❚❚
  playBtn.innerHTML = symbol;
  pauseBtn.innerHTML = symbol;
}

// Toggle Play/Pause
function togglePlayPause(){
  if(audio.paused){
    audio.play();
  } else {
    audio.pause();
  }
}

// Event listeners
playBtn.addEventListener("click", togglePlayPause);
pauseBtn.addEventListener("click", togglePlayPause);
audio.addEventListener("play", updatePlayPauseButtons);
audio.addEventListener("pause", updatePlayPauseButtons);
audio.addEventListener("ended", ()=>{current=(current+1)%songs.length;playSong(current);});

// Next/Previous buttons
nextBtn.addEventListener("click",()=>{current=(current+1)%songs.length;playSong(current);});
prevBtn.addEventListener("click",()=>{current=(current-1+songs.length)%songs.length;playSong(current);});

// Initial Render
renderSongs();
playSong(0);
</script>

</body>
</html>