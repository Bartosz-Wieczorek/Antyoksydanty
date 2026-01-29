<?php

namespace Models;

use Core\Model;

class Comment extends Model {
    protected $table = 'comments';

    public function getForMovie($movieId) {
        $sql = "SELECT c.*, u.login as username FROM {$this->table} c 
                JOIN users u ON c.user_id = u.id 
                WHERE c.movie_id = :mid 
                ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['mid' => $movieId]);
        return $stmt->fetchAll();
    }

    public function getAllWithDetails() {
        $sql = "SELECT c.*, u.login as username, m.title as movie_title 
                FROM {$this->table} c 
                JOIN users u ON c.user_id = u.id
                JOIN movies m ON c.movie_id = m.id
                ORDER BY c.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
