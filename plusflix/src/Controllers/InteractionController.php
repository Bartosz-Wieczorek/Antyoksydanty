<?php

namespace Controllers;

use Core\Controller;
use Models\Favorite;
use Models\Rating;
use Models\Comment;

class InteractionController extends Controller {

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    private function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public function toggleFavorite() {
        $userId = $this->getUserId();
        if (!$userId) {
            return $this->jsonResponse(['success' => false, 'message' => 'Not logged in', 'redirect' => '/admin/login']); // Redirect hint?
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $movieId = $input['movie_id'] ?? $_POST['movie_id'] ?? 0;
        
        if (!$movieId) return $this->jsonResponse(['success' => false]);
        
        $favModel = new Favorite();
        $isFav = false;
        if ($favModel->isFavorite($userId, $movieId)) {
            $favModel->remove($userId, $movieId);
            $isFav = false;
        } else {
            $favModel->add($userId, $movieId);
            $isFav = true;
        }
        return $this->jsonResponse(['success' => true, 'is_favorite' => $isFav]);
    }

    public function rate() {
        $userId = $this->getUserId();
        if (!$userId) return $this->jsonResponse(['success' => false, 'message' => 'Not logged in']);

        $input = json_decode(file_get_contents('php://input'), true);
        $movieId = $input['movie_id'] ?? $_POST['movie_id'] ?? 0;
        $rating = $input['rating'] ?? $_POST['rating'] ?? 0;
        
        if (!$movieId || !$rating) return $this->jsonResponse(['success' => false]);

        $ratingModel = new Rating();
        $ratingModel->saveRating($userId, $movieId, $rating);
        
        return $this->jsonResponse(['success' => true, 'rating' => $rating]);
    }

    public function comment() {
        $userId = $this->getUserId();
        // Fallback for non-ajax form
        if (!$userId) {
            header('Location: /admin/login'); // Or back
            exit;
        }

        $movieId = $_POST['movie_id'] ?? 0;
        $content = $_POST['content'] ?? '';

        if ($movieId && $content) {
            $commentModel = new Comment();
            $commentModel->create([
                'user_id' => $userId, 
                'movie_id' => $movieId, 
                'content' => $content
            ]);
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
