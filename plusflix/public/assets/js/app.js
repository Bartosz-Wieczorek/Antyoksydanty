// JS Logic for MovieFind

// function toggleFavorite(movieId) {
//     let favs = JSON.parse(getCookie('favorites') || '[]');
//     if (favs.includes(movieId)) {
//         favs = favs.filter(id => id !== movieId);
//         alert('Usunięto z ulubionych');
//     } else {
//         favs.push(movieId);
//         alert('Dodano do ulubionych');
//     }
//     // Set cookie for 1 year
//     document.cookie = "favorites=" + JSON.stringify(favs) + ";path=/;max-age=31536000";
// }

function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
    return null;
}

// Search Autocomplete (Draft)
const searchInput = document.querySelector('input[name="q"]');
// Implement actual fetch to API if endpoint exists, otherwise just placeholder
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        // Logic to fetch autocomplete suggestions
        // fetch('/api/search?q=' + e.target.value)...
    });
}
