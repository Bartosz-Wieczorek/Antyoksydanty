<?php

namespace Controllers;

use Core\Controller;
use Models\Movie;
use Models\Comment;

use Models\Favorite;
use Models\Rating;

class MovieController extends Controller {
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function show() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('/');
        }

        $movieModel = new Movie();
        $movie = $movieModel->find($id);

        if (!$movie) {
            echo "Film nie znaleziony"; 
            return;
        }

        $streamings = $movieModel->getStreamings($id);
        $categories = $movieModel->getCategories($id);

        // Fetch Comments
        $commentModel = new Comment();
        $comments = $commentModel->getForMovie($id);

        // Fetch User specific data
        $userId = $_SESSION['user_id'] ?? null;
        $isFavorite = false;
        $userRating = 0;
        
        $ratingModel = new Rating();
        // Always fetch average
        $averageRating = $ratingModel->getAverageRating($id);

        if ($userId) {
            $favModel = new Favorite();
            $isFavorite = $favModel->isFavorite($userId, $id);

            $userRating = $ratingModel->getUserRating($userId, $id);
        }

        $this->view('movie_details', [
            'movie' => $movie,
            'streamings' => $streamings,
            'categories' => $categories,
            'comments' => $comments,
            'isFavorite' => $isFavorite,
            'userRating' => $userRating,
            'averageRating' => $averageRating,
            'userId' => $userId
        ]);
    }
}
