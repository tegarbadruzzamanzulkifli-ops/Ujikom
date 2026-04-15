<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite ('resources/css/app.css')
    <title>Sistem Inventory & Peminjaman</title>
    <style>
        /* Gua tambahin fallback CSS ini jaga-jaga kalau config Tailwind lu belum ada class ini */
        .shadow-neo { box-shadow: 6px 6px 0px 0px rgba(0,0,0,1); }
        .shadow-neo-hover:hover { box-shadow: 2px 2px 0px 0px rgba(0,0,0,1); transform: translate(4px, 4px); }
    </style>
</head>
<body class="bg-yellow-50 font-sans text-black min-h-screen flex flex-col selection:bg-black selection:text-white">

    <nav class="border-b-4 border-black bg-white p-6 flex justify-between items-center z-10 sticky top-0">
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-black"></div>
            <h1 class="text-2xl font-black uppercase tracking-tighter italic">Gudang<span class="text-orange-500">App.</span></h1>
        </div>
        <div>
            <a href="#" class="bg-blue-400 border-4 border-black px-6 py-2 font-black uppercase tracking-widest text-sm shadow-neo shadow-neo-hover transition-all inline-block">
                Login System ➔
            </a>
        </div>
    </nav>

    <main class="flex-1 flex flex-col items-center justify-center p-8 text-center relative overflow-hidden">
        
        <div class="absolute top-10 left-10 w-32 h-32 bg-pink-400 rounded-full border-4 border-black -z-10"></div>
        <div class="absolute bottom-20 right-10 w-40 h-12 bg-green-400 border-4 border-black -z-10 rotate-12"></div>
        <div class="absolute top-1/4 right-1/4 w-16 h-16 bg-transparent border-8 border-black rounded-full -z-10"></div>

        <div class="max-w-4xl border-4 border-black bg-white p-10 md:p-16 shadow-neo relative">
            <div class="absolute -top-6 -left-6 bg-orange-400 border-4 border-black p-2 px-4 font-black uppercase text-sm rotate-[-10deg]">
                Versi 1.0
            </div>

            <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter leading-none mb-6">
                Pinjam Barang <br> <span class="bg-black text-white px-4 leading-normal">Tanpa Ribet.</span>
            </h2>
            
            <p class="text-lg font-bold font-mono text-gray-700 max-w-2xl mx-auto mb-10 border-l-4 border-black pl-4 text-left">
                Sistem manajemen inventory dan peminjaman barang tercanggih. Kelola stok pabrik, pantau barang keluar, dan cetak laporan hanya dengan beberapa klik.
            </p>


        </div>
    </main>

    <footer class="border-t-4 border-black bg-white p-6 text-center border-dashed">
        <p class="font-black uppercase tracking-widest text-xs">
            © 2024 SISTEM INVENTORY NEO-BRUTALISM. DIBANGUN DENGAN KERINGAT DAN LARAVEL.
        </p>
    </footer>

</body>
</html>