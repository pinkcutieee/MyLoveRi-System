<?php
class Pages extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function index() {
    if(!isset($_SESSION['user_id'])){
        header("Location: " . URLROOT . "/users/login");
        exit;
    }

    $localPath = dirname(APPROOT) . '/backup/api_inventory.php';
    ob_start();
    include $localPath;
    $jsonData = ob_get_clean();
    
    $inventory = json_decode($jsonData, true);

    $data = [
        'title' => 'Dashboard',
        'inventory' => (is_array($inventory)) ? $inventory : []
    ];

    $this->view('pages/dashboard', $data);
}
    
    public function profile() {
        // Checks if the user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('location: ' . URLROOT . '/users/login');
            exit;
        }
        // Handle Form Submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => $_SESSION['user_id'],
                'contact' => trim($_POST['Contact']),
                'house' => trim($_POST['HouseNum']),
                'street' => trim($_POST['Street']),
                'barangay' => trim($_POST['Barangay']),
                'city' => trim($_POST['CityProvince']),
                'zip' => trim($_POST['PostalCode']),
                'msg' => ''
            ];
            if ($this->userModel->updateProfile($data)) {
                $data['msg'] = 'Profile updated successfully!';
            } else {
                $data['msg'] = 'Something went wrong.';
            }
        }
        // Gets user data
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        $data = [
            'user' => $user,
            'msg' => $data['msg'] ?? ''
        ];
        // Loads the profile view
        $this->view('pages/profile', $data);
    }
}