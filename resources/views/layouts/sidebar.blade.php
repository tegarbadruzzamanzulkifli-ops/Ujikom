<aside class="w-72 border-r-4 border-black flex flex-col justify-between shrink-0 h-screen bg-background z-20">
        
        <div>
            <div class="p-6 border-b-4 border-black bg-background">
                <h1 class="text-2xl font-black uppercase tracking-tighter">Nama Projek</h1>
            </div>
            
            <div class="bg-secondary p-6 border-b-4 border-black">
                <p class="text-[10px] font-black tracking-widest uppercase mb-1 text-gray-800">User Profile</p>
                <h2 class="text-xl font-black uppercase tracking-wide">{{ $user->name }}</h2>
                <p class="text-xs font-bold mt-1">{{ $user->role }}</p>
            </div>
            
            <nav class="p-6 flex flex-col space-y-4">
                @if ($user->role === 'admin')
                
                <a href="{{ route('dashboard.admin') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('category.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Category</span>
                </a>
                <a href="{{ route('item.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Item</span>
                </a>
                <a href="{{ route('user.admin.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>User_Admin</span>
                </a>
                <a href="{{ route('user.staff.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>User_Staff</span>
                </a>
                @elseif ($user->role === 'staff')
                <a href="{{ route('dashboard.staff') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('item.staff.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Item</span>
                </a>
                <a href="{{ route('lending.staff.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Lending</span>
                </a>
                <a href="{{ route('returned.staff.index') }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>Returned</span>
                </a>
                <a href="{{ route('staff.edit', $user->id) }}" class="flex items-center space-x-3 bg-secondary border-4 border-black p-3 shadow-neo font-black uppercase text-sm cursor-pointer transition-all">
                    <span class="text-lg">■</span> 
                    <span>User_Edit</span>
                </a>
                @endif
            
            </nav>
        </div>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
        <div class="p-6 mt-auto">
            <button class="w-full bg-black text-white border-4 border-black p-4 flex items-center justify-start space-x-3 font-black uppercase text-sm hover:translate-x-[2px] hover:translate-y-[2px] shadow-neo transition-all active:shadow-none cursor-pointer">
                <span class="text-lg">↪</span> 
                <span>Logout</span>
            </button>
        </div>
        </form>
    </aside>