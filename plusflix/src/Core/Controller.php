<?php

namespace Core;

class Controller {
    protected function view($view, $data = []) {
        View::render($view, $data);
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
}
