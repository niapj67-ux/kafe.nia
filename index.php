<?php
session_start();
include 'config.php'; // Memastikan koneksi database terhubung
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Cafe Nia | Authentic Coffee</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;600&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-[#FAF9F6] text-stone-800">

    <nav class="flex justify-between items-center px-12 py-8 sticky top-0 bg-[#FAF9F6]/80 backdrop-blur-md z-50">
        <h1 class="text-3xl font-serif font-bold italic tracking-tighter text-stone-900">Cafe Nia.</h1>
        
        <div class="flex items-center space-x-10 text-sm font-semibold uppercase tracking-widest">
            <a href="#" class="hover:text-amber-800 transition">Home</a>
            <a href="#menu" class="hover:text-amber-800 transition">Menu</a>
            <a href="about.php" class="hover:text-amber-800 transition">About</a>
            <?php if(isset($_SESSION['username'])): ?>
                <div class="flex items-center space-x-4 border-l pl-8 border-stone-300">
                    <span class="text-stone-400 normal-case font-normal">Halo, <b class="text-stone-800"><?php echo $_SESSION['username']; ?></b></span>
                    <a href="logout.php" class="bg-stone-900 text-white px-5 py-2 rounded-full hover:bg-red-800 transition capitalize tracking-normal">Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="bg-amber-800 text-white px-8 py-3 rounded-full hover:bg-stone-900 transition shadow-lg shadow-amber-900/20">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="relative h-[80vh] flex items-center justify-center overflow-hidden mx-6 rounded-[40px]">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&q=80&w=1600" class="absolute inset-0 w-full h-full object-cover brightness-50">
        <div class="relative text-center text-white px-4">
            <span class="uppercase tracking-[0.5em] text-sm mb-4 block animate-pulse text-amber-200">Established 2024</span>
            <h2 class="text-7xl md:text-8xl font-serif italic mb-6 leading-tight">A Sip of <br> Pure Serenity</h2>
            <p class="max-w-xl mx-auto text-lg text-stone-300 font-light mb-10">Temukan harmoni dalam setiap cangkir kopi pilihan yang kami sangrai dengan penuh dedikasi.</p>
            <a href="#menu" class="border-2 border-white/50 px-12 py-4 rounded-full hover:bg-white hover:text-stone-900 transition-all font-bold">Explore Our Beans</a>
        </div>
    </header>

    <main id="menu" class="max-w-7xl mx-auto py-32 px-12">
        <div class="flex justify-between items-end mb-20">
            <div>
                <h3 class="text-5xl font-serif italic mb-4">The Signatures</h3>
                <p class="text-stone-500">Menu terbaru yang dikelola langsung dari dapur Nia.</p>
            </div>
            <div class="h-[1px] flex-1 mx-20 bg-stone-200 hidden md:block"></div>
            <span class="text-amber-800 font-bold border-b-2 border-amber-800 pb-1">Freshly Brewed</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-16">
            <?php
            // Mengambil data menu dari tabel 'menu'
            $ambil_menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
            
            if (mysqli_num_rows($ambil_menu) > 0):
                while($data = mysqli_fetch_assoc($ambil_menu)):
            ?>
                <div class="group">
                    <div class="relative overflow-hidden rounded-[32px] mb-8 shadow-2xl transition-transform duration-700 group-hover:-translate-y-4">
                        <img src="<?php echo $data['gambar']; ?>" class="w-full aspect-[4/5] object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                            <a href="pesanan.php?item=<?php echo urlencode($data['nama_menu']); ?>&price=<?php echo $data['harga']; ?>&img=<?php echo urlencode($data['gambar']); ?>" class="bg-white text-stone-900 px-8 py-3 rounded-full font-bold">Order Now</a>
                        </div>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="text-2xl font-serif font-bold italic"><?php echo $data['nama_menu']; ?></h4>
                            <p class="text-stone-500 text-sm mt-1"><?php echo $data['deskripsi']; ?></p>
                        </div>
                        <span class="text-xl font-serif text-amber-900">IDR <?php echo number_format($data['harga'] / 1000, 0); ?>K</span>
                    </div>
                </div>
            <?php 
                endwhile; 
            else:
            ?>
                <div class="col-span-3 text-center py-20">
                    <p class="text-stone-400 italic font-serif text-xl">Belum ada menu yang tersedia saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-stone-900 text-stone-500 py-20 px-12 mt-20 rounded-t-[60px]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-16 text-center md:text-left">
            <div>
                <h1 class="text-3xl font-serif italic text-white mb-6">Cafe Nia.</h1>
                <p class="text-sm leading-relaxed">Menghadirkan kualitas kopi terbaik dari petani lokal untuk menciptakan pengalaman tak terlupakan di setiap kunjungan Anda.</p>
            </div>
            <div>
                <h5 class="text-white font-bold mb-6 tracking-widest uppercase text-xs">Location</h5>
                <p class="text-sm">Jl. Kopi Harapan No. 12<br>Kupang, NTT - Indonesia</p>
            </div>
            <div>
                <h5 class="text-white font-bold mb-6 tracking-widest uppercase text-xs">Opening Hours</h5>
                <p class="text-sm">Monday - Sunday<br>08:00 AM - 11:00 PM</p>
            </div>
        </div>
        <div class="text-center mt-20 pt-8 border-t border-white/5 text-[10px] uppercase tracking-[0.3em]">
            &copy; 2026 Cafe Nia. All Rights Reserved. Crafted for Serenity.
        </div>
    </footer>

</body>
</html>