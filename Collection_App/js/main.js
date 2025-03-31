const API_KEY = 'b9c3aca38bfd4afba3bee4cf6ed2821d'; // Replace with your actual key
const BASE_URL = 'https://api.rawg.io/api';

const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const resultsContainer = document.getElementById('resultsContainer');

searchBtn.addEventListener('click', searchGames);
searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') searchGames();
});

async function searchGames() {
    const searchTerm = searchInput.value.trim();
    
    if (!searchTerm) {
        fetchPopularGames();
        return;
    }

    try {
        const response = await fetch(`${BASE_URL}/games?key=${API_KEY}&search=${searchTerm}&page_size=100`);
        const data = await response.json();
        displayResults(data.results);
    } catch (error) {
        resultsContainer.innerHTML = `<p class="error">Failed to fetch games. ${error.message}</p>`;
    }
}

async function fetchPopularGames() {
    try {
        const response = await fetch(`${BASE_URL}/games?key=${API_KEY}&ordering=-rating&page_size=50`);
        const data = await response.json();
        displayResults(data.results);
    } catch (error) {
        resultsContainer.innerHTML = `<p class="error">Failed to load popular games. ${error.message}</p>`;
    }
}

function displayResults(games) {
    if (!games || games.length === 0) {
        resultsContainer.innerHTML = '<p>No games found. Try a different search term.</p>';
        return;
    }

    let html = `
        <table class="game-table">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Name</th>
                    <th>Release Date</th>
                    <th>Platforms</th>
                </tr>
            </thead>
            <tbody>`;

    games.forEach(game => {
        const coverUrl = game.background_image || 'https://via.placeholder.com/90x120?text=No+Cover';
        const releaseDate = game.released || 'Unknown';
        const platforms = game.platforms?.map(p => p.platform.name).join(', ') || 'Unknown';

        html += `
            <tr onclick="viewGameDetails(${game.id})">
                <td><img src="${coverUrl}" alt="${game.name}" class="game-cover"></td>
                <td>${game.name}</td>
                <td>${releaseDate}</td>
                <td>${platforms}</td>
            </tr>
        `;
    });

    html += `</tbody></table>`;
    resultsContainer.innerHTML = html;
}

function viewGameDetails(gameId) {
    window.location.href = `details.html?id=${gameId}`;
}

window.addEventListener('DOMContentLoaded', fetchPopularGames);
