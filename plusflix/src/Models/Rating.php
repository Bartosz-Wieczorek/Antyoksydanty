<?php

namespace Models;

use Core\Model;

class Rating extends Model {
    protected $table = 'ratings';

    public function getUserRating($userId, $movieId) {
        $stmt = $this->db->prepare("SELECT rating FROM {$this->table} WHERE user_id = :uid AND movie_id = :mid");
        $stmt->execute(['uid' => $userId, 'mid' => $movieId]);
        $res = $stmt->fetch();
        return $res ? $res['rating'] : null;
    }

    public function saveRating($userId, $movieId, $rating) {
        if ($this->getUserRating($userId, $movieId)) {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET rating = :rating WHERE user_id = :uid AND movie_id = :mid");
            return $stmt->execute(['rating' => $rating, 'uid' => $userId, 'mid' => $movieId]);
        } else {
            return $this->create(['user_id' => $userId, 'movie_id' => $movieId, 'rating' => $rating]);
        }
    }

    public function getAverageRating($movieId) {
        $stmt = $this->db->prepare("SELECT AVG(rating) as avg_rating FROM {$this->table} WHERE movie_id = :mid");
        $stmt->execute(['mid' => $movieId]);
        $res = $stmt->fetch();
        return $res ? round($res['avg_rating'], 1) : null;
    }

    public function getAllWithDetails() {
        $sql = "SELECT r.user_id, r.movie_id, r.rating, r.created_at, 
                       u.login as username, m.title as movie_title 
                FROM {$this->table} r
                JOIN users u ON r.user_id = u.id
                JOIN movies m ON r.movie_id = m.id
                ORDER BY r.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function deleteRating($userId, $movieId) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE user_id = :uid AND movie_id = :mid");
        return $stmt->execute(['uid' => $userId, 'mid' => $movieId]);
    }
}
