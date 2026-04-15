<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite ('resources/css/app.css')
    <title>Login</title>
</head>
<body class="bg-background">
    

<div class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="w-full max-w-105 bg-white shadow-neo-lg border-4 border-black flex flex-col">
        
        <div class="bg-secondary border-b-4 border-black px-8 py-6">
            <h1 class="text-4xl font-black tracking-tighter mb-1 uppercase text-black">GudangApp</h1>
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-800">Selamat datang kembali!</p>
        </div>
        
        <div class="p-8">
            <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-black uppercase mb-2 text-black">Email</label>
                    <input type="email" name="email" placeholder="email@example.com" required 
                        class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none text-black">
                        <p class="text-xs text-red-500 mt-1">{{ $errors->first('email') }}</p>
                </div>
                <div>
                    <label class="block text-xs font-black uppercase mb-2 text-black">Password</label>
                    <input type="password" name="password" placeholder="••••••••••••" required 
                        class="w-full border-2 border-black p-3 text-sm font-bold placeholder-gray-300 focus:outline-none focus:bg-background transition-colors rounded-none text-black">
                        <p class="text-xs text-red-500 mt-1">{{ $errors->first('password') }}</p>
                </div>
                <button type="submit" 
                    class="w-full bg-primary text-black border-4 border-black py-3 mt-4 font-black text-xl uppercase tracking-widest shadow-neo active:shadow-none active:translate-x-1 active:translate-y-1 transition-all rounded-none cursor-pointer">
                    Login
                </button>
            </form>
        </div>

        <div class="border-t-4 border-black px-8 py-4 flex justify-between items-center text-[10px] font-black uppercase tracking-wider text-black">
            <span class="text-gray-400">15 April 2026</span>
        </div>
    </div>
</div>

</body>
</html>