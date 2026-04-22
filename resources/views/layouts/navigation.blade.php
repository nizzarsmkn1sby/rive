<nav x-data="{ scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="scrolled ? 'py-4' : 'py-8'"
     class="fixed top-0 w-full z-[150] transition-all duration-700 px-6">
    
    <div :class="scrolled ? 'bg-black/60 border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)]' : 'bg-transparent border-transparent'"
         class="max-w-7xl mx-auto backdrop-blur-3xl border rounded-[2.5rem] transition-all duration-700 overflow-hidden">
        
        <div class="px-10 h-20 flex justify-between items-center relative">
            <!-- Logo -->
            <div class="flex items-center gap-4 relative z-10 group">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-500">
                        <i data-lucide="zap" class="text-black w-6 h-6 stroke-[3px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-black text-2xl tracking-tighter uppercase leading-none text-white">RIVE</span>
                        <span class="text-[8px] font-black text-white/30 uppercase tracking-[0.4em] mt-1">Terminal Node</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center gap-12 relative z-10">
                <a href="{{ route('dashboard') }}" class="text-[10px] font-black uppercase tracking-[0.3em] {{ request()->routeIs('dashboard') ? 'text-white' : 'text-white/40 hover:text-white' }} transition-colors">Intelligence</a>
                <a href="{{ route('pos.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] {{ request()->routeIs('pos.*') ? 'text-white' : 'text-white/40 hover:text-white' }} transition-colors">Terminal</a>
                @if(Auth::user()->role === 'owner')
                    <a href="{{ route('inventory.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] {{ request()->routeIs('inventory.*') ? 'text-white' : 'text-white/40 hover:text-white' }} transition-colors">Stock</a>
                    <a href="{{ route('transactions.index') }}" class="text-[10px] font-black uppercase tracking-[0.3em] {{ request()->routeIs('transactions.*') ? 'text-white' : 'text-white/40 hover:text-white' }} transition-colors">Archive</a>
                @endif
            </div>

            <!-- Profile / Actions -->
            <div class="flex items-center gap-6 relative z-10">
                <div class="hidden lg:flex flex-col items-end mr-2">
                    <span class="text-[10px] font-black text-white uppercase tracking-tight">{{ Auth::user()->name }}</span>
                    <span class="text-[8px] font-black text-indigo-400 uppercase tracking-widest">Master Admin</span>
                </div>
                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-white hover:text-black transition-all overflow-hidden group">
                        <i data-lucide="command" class="w-5 h-5 group-hover:rotate-12 transition-transform"></i>
                    </button>

                    <div x-show="open" 
                         @click.away="open = false"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="absolute right-0 mt-6 w-64 bg-black/90 backdrop-blur-3xl border border-white/10 rounded-[2rem] shadow-[0_30px_60px_rgba(0,0,0,0.8)] p-4 overflow-hidden" x-cloak>
                        
                        <div class="p-4 border-b border-white/5 mb-4 text-center">
                            <p class="text-[9px] font-black text-white/20 uppercase tracking-[0.5em] mb-2">Authenticated Identity</p>
                            <p class="text-[10px] font-black uppercase text-white tracking-widest">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="block w-full text-[10px] font-black uppercase tracking-widest text-white/40 hover:text-white hover:bg-white/5 rounded-xl px-6 py-4 transition-all">
                            Modify Node
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left text-[10px] font-black uppercase tracking-widest text-red-500/60 hover:text-red-500 hover:bg-red-500/10 rounded-xl px-6 py-4 transition-all">
                                Terminate Session
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Bottom Nav -->
<div class="md:hidden fixed bottom-6 left-6 right-6 z-[100]">
    <div class="bg-black/80 backdrop-blur-2xl border border-white/10 rounded-2xl p-2 flex items-center justify-around shadow-2xl">
        <a href="{{ route('dashboard') }}" class="p-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-white text-black' : 'text-white/40' }}">
            <i data-lucide="layout-grid" class="w-6 h-6"></i>
        </a>
        <a href="{{ route('inventory.index') }}" class="p-3 rounded-xl {{ request()->routeIs('inventory.index') ? 'bg-white text-black' : 'text-white/40' }}">
            <i data-lucide="package" class="w-6 h-6"></i>
        </a>
        <a href="{{ route('pos.index') }}" class="p-3 rounded-xl {{ request()->routeIs('pos.index') ? 'bg-white text-black' : 'text-white/40' }}">
            <i data-lucide="monitor-smartphone" class="w-6 h-6"></i>
        </a>
        <a href="{{ route('profile.edit') }}" class="p-3 rounded-xl text-white/40">
            <i data-lucide="user" class="w-6 h-6"></i>
        </a>
    </div>
</div>
