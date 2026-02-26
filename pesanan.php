<?php
session_start();
// Proteksi: Jika belum login, harus login dulu
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Silahkan login terlebih dahulu untuk memesan!'); window.location='login.php';</script>";
    exit();
}

// Menangkap data dari URL (GET)
$nama_item = $_GET['item'] ?? "Menu";
$harga = $_GET['price'] ?? "0";
$gambar = $_GET['img'] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Konfirmasi Pesanan | Cafe Nia</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Inter:wght@400;600&display=swap');
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#FAF9F6] min-h-screen flex items-center justify-center p-6">

    <div class="max-w-4xl w-full bg-white rounded-[40px] shadow-2xl overflow-hidden flex flex-col md:flex-row border border-stone-100">
        <div class="md:w-1/2 h-64 md:h-auto relative">
            <img src="<?php echo $gambar; ?>" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-10">
                <div>
                    <span class="text-amber-400 text-xs uppercase tracking-widest font-bold">Selected Menu</span>
                    <h2 class="text-white text-4xl font-serif italic mt-2"><?php echo $nama_item; ?></h2>
                </div>
            </div>
        </div>

        <div class="md:w-1/2 p-12">
            <div class="mb-10">
                <a href="index.php" class="text-stone-400 text-sm hover:text-amber-800 transition flex items-center">
                    <span class="mr-2">←</span> Kembali ke Menu
                </a>
                <h3 class="text-3xl font-serif font-bold text-stone-900 mt-6">Checkout</h3>
                <p class="text-stone-500 mt-2 font-light">Halo <b><?php echo $_SESSION['username']; ?></b>, tentukan detail pesananmu.</p>
            </div>

            <form action="proses_order.php" method="POST" class="space-y-8">
                <input type="hidden" name="nama_menu" value="<?php echo $nama_item; ?>">
                <input type="hidden" name="harga_satuan" value="<?php echo $harga; ?>">

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-stone-400 mb-3">Jumlah (Cup)</label>
                        <input type="number" name="jumlah" min="1" value="1" class="w-full border-b-2 border-stone-100 py-3 focus:border-amber-800 outline-none text-2xl font-bold transition bg-transparent" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-stone-400 mb-3">Catatan Tambahan</label>
                        <textarea name="catatan" placeholder="Misal: Less ice, no sugar..." class="w-full border-b-2 border-stone-100 py-2 focus:border-amber-800 outline-none transition bg-transparent resize-none"></textarea>
                    </div>
                </div>

                <div class="pt-8">
                    <div class="flex justify-between items-center mb-8 border-t border-stone-50 pt-6">
                        <span class="text-stone-400 uppercase tracking-widest text-xs font-bold">Price per Unit</span>
                        <span class="text-xl font-serif text-amber-900">IDR <?php echo number_format($harga, 0, ',', '.'); ?></span>
                    </div>
                    <button type="submit" class="w-full bg-stone-900 text-white py-5 rounded-2xl font-bold hover:bg-black transition-all shadow-xl shadow-stone-200">
                        Konfirmasi Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>