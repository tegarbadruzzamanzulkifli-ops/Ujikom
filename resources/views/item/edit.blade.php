<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite ('resources/css/app.css')
    <title>Add Item</title>
</head>
<body>
    <div class="p-8 font-sans text-black bg-background min-h-screen flex flex-col items-center">

    <div class="w-full max-w-3xl">
        
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-4xl font-black uppercase tracking-tighter mb-2">Add Item</h1>
                <p class="text-sm font-medium text-gray-700 font-mono">Pastikan semua data terisi dengan benar sebelum menyimpan.</p>
            </div>
            <a href="{{ route('item.index') }}" class="bg-white border-4 border-black px-4 py-2 font-black uppercase tracking-widest text-sm shadow-neo hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none hover:bg-gray-100 transition-all cursor-pointer">
                ↶ Back
            </a>
        </div>

        <div class="bg-white border-4 border-black shadow-neo">
            
            <div class="bg-secondary border-b-4 border-black p-4 flex justify-between items-center">
                <h3 class="font-black tracking-widest uppercase text-sm">DATA_ENTRY_FORM_ITEM</h3>
                <div class="flex space-x-2">
                    <div class="w-3 h-3 rounded-full border-2 border-black bg-white"></div>
                    <div class="w-3 h-3 rounded-full border-2 border-black bg-white"></div>
                </div>
            </div>
            @if($errors->any())
                <div class="bg-danger border-4 border-black px-6 py-4 mb-6 text-black font-black text-sm uppercase shadow-neo">
                    ⚠️ ADA KESALAHAN:
                    <ul class="list-disc ml-5 mt-2 font-bold text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('item.update', $item->id) }}" method="POST" class="p-8 flex flex-col space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-black uppercase mb-2">Nama Item</label>
                    <input type="text" name="item_name" value="{{ old('item_name') ?? $item->item_name }}" placeholder="Masukkan nama..." required 
                        class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase mb-2">Kategori</label>
                    <select name="category_id" required 
                        class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none">
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id') ?? $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase mb-2">Total Stok</label>
                    <input type="number" name="total_stock" value="{{ old('total_stock') ?? $item->total_stock }}" placeholder="Masukkan total stok..." required 
                        class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none">
                </div>

                <div>
                    <label class="block text-xs font-black uppercase mb-2">Repair currently : {{ $item->total_repaired }}</label>
                    <input type="number" name="total_repaired" placeholder="Masukkan total stok..."
                        class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none">
                </div>

                <div class="flex space-x-4 pt-4 border-t-2 border-black border-dashed mt-4">
                    <button type="submit" class="flex-1 bg-primary text-white border-4 border-black py-4 font-black text-lg uppercase tracking-widest shadow-neo active:shadow-none active:translate-x-[4px] active:translate-y-[4px] transition-all rounded-none cursor-pointer">
                        Simpan Data
                    </button>
                    
                    <button type="reset" class="bg-secondary text-black border-4 border-black px-6 py-4 font-black text-sm uppercase tracking-widest shadow-neo active:shadow-none active:translate-x-[4px] active:translate-y-[4px] transition-all rounded-none cursor-pointer">
                        Reset
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
</body>
</html>