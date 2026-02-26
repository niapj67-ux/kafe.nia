<?php
session_start();
include 'config.php'; 

// Proteksi: Hanya admin yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); 
    exit();
}

/** * MENGAMBIL DATA DARI DATABASE
 * Kita cari role 'pelanggan' agar sinkron dengan login_proses.php
 */
$query_sql = "SELECT id, username, role FROM users WHERE role = 'pelanggan' ORDER BY id DESC";
$result = mysqli_query($conn, $query_sql);

// Cek jika query gagal
if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Data Pelanggan | Cafe Nia</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@400;600&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-50 flex min-h-screen">

    <aside class="w-72 bg-stone-900 text-stone-300 p-8 flex flex-col sticky top-0 h-screen">
        <h2 class="text-2xl font-serif italic text-amber-500 mb-12 text-center">Nia's Studio</h2>
        <nav class="flex-1 space-y-4">
            <a href="admin_dashboard.php" class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">Dashboard</a>
            <a href="admin_pesanan.php" class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_pesanan.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">Lihat Pesanan</a>
            <a href="admin_menu.php" class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_menu.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">Kelola Menu</a>
            <a href="admin_pelanggan.php" class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_pelanggan.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">Data Pelanggan</a>
        </nav>
        <a href="logout.php" class="text-red-400 font-bold px-4 py-3 mt-auto hover:bg-red-900/20 rounded-xl transition">Logout</a>
    </aside>

    <main class="flex-1 p-12">
        <div class="mb-12">
            <h1 class="text-4xl font-serif font-bold text-stone-800">Data Pelanggan Terdaftar</h1>
            <p class="text-stone-500 mt-2">Daftar akun member aktif yang terdaftar di database sistem.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-amber-500 p-6 rounded-[24px] text-white shadow-lg shadow-amber-200">
                <p class="text-sm opacity-80 uppercase font-bold tracking-wider">Total Member</p>
                <h3 class="text-3xl font-serif mt-1"><?php echo mysqli_num_rows($result); ?> Orang</h3>
            </div>
        </div>

        <div class="bg-white rounded-[32px] shadow-sm border border-stone-200 overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-stone-100 text-stone-500 text-xs font-bold uppercase tracking-widest border-b border-stone-200">
                        <th class="px-8 py-6">ID Member</th>
                        <th class="px-8 py-6">Nama Pengguna</th>
                        <th class="px-8 py-6">Status Akun</th>
                        <th class="px-8 py-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="hover:bg-stone-50 transition group">
                        <td class="px-8 py-6 text-stone-400 font-mono">#CN-0<?php echo $row['id']; ?></td>
                        <td class="px-8 py-6">
                            <span class="font-bold text-stone-800"><?php echo htmlspecialchars($row['username']); ?></span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="bg-green-100 text-green-700 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest border border-green-200">
                                <?php echo strtoupper($row['role']); ?>
                            </span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <button class="text-stone-400 hover:text-amber-800 text-xs font-bold uppercase transition">Detail</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="4" class="p-24 text-center text-stone-400 italic font-serif text-lg">
                                Belum ada pelanggan dengan role 'pelanggan' yang mendaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>