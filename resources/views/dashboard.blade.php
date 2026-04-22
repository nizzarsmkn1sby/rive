<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-4xl tracking-tighter uppercase">
                Dashboard
            </h2>
            <a href="{{ route('pos.index') }}" class="px-6 py-3 bg-white text-black text-[10px] font-bold rounded-xl hover:bg-white/90 transition-all uppercase tracking-widest flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                New Transaction
            </a>
        </div>
    </x-slot>

    <div class="space-y-8 animate-in fade-in duration-700">
        <!-- Main Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Total Revenue (Bigger Card) -->
            <div class="lg:col-span-2 bg-gradient-to-br from-white/10 to-transparent border border-white/10 p-12 rounded-[3rem] relative overflow-hidden group hover:border-white/20 transition-all duration-500">
                <div class="absolute -right-10 -top-10 opacity-5 group-hover:opacity-10 transition-opacity duration-700">
                    <i data-lucide="bar-chart-3" class="w-64 h-64 text-white"></i>
                </div>
                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                <i data-lucide="trending-up" class="w-4 h-4 text-emerald-400"></i>
                            </div>
                            <span class="text-[10px] font-bold text-white/40 uppercase tracking-[0.3em]">Total Revenue</span>
                        </div>
                        <h3 class="text-7xl font-black tracking-tighter text-white">
                            <span class="text-3xl text-white/20 mr-2 uppercase font-bold">Rp</span>{{ number_format($totalRevenue, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="mt-12 flex items-center gap-4">
                        <div class="h-1 w-24 bg-emerald-500/20 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 w-2/3 animate-pulse"></div>
                        </div>
                        <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest">Performance optimized</span>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white p-12 rounded-[3rem] flex flex-col justify-between relative overflow-hidden group hover:scale-[1.02] transition-all duration-500">
                <div class="absolute right-0 top-0 p-8 opacity-5 text-black group-hover:rotate-12 transition-transform duration-700">
                    <i data-lucide="shopping-bag" class="w-32 h-32"></i>
                </div>
                <div class="relative z-10">
                    <div class="w-10 h-10 rounded-2xl bg-black/5 flex items-center justify-center mb-6">
                        <i data-lucide="shopping-bag" class="w-5 h-5 text-black/60"></i>
                    </div>
                    <span class="text-[10px] font-bold text-black/40 uppercase tracking-[0.3em] mb-4 block">Total Orders</span>
                    <h3 class="text-7xl font-black tracking-tighter text-black">
                        {{ number_format($totalOrders) }}
                    </h3>
                </div>
                <p class="mt-8 text-[10px] font-bold text-black/20 uppercase tracking-[0.3em]">Transactions processed</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Small Stats Column -->
            <div class="flex flex-col gap-6">
                <div class="bg-white/5 border border-white/5 p-10 rounded-[3rem] flex items-center justify-between group hover:bg-white/10 transition-all">
                    <div>
                        <p class="text-[10px] font-bold text-white/30 uppercase tracking-[0.3em] mb-2">Inventory</p>
                        <h4 class="text-4xl font-black text-white leading-none">{{ $totalProducts }} <span class="text-xs text-white/20 font-bold ml-1 uppercase">Items</span></h4>
                    </div>
                    <div class="w-16 h-16 bg-white/5 rounded-3xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="package" class="w-8 h-8 text-white/20 group-hover:text-white transition-colors"></i>
                    </div>
                </div>
                <div class="bg-white/5 border border-white/5 p-10 rounded-[3rem] flex items-center justify-between group hover:bg-red-500/5 hover:border-red-500/10 transition-all">
                    <div>
                    <h3 class="text-[10px] font-black text-white/20 uppercase tracking-[0.4em] mb-8">Active Session</h3>
                    <div class="flex items-center gap-6 mb-10">
                        <div class="w-20 h-20 rounded-[2.5rem] bg-white flex items-center justify-center shadow-2xl">
                            <i data-lucide="user" class="text-black w-10 h-10 stroke-[2.5px]"></i>
                        </div>
                        <div>
                            <p class="text-2xl font-black uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mt-1">Terminal Master</p>
                        </div>
                    </div>
                    <a href="{{ route('pos.index') }}" class="block w-full py-6 bg-white text-black font-black rounded-3xl text-center uppercase tracking-[0.3em] text-[10px] hover:scale-105 transition-all shadow-xl">
                        Open Terminal
                    </a>
                </div>
            </div>

            <div class="md:col-span-8 bg-white/5 border border-white/10 rounded-[4rem] p-10 relative overflow-hidden group">
                <div class="flex justify-between items-center mb-10">
                    <h3 class="text-[10px] font-black text-white/20 uppercase tracking-[0.4em]">Live Stream • Recent Transactions</h3>
                    <a href="{{ route('transactions.index') }}" class="text-[9px] font-black text-indigo-400 uppercase tracking-widest hover:text-white transition-colors">View All Archive</a>
                </div>
                
                <div class="space-y-4">
                    @forelse($recentTransactions as $tr)
                    <div class="flex justify-between items-center p-6 bg-white/5 border border-white/5 rounded-[2.5rem] hover:bg-white/[0.08] transition-all group/item">
                        <div class="flex items-center gap-6">
                                <p class="text-[10px] text-white/30 font-bold uppercase tracking-widest flex items-center gap-2">
                                    <span class="text-white/60">{{ $tr->user->name }}</span>
                                    <span class="w-1 h-1 rounded-full bg-white/10"></span>
                                    {{ $tr->created_at->format('H:i A') }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-black text-white">Rp {{ number_format($tr->total_price, 0, ',', '.') }}</p>
                            <div class="flex items-center justify-end gap-2 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span class="text-[9px] font-black text-emerald-400 uppercase tracking-[0.2em]">Verified</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="h-64 flex flex-col items-center justify-center opacity-20">
                        <i data-lucide="inbox" class="w-12 h-12 mb-4"></i>
                        <p class="uppercase text-[10px] font-black tracking-widest">No activity logged</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
