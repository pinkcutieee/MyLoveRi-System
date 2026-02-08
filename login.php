<?php 
session_start();
require 'db_connect.php'; // Connect to myloveri database

// Get user input from login
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $input_user = $_POST['Username'];
    $input_pass = isset($_POST['Password']) ? $_POST['Password'] : ''; 
    
    // Check if username textbox is filled
    if(empty($input_user)){
        $msg = "<span class='text-red-500 font-bold'>Please enter your username</span>";
    } else {
        // Check credentials
        try {
            // SOAP API for admin authentication (no password required)
            $is_admin = false;
            if ($input_user === 'admin') {
                $options = array(
                    'location' => "http://localhost/myproject/soap_api.php",
                    'uri'      => "http://localhost/myproject/"
                );
                
                try {
                    $client = new SoapClient(null, $options);
                    $authStatus = $client->verifyAdmin($input_user, $input_pass);
                    if ($authStatus === "AUTHORIZED") {
                        $is_admin = true;
                    }
                } catch (SoapFault $e) {
                }
            }

            // Database check for regular users
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$input_user]);
            $user_data = $stmt->fetch();

            // Check if user exists and verify password
            
            $is_valid_user = false;
            if ($user_data && !empty($user_data['password'])) {
                $is_valid_user = password_verify($input_pass, $user_data['password']);
            }

            if ($is_admin || $is_valid_user) {
                // Set session data
                if ($is_admin) {
                    $_SESSION['user_id'] = 0; // Standard ID for admin
                    $_SESSION['UserData']['Username'] = 'admin';
                } else {
                    $_SESSION['user_id'] = $user_data['id'];
                    $_SESSION['UserData']['Username'] = $user_data['username'];
                }
                
                header("Location: dashboard.php");
                exit;
            } else {
                $msg = "<span class='text-red-500 font-bold'>Wrong username or password</span>";
            }
        } catch (PDOException $e) {
            $msg = "<span class='text-red-500 font-bold'>Database error: " . $e->getMessage() . "</span>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap");
        body {
            background: url('PinkBg.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <form action="" method="post" name="Login_Form" class="w-full max-w-[450px]">
        <table class="w-full border-separate border-spacing-y-4">
            <tr>
                <td class="text-center">
                    <img src="PinkLogo.png" alt="Logo" class="max-w-[240px] mx-auto mb-2">
                </td>
            </tr>
            <tr>
                <td class="text-center"><h1 class="text-[42px] font-bold text-[#f865bb]">Login</h1></td>
            </tr>
            <?php if(isset($msg)){?>
            <tr>
                <td class="text-center py-1"><?php echo $msg;?></td>
            </tr>
            <?php } ?>
            <tr>
                <td class="flex justify-center">
                    <input name="Username" type="text" placeholder="Username" required
                        class="w-[300px] px-6 py-3 rounded-full border-2 border-white bg-white shadow-[0_5px_15px_rgba(248,101,187,0.3)] text-center text-gray-700 placeholder-gray-400 focus:outline-none transition-all">
                </td>
            </tr>
            <tr>
                <td class="flex justify-center">
                    <input name="Password" type="password" placeholder="Password"
                        class="w-[300px] px-6 py-3 rounded-full border-2 border-white bg-white shadow-[0_5px_15px_rgba(248,101,187,0.3)] text-center text-gray-700 placeholder-gray-400 focus:outline-none transition-all">
                </td>
            </tr>
            <tr>
                <td class="text-center pt-4">
                    <input name="Submit" type="submit" value="Login" 
                        class="w-[160px] bg-[#f865bb] text-white font-bold py-3 rounded-full shadow-lg hover:bg-[#ff8DD0] transition-all transform hover:scale-105 active:scale-95 cursor-pointer">
                </td>
            </tr>
            <tr>
                <td class="text-center pt-4">
                    <a href="create_acc.php" class="text-gray-500 font-bold text-sm underline hover:text-[#f865bb]">Create New Account</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>