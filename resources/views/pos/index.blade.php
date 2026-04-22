<x-app-layout>
    <div x-data="posSystem()" class="h-full flex flex-col lg:flex-row overflow-hidden -mx-6 -my-10 animate-in fade-in duration-1000 relative z-10">
        <!-- Products Selection Side -->
        <div class="flex-1 flex flex-col p-10 overflow-y-auto no-scrollbar border-r border-white/5 bg-[#020205]/40 backdrop-blur-3xl">
            <div class="mb-14 flex flex-col md:flex-row justify-between items-start md:items-end gap-8">
                <div>
                    <h2 class="font-black text-6xl tracking-tighter uppercase leading-none">Terminal</h2>
                    <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.4em] mt-4 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                        Neural Transaction Node Online
                    </p>
                </div>
                <div class="relative w-full md:w-96 group">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-white/10 group-focus-within:text-indigo-400 transition-colors"></i>
                    <input type="text" x-model="search" placeholder="Search entity catalog..." class="w-full bg-white/5 border border-white/10 rounded-2xl py-5 pl-16 pr-8 text-sm focus:border-indigo-500/50 focus:bg-white/[0.08] focus:ring-4 focus:ring-indigo-500/5 transition-all text-white placeholder:text-white/10">
                </div>
            </div>

            <!-- Enhanced Category Filter -->
            <div class="mb-10 flex gap-2 overflow-x-auto pb-4 no-scrollbar">
                <button @click="selectedCategory = 'all'" :class="selectedCategory === 'all' ? 'bg-indigo-600 text-white shadow-[0_10px_30px_rgba(79,70,229,0.3)]' : 'bg-white/5 text-white/40 border-white/5'" class="px-8 py-4 text-[10px] font-black rounded-2xl border uppercase tracking-[0.2em] transition-all">All Objects</button>
                <template x-for="cat in categories" :key="cat.id">
                    <button @click="selectedCategory = cat.id" :class="selectedCategory === cat.id ? 'bg-indigo-600 text-white shadow-[0_10px_30px_rgba(79,70,229,0.3)]' : 'bg-white/5 text-white/40 border-white/5'" class="px-8 py-4 text-[10px] font-black rounded-2xl border uppercase tracking-[0.2em] transition-all hover:text-white" x-text="cat.name"></button>
                </template>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-8">
                <template x-for="product in filteredProducts" :key="product.id">
                    <button @click="addToCart(product)" class="text-left group animate-in zoom-in-95 duration-500">
                        <div class="aspect-square rounded-[3rem] bg-white/5 border border-white/10 overflow-hidden mb-5 group-hover:border-indigo-500/30 group-hover:bg-white/10 transition-all duration-500 relative shadow-2xl">
                            <template x-if="product.image">
                                <img :src="'/storage/' + product.image" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            </template>
                            <template x-if="!product.image">
                                <div class="w-full h-full flex items-center justify-center">
                                    <i data-lucide="box" class="w-12 h-12 text-white/10 group-hover:text-indigo-400 transition-all duration-700"></i>
                                </div>
                            </template>
                            <div class="absolute inset-0 bg-indigo-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center backdrop-blur-sm">
                                <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center scale-75 group-hover:scale-100 transition-transform duration-500 shadow-[0_0_30px_rgba(255,255,255,0.3)]">
                                    <i data-lucide="plus" class="w-6 h-6 text-black stroke-[3px]"></i>
                                </div>
                            </div>
                            <!-- Stock Badge -->
                            <div class="absolute top-4 right-4 px-3 py-1 bg-black/60 backdrop-blur-md rounded-full text-[8px] font-black text-white/60 border border-white/10">
                                <span x-text="product.stock" :class="product.stock < 10 ? 'text-red-400' : 'text-indigo-400'"></span> UNITS
                            </div>
                        </div>
                        <h4 class="font-black text-lg tracking-tighter text-white uppercase truncate" x-text="product.name"></h4>
                        <div class="flex justify-between items-center mt-2">
                            <p class="text-[9px] text-white/20 uppercase font-black tracking-[0.2em]" x-text="product.category.name"></p>
                            <p class="font-black text-sm text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded-lg border border-indigo-500/20" x-text="formatPrice(product.price)"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        <!-- Order Management Side (Checkout) -->
        <div class="w-full lg:w-[540px] bg-[#050508] flex flex-col p-12 relative overflow-hidden shadow-[-40px_0_100px_rgba(0,0,0,0.5)]">
            <!-- Background Decoration for Cart -->
            <div class="absolute top-0 right-0 w-80 h-80 bg-indigo-600/10 rounded-full blur-[100px] -mr-40 -mt-40"></div>

            <div class="relative z-10 flex justify-between items-center mb-12">
                <div>
                    <h3 class="font-black text-4xl tracking-tighter uppercase text-white leading-none">Queue</h3>
                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.4em] mt-3">Active Selection</p>
                </div>
                <button @click="clearCart()" x-show="cart.length > 0" class="w-14 h-14 rounded-2xl bg-white/5 border border-white/5 text-white/20 hover:text-red-500 hover:bg-red-500/10 hover:border-red-500/20 transition-all flex items-center justify-center group">
                    <i data-lucide="trash-2" class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
                </button>
            </div>

            <!-- Cart Items -->
            <div class="relative z-10 flex-1 overflow-y-auto space-y-8 pr-4 no-scrollbar">
                <template x-for="item in cart" :key="item.id">
                    <div class="flex justify-between items-center group animate-in slide-in-from-right-4 duration-300">
                        <div class="flex items-center gap-6">
                            <div class="relative">
                                <div class="w-16 h-16 rounded-[1.5rem] bg-indigo-600 text-white flex items-center justify-center font-black text-xl shadow-[0_10px_30px_rgba(79,70,229,0.3)]" x-text="item.qty"></div>
                                <div class="absolute -top-2 -right-2 w-6 h-6 bg-indigo-400 rounded-full flex items-center justify-center border-4 border-black">
                                    <i data-lucide="check" class="w-2.5 h-2.5 text-black stroke-[3px]"></i>
                                </div>
                            </div>
                            <div>
                                <p class="font-black text-lg text-white uppercase tracking-tight leading-none mb-2" x-text="item.name"></p>
                                <p class="text-[10px] text-white/30 font-bold uppercase tracking-widest flex items-center gap-2">
                                    <span x-text="formatPrice(item.price)"></span>
                                    <span class="w-1 h-1 rounded-full bg-indigo-500/20"></span>
                                    UNIT PRICE
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-3">
                            <p class="font-black text-lg text-white" x-text="formatPrice(item.price * item.qty)"></p>
                            <div class="flex gap-1.5 p-1 bg-white/5 rounded-xl border border-white/5">
                                <button @click="updateQty(item.id, -1)" class="w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center text-white/40 hover:text-white transition-all">-</button>
                                <button @click="updateQty(item.id, 1)" class="w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center text-white/40 hover:text-white transition-all">+</button>
                            </div>
                        </div>
                    </div>
                </template>
                <template x-if="cart.length === 0">
                    <div class="h-full flex flex-col items-center justify-center opacity-10 py-32">
                        <i data-lucide="zap" class="w-24 h-24 mb-6"></i>
                        <p class="text-[10px] font-black uppercase tracking-[0.5em] text-white">Terminal Standby</p>
                    </div>
                </template>
            </div>

            <!-- Financial Summary -->
            <div class="relative z-10 mt-10 pt-10 border-t border-white/5 space-y-6">
                <div class="space-y-4">
                    <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.4em] ml-2">Initial Tender</label>
                    <div class="relative">
                        <span class="absolute left-8 top-1/2 -translate-y-1/2 text-indigo-500/40 font-black text-xl uppercase tracking-widest">Rp</span>
                        <input type="number" x-model="payAmount" class="w-full bg-white/5 border border-white/10 rounded-[2rem] py-8 pl-24 pr-10 text-4xl font-black text-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500/50 transition-all outline-none" placeholder="0">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="p-6 bg-white/5 border border-white/5 rounded-[2rem]">
                        <p class="text-[9px] font-black text-white/20 uppercase tracking-widest mb-1">Sub-Aggregate</p>
                        <p class="font-black text-white/60" x-text="formatPrice(subtotal)"></p>
                    </div>
                    <div class="p-6 bg-white/5 border border-white/5 rounded-[2rem]">
                        <p class="text-[9px] font-black text-white/20 uppercase tracking-widest mb-1">Tax Index (10%)</p>
                        <p class="font-black text-white/60" x-text="formatPrice(tax)"></p>
                    </div>
                </div>

                <div class="flex justify-between items-center py-4 px-2">
                    <span class="font-black text-2xl tracking-tighter uppercase text-white/40">Aggregate</span>
                    <span class="font-black text-5xl tracking-tighter text-white" x-text="formatPrice(total)"></span>
                </div>
                
                <div x-show="changeAmount >= 0 && payAmount > 0" class="flex justify-between items-center py-6 px-10 bg-indigo-500/10 border border-indigo-500/20 rounded-[2rem] animate-in slide-in-from-bottom-6 duration-500">
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400">Balance Refund</span>
                    <span class="font-black text-3xl text-indigo-400" x-text="formatPrice(changeAmount)"></span>
                </div>

                <button 
                    @click="checkout()" 
                    :disabled="cart.length === 0 || payAmount < total"
                    :class="cart.length === 0 || payAmount < total ? 'opacity-20 grayscale cursor-not-allowed' : 'hover:scale-[1.02] active:scale-95 shadow-[0_30px_60px_rgba(79,70,229,0.2)]'"
                    class="w-full py-8 bg-white text-black font-black rounded-[2.5rem] transition-all uppercase tracking-[0.4em] text-xs mt-6">
                    Finalize Aggregate
                </button>
            </div>
        </div>

        <!-- Success/Receipt State -->
        <div x-show="showSuccess" class="fixed inset-0 z-[300] flex items-center justify-center p-8 bg-black/95 backdrop-blur-3xl animate-in fade-in duration-500" x-cloak>
            <div class="bg-indigo-600 text-white p-16 rounded-[5rem] max-w-lg w-full text-center space-y-10 animate-in zoom-in-95 duration-500 shadow-[0_0_100px_rgba(79,70,229,0.3)]">
                <div class="w-32 h-32 bg-white rounded-[3rem] flex items-center justify-center mx-auto shadow-2xl scale-110">
                    <i data-lucide="shield-check" class="w-16 h-16 text-indigo-600 stroke-[3px]"></i>
                </div>
                <div>
                    <h3 class="text-5xl font-black tracking-tighter uppercase mb-2">Authenticated</h3>
                    <p class="text-[10px] font-black opacity-60 uppercase tracking-[0.4em]">Transaction Synced to Ledger</p>
                </div>
                <div class="grid grid-cols-1 gap-4 pt-6">
                    <button @click="printReceipt()" class="w-full py-6 bg-white text-indigo-600 font-black rounded-3xl uppercase tracking-[0.3em] text-[10px] flex items-center justify-center gap-3 hover:scale-105 transition-all">
                        <i data-lucide="printer" class="w-5 h-5"></i>
                        Print Receipt
                    </button>
                    <button @click="resetPOS()" class="w-full py-6 border-2 border-white/20 text-white font-black rounded-3xl uppercase tracking-[0.3em] text-[10px] hover:bg-white/10 transition-all">New Cycle</button>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
        function posSystem() {
            return {
                products: @json($products),
                categories: @json($categories),
                search: '',
                selectedCategory: 'all',
                cart: [],
                payAmount: 0,
                showSuccess: false,
                lastTransactionId: null,
                
                get filteredProducts() {
                    return this.products.filter(p => {
                        const matchSearch = p.name.toLowerCase().includes(this.search.toLowerCase());
                        const matchCategory = this.selectedCategory === 'all' || p.category_id === this.selectedCategory;
                        return matchSearch && matchCategory;
                    });
                },
                
                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
                },
                
                get tax() {
                    return this.subtotal * 0.1;
                },
                
                get total() {
                    return this.subtotal + this.tax;
                },
                
                get changeAmount() {
                    return this.payAmount - this.total;
                },
                
                addToCart(product) {
                    const item = this.cart.find(i => i.id === product.id);
                    if (item) {
                        item.qty++;
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            qty: 1
                        });
                    }
                    setTimeout(() => lucide.createIcons(), 10);
                },
                
                updateQty(id, delta) {
                    const item = this.cart.find(i => i.id === id);
                    if (item) {
                        item.qty += delta;
                        if (item.qty <= 0) {
                            this.cart = this.cart.filter(i => i.id !== id);
                        }
                    }
                    setTimeout(() => lucide.createIcons(), 10);
                },
                
                clearCart() {
                    this.cart = [];
                },
                
                formatPrice(price) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
                },
                
                async checkout() {
                    try {
                        const response = await fetch('{{ route('pos.checkout') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                cart: this.cart,
                                pay: this.payAmount
                            })
                        });
                        
                        let data;
                        try {
                            data = await response.json();
                        } catch (e) {
                            alert('Server Error: Transaction could not be processed.');
                            return;
                        }

                        if (response.ok) {
                            this.lastTransactionId = data.transaction_id;
                            this.showSuccess = true;
                            this.printReceipt();
                            this.cart = []; // Clear cart immediately
                            this.payAmount = 0; // Clear pay amount
                            setTimeout(() => lucide.createIcons(), 10);
                        } else {
                            alert(data.message || 'Transaction failed');
                        }
                    } catch (e) {
                        alert('Something went wrong');
                    }
                },
                
                resetPOS() {
                    this.cart = [];
                    this.payAmount = 0;
                    this.showSuccess = false;
                    this.lastTransactionId = null;
                },

                printReceipt() {
                    if (this.lastTransactionId) {
                        window.open(`/transactions/${this.lastTransactionId}/receipt`, '_blank', 'width=400,height=600');
                    }
                }
            }
        }
    </script>
</x-app-layout>
