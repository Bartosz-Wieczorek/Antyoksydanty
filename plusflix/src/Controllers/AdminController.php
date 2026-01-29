<?php

namespace Controllers;

use Core\Controller;
use Models\User;
use Models\Movie;
use Models\Streaming;
use Models\Category;

class AdminController extends Controller {
    
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }

    private function requireAuth() {
        if (!$this->isAuthenticated()) {
            $this->redirect('/admin/login');
        }
    }

    public function index() {
        $this->requireAuth();
        
        $userModel = new User();
        $movieModel = new Movie();
        $categoryModel = new Category();
        
        $stats = [
            'users' => $userModel->count(),
            'movies' => $movieModel->count(),
            'categories' => $categoryModel->count()
        ];
        
        $this->view('admin/dashboard', ['stats' => $stats]);
    }

    public function login() {
        if ($this->isAuthenticated()) {
            $this->redirect('/admin');
        }
        $this->view('admin/login');
    }

    public function authenticate() {
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByLogin($login);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $this->redirect('/admin');
        } else {
            $this->view('admin/login', ['error' => 'Nieprawidłowe dane logowania']);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/admin/login');
    }

    // CRUD for Movies
    public function movies() {
        $this->requireAuth();
        $movieModel = new Movie();
        $movies = $movieModel->all();
        $this->view('admin/movies/index', ['movies' => $movies]);
    }

    public function listMovies() {
        $this->movies();
    }

    public function createMovie() {
        $this->requireAuth();
        $categoryModel = new Category();
        $streamingModel = new Streaming();
        $this->view('admin/movies/form', [
            'categories' => $categoryModel->all(), 
            'streamings' => $streamingModel->all()
        ]);
    }

    public function storeMovie() {
        $this->requireAuth();
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'release_year' => $_POST['release_year'],
            'poster_url' => $_POST['poster_url']
        ];
        
        $movieModel = new Movie();
        // Create returns true/false, we need the ID.
        // Since PDO doesnt always return ID easily with custom create, 
        // we might need to modify Model or just use lastInsertId if DB class supports it.
        // For now, assuming create works, let's try to get ID.
        // Actually, let's just use manual insert to get ID or modify Model.php?
        // Let's modify logic to just insert and then get last ID.
        
        $movieModel->create($data);
        $movieId = $movieModel->getLastId();
        
        // Relations
        if (!empty($_POST['categories'])) {
            foreach ($_POST['categories'] as $catId) {
                $movieModel->attachCategory($movieId, $catId);
            }
        }
        
        if (!empty($_POST['streamings'])) {
            foreach ($_POST['streamings'] as $stId => $data) {
                if (isset($data['selected']) && $data['selected'] == 1) {
                    $url = $data['url'] ?? '';
                    $season = $data['season_info'] ?? '';
                    $movieModel->attachStreaming($movieId, $stId, $url, $season);
                }
            }
        }
        
        $this->redirect('/admin/movies');
    }

    public function editMovie() {
        $this->requireAuth();
        $id = $_GET['id'] ?? 0;
        $movieModel = new Movie();
        $movie = $movieModel->find($id);
        
        $categoryModel = new Category();
        $streamingModel = new Streaming();
        
        // Fetch existing relations
        $currentCategories = $movieModel->getCategories($id);
        $currentStreamings = $movieModel->getStreamings($id);
        
        // Extract IDs for easy checking in view
        $movie['category_ids'] = array_column($currentCategories, 'id');
        $movie['streaming_ids'] = array_column($currentStreamings, 'id'); // Note: getStreamings joins so id might be ambiguous if not aliased? 
        // Movie::getStreamings selects "s.*", so 'id' should be streaming id.
        
        // Map current streamings by ID for easy access to pivot data
        $mappedStreamings = [];
        foreach($currentStreamings as $cs) {
            $mappedStreamings[$cs['id']] = $cs;
        }

        $this->view('admin/movies/form', [
            'movie' => $movie,
            'categories' => $categoryModel->all(),
            'streamings' => $streamingModel->all(),
            'mappedStreamings' => $mappedStreamings
        ]);
    }

    public function updateMovie() {
        $this->requireAuth();
        $id = $_POST['id'];
        $data = [
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'release_year' => $_POST['release_year'],
            'poster_url' => $_POST['poster_url']
        ];
        
        $movieModel = new Movie();
        $movieModel->update($id, $data);
        
        // Update Relations
        $movieModel->clearRelations($id);
        
        if (!empty($_POST['categories'])) {
            foreach ($_POST['categories'] as $catId) {
                $movieModel->attachCategory($id, $catId);
            }
        }
        
        if (!empty($_POST['streamings'])) {
            foreach ($_POST['streamings'] as $stId => $data) {
                // $data might be just the ID if checkbox logic was old, but now it's an array if selected via new form
                // check if 'selected' is key or it is just array of keys
                // The form sends: custom structure.
                // Warning: checkbox not checked sends nothing. 
                // But we iterate over $_POST['streamings'].
                // If structure: streamings[1][selected]=1, streamings[1][url]=...
                
                if (isset($data['selected']) && $data['selected'] == 1) {
                    $url = $data['url'] ?? '';
                    $season = $data['season_info'] ?? '';
                    $movieModel->attachStreaming($id, $stId, $url, $season);
                }
            }
        }
        
        $this->redirect('/admin/movies');
    }

    public function deleteMovie() {
        $this->requireAuth();
        $id = $_POST['id'] ?? 0;
        $movieModel = new Movie();
        $movieModel->delete($id);
        $this->redirect('/admin/movies');
    }

    // Categories CRUD
    public function categories() {
        $this->requireAuth();
        $model = new Category();
        $this->view('admin/categories/index', ['categories' => $model->all()]);
    }

    public function storeCategory() {
        $this->requireAuth();
        $name = $_POST['name'] ?? '';
        if (!empty($name)) {
            $model = new Category();
            $model->create(['name' => $name]);
        }
        $this->redirect('/admin/categories');
    }

    public function deleteCategory() {
        $this->requireAuth();
        $id = $_POST['id'] ?? 0;
        $model = new Category();
        $model->delete($id);
        $this->redirect('/admin/categories');
    }
    
    // Streamings CRUD
    public function streamings() {
        $this->requireAuth();
        $model = new Streaming();
        $this->view('admin/streamings/index', ['streamings' => $model->all()]);
    }

    public function storeStreaming() {
        $this->requireAuth();
        $name = $_POST['name'] ?? '';
        if (!empty($name)) {
            $model = new Streaming();
            $model->create(['name' => $name]);
        }
        $this->redirect('/admin/streamings');
    }

    public function deleteStreaming() {
        $this->requireAuth();
        $id = $_POST['id'] ?? 0;
        $model = new Streaming();
        $model->delete($id);
        $this->redirect('/admin/streamings');
    }

    // Comment Moderation
    public function comments() {
        $this->requireAuth();
        $commentModel = new \Models\Comment();
        $comments = $commentModel->getAllWithDetails();
        $this->view('admin/comments/index', ['comments' => $comments]);
    }

    public function deleteComment() {
        $this->requireAuth();
        $id = $_POST['id'] ?? 0;
        $commentModel = new \Models\Comment();
        $commentModel->delete($id);
        $this->redirect('/admin/comments');
    }

    // Rating Moderation
    public function ratings() {
        $this->requireAuth();
        $ratingModel = new \Models\Rating();
        $ratings = $ratingModel->getAllWithDetails();
        $this->view('admin/ratings/index', ['ratings' => $ratings]);
    }

    public function deleteRating() {
        $this->requireAuth();
        $id = $_POST['id'] ?? '';
        // ID format: userId-movieId
        $parts = explode('-', $id);
        if (count($parts) == 2) {
            $userId = $parts[0];
            $movieId = $parts[1];
            $ratingModel = new \Models\Rating();
            $ratingModel->deleteRating($userId, $movieId);
        }
        $this->redirect('/admin/ratings');
    }
}
