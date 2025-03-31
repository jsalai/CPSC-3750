const API_KEY = 'b9c3aca38bfd4afba3bee4cf6ed2821d'; // Replace with your actual key
const BASE_URL = 'https://api.rawg.io/api';

const urlParams = new URLSearchParams(window.location.search);
const gameId = urlParams.get('id');

async function loadGameDetails() {
    if (!gameId) {
        document.getElementById('gameDetails').innerHTML = '<p>No game specified.</p>';
        return;
    }

    try {
        const game = await fetchGameDetails(gameId);
        displayGameDetails(game);
    } catch (error) {
        document.getElementById('gameDetails').innerHTML = `<p class="error">Failed to load game details. ${error.message}</p>`;
    }
}

async function fetchGameDetails(id) {
    const response = await fetch(`${BASE_URL}/games/${id}?key=${API_KEY}`);
    const data = await response.json();
    return data;
}

function displayGameDetails(game) {
    const detailsContainer = document.getElementById('gameDetails');
    
    const coverUrl = game.background_image || 'https://via.placeholder.com/264x352?text=No+Cover';
    const releaseDate = game.released || 'Unknown';
    const platforms = game.platforms?.map(p => p.platform.name).join(', ') || 'Unknown';
    const genres = game.genres?.map(g => g.name).join(', ') || 'Unknown';
    const rating = game.rating ? Math.round(game.rating) : 'N/A';

    detailsContainer.innerHTML = `
        <div class="game-detail-container">
            <div class="game-cover-container">
                <img src="${coverUrl}" alt="${game.name}" class="game-cover-large">
            </div>
            <div class="game-info">
                <h1>${game.name}</h1>
                <p><strong>Release Date:</strong> ${releaseDate}</p>
                <p><strong>Platforms:</strong> ${platforms}</p>
                <p><strong>Genres:</strong> ${genres}</p>
                <p><strong>Rating:</strong> ${rating}/5 (${game.ratings_count || 0} votes)</p>
                <div class="game-summary">
                    <h3>Description</h3>
                    <p>${game.description_raw || game.description || 'No description available.'}</p>
                </div>
            </div>
        </div>
    `;
}

window.addEventListener('DOMContentLoaded', loadGameDetails);
