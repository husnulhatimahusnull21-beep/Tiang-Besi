<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiang Besi | Specialty Coffee</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400;1,700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .font-serif { font-family: 'Playfair Display', serif; }
        
        :root {
            --warm-terracotta: #D66853;
            --deep-coffee: #402218;
            --rich-cream: #FFF3E0;
            --accent-yellow: #FFB300;
        }

        /* PERBAIKAN BACKGROUND HERO */
        .hero-bg {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(64, 34, 24, 0.8)), 
                        url("{{ asset('images/background_hero.jpg') }}"); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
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
    </style>
</head>
<body class="bg-[#FFF9F2] text-[#402218] overflow-x-hidden">

    <nav class="fixed w-full z-50 glass-nav py-4">
        <div class="container mx-auto px-8 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-10 w-auto rounded shadow-sm">
                <div class="text-2xl font-bold tracking-tighter uppercase italic text-[#FFF3E0]">
                    Tiang <span class="text-[#FFB300]">Besi.</span>
                </div>
            </div>
            
            <div class="hidden md:flex gap-8 text-[11px] uppercase tracking-widest font-bold text-[#FFF3E0]">
                <a href="#home" class="hover:text-[#FFB300] transition">Home</a>
                <a href="#story" class="hover:text-[#FFB300] transition">Our Story</a>
                <a href="#menu" class="hover:text-[#FFB300] transition">Menu</a>
            </div>
            <a href="#reservasi" class="bg-[#FFB300] text-[#402218] px-6 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-widest shadow-lg hover:scale-105 transition">
                Pesan Tempat
            </a>
        </div>
    </nav>

    <header id="home" class="hero-bg relative">
        <div class="max-w-5xl px-6 text-center">
            <p class="text-[#FFB300] uppercase tracking-[0.5em] text-[10px] mb-6 font-black">
                Life Begins After Coffee
            </p>
            <h1 class="text-5xl md:text-8xl font-serif italic leading-[1.1] mb-8 text-gradient">
                Tempat Nyaman <br> Cerita Dimulai.
            </h1>
            <div class="flex gap-6 justify-center">
                <a href="#menu" class="bg-[#D66853] text-white px-10 py-4 rounded-full font-bold shadow-xl hover:bg-[#402218] transition">Lihat Menu</a>
            </div>
        </div>
    </header>

    <section id="menu" class="py-24 bg-[#FFF3E0] relative">
        
        @if (session('status'))
            <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] w-full max-w-md px-4">
                <div class="bg-[#402218] text-[#FFF3E0] px-6 py-4 rounded-2xl shadow-2xl border-2 border-[#D66853] text-center font-bold animate-bounce">
                    ✨ {{ session('status') }}
                </div>
            </div>
        @endif

        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <p class="text-[#D66853] font-bold uppercase tracking-widest text-xs mb-2">Pilihan Terbaik</p>
                <h2 class="text-4xl md:text-5xl font-serif italic text-[#402218]">Menu Kami</h2>
            </div>

            <div class="mb-20">
                <h3 class="text-2xl font-bold text-[#402218] mb-8 border-l-4 border-[#D66853] pl-4">Coffee Series</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($kopi as $produk)
                        <div class="group bg-white p-5 rounded-[2.5rem] shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-orange-100 flex flex-col justify-between">
                            <div>
                                <div class="aspect-square rounded-[2rem] overflow-hidden mb-6">
                                    <img src="{{ asset('images/' . $produk->gambar) }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" 
                                         alt="{{ $produk->nama }}">
                                </div>
                                <div class="text-center">
                                    <h4 class="text-xl font-bold text-[#402218] mb-1">{{ $produk->nama }}</h4>
                                    <p class="text-[#D66853] font-extrabold text-lg">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            
                            <form action="{{ route('pesan') }}" method="POST" class="mt-6">
                                @csrf
                                <input type="hidden" name="nama" value="{{ $produk->nama }}">
                                <button type="submit" class="w-full py-4 bg-[#402218] text-white rounded-2xl font-bold uppercase text-[10px] tracking-widest hover:bg-[#D66853] transition shadow-lg">
                                    Tambahkan Pesanan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-2xl font-bold text-[#402218] mb-8 border-l-4 border-[#D66853] pl-4">Non-Coffee Series</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($nonKopi as $produk)
                        <div class="group bg-white p-5 rounded-[2.5rem] shadow-md hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-orange-100 flex flex-col justify-between">
                            <div>
                                <div class="aspect-square rounded-[2rem] overflow-hidden mb-6">
                                    <img src="{{ asset('images/' . $produk->gambar) }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700" 
                                         alt="{{ $produk->nama }}">
                                </div>
                                <div class="text-center">
                                    <h4 class="text-xl font-bold text-[#402218] mb-1">{{ $produk->nama }}</h4>
                                    <p class="text-[#D66853] font-extrabold text-lg">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                            
                            <form action="{{ route('pesan') }}" method="POST" class="mt-6">
                                @csrf
                                <input type="hidden" name="nama" value="{{ $produk->nama }}">
                                <button type="submit" class="w-full py-4 bg-[#402218] text-white rounded-2xl font-bold uppercase text-[10px] tracking-widest hover:bg-[#D66853] transition shadow-lg">
                                    Tambahkan Pesanan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

</body>
</html>