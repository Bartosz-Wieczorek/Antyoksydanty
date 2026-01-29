<?php

namespace Models;

use Core\Model;

class Movie extends Model {
    protected $table = 'movies';

    public function getStreamings($movieId) {
        $sql = "SELECT s.*, ms.url_to_watch, ms.season_info 
                FROM streamings s 
                JOIN movie_streamings ms ON s.id = ms.streaming_id 
                WHERE ms.movie_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$movieId]);
        return $stmt->fetchAll();
    }

    public function getCategories($movieId) {
        $sql = "SELECT c.* 
                FROM categories c 
                JOIN movie_categories mc ON c.id = mc.category_id 
                WHERE mc.movie_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$movieId]);
        return $stmt->fetchAll();
    }

    public function attachStreaming($movieId, $streamingId, $url = '', $seasonInfo = '') {
        $sql = "INSERT INTO movie_streamings (movie_id, streaming_id, url_to_watch, season_info) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$movieId, $streamingId, $url, $seasonInfo]);
    }
    
    public function attachCategory($movieId, $categoryId) {
        $sql = "INSERT INTO movie_categories (movie_id, category_id) VALUES (?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$movieId, $categoryId]);
    }

    public function clearRelations($movieId) {
        $this->db->prepare("DELETE FROM movie_streamings WHERE movie_id = ?")->execute([$movieId]);
        $this->db->prepare("DELETE FROM movie_categories WHERE movie_id = ?")->execute([$movieId]);
    }
    
    public function getAllWithRating() {
        $sql = "SELECT m.*, ROUND(AVG(r.rating), 1) as avg_rating
                FROM movies m
                LEFT JOIN ratings r ON m.id = r.movie_id
                GROUP BY m.id
                ORDER BY m.id DESC"; // Or any specific order
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Advanced search method
    public function search($query, $filters = []) {
        $sql = "SELECT DISTINCT m.*, ROUND(AVG(r.rating), 1) as avg_rating FROM movies m 
                LEFT JOIN movie_categories mc ON m.id = mc.movie_id 
                LEFT JOIN movie_streamings ms ON m.id = ms.movie_id 
                LEFT JOIN ratings r ON m.id = r.movie_id
                WHERE 1=1";
        $params = [];
        
        if (!empty($query)) {
            $sql .= " AND m.title LIKE ?";
            $params[] = "%$query%";
        }
        
        if (!empty($filters['category'])) {
            $sql .= " AND mc.category_id = ?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['streaming'])) {
            $sql .= " AND ms.streaming_id = ?";
            $params[] = $filters['streaming'];
        }
        
        $sql .= " GROUP BY m.id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
