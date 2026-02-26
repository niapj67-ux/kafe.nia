<?php
session_start();
include 'config.php'; // Mengambil koneksi dari config.php

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

/** * LOGIKA TOMBOL (Pindahkan ke sini agar terbaca saat halaman dibuka)
 */
if (isset($_GET['selesai'])) {
    $id_pesanan = mysqli_real_escape_string($conn, $_GET['selesai']);
    mysqli_query($conn, "UPDATE pesanan SET status = 'Selesai' WHERE id = '$id_pesanan'");
    header("Location: admin_pesanan.php");
    exit();
}

if (isset($_GET['hapus'])) {
    $id_pesanan = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM pesanan WHERE id = '$id_pesanan'");
    header("Location: admin_pesanan.php");
    exit();
}

// Ambil data pesanan
$query = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY status ASC, id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Daftar Pesanan | Nia's Studio</title>
</head>
<body class="bg-stone-50 flex min-h-screen">

    <aside class="w-72 bg-stone-900 text-stone-300 p-8 flex flex-col sticky top-0 h-screen">
        <h2 class="text-2xl font-bold italic text-amber-500 mb-12 text-center">Nia's Studio</h2>
        <nav class="flex-1 space-y-4">
            <a href="admin_dashboard.php" class="block px-4 py-3 rounded-xl hover:bg-stone-800 transition">Dashboard</a>
            <a href="admin_pesanan.php" class="block px-4 py-3 rounded-xl bg-stone-800 text-white font-bold border-l-4 border-amber-600">Lihat Pesanan</a>
        </nav>
        <a href="logout.php" class="text-red-400 font-bold px-4 py-3 mt-auto">Logout</a>
    </aside>

    <main class="flex-1 p-12">
        <h1 class="text-4xl font-bold text-stone-800 mb-8">Pesanan Masuk</h1>

        <div class="bg-white rounded-3xl shadow-sm border border-stone-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-stone-100 border-b border-stone-200">
                    <tr class="text-stone-500 text-xs font-bold uppercase tracking-widest">
                        <th class="px-8 py-6">Pelanggan & Menu</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <tr class="hover:bg-stone-50 transition <?php echo ($row['status'] == 'Selesai') ? 'opacity-50' : ''; ?>">
                        <td class="px-8 py-6">
                            <span class="font-bold text-stone-800 block">
                                <?php echo isset($row['pembeli']) ? htmlspecialchars($row['pembeli']) : (isset($row['nama_pelanggan']) ? htmlspecialchars($row['nama_pelanggan']) : 'Pelanggan'); ?>
                            </span>
                            <span class="text-amber-900 text-sm italic"><?php echo htmlspecialchars($row['nama_menu']); ?></span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-bold uppercase border <?php echo ($row['status'] == 'Selesai') ? 'bg-green-100 text-green-700 border-green-200' : 'bg-amber-100 text-amber-700 border-amber-200 animate-pulse'; ?>">
                                <?php echo isset($row['status']) ? $row['status'] : 'Pending'; ?>
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <?php if($row['status'] != 'Selesai'): ?>
                                    <a href="?selesai=<?php echo $row['id']; ?>" class="bg-stone-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-green-600 transition">
                                        ✓ Selesai
                                    </a>
                                <?php endif; ?>

                                <a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus pesanan ini?')" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-xs font-bold hover:bg-red-600 hover:text-white transition">
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>