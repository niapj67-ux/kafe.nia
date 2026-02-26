<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login | Cafe Nia</title>
</head>
<body class="bg-stone-100 flex items-center justify-center min-h-screen font-serif">
    <div class="bg-white p-10 rounded-3xl shadow-2xl w-[450px]">
        <h1 class="text-4xl font-bold text-center text-stone-800 italic mb-2">Cafe Nia</h1>
        <p class="text-center text-stone-500 mb-8 tracking-widest uppercase text-xs">Authentic Coffee Experience</p>

        <form action="proses_login.php" method="POST" class="space-y-6">
            <div class="flex bg-stone-100 p-1 rounded-full mb-4">
                <label class="w-1/2 text-center py-2 rounded-full cursor-pointer has-[:checked]:bg-stone-800 has-[:checked]:text-white transition-all text-sm font-bold">
                    <input type="radio" name="role" value="pelanggan" class="hidden" checked> Pelanggan
                </label>
                <label class="w-1/2 text-center py-2 rounded-full cursor-pointer has-[:checked]:bg-amber-700 has-[:checked]:text-white transition-all text-sm font-bold">
                    <input type="radio" name="role" value="admin" class="hidden"> Admin
                </label>
            </div>

            <input type="text" name="username" placeholder="Username" class="w-full px-5 py-3 rounded-xl bg-stone-50 border border-stone-200 outline-none focus:border-amber-700" required>
            <input type="password" name="password" placeholder="Password" class="w-full px-5 py-3 rounded-xl bg-stone-50 border border-stone-200 outline-none focus:border-amber-700" required>
            
            <button type="submit" class="w-full bg-stone-800 text-white py-4 rounded-xl font-bold hover:bg-black transition shadow-lg">Masuk Sekarang</button>
        </form>

        <div class="mt-8 text-center text-sm">
            <span class="text-stone-400">Belum bergabung?</span>
            <a href="register.php" class="text-amber-800 font-bold ml-1 hover:underline">Daftar Member</a>
        </div>
    </div>
</body>
</html>