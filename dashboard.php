<?php 
session_start();

// Checks login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

require 'db_connect.php'; // Connect to myloveri database

try {
    // Get inventory information from the database
    $stmt = $pdo->query("SELECT product_name, price, stock FROM products");
    $inventory = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Products catalog data
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap");
        body {
            background-color: #ffe4f3; 
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="p-8">
    <div class="Catalog">
        <h2 class="text-2xl font-bold text-[#f865bb]">Welcome, <?php echo $_SESSION['UserData']['Username']; ?>!</h2>
        <div class="flex gap-4 my-4 font-bold text-[#f865bb]">
            <a href="profile.php" class="underline hover:text-[#ffabdc]">Profile</a> 
            <a href="user_list.php" class="underline hover:text-[#ffabdc]">User List</a>
            <a href="logout.php" class="underline hover:text-[#ffabdc]">Logout</a>
        </div>
        <br/>
        <h3 class="text-xl font-bold text-[#f865bb] mb-6">Our Products:</h3>
        
        <div class="main-container">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php 
                foreach($inventory as $item) {
                    $display_name = ucwords($item['product_name']);
                    
                    // Product card 
                    echo '<div class="product-card bg-white p-5 rounded-[30px] shadow-sm transition-all duration-300 ease-in-out hover:-translate-y-2 hover:shadow-xl hover:ring-2 hover:ring-[#f865bb]/10">';
                        
                        echo '<img src="placeholder1.jpg" alt="' . $display_name . '" class="product-img w-full h-48 object-cover rounded-2xl mb-4">';
                        
                        echo '<h4 class="font-bold text-lg text-gray-800">' . $display_name . '</h4>';
                        
                        // Check item availability
                        if($item['stock'] > 0) { 
                            echo '<p class="price text-[#f865bb] font-bold text-xl">₱' . number_format($item['price'], 2) . '</p>';
                            echo '<p class="stock text-sm text-gray-400">In Stock: ' . $item['stock'] . '</p>';
                        } else {
                            echo '<p class="out-of-stock text-red-400 font-bold text-sm mt-1">Out of Stock</p>';
                        }
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>