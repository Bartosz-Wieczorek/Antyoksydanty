<?php include __DIR__ . '/layout/header.php'; ?>

<div class="hero">
    <h1>Znajdź idealny film na<br><span class="text-accent">wieczór</span></h1>
    <p>Przeszukuj bazę filmów, sprawdzaj oceny i dowiedz się, na jakiej platformie streamingowej dostępny jest wybrany tytuł.</p>
    
    <form action="/search" method="GET" style="display:flex; gap:10px; width:100%; max-width:500px; position:relative;" autocomplete="off">
        <input type="text" name="q" id="search-input" placeholder="Wpisz tytuł filmu..." style="border-radius:50px; border:none; background:rgba(255,255,255,0.1); backdrop-filter:blur(5px);">
        <button type="submit" class="btn-primary">Szukaj</button>
        <div id="search-suggestions" style="position:absolute; top:100%; left:0; right:0; background:#111; border-radius:8px; border:1px solid #333; margin-top:5px; display:none; z-index:1000; overflow:hidden;"></div>
    </form>
</div>

<script>
    const searchInput = document.getElementById('search-input');
    const suggestionsBox = document.getElementById('search-suggestions');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value;

        if (query.length < 2) {
            suggestionsBox.style.display = 'none';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`/search/suggest?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    suggestionsBox.innerHTML = '';
                    if (data.length > 0) {
                        suggestionsBox.style.display = 'block';
                        data.forEach(movie => {
                            const div = document.createElement('div');
                            div.style.padding = '10px';
                            div.style.cursor = 'pointer';
                            div.style.borderBottom = '1px solid #222';
                            div.style.display = 'flex';
                            div.style.alignItems = 'center';
                            div.style.gap = '10px';
                            div.onmouseover = () => div.style.background = '#222';
                            div.onmouseout = () => div.style.background = 'transparent';
                            
                            const poster = movie.poster ? `<img src="${movie.poster}" style="width:30px; height:45px; object-fit:cover; border-radius:3px;">` : '';
                            
                            div.innerHTML = `
                                ${poster}
                                <div>
                                    <div style="font-weight:bold; color:#fff;">${movie.title}</div>
                                    <div style="font-size:0.8rem; color:#888;">${movie.year || ''}</div>
                                </div>
                            `;
                            
                            div.onclick = () => window.location.href = `/movie?id=${movie.id}`;
                            suggestionsBox.appendChild(div);
                        });
                    } else {
                        suggestionsBox.style.display = 'none';
                    }
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.style.display = 'none';
        }
    });
</script>

<div class="container">
    <?php if(!empty($movies)): ?>
        <h2 class="grid-title">Polecane Filmy</h2>
        <div class="movie-grid">
            <?php foreach ($movies as $movie): ?>
                <div class="movie-card">
                    <a href="/movie?id=<?= $movie['id'] ?>">
                        <img src="<?= htmlspecialchars($movie['poster_url'] ?? '/assets/img/placeholder.jpg') ?>" class="movie-poster" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <div class="movie-info">
                            <h3 class="movie-title"><?= htmlspecialchars($movie['title']) ?></h3>
                            <div class="movie-meta">
                                <span class="star">★ <?= isset($movie['avg_rating']) && $movie['avg_rating'] ? $movie['avg_rating'] : 'Brak' ?></span>
                                <span>•</span>
                                <span><?= $movie['release_year'] ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align:center; padding: 100px 0;">
             <h3>Brak filmów w bazie.</h3>
             <p>Zaloguj się do panelu admina aby dodać filmy.</p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
