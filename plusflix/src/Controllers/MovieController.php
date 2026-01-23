<?php

namespace Controllers;

use Core\Controller;
use Models\Movie;
use Models\Comment;

class MovieController extends Controller {
    public function show() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/');
        }

        $movieModel = new Movie();
        $movie = $movieModel->find($id);

        if (!$movie) {
            echo "Film nie znaleziony"; // Or view 404
            return;
        }

        $streamings = $movieModel->getStreamings($id);
        $categories = $movieModel->getCategories($id);

        $this->view('movie_details', [
            'movie' => $movie,
            'streamings' => $streamings,
            'categories' => $categories
        ]);
    }
    
    public function rate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $movieId = $_POST['movie_id'];
            $rating = $_POST['rating'];
            // content?
            
            // Save logic using Comment or a helper method
        }
    }
}
