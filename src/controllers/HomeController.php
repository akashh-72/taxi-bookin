<?php
/**
 * Home Controller
 */

namespace Controllers;

class HomeController extends Controller {
    public function index() {
        $data = [
            'title' => 'Welcome to PHP App',
            'message' => 'Your PHP application is successfully running!'
        ];
        
        return $this->view('home/index', $data);
    }
}