<?php
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>About Us | Cafe Nia</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;600&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .bg-cream { background-color: #FAF9F6; }
    </style>
</head>
<body class="bg-cream text-stone-800">

    <nav class="flex justify-between items-center px-12 py-8 sticky top-0 bg-[#FAF9F6]/80 backdrop-blur-md z-50">
        <h1 class="text-3xl font-serif font-bold italic tracking-tighter text-stone-900">Cafe Nia.</h1>
        <div class="flex items-center space-x-10 text-sm font-semibold uppercase tracking-widest">
            <a href="index.php" class="hover:text-amber-800 transition">Home</a>
            <a href="index.php#menu" class="hover:text-amber-800 transition">Menu</a>
            <a href="about.php" class="text-amber-800 border-b-2 border-amber-800">About</a>
            
            <?php if(isset($_SESSION['username'])): ?>
                <a href="logout.php" class="bg-stone-900 text-white px-5 py-2 rounded-full hover:bg-red-800 transition capitalize tracking-normal italic">Logout</a>
            <?php else: ?>
                <a href="login.php" class="bg-amber-800 text-white px-8 py-3 rounded-full hover:bg-stone-900 transition shadow-lg shadow-amber-900/20">Sign In</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="pt-20 pb-32 px-12">
        <div class="max-w-6xl mx-auto text-center">
            <span class="uppercase tracking-[0.4em] text-xs font-bold text-amber-800 mb-6 block">Our Legacy</span>
            <h2 class="text-7xl md:text-8xl font-serif italic mb-12 leading-tight">Crafting Memories <br> in Every Bean</h2>
            <div class="w-full h-[500px] rounded-[60px] overflow-hidden shadow-2xl">
                <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&q=80&w=1600" class="w-full h-full object-cover">
            </div>
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-12 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-24">
            <div class="space-y-6">
                <h3 class="text-4xl font-serif italic text-stone-900">The Philosophy</h3>
                <p class="text-stone-600 leading-relaxed text-lg">
                    Cafe Nia bukan sekadar tempat untuk meminum kopi. Kami percaya bahwa setiap seduhan adalah perayaan atas ketenangan. Berawal dari kecintaan terhadap aroma kopi di pagi hari, kami membangun tempat ini untuk menjadi rumah bagi pikiran-pikiran yang kreatif.
                </p>
                <p class="text-stone-600 leading-relaxed text-lg">
                    Setiap biji yang kami gunakan berasal dari petani lokal yang bekerja dengan hati, diproses secara manual untuk menjaga kemurnian rasa.
                </p>
            </div>
            <div class="space-y-12">
                <div class="border-l-4 border-amber-800 pl-8">
                    <h4 class="font-bold uppercase tracking-widest text-xs mb-2">The Space</h4>
                    <p class="text-stone-500 italic">"Dirancang dengan nuansa minimalis untuk memberikan fokus pada apa yang paling penting: Kopi dan Percakapan."</p>
                </div>
                <div class="border-l-4 border-amber-800 pl-8">
                    <h4 class="font-bold uppercase tracking-widest text-xs mb-2">The Vision</h4>
                    <p class="text-stone-500 italic">"Membangun komunitas pecinta kopi nusantara yang menghargai setiap proses dari tanah hingga ke cangkir."</p>
                </div> 
            </div>
        </div>
    </section>

    <section class="bg-stone-900 text-white py-32 px-12 rounded-[60px] mx-6 mb-20">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-20 items-center">
            <div class="space-y-8">
                <h3 class="text-5xl font-serif italic">Visit Our Studio.</h3>
                <div class="space-y-4">
                    <p class="text-stone-400 font-light">Jl. Kopi Harapan No. 12<br>Kupang, NTT - Indonesia</p>
                    <p class="text-amber-500 font-bold tracking-widest text-sm uppercase">Open Daily: 08:00 AM - 11:00 PM</p>
                </div>
                <div class="pt-6">
                    <a href="https://www.google.com/maps/place/Penggajawa,+Kec.+Nangapanda,+Kabupaten+Ende,+Nusa+Tenggara+Tim./@-8.7940161,121.4819942,15z/data=!3m1!4b1!4m6!3m5!1s0x2db2a25fe44992c5:0xde577c15c25673bc!8m2!3d-8.7958453!4d121.4941738!16s%2Fg%2F122tccg1?entry=ttu&g_ep=EgoyMDI2MDIyMi4wIKXMDSoASAFQAw%3D%3Ddi" target="_blank" class="inline-block border-b border-amber-500 pb-2 text-amber-500 hover:text-white transition">Get Directions →</a>
                </div>
            </div>
            <div class="h-80 bg-stone-800 rounded-[40px] flex items-center justify-center border border-white/10">
                <span class="text-stone-500 italic">Lokasi Kafe Nia Terdaftar</span>
            </div>
        </div>
    </section>

    <footer class="text-stone-500 py-12 text-center text-[10px] uppercase tracking-[0.3em]">
        © 2026 Cafe Nia. All Rights Reserved. Crafted for Serenity.
    </footer>

</body>
</html>