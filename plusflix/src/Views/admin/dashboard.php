<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - MovieFind</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        /* Specific Admin Overrides */
        body { background: #000; }
        .admin-nav {
            list-style: none;
            padding: 0;
            margin-top: 40px;
        }
        .admin-nav li { margin-bottom: 20px; }
        .admin-nav a {
            font-size: 1.1rem;
            color: #888;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-nav a.active { color: #fff; border-left: 3px solid var(--accent-color); padding-left: 17px; }
        .admin-nav a:hover { color: #fff; }
    </style>
</head>
<body class="admin-layout">

    <aside class="admin-sidebar">
        <a href="/" class="logo" style="display:block; margin-bottom: 40px;">MovieFind</a>
        
        <ul class="admin-nav">
            <li><a href="/admin" class="<?= $_SERVER['REQUEST_URI'] == '/admin' ? 'active' : '' ?>">Ogólny</a></li>
            <li><a href="/admin/movies" class="<?= strpos($_SERVER['REQUEST_URI'], '/movies') !== false ? 'active' : '' ?>">Filmy</a></li>
            <li><a href="/admin/categories" class="<?= strpos($_SERVER['REQUEST_URI'], '/categories') !== false ? 'active' : '' ?>">Kategorie</a></li>
            <li><a href="/admin/streamings" class="<?= strpos($_SERVER['REQUEST_URI'], '/streamings') !== false ? 'active' : '' ?>">Platformy</a></li>
            <li><a href="/admin/comments" class="<?= strpos($_SERVER['REQUEST_URI'], '/comments') !== false ? 'active' : '' ?>">Komentarze</a></li>
            <li><a href="/admin/ratings" class="<?= strpos($_SERVER['REQUEST_URI'], '/ratings') !== false ? 'active' : '' ?>">Oceny</a></li>
        </ul>

        <div style="margin-top: auto; padding-top: 40px;">
            <a href="/admin/logout" style="color: #666; font-size: 0.9rem;">Wyloguj się</a>
        </div>
    </aside>

    <main class="admin-content">
        <?php if ($_SERVER['REQUEST_URI'] == '/admin'): ?>
            <h1 style="font-size: 3rem; margin-bottom: 40px;">Dashboard</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number text-accent"><?= $stats['users'] ?? 0 ?></div>
                    <div style="color: #666;">Użytkowników</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-accent"><?= $stats['movies'] ?? 0 ?></div>
                    <div style="color: #666;">Filmów</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number text-accent"><?= $stats['categories'] ?? 0 ?></div>
                    <div style="color: #666;">Kategorii</div>
                </div>
            </div>
        <?php else: ?>
             <!-- Content yielded by specific view files would go here if we used a layout wrapper, 
                  but currently views include header/footer directly. 
                  This file acts as a standalone layout structure for admin dashboard main page. -->
        <?php endif; ?>
    </main>

</body>
</html>
