<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="p-8 w-full">
    <h2 class="text-2xl font-bold text-[#f865bb]">Welcome, <?php echo $_SESSION['UserData']['Username']; ?>!</h2>
    <div class="flex gap-4 my-4 font-bold text-[#f865bb]">
        <a href="<?php echo URLROOT; ?>/Pages/profile" class="underline hover:text-[#ffabdc]">Profile</a> 
        <a href="<?php echo URLROOT; ?>/Users/user_list" class="underline hover:text-[#ffabdc]">User List</a>
        <a href="<?php echo URLROOT; ?>/Users/logout" class="underline hover:text-[#ffabdc]">Logout</a>
    </div>
    <br/>
    <h3 class="text-xl font-bold text-[#f865bb] mb-6">Our Products:</h3>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php if(!empty($data['inventory'])): ?>
            <?php foreach($data['inventory'] as $item): ?>
                <?php $display_name = ucwords($item['product_name']); ?>
                <div class="product-card bg-white p-5 rounded-[30px] shadow-sm transition-all duration-300 ease-in-out hover:-translate-y-2 hover:shadow-xl hover:ring-2 hover:ring-[#f865bb]/10">
                    <img src="<?php echo URLROOT; ?>/placeholder1.jpg" alt="<?php echo $display_name; ?>" class="product-img w-full h-48 object-cover rounded-2xl mb-4">
                    <h4 class="font-bold text-lg text-gray-800"><?php echo $display_name; ?></h4>
                    <?php if($item['stock'] > 0): ?>
                        <p class="price text-[#f865bb] font-bold text-xl">₱<?php echo number_format($item['price'], 2); ?></p>
                        <p class="stock text-sm text-gray-400">In Stock: <?php echo $item['stock']; ?></p>
                    <?php else: ?>
                        <p class="out-of-stock text-red-400 font-bold text-sm mt-1">Out of Stock</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-[#f865bb] font-bold">No Products Loaded. Check your REST API connection.</p>
        <?php endif; ?>
    </div>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>