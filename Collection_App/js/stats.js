const API_KEY = 'b9c3aca38bfd4afba3bee4cf6ed2821d'; // Replace with your actual key
const BASE_URL = 'https://api.rawg.io/api';

async function loadStatistics() {
    try {
        showLoading();
        const stats = await fetchStatistics();
        displayStatistics(stats);
    } catch (error) {
        console.error("Failed to load statistics:", error);
        document.getElementById('statsContainer').innerHTML = `
            <div class="error">
                <p>Failed to load statistics. ${error.message}</p>
                <p>Please check your API key and network connection.</p>
            </div>
        `;
    }
}

async function fetchStatistics() {
    // Fetch data for statistics
    const [genresRes, recentRes, topRatedRes] = await Promise.all([
        fetch(`${BASE_URL}/games?key=${API_KEY}&page_size=50`),
        fetch(`${BASE_URL}/games?key=${API_KEY}&ordering=-released&page_size=5`),
        fetch(`${BASE_URL}/games?key=${API_KEY}&ordering=-rating&page_size=5`)
    ]);

    if (!genresRes.ok || !recentRes.ok || !topRatedRes.ok) {
        throw new Error("One or more API requests failed");
    }

    const [genresData, recentData, topRatedData] = await Promise.all([
        genresRes.json(),
        recentRes.json(),
        topRatedRes.json()
    ]);

    // Process genre data
    const genreCounts = {};
    genresData.results.forEach(game => {
        game.genres?.forEach(genre => {
            genreCounts[genre.name] = (genreCounts[genre.name] || 0) + 1;
        });
    });

    const sortedGenres = Object.entries(genreCounts)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 5);

    return {
        totalGames: 500000, // RAWG has over 500k games
        topGenres: sortedGenres,
        recentReleases: recentData.results.map(game => ({
            name: game.name,
            date: game.released || 'Unknown'
        })),
        topRated: topRatedData.results.map(game => ({
            name: game.name,
            rating: Math.round(game.rating)
        }))
    };
}

function displayStatistics(stats) {
    const statsContainer = document.getElementById('statsContainer');
    
    statsContainer.innerHTML = `
        <div class="stats-grid">
            <div class="stat-card">
                <h2>Total Games in Database</h2>
                <p class="big-number">${stats.totalGames.toLocaleString()}+</p>
                <p class="stat-description">From RAWG.io database</p>
            </div>
            
            <div class="stat-card">
                <h2>Top Genres</h2>
                <ul class="stat-list">
                    ${stats.topGenres.map(([genre, count]) => `
                        <li>${genre} <span class="stat-value">${count}</span></li>
                    `).join('')}
                </ul>
            </div>
            
            <div class="stat-card">
                <h2>Recent Releases</h2>
                <ul class="stat-list">
                    ${stats.recentReleases.map(game => `
                        <li>${game.name} <span class="stat-date">${game.date}</span></li>
                    `).join('')}
                </ul>
            </div>
            
            <div class="stat-card">
                <h2>Top Rated Games</h2>
                <ul class="stat-list">
                    ${stats.topRated.map(game => `
                        <li>${game.name} <span class="stat-rating">${game.rating}/5</span></li>
                    `).join('')}
                </ul>
            </div>
        </div>
    `;
}

function showLoading() {
    document.getElementById('statsContainer').innerHTML = `
        <div class="loading">
            <div class="loader"></div>
            <p>Loading statistics...</p>
        </div>
    `;
}

// Initialize when page loads
window.addEventListener('DOMContentLoaded', loadStatistics);
