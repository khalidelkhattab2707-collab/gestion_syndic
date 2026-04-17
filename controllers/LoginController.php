<?php
require_once '../controllers/Controller.php';

class LoginController extends Controller {
    public function index() {
        $this->loadView('login');
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            // Here you would validate credentials
            // For now, just redirect to dashboard
            header('Location: ?url=dashboard/index');
            exit;
        }
    }
}
?>