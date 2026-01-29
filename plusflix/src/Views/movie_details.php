<?php include __DIR__ . '/layout/header.php'; ?>

<div class="movie-banner">
    <!-- Using poster as banner background for now, ideally would be a banner_url -->
    <img src="<?= htmlspecialchars($movie['poster_url'] ?? '/assets/img/placeholder.jpg') ?>" class="banner-bg" alt="Banner">
    
    <div class="banner-content">
        <div class="container">
            <h1 class="banner-title"><?= htmlspecialchars($movie['title']) ?></h1>
            <div class="banner-meta">
                <span class="star">★ <?= $averageRating ? $averageRating : 'Brak ocen' ?></span>
                <span>•</span>
                <span><?= $movie['release_year'] ?></span>
                <span>•</span>
                <span>
                    <?php 
                    $catNames = array_map(function($c){ return $c['name']; }, $categories);
                    echo implode(', ', $catNames);
                    ?>
                </span>
            </div>
            <p style="max-width: 600px; font-size:1.1rem; color:#ccc; margin-bottom:30px;">
                <?= htmlspecialchars($movie['description']) ?>
            </p>
            
            <div style="display:flex; gap:15px;">
                <?php if ($userId): ?>
                    <button id="favBtn" class="btn-primary" onclick="toggleFavorite(<?= $movie['id'] ?>)">
                        <?= $isFavorite ? 'Usuń z ulubionych' : 'Dodaj do ulubionych' ?>
                    </button>
                    <a href="#rating-section" class="btn-primary" style="background:#333; color:white;">Oceń film</a>
                <?php else: ?>
                     <a href="/admin/login" class="btn-primary" style="background:#444;">Zaloguj się, aby używać funkcji</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    
    <div style="text-align:center; margin-bottom: 60px;">
        <h2 style="font-size: 2.5rem; margin-bottom: 40px;">Film dostępny na platformach</h2>
        
        <?php if(empty($streamings)): ?>
            <p>Brak informacji o dostępności.</p>
        <?php else: ?>
            <div style="display:flex; justify-content:center; gap: 40px; flex-wrap:wrap;">
            <?php foreach ($streamings as $st): ?>
                <div style="text-align:center;">
                    <h3 style="font-size: 3rem; color:red; margin-bottom:20px; text-transform:uppercase; font-weight:900;">
                        <?= htmlspecialchars($st['name']) ?>
                    </h3>
                    <?php if(!empty($st['season_info'])): ?>
                        <p style="color: #aaa; margin-bottom: 10px;">Dostępność: <?= htmlspecialchars($st['season_info']) ?></p>
                    <?php endif; ?>
                    <!-- Assuming name works as logo replacement for now as per image style -->
                    <a href="<?= htmlspecialchars($st['url_to_watch']) ?>" target="_blank" class="btn-primary" style="padding: 10px 40px;">Sprawdź</a>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div id="rating-section" style="max-width: 800px; margin: 0 auto; border-top: 1px solid #222; padding-top:40px;">
        
        <!-- Ratings -->
        <!-- Ratings -->
        <div style="text-align:center; margin-bottom:40px;">
             <h3>Twoja ocena</h3>
             <?php if ($userId): ?>
                <div id="stars-container" class="star-rating <?= $userRating ? 'disabled' : '' ?>" style="font-size:2.5rem; cursor:pointer;" data-movie-id="<?= $movie['id'] ?>">
                    <?php for($i=1; $i<=10; $i++): ?>
                        <span class="star-icon" data-value="<?= $i ?>" style="color: <?= $i <= $userRating ? '#ffc107' : '#555' ?>;">★</span>
                    <?php endfor; ?>
                </div>
                
                <div id="user-rating-actions" style="margin-top:10px;">
                    <?php if ($userRating): ?>
                        <p style="color:#ccc;">Twoja ocena: <?= $userRating ?>/10</p>
                        <button class="btn-primary" onclick="enableRatingChange()">Zmień ocenę</button>
                    <?php endif; ?>
                </div>
                <div id="rating-msg"></div>
             <?php else: ?>
                <p><a href="/admin/login">Zaloguj się</a>, aby ocenić film.</p>
             <?php endif; ?>
        </div>

        <!-- Add Comment -->
        <div style="margin-bottom: 40px;">
            <h3>Dodaj komentarz</h3>
            <?php if ($userId): ?>
                <form action="/interaction/comment" method="POST">
                    <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">
                    <textarea name="content" rows="4" placeholder="Napisz coś o filmie..." style="width:100%; background:#111; border:1px solid #333; padding:10px; color:white; margin-bottom:10px;"></textarea>
                    <button type="submit" class="btn-primary">Wyślij</button>
                </form>
            <?php else: ?>
                <p>Musisz być zalogowany, aby komentować.</p>
            <?php endif; ?>
        </div>

        <!-- List Comments -->
        <div class="comments-list">
            <h3>Komentarze (<?= count($comments) ?>)</h3>
            <?php if (empty($comments)): ?>
                <p style="color:#777;">Brak komentarzy. Bądź pierwszy!</p>
            <?php else: ?>
                <?php foreach($comments as $comment): ?>
                    <div style="background:#1a1a1a; padding:15px; margin-bottom:15px; border-radius:5px;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
                            <strong style="color:#e50914;"><?= htmlspecialchars($comment['username']) ?></strong>
                            <small style="color:#666;"><?= $comment['created_at'] ?></small>
                        </div>
                        <p style="margin:0;"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function toggleFavorite(movieId) {
        fetch('/interaction/favorite', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({movie_id: movieId})
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const btn = document.getElementById('favBtn');
                if(data.is_favorite) {
                    btn.innerText = 'Usuń z ulubionych';
                } else {
                    btn.innerText = 'Dodaj do ulubionych';
                }
            } else {
                if(data.redirect) window.location.href = data.redirect;
            }
        });
    }

    function enableRatingChange() {
        const container = document.getElementById('stars-container');
        container.classList.remove('disabled');
        // Reset current visual state to 0 if we are changing? Or keep current?
        // Let's keep current visual state but allow hover.
        document.getElementById('user-rating-actions').style.display = 'none';
        document.getElementById('rating-msg').innerText = 'Wybierz nową ocenę';
        
        // Reset stored rating in dataset to allow visual reset on mouseout if needed
        // container.setAttribute('data-current-rating', 0); 
    }

    const starsContainer = document.getElementById('stars-container');
    const stars = starsContainer.querySelectorAll('.star-icon');

    // Helper to color stars
    function colorStars(rating) {
        stars.forEach(s => {
            // parseInt is CRITICAL here because "10" < "5" in specific string comparisons depending on context, 
            // actually "10" < "5" is true lexicographically (1 < 5).
            if(parseInt(s.getAttribute('data-value')) <= parseInt(rating)) {
                s.style.color = '#ffc107';
            } else {
                s.style.color = '#555';
            }
        });
    }

    stars.forEach(star => {
        // Hover Effect
        star.addEventListener('mouseover', function() {
            if (starsContainer.classList.contains('disabled')) return;
            const rating = this.getAttribute('data-value');
            colorStars(rating);
        });

        // Click (Vote)
        star.addEventListener('click', function() {
            if (starsContainer.classList.contains('disabled')) return;

            const rating = this.getAttribute('data-value');
            const movieId = starsContainer.getAttribute('data-movie-id');
            
            fetch('/interaction/rate', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({movie_id: movieId, rating: rating})
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    // Update UI - Set persistent attribute
                    starsContainer.setAttribute('data-current-rating', rating);
                    colorStars(rating);
                    
                    document.getElementById('rating-msg').innerText = 'Dziękujemy za ocenę!';
                    
                    // Re-disable
                    starsContainer.classList.add('disabled');
                    
                    // Show "Change Rating"
                    const actions = document.getElementById('user-rating-actions');
                    if(actions) {
                        actions.style.display = 'block';
                        actions.innerHTML = '<p style="color:#ccc;">Twoja ocena: '+rating+'/10</p><button class="btn-primary" onclick="enableRatingChange()">Zmień ocenę</button>';
                    } else {
                        // Create if not exists (first time rating)
                        const newActions = document.createElement('div');
                        newActions.id = 'user-rating-actions';
                        newActions.style.marginTop = '10px';
                        newActions.innerHTML = '<p style="color:#ccc;">Twoja ocena: '+rating+'/10</p><button class="btn-primary" onclick="enableRatingChange()">Zmień ocenę</button>';
                        document.getElementById('rating-msg').before(newActions);
                    }
                }
            });
        });
    });

    // Reset on mouse leave
    starsContainer.addEventListener('mouseleave', function() {
        if (this.classList.contains('disabled')) return;
        // Revert to saved rating or 0
        // We need to know the CURRENT saved rating.
        // PHP renders explicit colors, so we can infer or pass it.
        // Ideally we store it in data attribute on load.
        const currentRating = this.getAttribute('data-current-rating') || 0;
        colorStars(currentRating);
    });

    // Initialize current rating data attribute
    // We can grab it from PHP logic if we want, or parse from colors? 
    // Easier to inject simple JS init.
    </script>
    <?php if($userRating): ?>
    <script>document.getElementById('stars-container').setAttribute('data-current-rating', <?= $userRating ?>);</script>
    <?php endif; ?>
    
    <style>
        .star-rating.disabled .star-icon {
            cursor: default;
            opacity: 0.8;
        }
        /* CSS Hover removed in favor of JS */
    </style>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
