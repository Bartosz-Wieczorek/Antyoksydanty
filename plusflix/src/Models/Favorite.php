<?php

namespace Models;

use Core\Model;

class Favorite extends Model {
    protected $table = 'favorites';

    public function isFavorite($userId, $movieId) {
        $stmt = $this->db->prepare("SELECT 1 FROM {$this->table} WHERE user_id = :uid AND movie_id = :mid");
        $stmt->execute(['uid' => $userId, 'mid' => $movieId]);
        return (bool)$stmt->fetch();
    }

    public function add($userId, $movieId) {
        // Prevent duplicate by checking first or catching exception. 
        // Simple check is fine.
        if ($this->isFavorite($userId, $movieId)) return true;
        return $this->create(['user_id' => $userId, 'movie_id' => $movieId]);
    }

    public function remove($userId, $movieId) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE user_id = :uid AND movie_id = :mid");
        return $stmt->execute(['uid' => $userId, 'mid' => $movieId]);
    }

    public function getFavoritesForUser($userId) {
        $sql = "SELECT m.* FROM movies m
                JOIN favorites f ON m.id = f.movie_id
                WHERE f.user_id = :uid
                ORDER BY f.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchAll();
    }
}
