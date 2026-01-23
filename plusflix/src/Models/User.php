<?php

namespace Models;

use Core\Model;

class User extends Model {
    protected $table = 'users';

    public function findByLogin($login) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE login = :login");
        $stmt->execute(['login' => $login]);
        return $stmt->fetch();
    }
}
