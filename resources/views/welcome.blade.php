<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiang Besi | Specialty Coffee</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400;1,700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --warm-terracotta: #D66853;
            --deep-coffee: #402218;
            --rich-cream: #FFF3E0;
            --accent-yellow: #FFB300;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            scroll-behavior: smooth; 
        }

        .font-serif { 
            font-family: 'Playfair Display', serif; 
        }
        
        .hero-bg {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(64, 34, 24, 0.8)), 
                        url("{{ asset('./images/background _hero.jpg') }}"); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh; 
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .text-gradient {
            background: linear-gradient(to right, #FFF3E0, #FFB300);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glass-nav { 
            background: rgba(64, 34, 24, 0.9); 
            backdrop-filter: blur(15px); 
            border-bottom: 2px solid var(--warm-terracotta);
        }

        .desc-text {
            font-size: 0.95rem;
            line-height: 1.7;
            color: #5a3e36;
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--rich-cream); }
        ::-webkit-scrollbar-thumb { background: var(--warm-terracotta); border-radius: 10px; }
    </style>
</head>
<body class="bg-[#FFF9F2] text-[#402218] overflow-x-hidden">

    <nav class="fixed w-full z-50 glass-nav py-4">
        <div class="container mx-auto px-8 flex justify-between items-center">

            <div class="text-2xl font-bold tracking-tighter uppercase italic text-[#FFF3E0]">
                Tiang <span class="text-[#FFB300]">Besi.</span>
            </div>
            <div class="hidden md:flex gap-8 text-[11px] uppercase tracking-widest font-bold text-[#FFF3E0]">
                <a href="#home" class="hover:text-[#FFB300] transition">Home</a>
                <a href="#story" class="hover:text-[#FFB300] transition">Our Story</a>
                <a href="#process" class="hover:text-[#FFB300] transition">Process</a>
                <a href="#menu" class="hover:text-[#FFB300] transition">Menu</a>
                <a href="#reservasi" class="hover:text-[#FFB300] transition">Reservasi</a>
            </div>
            <a href="#reservasi" class="bg-[#FFB300] text-[#402218] px-6 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-widest hover:scale-105 transition duration-300 shadow-lg">
                Pesan Tempat
            </a>
        </div>
    </nav>

    <header id="home" class="hero-bg relative shadow-2xl">
        <div class="max-w-5xl px-6 text-center">
            <p class="text-[#FFB300] uppercase tracking-[0.5em] text-[10px] md:text-xs mb-6 font-black">
                Life Begins After Coffee
            </p>
            <h1 class="text-5xl md:text-8xl font-serif italic leading-[1.1] mb-8 text-gradient drop-shadow-lg">
                Tempat Nyaman <br> Cerita Dimulai.
            </h1>
            <p class="text-[#FFF3E0] max-w-lg mx-auto mb-10 text-base md:text-lg font-medium leading-relaxed drop-shadow-md opacity-90">
                Nikmati suasana hangat dan kopi autentik yang bikin betah lama-lama nongkrong bareng teman.
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="#menu" class="bg-[#D66853] text-white px-10 py-4 rounded-full font-bold hover:bg-[#402218] transition-all shadow-xl hover:-translate-y-1 w-full sm:w-auto text-center">
                    Lihat Menu Seru
                </a>
                <a href="#story" class="border-2 border-[#FFF3E0] text-[#FFF3E0] px-10 py-4 rounded-full font-bold hover:bg-[#FFF3E0] hover:text-[#402218] transition-all w-full sm:w-auto text-center">
                    Tentang Kami
                </a>
            </div>
        </div>
    </header>

    <section id="welcome" class="py-24 bg-[#FFF9F2]">
        <div class="container mx-auto px-8">
            <div class="flex flex-col md:flex-row items-center gap-16 max-w-6xl mx-auto">
                <div class="w-full md:w-1/2">
                    <div class="relative">
                        <img src="{{ asset('images/vibe-center.jpg') }}" alt="Kopi Tiang Besi" class="rounded-[3rem] shadow-2xl w-full h-[500px] object-cover">
                        <div class="absolute -bottom-6 -right-6 bg-[#FFB300] p-8 rounded-[2rem] hidden md:block shadow-xl">
                            <p class="font-serif italic text-2xl text-[#402218]">Since 2026</p>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-1/2 space-y-6">
                    <span class="text-[#D66853] uppercase tracking-widest text-xs font-black">Our Beginning</span>
                    <h2 class="text-4xl md:text-6xl font-serif italic text-[#402218] leading-tight">
                        Selamat Datang di <br> Cerita Kami.
                    </h2>
                    <div class="space-y-4 desc-text">
                        <p class="italic text-lg">
                            "Ada rindu yang diseduh dalam setiap cangkir, dan ada tawa yang menguap bersama aroma kopi yang baru saja lahir. Di Tiang Besi, kami tak hanya menyajikan kafein, tapi juga ruang di mana setiap tegukan adalah paragraf baru dalam cerita hidupmu."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="story" class="py-24 bg-white">
        <div class="container mx-auto px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-serif italic mb-12 text-[#402218]">Vibe Nongkrong Asik</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto items-center">
                <div class="h-80 rounded-[40px] overflow-hidden shadow-xl border-4 border-[#FFF3E0]">
                    <img src="{{ asset('images/vibe-1.jpg') }}" class="w-full h-full object-cover" alt="Cafe vibe">
                </div>
                <div class="h-[450px] rounded-[40px] overflow-hidden shadow-2xl border-4 border-[#D66853] md:scale-105 z-10">
                    <img src="{{ asset('images/vibe-center.jpg') }}" class="w-full h-full object-cover" alt="Coffee Center">
                </div>
                <div class="h-80 rounded-[40px] overflow-hidden shadow-xl border-4 border-[#FFF3E0]">
                    <img src="{{ asset('images/vibe-2.jpg') }}" class="w-full h-full object-cover" alt="Friends vibe">
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="py-24 bg-[#2D1B14] text-white">
        <div class="container mx-auto px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-serif italic mb-4">Proses Kami</h2>
                <div class="w-24 h-1 bg-[#FFB300] mx-auto mt-4"></div>
            </div>
            <div class="relative flex flex-wrap justify-center gap-8 md:gap-0 max-w-6xl mx-auto">
                <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-gray-600"></div>
                
                <div class="relative z-10 w-full md:w-1/4 text-center px-4">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full border-4 border-[#FFB300] overflow-hidden bg-gray-800 shadow-xl">
                        <img src="{{ asset('images/pilih.jpg') }}" class="w-full h-full object-cover" alt="Pilih">
                    </div>
                    <h3 class="text-lg font-bold mb-2">Pilih</h3>
                </div>
                <div class="relative z-10 w-full md:w-1/4 text-center px-4">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full border-4 border-[#FFB300] overflow-hidden bg-gray-800 shadow-xl">
                        <img src="{{ asset('images/sangrai.jpg') }}" class="w-full h-full object-cover" alt="Sangrai">
                    </div>
                    <h3 class="text-lg font-bold mb-2">Sangrai</h3>
                </div>
                <div class="relative z-10 w-full md:w-1/4 text-center px-4">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full border-4 border-[#FFB300] overflow-hidden bg-gray-800 shadow-xl">
                        <img src="{{ asset('images/giling.jpg') }}" class="w-full h-full object-cover" alt="Giling">
                    </div>
                    <h3 class="text-lg font-bold mb-2">Giling</h3>
                </div>
                <div class="relative z-10 w-full md:w-1/4 text-center px-4">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full border-4 border-[#FFB300] overflow-hidden bg-gray-800 shadow-xl">
                        <img src="{{ asset('images/seduh.jpg') }}" class="w-full h-full object-cover" alt="Seduh">
                    </div>
                    <h3 class="text-lg font-bold mb-2">Seduh</h3>
                </div>
            </div>
        </div>
    </section>

    <section id="menu" class="py-24 bg-[#FFF3E0]">
        <div class="container mx-auto px-8">
            <div class="text-center mb-16">
                <span class="text-[#D66853] uppercase tracking-widest text-xs font-black">Must Try!</span>
                <h2 class="text-5xl font-serif italic mt-2 text-[#402218]">Menu Favorit</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 max-w-6xl mx-auto">
                @foreach($menus as $menu)
                <div class="group bg-white p-4 rounded-[3.5rem] shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border-b-[12px] border-[#D66853]">
                    <div class="h-72 rounded-[3rem] overflow-hidden mb-6 bg-[#F3F3F3]">
                        <img src="{{ asset('images/' . $menu['img']) }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700" 
                             alt="{{ $menu['nama'] }}">
                    </div>
                    <h4 class="text-2xl font-black text-center text-[#402218]">{{ $menu['nama'] }}</h4>
                    <p class="text-[#D66853] font-black text-center mt-2 text-xl">
                        Rp {{ number_format($menu['harga'], 0, ',', '.') }}
                    </p>
                    <button onclick="addToCart({{ json_encode($menu) }})" 
                            class="w-full mt-6 py-5 bg-[#402218] text-white rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-[#D66853] transition shadow-md">
                        Tambahkan Pesanan
                    </button>
                </div>
                @endforeach

                <div class="group bg-white p-4 rounded-[3rem] shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border-b-8 border-[#D66853]">
                    <div class="h-60 rounded-[2.5rem] overflow-hidden mb-6 bg-[#F3F3F3]">
                        <img src="{{ asset('images/matcha.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Matcha Latte">
                    </div>
                    <h4 class="text-xl font-black text-center text-[#402218]">Matcha Latte</h4>
                    <p class="text-[#D66853] font-black text-center mt-2 text-lg">Rp 25.000</p>
                    <button class="w-full mt-6 py-4 bg-[#402218] text-white rounded-2xl font-black uppercase text-[10px] tracking-tighter hover:bg-[#D66853] transition">
                        Tambahkan Pesanan
                    </button>
                </div>

                <div class="group bg-white p-4 rounded-[3rem] shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border-b-8 border-[#D66853]">
                    <div class="h-60 rounded-[2.5rem] overflow-hidden mb-6">
                        <img src="{{ asset('images/Coffee Caramel.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Coffee Caramel">
                    </div>
                    <h4 class="text-xl font-black text-center text-[#402218]">Coffee Caramel</h4>
                    <p class="text-[#D66853] font-black text-center mt-2 text-lg">Rp 22.000</p>
                    <button class="w-full mt-6 py-4 bg-[#402218] text-white rounded-2xl font-black uppercase text-[10px] tracking-tighter hover:bg-[#D66853] transition">
                        Tambahkan Pesanan
                    </button>
                </div>

                <div class="group bg-white p-4 rounded-[3rem] shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border-b-8 border-[#D66853]">
                    <div class="h-60 rounded-[2.5rem] overflow-hidden mb-6">
                        <img src="{{ asset('images/americano.jpg') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Americano">
                    </div>
                    <h4 class="text-xl font-black text-center text-[#402218]">Americano</h4>
                    <p class="text-[#D66853] font-black text-center mt-2 text-lg">Rp 18.000</p>
                    <button class="w-full mt-6 py-4 bg-[#402218] text-white rounded-2xl font-black uppercase text-[10px] tracking-tighter hover:bg-[#D66853] transition">
                        Tambahkan Pesanan
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="container mx-auto px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-serif italic mb-4 text-[#402218]">Dipercaya oleh penikmat kopi</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 max-w-6xl mx-auto mt-16">
                <div class="flex flex-col items-center p-8 rounded-[2.5rem] bg-[#FFF9F2] shadow-sm">
                    <h4 class="font-bold text-[#402218] mb-2">Andi Darmar</h4>
                    <p class="text-sm text-[#5a3e36]">"Tempat paling nyaman buat ngerjain tugas."</p>
                </div>
                <div class="flex flex-col items-center p-8 rounded-[2.5rem] bg-[#FFF9F2] shadow-sm">
                    <h4 class="font-bold text-[#402218] mb-2">Aulia Putri</h4>
                    <p class="text-sm text-[#5a3e36]">"Menu Coffee Lattenya juara!"</p>
                </div>
                <div class="flex flex-col items-center p-8 rounded-[2.5rem] bg-[#FFF9F2] shadow-sm">
                    <h4 class="font-bold text-[#402218] mb-2">Dimas Anggara</h4>
                    <p class="text-sm text-[#5a3e36]">"Gak pernah bosen kesini."</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reservasi" class="py-24 bg-[#FFF9F2]">
        <div class="container mx-auto px-8">
            <div class="max-w-4xl mx-auto bg-[#402218] rounded-[3rem] p-8 md:p-16 text-white shadow-2xl">
                <div class="text-center mb-10">
                    <h2 class="text-4xl font-serif italic mb-4">Reservasi</h2>
                    <p class="opacity-80">Pesan tempat duduk favoritmu sekarang.</p>
                </div>
                
                <form id="reservationForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="text" id="res_name" placeholder="Nama Lengkap" class="bg-white/10 border border-white/20 p-4 rounded-2xl focus:border-[#FFB300] outline-none text-white placeholder:text-gray-300" required>
                    <input type="date" id="res_date" class="bg-white/10 border border-white/20 p-4 rounded-2xl text-white outline-none" required>
                    <input type="number" id="res_guests" placeholder="Jumlah Orang" class="bg-white/10 border border-white/20 p-4 rounded-2xl outline-none text-white placeholder:text-gray-300" required>
                    
                    <button type="button" onclick="sendReservation()" class="bg-[#FFB300] text-[#402218] font-bold py-4 rounded-2xl hover:scale-105 transition shadow-xl">
                        Konfirmasi Pesanan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="py-16 bg-[#000000] text-center border-t border-gray-800">
        <div class="text-3xl font-bold italic text-[#FFF3E0] mb-4">Tiang <span class="text-[#FFB300]">Besi.</span></div>
        <p class="text-gray-500 text-xs mb-8">Sumbawa Besar, Indonesia</p>
        <div class="flex justify-center gap-6">
             <div class="w-10 h-10 border border-gray-700 rounded-full flex items-center justify-center text-white hover:bg-[#FFB300] transition cursor-pointer text-xs font-bold">IG</div>
             <div class="w-10 h-10 border border-gray-700 rounded-full flex items-center justify-center text-white hover:bg-[#FFB300] transition cursor-pointer text-xs font-bold">WA</div>
        </div>
    </footer>

    <script>
        let cart = [];
        function addToCart(product) {
            // Logika cart anda
        }

        function sendReservation() {
            const name = document.getElementById('res_name').value;
            const date = document.getElementById('res_date').value;
            const guests = document.getElementById('res_guests').value;
            const phoneNumber = "6285239xxxxxx"; 

            if (!name || !date || !guests) {
                alert("Mohon lengkapi semua data reservasi ya!");
                return;
            }

            const message = `Halo Admin Tiang Besi, saya ingin reservasi tempat:%0A` +
                            `*Nama:* ${name}%0A` +
                            `*Tanggal:* ${date}%0A` +
                            `*Jumlah Orang:* ${guests} orang%0A%0A` +
                            `Apakah masih ada tempat tersedia?`;

            window.open(`https://wa.me/${phoneNumber}?text=${message}`, '_blank');
        }
    </script>
</body>
</html>