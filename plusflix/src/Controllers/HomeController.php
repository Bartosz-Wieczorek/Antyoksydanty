<?php

namespace Controllers;

use Core\Controller;
use Models\Movie;
use Models\Category;
use Models\Streaming;
use Models\Favorite;

class HomeController extends Controller {
    public function index() {
        $movieModel = new Movie();
        $movies = $movieModel->getAllWithRating();

        $categoryModel = new Category();
        $categories = $categoryModel->all();

        $streamingModel = new Streaming();
        $streamings = $streamingModel->all();

        $this->view('home', [
            'movies' => $movies,
            'categories' => $categories,
            'streamings' => $streamings
        ]);
    }

    public function listFavorites() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            $this->redirect('/admin/login');
        }

        $favModel = new Favorite();
        $favorites = $favModel->getFavoritesForUser($userId);
        
        $this->view('favorites', ['favorites' => $favorites]);
    }

    public function listCategories() {
        $categoryModel = new Category();
        $this->view('categories', ['categories' => $categoryModel->all()]);
    }

    public function search() {
        $query = $_GET['q'] ?? '';
        $filters = [
            'category' => $_GET['category'] ?? null,
            'streaming' => $_GET['streaming'] ?? null
        ];

        $movieModel = new Movie();
        $movies = $movieModel->search($query, $filters);
        
        // Needed for filters dropdowns in view
        $categoryModel = new Category();
        $streamingModel = new Streaming();

        $this->view('search_results', [
            'movies' => $movies, 
            'params' => array_merge(['q' => $query], $filters),
            'categories' => $categoryModel->all(),
            'streamings' => $streamingModel->all()
        ]);
    }

    public function suggest() {
        $query = $_GET['q'] ?? '';
        header('Content-Type: application/json');
        
        if (strlen($query) < 2) {
            echo json_encode([]);
            return;
        }

        $movieModel = new Movie();
        // Use a simple LIKE query for suggestions. 
        // We reuse search but just titles.
        $movies = $movieModel->search($query, []);
        
        // Map to simple array of {id, title, year, poster}
        $suggestions = array_map(function($m) {
            return [
                'id' => $m['id'],
                'title' => $m['title'],
                'year' => $m['release_year'],
                'poster' => $m['poster_url']
            ];
        }, $movies);

        echo json_encode(array_slice($suggestions, 0, 5)); // Limit to 5
    }
}
