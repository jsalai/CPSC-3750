const audio = document.getElementById("audio");
const playlistElement = document.getElementById("playlist");
const currentTimeDisplay = document.getElementById("current-time");

// Example playlist (replace with your own titles and times)
let playlist = [
  { title: "Intro", time: 0 },
  { title: "Chorus", time: 30 },
  { title: "Verse 1", time: 60 },
  { title: "Bridge", time: 120 },
  { title: "Outro", time: 180 },
];

// Initialize playlist display
function updatePlaylistDisplay() {
  playlistElement.innerHTML = playlist
    .map(
      (item, index) =>
        `<li><button onclick="playSegment(${item.time})">${item.title} (${item.time}s)</button></li>`
    )
    .join("");
}

// Play a segment
function playSegment(startTime) {
  audio.currentTime = startTime;
  audio.play();
}

// Rewind 5 seconds
function rewind() {
  audio.currentTime -= 5;
}

// Forward 5 seconds
function forward() {
  audio.currentTime += 5;
}

// Toggle play/pause
function togglePlayPause() {
  if (audio.paused) {
    audio.play();
  } else {
    audio.pause();
  }
}

// Add a new title
function addTitle() {
  const title = prompt("Enter the title:");
  const time = audio.currentTime;
  playlist.push({ title, time });
  playlist.sort((a, b) => a.time - b.time);
  updatePlaylistDisplay();
}

// Remove the current title
function removeTitle() {
  const currentTime = audio.currentTime;

  // Find the closest title in the playlist to the current time
  const closestTitle = playlist.reduce((prev, curr) => {
    return Math.abs(curr.time - currentTime) < Math.abs(prev.time - currentTime) ? curr : prev;
  });

  // Confirm with the user before removing
  const confirmRemove = confirm(`Are you sure you want to remove "${closestTitle.title}" at ${closestTitle.time}s?`);
  if (confirmRemove) {
    // Remove the closest title from the playlist
    playlist = playlist.filter((item) => item.time !== closestTitle.time);
    updatePlaylistDisplay();
  }
}

// Update current time display
audio.addEventListener("timeupdate", () => {
  currentTimeDisplay.textContent = `Current Time: ${audio.currentTime.toFixed(2)}`;
});

// Initialize the app
updatePlaylistDisplay();
