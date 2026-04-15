<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Items</title>
</head>
<body class="bg-background font-sans text-black flex h-screen overflow-hidden">
    @include('layouts.sidebar')
    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-background">
        
        <header class="p-8 border-b-4 border-black shrink-0 bg-background z-10">
            <h2 class="text-4xl font-black italic uppercase mb-6 tracking-tight">
                Items
            </h2>
            
        </header>
        
        <main class="flex-1 overflow-y-auto">
                    <div class="p-8 font-sans text-black bg-background min-h-screen">

            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-4xl font-black uppercase tracking-tighter mb-2">Items</h1>
                    <p class="text-sm font-medium text-gray-700 font-mono">CRUD untuk Tabel Items</p>
                </div>
                <div class="flex gap-2">
                <a href="{{ route('lending.export') }}" class="bg-success text-white border-4 border-black px-6 py-3 font-black uppercase tracking-widest text-sm shadow-neo hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none active:bg-orange-700 transition-all cursor-pointer flex items-center space-x-2">
                    <span>Export Excel</span>
                </a>
                
                <a href="{{ route('item.create') }}" class="bg-primary text-white border-4 border-black px-6 py-3 font-black uppercase tracking-widest text-sm shadow-neo hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none active:bg-orange-700 transition-all cursor-pointer flex items-center space-x-2">
                    <span class="text-lg leading-none">+</span>
                    <span>Tambah Data</span>
                </a>
                </div>
            </div>

            <div class="border-4 border-black bg-white shadow-neo flex flex-col w-full">
                
                <div class="bg-secondary border-b-4 border-black p-4 flex justify-between items-center">
                    <h3 class="font-black tracking-widest uppercase text-sm">DATABASE_VIEW_ITEMS</h3>
                    <div class="flex space-x-2">
                        <div class="w-3 h-3 rounded-full border-2 border-black bg-white"></div>
                        <div class="w-3 h-3 rounded-full border-2 border-black bg-white"></div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        
                        <thead>
                            <tr class="border-b-4 border-black uppercase text-xs font-black tracking-wider">
                                <th class="p-4 border-r-4 border-black w-16 text-center">No</th>
                                <th class="p-4 border-r-4 border-black">Nama</th>
                                <th class="p-4 border-r-4 border-black">Kategori</th>
                                <th class="p-4 border-r-4 border-black">Total Stok</th>
                                <th class="p-4 border-r-4 border-black">Repair</th>
                                <th class="p-4 border-r-4 border-black">Borrowed</th>
                            </tr>
                        </thead>
                        
                        <tbody class="text-sm font-bold">
                            @foreach ($items as $item)
                                

                            <tr class="border-b-2 border-black hover:bg-background transition-colors">
                                
                                <td class="p-4 border-r-2 border-black text-center font-mono">{{ $loop->iteration }}</td>
                                
                                <td class="p-4 border-r-2 border-black text-base text-black font-black">
                                    {{ $item->item_name }}
                                </td>

                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    {{ $item->category->name }}
                                </td>
                                
                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    {{ $item->total_stock }}
                                </td>
                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    {{ $item->total_repaired ?? 0}}
                                </td>
                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    {{ $item->total_borrowed ?? 0 }}
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                    </table>
                </div>

                <div class="p-4 bg-white border-t-2 border-black">
                    <div class="font-mono text-sm text-gray-500 font-bold">
                        {{ $items->links() }}
                    </div>
                </div>

            </div>

        </div>
        </main>

    </div>
</body>
</html>