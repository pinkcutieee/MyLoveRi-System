<?php 
session_start();
require 'db_connect.php'; // Connect to myloveri database

// Checks login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Get the user ID from session
$user_id = $_SESSION['user_id'];

// Checks if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contact = trim($_POST['Contact']);
    $house = trim($_POST['HouseNum']);
    $street = trim($_POST['Street']);
    $barangay = trim($_POST['Barangay']);
    $city = trim($_POST['CityProvince']);
    $zip = trim($_POST['PostalCode']);

    // User information update
    try {
        $sql = "UPDATE users SET 
                contact_no = ?, 
                house_num = ?, 
                street = ?, 
                barangay = ?, 
                city_province = ?, 
                postal_code = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$contact, $house, $street, $barangay, $city, $zip, $user_id]);
        
        $msg = "<p class='text-green-600 text-center font-bold mb-4'>Profile Saved</p>";
    } catch (PDOException $e) {
        $msg = "<p class='text-red-600 text-center font-bold mb-4'>Update failed: " . $e->getMessage() . "</p>";
    }
}
// Gets user information and displays it in the form
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user_info = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap");
        body {
            background-color: #FFECF7; 
            font-family: 'Nunito', sans-serif;
        }
    </style>
    <script>
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    // Web API provides coordinates while REST API provides the address details
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`)
                        .then(response => response.json())
                        .then(data => {
                            const addr = data.address;
                            
                            // Auto-fill address section
                            document.getElementsByName('Street')[0].value = addr.road || '';
                            document.getElementsByName('Barangay')[0].value = addr.village || addr.suburb || addr.neighbourhood || addr.hamlet || addr.quarter || '';
                            document.getElementsByName('CityProvince')[0].value = addr.city || addr.town || addr.province || '';
                            document.getElementsByName('PostalCode')[0].value = addr.postcode || '';
                        })
                        .catch(err => console.error("Error fetching address:", err));
                });
            }
        }
    </script>
</head>
<body class="p-10 min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        <h2 class="text-[#f865bb] text-3xl font-bold mb-[10px]">Your Profile</h2>
        
        <div class="mb-6">
            <a href="dashboard.php" class="text-[#f865bb] hover:text-[#ffabdc] underline font-bold mr-[15px] transition-colors">Back to Catalog</a> 
            <a href="logout.php" class="text-[#f865bb] hover:text-[#ffabdc] underline font-bold transition-colors">Logout</a>
        </div>

        <?php if(isset($msg)) echo $msg; ?>

        <form action="" method="post" class="bg-white p-8 rounded-[15px] shadow-[0_5px_15px_rgba(182,83,141,0.4)] w-full max-w-[550px] mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-[#f865bb] font-bold text-xl tracking-widest uppercase">Delivery Details</h4>
                <button type="button" onclick="getLocation()" class="bg-[#f865bb] text-white px-4 py-2 rounded-full font-bold text-xs hover:bg-[#ff8DD0] transition-all shadow-md active:scale-95">
                    Auto-fill Address
                </button>
            </div>

            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Name:</label>
                <strong class="text-gray-700"><?php echo htmlspecialchars($_SESSION['UserData']['Username']); ?></strong>
            </div>

            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Contact No:</label>
                <input type="text" name="Contact" 
                    class="flex-none w-[150px] p-2 bg-white border-2 border-pink-100 rounded-lg focus:border-[#f865bb] outline-none transition-all" 
                    value="<?php echo htmlspecialchars($user_info['contact_no'] ?? ''); ?>" required>
            </div>

            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">House/Unit No:</label>
                <input type="text" name="HouseNum" 
                    class="flex-none w-[150px] p-2 bg-white border-2 border-pink-100 rounded-lg focus:border-[#f865bb] outline-none transition-all" 
                    value="<?php echo htmlspecialchars($user_info['house_num'] ?? ''); ?>" required>
            </div>

            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Street:</label>
                <input type="text" name="Street" 
                    class="flex-1 p-2 bg-white border-2 border-pink-100 rounded-lg focus:border-[#f865bb] outline-none transition-all" 
                    value="<?php echo htmlspecialchars($user_info['street'] ?? ''); ?>" required>
            </div>

            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Barangay:</label>
                <input type="text" name="Barangay" 
                    class="flex-1 p-2 bg-white border-2 border-pink-100 rounded-lg focus:border-[#f865bb] outline-none transition-all" 
                    value="<?php echo htmlspecialchars($user_info['barangay'] ?? ''); ?>" required>
            </div>

            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">City/Province:</label>
                <input type="text" name="CityProvince" 
                    class="flex-1 p-2 bg-white border-2 border-pink-100 rounded-lg focus:border-[#f865bb] outline-none transition-all" 
                    value="<?php echo htmlspecialchars($user_info['city_province'] ?? ''); ?>" required>
            </div>

            <div class="flex items-center mb-8">
                <label class="w-[150px] font-bold text-[#f865bb]">Postal Code:</label>
                <input type="text" name="PostalCode" 
                    class="flex-none w-[150px] p-2 bg-white border-2 border-pink-100 rounded-lg focus:border-[#f865bb] outline-none transition-all" 
                    value="<?php echo htmlspecialchars($user_info['postal_code'] ?? ''); ?>" required>
            </div>

            <input type="submit" value="Save Details" 
                class="block w-[60%] mx-auto py-3 bg-gradient-to-r from-[#ff8DD0] to-[#f865bb] text-white font-bold rounded-full cursor-pointer transition-all hover:brightness-105 active:scale-95 shadow-md">
        </form>
    </div>
</body>
</html>