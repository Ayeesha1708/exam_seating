<?php
require_once 'models/User.php';

class AuthController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    public function showLoginForm()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirectDashboard($_SESSION['role']);
        }
        $this->view('login');
    }

    public function login()
    {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $user = $this->userModel->login($username, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $this->redirectDashboard($user['role']);
        } else {
            $this->view('login', ['error' => 'Invalid credentials']);
        }
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/login');
    }

    private function redirectDashboard($role)
    {
        switch ($role) {
            case 'admin':
                $this->redirect('/admin/dashboard');
                break;
            case 'staff':
                $this->redirect('/staff/dashboard');
                break;
            case 'student':
                $this->redirect('/student/dashboard');
                break;
            default:
                // Invalid role? Log them out to prevent infinite loop
                session_destroy();
                $this->redirect('/login?error=InvalidRole');
        }
    }
}
