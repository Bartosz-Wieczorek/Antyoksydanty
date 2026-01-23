<?php include __DIR__ . '/layout/header.php'; ?>

<div class="hero" style="height: 50vh; min-height: 300px;">
    <h1>Kategorie</h1>
    <p>Przeglądaj filmy według gatunków.</p>
</div>

<div class="container" style="padding: 50px 0;">
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
        <?php foreach($categories as $cat): ?>
            <a href="/search?category=<?= $cat['id'] ?>" style="display:block; background:var(--card-bg); padding:30px; border-radius:10px; text-align:center; color:#fff; text-decoration:none; transition: transform 0.2s, background 0.2s;">
                <h3 style="font-size:1.5rem; margin:0;"><?= htmlspecialchars($cat['name']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
