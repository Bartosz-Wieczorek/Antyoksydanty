<?php

namespace Controllers;

use Core\Controller;
use Models\Movie;
use Models\Category;
use Models\Streaming;

class HomeController extends Controller {
    public function index() {
        $movieModel = new Movie();
        $movies = $movieModel->all(); // Or getPopular() if implemented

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
}
