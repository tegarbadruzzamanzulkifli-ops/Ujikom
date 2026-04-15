<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite ('resources/css/app.css')
    <title>add Lending</title>
</head>
<body>
    <div class="p-8 font-sans text-black bg-background min-h-screen flex flex-col items-center">

        <div class="w-full max-w-3xl">
       
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h1 class="text-4xl font-black uppercase tracking-tighter mb-2">[JUDUL_FORM]</h1>
                    <p class="text-sm font-medium text-gray-700 font-mono">Pastikan semua data terisi dengan benar sebelum menyimpan.</p>
                </div>
                <a href="{{ route('lending.staff.index') }}" class="bg-white border-4 border-black px-4 py-2 font-black uppercase tracking-widest text-sm shadow-neo hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none hover:bg-gray-100 transition-all cursor-pointer">
                    ↶ Back
                </a>
            </div>

            <div class="bg-white border-4 border-black shadow-neo">
           
                <div class="bg-secondary border-b-4 border-black p-4 flex justify-between items-center">
                    <h3 class="font-black tracking-widest uppercase text-sm">DATA_ENTRY_FORM_01</h3>
                    <div class="flex space-x-2">
                        <div class="w-3 h-3 rounded-full border-2 border-black bg-white"></div>
                        <div class="w-3 h-3 rounded-full border-2 border-black bg-white"></div>
                    </div>
                </div>

                <form action="{{ route('lending.store') }}" method="POST" class="p-8 flex flex-col space-y-6">
                    @csrf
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
                    <div>
                        <label class="block text-xs font-black uppercase mb-2">Name</label>
                        <input type="text" name="name_of_borrower" placeholder="Masukkan nama..." required
                            class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none">
                    </div>

                    <div id="dynamic-fields-container" class="space-y-4 border-l-4 border-black pl-4">
                        <div class="item-row flex space-x-4 items-end">
                            <div class="flex-1">
                                <label class="block text-xs font-black uppercase mb-2">Pilih Barang</label>
                                <div class="relative">
                                    <select name="item_id[]" required class="w-full border-2 border-black p-3 text-sm font-bold bg-white focus:outline-none focus:bg-background transition-colors rounded-none appearance-none cursor-pointer">
                                        <option value="" disabled selected>-- Pilih Barang --</option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="w-32">
                                <label class="block text-xs font-black uppercase mb-2">Total</label>
                                <input type="number" name="total_item[]" placeholder="0" min="1" required class="w-full border-2 border-black p-3 text-sm font-bold focus:outline-none focus:bg-background transition-colors rounded-none font-mono">
                            </div>
                           
                            <div class="action-btn-container w-12"></div>
                        </div>
                    </div>

                    <div>
                        <button type="button" id="btn-more" class="bg-accent border-2 border-black px-4 py-2 font-black text-xs uppercase tracking-widest shadow-neo-sm active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all cursor-pointer">
                            + add More
                        </button>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase mb-2">Keterangan</label>
                        <textarea name="notes" rows="4" placeholder="Tambahkan catatan jika perlu..." required
                            class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none"></textarea>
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

    <script>
        document.getElementById('btn-more').addEventListener('click', function() {
            const container = document.getElementById('dynamic-fields-container');
            const firstRow = container.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelector('select').value = "";
            newRow.querySelector('input[type="number"]').value = "";

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.innerHTML = 'X';
            removeBtn.className = 'w-full bg-danger text-white border-2 border-black p-3 font-black shadow-neo-sm active:shadow-none active:translate-x-[2px] active:translate-y-[2px] transition-all cursor-pointer';
           
            removeBtn.onclick = function() {
                newRow.remove();
            };

            newRow.querySelector('.action-btn-container').appendChild(removeBtn);
            container.appendChild(newRow);
        });
    </script>
</body>
</html>
