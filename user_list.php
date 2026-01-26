<?php
session_start();
require 'db_connect.php'; // Using your existing connection file

if(!isset($_SESSION['UserData']['Username'])){
    header("Location: login.php");
    exit;
}

// Restrict access
if($_SESSION['UserData']['Username'] !== 'admin'){
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->query("SELECT id, username, email, created_at FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all users
$stmt = $pdo->query("SELECT id, username, email FROM users");
$all_users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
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
<body class="flex flex-col items-center justify-center min-h-screen p-4">
    
    <h1 class="text-[42px] font-bold text-[#f865bb] mb-6">User List</h1>

    <div class="w-full max-w-[700px] bg-white/20 backdrop-blur-md p-8 rounded-[40px] shadow-xl border-2 border-white">
        
        <div class="grid grid-cols-2 text-[#f865bb] font-bold text-lg mb-4">
            <div class="text-center">Username</div>
            <div class="text-center">Email Address</div>
        </div>

        <div class="flex flex-col gap-4">
            <?php foreach($all_users as $user): ?>
            <div class="grid grid-cols-2 items-center bg-white p-4 rounded-full shadow-[0_5px_15px_rgba(248,101,187,0.2)] border-2 border-white">
                
                <div class="text-gray-700 font-bold text-center border-r-2 border-pink-50">
                    <?php echo htmlspecialchars($user['username']); ?>
                </div>
                
                <div class="text-gray-700 text-center px-4 truncate">
                    <?php echo htmlspecialchars($user['email']); ?>
                </div>
                
            </div>
            <?php endforeach; ?>
        </div>

    </div>

    <a href="dashboard.php" class="mt-8 text-gray-500 font-bold text-sm underline hover:text-[#f865bb]">
        Back to Catalog
    </a>
</body>
</html>