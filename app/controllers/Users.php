<?php
class Users extends Controller {
    private $userModel;
    public function __construct() {
        // Loads user model
        $this->userModel = $this->model('User');
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'username' => trim($_POST['Username']),
                'password' => trim($_POST['Password']),
                'error' => ''
            ];

            $loggedInUser = $this->userModel->login($data['username'], $data['password']);

            if($loggedInUser){
                $this->createUserSession($loggedInUser);
            } else {
                // If password wrong, show the form again with an error
                $data['error'] = 'Password incorrect or user not found';
                $this->view('users/login', $data);
            }
        } else {
            // THIS PART FIXES THE BLANK PAGE:
            $data = ['username' => '', 'password' => '', 'error' => ''];
            $this->view('users/login', $data);
        }
    }

    public function createUserSession($user){
    $_SESSION['user_id'] = $user->id;
    $_SESSION['UserData'] = [
        'Username' => $user->username
    ];
    
    header('location: ' . URLROOT . '/Pages/index');
}

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['UserData']);
        session_destroy();
        header('location: ' . 'http://localhost/myproject/users/login');
    }

    // Registering Users
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'username' => trim($_POST['username']),
                'email' => trim($_POST['email']),
                'password' => password_hash(trim($_POST['password']), PASSWORD_BCRYPT),
                'error' => ''
            ];

            // Call updated model
            if ($this->userModel->register($data)) {
                header('location: ' . URLROOT . '/users/login?success=1');
            } else {
                // Handle duplicate entries gracefully
                $data['error'] = 'Username or Email already exists!';
                $this->view('users/register', $data);
            }
        } else {
            $data = ['username' => '', 'email' => '', 'password' => '', 'error' => ''];
            $this->view('users/register', $data);
        }
    }

    // Admin User List
    public function user_list() {
        // Restrict access: Only admin can check the user list
        if(!isset($_SESSION['UserData']['Username']) || $_SESSION['UserData']['Username'] !== 'admin'){
            header('location: ' . 'http://localhost/myproject/dashboard');
            exit;
        }

        $users = $this->userModel->getUsers();
        $data = [
            'users' => $users
        ];

        $this->view('users/user_list', $data);
    }
}