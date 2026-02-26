<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Daftar Member | Cafe Nia</title>
</head>
<body class="bg-stone-100 flex items-center justify-center h-screen font-serif">
    
    <div class="bg-white p-8 rounded-2xl shadow-xl w-96 border border-stone-200">
        <h2 class="text-3xl font-bold text-stone-800 mb-2 text-center italic">Join Cafe Nia</h2>
        <p class="text-center text-stone-500 text-sm mb-6 font-sans">Dapatkan promo khusus member!</p>
        
        <form action="proses_register.php" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-1 ml-1">Username</label>
                <input type="text" 
                       name="username" 
                       placeholder="Buat Username" 
                       class="w-full px-4 py-2 border border-stone-200 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition font-sans" 
                       required>
            </div>
            
            <div>
                <label class="block text-xs font-bold text-stone-400 uppercase mb-1 ml-1">Password</label>
                <input type="password" 
                       name="password" 
                       placeholder="Buat Password" 
                       class="w-full px-4 py-2 border border-stone-200 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none transition font-sans" 
                       required>
            </div>

            <button type="submit" 
                    class="w-full bg-stone-800 text-white py-3 rounded-lg hover:bg-black transition-all font-bold shadow-md mt-2">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 text-center text-sm font-sans border-t pt-4 border-stone-100">
            <span class="text-stone-500">Sudah punya akun?</span>
            <a href="login.php" class="text-amber-700 font-bold hover:underline ml-1">Login</a>
        </div>
    </div>

</body>
</html>