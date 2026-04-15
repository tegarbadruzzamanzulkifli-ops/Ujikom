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
                                <th class="p-4 w-32 text-center">Actions</th>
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
                                    {{ $item->category->name  }}
                                </td>
                                
                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    {{ $item->total_stock }}
                                </td>
                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    {{ $item->total_repaired ?? 0}}
                                </td>
                                <td class="p-4 border-r-2 border-black font-mono text-gray-700">
                                    <a href="{{ route('checkLending', $item->id) }}" class="text-blue-500 hover:text-blue-700">
                                        {{ $item->total_borrowed ?? 0 }}
                                    </a>
                                </td>
                                
                                <td class="p-4 flex space-x-2 justify-center items-center h-full mt-2">
                                    
                                    <a href="{{ route('item.edit', $item->id) }}" class="bg-secondary border-2 border-black p-2 shadow-neo-sm active:translate-y-[2px] active:translate-x-[2px] active:shadow-none transition-all cursor-pointer inline-block">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                    
                                    <form action="{{ route('item.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-white hover:bg-danger border-2 border-black p-2 shadow-neo-sm active:translate-y-[2px] active:translate-x-[2px] active:shadow-none transition-colors cursor-pointer group">
                                            <svg class="w-4 h-4 text-danger group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                    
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