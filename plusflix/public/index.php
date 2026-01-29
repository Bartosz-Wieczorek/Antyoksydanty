<?php

// Autoloader
spl_autoload_register(function ($class) {
    // Project-specific namespace prefix
    $prefix = '';

    // Base directory for the namespace prefix
    $base_dir = __DIR__ . '/../src/';

    // Does the class use the namespace prefix?
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        // no, move to the next registered autoloader
        return;
    }

    // Get the relative class name
    $relative_class = substr($class, $len);

    // Replace the namespace prefix with the base directory, replace namespace
    // separators with directory separators in the relative class name, append
    // with .php
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

use Core\Router;

$router = new Router();

// Define Routes
// Public
$router->get('/', 'HomeController@index');
$router->get('/categories', 'HomeController@listCategories');
$router->get('/search', 'HomeController@search');
$router->get('/search/suggest', 'HomeController@suggest');
$router->get('/movie', 'MovieController@show');
$router->get('/favorites', 'HomeController@listFavorites');

// Interactions
$router->post('/interaction/favorite', 'InteractionController@toggleFavorite');
$router->post('/interaction/rate', 'InteractionController@rate');
$router->post('/interaction/comment', 'InteractionController@comment');

// Admin
$router->get('/admin', 'AdminController@index');
$router->get('/admin/login', 'AdminController@login');
$router->post('/admin/login', 'AdminController@authenticate');
$router->get('/admin/logout', 'AdminController@logout');

// Admin Movies
$router->get('/admin/movies', 'AdminController@listMovies');
$router->get('/admin/movies/create', 'AdminController@createMovie');
$router->post('/admin/movies/create', 'AdminController@storeMovie');
$router->get('/admin/movies/edit', 'AdminController@editMovie');
$router->post('/admin/movies/edit', 'AdminController@updateMovie');
$router->post('/admin/movies/delete', 'AdminController@deleteMovie');

// Admin Categories
$router->get('/admin/categories', 'AdminController@categories');
$router->post('/admin/categories/create', 'AdminController@storeCategory');
$router->post('/admin/categories/delete', 'AdminController@deleteCategory');

// Admin Streamings
$router->get('/admin/streamings', 'AdminController@streamings');
$router->post('/admin/streamings/create', 'AdminController@storeStreaming');
$router->post('/admin/streamings/delete', 'AdminController@deleteStreaming');

// Admin Comments
$router->get('/admin/comments', 'AdminController@comments');
$router->post('/admin/comments/delete', 'AdminController@deleteComment');

// Admin Ratings
$router->get('/admin/ratings', 'AdminController@ratings');
$router->post('/admin/ratings/delete', 'AdminController@deleteRating');

// Run Application
$router->resolve();
