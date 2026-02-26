<?php
session_start();
include 'config.php';

// Proteksi Halaman: Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); 
    exit();
}

// Cek apakah ini akun utama Nia
$is_nia = ($_SESSION['username'] === 'nia123');

// --- AMBIL DATA REAL-TIME DARI DATABASE ---

// 1. Hitung Total Pesanan
$query_orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan");
$data_orders = mysqli_fetch_assoc($query_orders);

// 2. Hitung Total Pendapatan
$query_revenue = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM pesanan");
$data_revenue = mysqli_fetch_assoc($query_revenue);

// 3. Ambil 5 Pesanan Terbaru untuk Ringkasan di Dashboard (Opsional tapi keren)
$recent_orders = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY tanggal DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard | Cafe Nia</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@400;600&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-50 flex font-sans">
    
    <aside class="w-72 h-screen bg-stone-900 text-stone-300 p-8 flex flex-col sticky top-0">
        <h2 class="text-2xl font-serif italic text-amber-500 mb-12 text-center">Nia's Studio</h2>
        
      <nav class="flex-1 space-y-4">
    <a href="admin_dashboard.php" 
       class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">
        Dashboard
    </a>

    <a href="admin_pesanan.php" 
       class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_pesanan.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">
        Lihat Pesanan
    </a>

    <a href="admin_menu.php" 
       class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_menu.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">
        Kelola Menu
    </a>

    <a href="admin_pelanggan.php" 
       class="block px-4 py-3 rounded-xl transition <?php echo (basename($_SERVER['PHP_SELF']) == 'admin_pelanggan.php') ? 'bg-stone-800 text-white font-bold border-l-4 border-amber-600' : 'hover:bg-stone-800 hover:text-white'; ?>">
        Data Pelanggan
    </a>
</nav>

        <div class="pt-6 border-t border-stone-800">
            <p class="text-xs text-stone-500 uppercase tracking-widest mb-4 px-4">Account</p>
            <a href="logout.php" class="text-red-400 font-bold px-4 py-3 flex items-center hover:bg-red-900/10 rounded-xl transition">
                <span class="mr-2">Logout</span> ➔
            </a>
        </div>
    </aside>

    <main class="flex-1 p-12 overflow-y-auto">
        
        <header class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-serif font-bold text-stone-800 tracking-tight">Halo, Admin <?php echo $is_nia ? 'Nia' : $_SESSION['username']; ?></h1>
                <p class="text-stone-500 mt-2">Semua sistem Cafe Nia dalam kendali Anda hari ini.</p>
            </div>
            
            <?php if($is_nia): ?>
                <span class="bg-amber-100 text-amber-800 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border border-amber-200 shadow-sm">
                    Main Admin Account
                </span>
            <?php else: ?>
                <span class="bg-stone-200 text-stone-600 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border border-stone-300">
                    Staff Access
                </span>
            <?php endif; ?>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-8 rounded-[32px] shadow-sm border border-stone-200 transition hover:shadow-md">
                <p class="text-stone-400 uppercase text-xs font-bold tracking-widest mb-3">Total Orders</p>
                <div class="flex items-baseline space-x-2">
                    <h3 class="text-5xl font-bold text-stone-800 italic"><?php echo number_format($data_orders['total']); ?></h3>
                    <span class="text-stone-400 text-sm italic">items</span>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[32px] shadow-sm border border-stone-200 transition hover:shadow-md">
                <p class="text-stone-400 uppercase text-xs font-bold tracking-widest mb-3">Total Revenue</p>
                <div class="flex items-baseline space-x-1">
                    <span class="text-stone-400 text-xl font-serif">Rp</span>
                    <h3 class="text-5xl font-bold text-stone-800 italic">
                        <?php 
                            $rev = $data_revenue['total'] ?? 0;
                            // Jika jutaan, tampilkan format singkat (misal 1.2M) jika ingin, 
                            // tapi ini format lengkap agar akurat:
                            echo number_format($rev, 0, ',', '.'); 
                        ?>
                    </h3>
                </div>
            </div>

            <div class="bg-amber-800 p-8 rounded-[32px] shadow-lg shadow-amber-900/20 text-amber-50 transition hover:bg-stone-800">
                <p class="text-amber-300/60 uppercase text-xs font-bold tracking-widest mb-3">Quick Action</p>
                <h3 class="text-2xl font-serif italic mb-4">Cek Pesanan Masuk?</h3>
                <a href="admin_pesanan.php" class="inline-block bg-white text-stone-900 px-6 py-2 rounded-full font-bold text-sm">
                    Buka List Pesanan
                </a>
            </div>
        </div>

        <div class="bg-white rounded-[32px] shadow-sm border border-stone-200 p-8">
            <h4 class="text-xl font-serif font-bold text-stone-800 mb-6 italic">Recent Activity</h4>
            <div class="space-y-4">
                <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                <div class="flex items-center justify-between p-4 bg-stone-50 rounded-2xl border border-stone-100">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center text-amber-800 font-bold">
                            <?php echo substr($order['pembeli'], 0, 1); ?>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-stone-800"><?php echo $order['pembeli']; ?> memesan <?php echo $order['nama_menu']; ?></p>
                            <p class="text-xs text-stone-400"><?php echo date('d M Y, H:i', strtotime($order['tanggal'])); ?></p>
                        </div>
                    </div>
                    <span class="text-sm font-bold text-stone-700">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></span>
                </div>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($recent_orders) == 0): ?>
                    <p class="text-center text-stone-400 py-10 italic">Belum ada aktivitas pesanan hari ini.</p>
                <?php endif; ?>
            </div>
        </div>

    </main>
</body>
</html>