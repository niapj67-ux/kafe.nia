<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

// LOGIKA 1: TAMBAH MENU (DENGAN UPLOAD GAMBAR)
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = $_POST['harga'];
    
    // Proses Upload Gambar
    $filename = $_FILES['gambar_file']['name'];
    $tmp_name = $_FILES['gambar_file']['tmp_name'];
    
    // Beri nama unik agar gambar tidak tertukar
    $ekstensi = pathinfo($filename, PATHINFO_EXTENSION);
    $nama_baru = time() . "_" . $nama . "." . $ekstensi;
    $folder = "uploads/" . $nama_baru;

    if (move_uploaded_file($tmp_name, $folder)) {
        $query = "INSERT INTO menu (nama_menu, deskripsi, harga, gambar) VALUES ('$nama', '$desc', '$harga', '$folder')";
        if (mysqli_query($conn, $query)) {
            header("Location: admin_menu.php?status=sukses");
        } else {
            header("Location: admin_menu.php?status=gagal&pesan=Gagal simpan ke database");
        }
    } else {
        header("Location: admin_menu.php?status=gagal&pesan=Gagal upload gambar");
    }
    exit();
}

// LOGIKA 2: HAPUS MENU
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Hapus file fisik juga dari folder uploads
    $ambil = mysqli_query($conn, "SELECT gambar FROM menu WHERE id = $id");
    $data = mysqli_fetch_assoc($ambil);
    if(file_exists($data['gambar'])) unlink($data['gambar']);
    
    mysqli_query($conn, "DELETE FROM menu WHERE id = $id");
    header("Location: admin_menu.php");
    exit();
}

$menus = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Kelola Menu | Cafe Nia</title>
</head>
<body class="bg-stone-50 flex font-sans min-h-screen">
    <aside class="w-72 bg-stone-900 text-stone-300 p-8 flex flex-col sticky top-0 h-screen">
        <h2 class="text-2xl font-serif italic text-amber-500 mb-12 text-center">Nia's Studio</h2>
        <nav class="flex-1 space-y-4">
            <a href="admin_dashboard.php" class="block px-4 py-3 rounded-xl transition hover:bg-stone-800 hover:text-white">Dashboard</a>
            <a href="admin_pesanan.php" class="block px-4 py-3 rounded-xl transition hover:bg-stone-800 hover:text-white">Lihat Pesanan</a>
            <a href="admin_menu.php" class="block px-4 py-3 rounded-xl bg-stone-800 text-white font-bold border-l-4 border-amber-600">Kelola Menu</a>
            <a href="admin_pelanggan.php" class="block px-4 py-3 rounded-xl transition hover:bg-stone-800 hover:text-white">Data Pelanggan</a>
        </nav>
        <a href="logout.php" class="text-red-400 font-bold px-4 py-3 mt-auto">Logout</a>
    </aside>

    <main class="flex-1 p-12">
        <h1 class="text-4xl font-serif font-bold text-stone-800 mb-8">Manajemen Menu</h1>

        <div class="bg-white p-8 rounded-[32px] shadow-sm border border-stone-200 mb-12">
            <h3 class="text-xl font-bold mb-6 text-stone-700">Tambah Menu Kopi Baru</h3>
            <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
                <div>
                    <label class="text-xs font-bold uppercase text-stone-400 ml-1">Nama Menu</label>
                    <input type="text" name="nama_menu" class="w-full border-b-2 py-3 outline-none focus:border-amber-600 transition" required>
                </div>
                <div>
                    <label class="text-xs font-bold uppercase text-stone-400 ml-1">Harga (Rp)</label>
                    <input type="number" name="harga" class="w-full border-b-2 py-3 outline-none focus:border-amber-600 transition" required>
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold uppercase text-stone-400 ml-1">Upload Gambar (Pilih File)</label>
                    <input type="file" name="gambar_file" class="w-full py-3 text-sm text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100" required>
                </div>
                <div class="col-span-2">
                    <label class="text-xs font-bold uppercase text-stone-400 ml-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="w-full border-b-2 py-3 outline-none focus:border-amber-600 transition"></textarea>
                </div>
                <button type="submit" name="tambah" class="bg-stone-900 text-white py-4 rounded-2xl font-bold hover:bg-amber-800 transition shadow-lg">Simpan Menu</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while($m = mysqli_fetch_assoc($menus)): ?>
            <div class="bg-white rounded-[32px] overflow-hidden border border-stone-200 shadow-sm transition">
                <img src="<?php echo $m['gambar']; ?>" class="h-48 w-full object-cover">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-bold text-lg text-stone-800"><?php echo $m['nama_menu']; ?></h4>
                        <span class="text-amber-700 font-bold">Rp <?php echo number_format($m['harga']); ?></span>
                    </div>
                    <p class="text-stone-500 text-xs mb-6"><?php echo $m['deskripsi']; ?></p>
                    <a href="?hapus=<?php echo $m['id']; ?>" onclick="return confirm('Hapus menu ini?')" class="block text-center text-red-500 text-xs font-bold uppercase py-2 border border-red-100 rounded-full hover:bg-red-50 transition">Hapus</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>