<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="flex-grow flex items-center justify-center p-4">
    <form action="<?php echo URLROOT; ?>/users/login" method="post" name="Login_Form" class="w-full max-w-[450px]">
        <table class="w-full border-separate border-spacing-y-4">
            <tr>
                <td class="text-center">
                    <img src="<?php echo URLROOT; ?>/PinkLogo.png" alt="Logo" class="max-w-[240px] mx-auto mb-2">
                </td>
            </tr>
            <tr>
                <td class="text-center"><h1 class="text-[42px] font-bold text-[#f865bb]">Login</h1></td>
            </tr>
            
            <?php if(!empty($data['error'])): ?>
            <tr>
                <td class="text-center py-1">
                    <span class='text-red-500 font-bold'><?php echo $data['error']; ?></span>
                </td>
            </tr>
            <?php endif; ?>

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
                    <a href="<?php echo URLROOT; ?>/users/register" class="text-gray-500 font-bold text-sm underline hover:text-[#f865bb]">Create New Account</a>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>