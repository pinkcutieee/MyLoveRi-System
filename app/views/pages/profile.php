<?php require APPROOT . '/views/inc/header.php'; ?>

<script>
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`)
                    .then(response => response.json())
                    .then(data => {
                        const addr = data.address;
                        document.getElementsByName('Street')[0].value = addr.road || '';
                        document.getElementsByName('Barangay')[0].value = addr.village || addr.suburb || '';
                        document.getElementsByName('CityProvince')[0].value = addr.city || addr.town || addr.province || '';
                        document.getElementsByName('PostalCode')[0].value = addr.postcode || '';
                    });
            });
        }
    }
</script>

<div class="p-10 min-h-screen">
    <div class="max-w-[1200px] mx-auto">
        <h2 class="text-[#f865bb] text-3xl font-bold mb-[10px]">Your Profile</h2>
        <div class="mb-6">
            <a href="<?php echo URLROOT; ?>/Pages/index" class="text-[#f865bb] underline font-bold mr-[15px]">Back to Catalog</a> 
            <a href="<?php echo URLROOT; ?>/Users/logout" class="text-[#f865bb] underline font-bold">Logout</a>
        </div>

        <?php if(!empty($data['msg'])) echo "<p class='text-green-600 text-center font-bold mb-4'>".$data['msg']."</p>"; ?>

        <form action="<?php echo URLROOT; ?>/Pages/profile" method="post" class="bg-white p-8 rounded-[15px] shadow-[0_5px_15px_rgba(182,83,141,0.4)] w-full max-w-[550px] mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-[#f865bb] font-bold text-xl tracking-widest uppercase">Delivery Details</h4>
                <button type="button" onclick="getLocation()" class="bg-[#f865bb] text-white px-4 py-2 rounded-full font-bold text-xs shadow-md">Auto-fill Address</button>
            </div>
            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Name:</label>
                <strong class="text-gray-700"><?php echo htmlspecialchars($_SESSION['UserData']['Username']); ?></strong>
            </div>
            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Contact No:</label>
                <input type="text" name="Contact" class="w-[150px] p-2 border-2 border-pink-100 rounded-lg" value="<?php echo htmlspecialchars($data['user']->contact_no ?? ''); ?>" required>
            </div>
            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">House/Unit No:</label>
                <input type="text" name="HouseNum" class="w-[150px] p-2 border-2 border-pink-100 rounded-lg" value="<?php echo htmlspecialchars($data['user']->house_num ?? ''); ?>" required>
            </div>
            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Street:</label>
                <input type="text" name="Street" class="flex-1 p-2 border-2 border-pink-100 rounded-lg" value="<?php echo htmlspecialchars($data['user']->street ?? ''); ?>" required>
            </div>
            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">Barangay:</label>
                <input type="text" name="Barangay" class="flex-1 p-2 border-2 border-pink-100 rounded-lg" value="<?php echo htmlspecialchars($data['user']->barangay ?? ''); ?>" required>
            </div>
            <div class="flex items-center mb-4">
                <label class="w-[150px] font-bold text-[#f865bb]">City/Province:</label>
                <input type="text" name="CityProvince" class="flex-1 p-2 border-2 border-pink-100 rounded-lg" value="<?php echo htmlspecialchars($data['user']->city_province ?? ''); ?>" required>
            </div>
            <div class="flex items-center mb-8">
                <label class="w-[150px] font-bold text-[#f865bb]">Postal Code:</label>
                <input type="text" name="PostalCode" class="w-[150px] p-2 border-2 border-pink-100 rounded-lg" value="<?php echo htmlspecialchars($data['user']->postal_code ?? ''); ?>" required>
            </div>
            <input type="submit" value="Save Details" class="block w-[60%] mx-auto py-3 bg-[#f865bb] text-white font-bold rounded-full shadow-md cursor-pointer">
        </form>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>