<x-app-layout>
    <div x-data="inventorySystem()" class="animate-in fade-in duration-1000">
        <x-slot name="header">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h2 class="font-black text-6xl tracking-tighter uppercase leading-none">Stock</h2>
                    <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.4em] mt-4">Inventory Intelligence System</p>
                </div>
                <div class="flex gap-3">
                    <button @click="showManageCategories = true" class="px-8 py-4 bg-white/5 border border-white/10 text-white/60 text-[10px] font-bold rounded-2xl hover:text-white hover:bg-white/10 transition-all uppercase tracking-widest flex items-center gap-3 group">
                        <i data-lucide="layers" class="w-4 h-4 group-hover:rotate-12 transition-transform"></i>
                        Categories
                    </button>
                    <button @click="showAddProduct = true" class="px-8 py-4 bg-indigo-600 text-white text-[10px] font-black rounded-2xl hover:scale-105 transition-all uppercase tracking-widest flex items-center gap-3 shadow-[0_20px_40px_rgba(79,70,229,0.2)]">
                        <i data-lucide="plus" class="w-5 h-5 stroke-[3px]"></i>
                        New Entry
                    </button>
                </div>
            </div>
        </x-slot>

        <div class="mt-12 space-y-12">
            <!-- Global Search & Filters -->
            <div class="flex flex-col lg:flex-row gap-8 items-stretch lg:items-center justify-between">
                <div class="relative flex-1 max-w-2xl group">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-white/20 group-focus-within:text-white transition-colors"></i>
                    <input type="text" x-model="search" placeholder="Filter by product name, SKU or details..." class="w-full bg-white/5 border border-white/5 rounded-[2rem] py-5 pl-16 pr-8 text-sm focus:border-white/20 focus:bg-white/10 focus:ring-0 transition-all text-white placeholder:text-white/10 tracking-wide">
                </div>
                
                <div class="flex gap-2 overflow-x-auto pb-4 lg:pb-0 no-scrollbar">
                    <button @click="selectedCategory = 'all'" :class="selectedCategory === 'all' ? 'bg-white text-black' : 'bg-white/5 text-white/40 border-white/5'" class="px-8 py-4 text-[10px] font-black rounded-2xl border uppercase tracking-[0.2em] whitespace-nowrap transition-all">All Objects</button>
                    <template x-for="cat in categories" :key="cat.id">
                        <button @click="selectedCategory = cat.id" :class="selectedCategory === cat.id ? 'bg-white text-black' : 'bg-white/5 text-white/40 border-white/5'" class="px-8 py-4 text-[10px] font-black rounded-2xl border uppercase tracking-[0.2em] whitespace-nowrap hover:text-white transition-all" x-text="cat.name"></button>
                    </template>
                </div>
            </div>

            <!-- Enhanced Data List -->
            <div class="bg-white/5 border border-white/10 rounded-[3rem] overflow-hidden shadow-[0_40px_100px_rgba(0,0,0,0.5)]">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/5 text-[10px] font-black uppercase tracking-[0.3em] text-white/20">
                                <th class="px-12 py-8">Entity</th>
                                <th class="px-12 py-8">Classification</th>
                                <th class="px-12 py-8">Valuation</th>
                                <th class="px-12 py-8">Availability</th>
                                <th class="px-12 py-8 text-right">Operations</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <template x-for="product in filteredProducts" :key="product.id">
                                <tr class="group hover:bg-white/[0.03] transition-all duration-500">
                                    <td class="px-12 py-8">
                                        <div class="flex items-center gap-6">
                                            <div class="w-20 h-20 rounded-[2rem] bg-white/5 border border-white/5 flex items-center justify-center overflow-hidden group-hover:border-white/20 group-hover:scale-105 transition-all duration-500">
                                                <template x-if="product.image">
                                                    <img :src="'/storage/' + product.image" class="w-full h-full object-cover">
                                                </template>
                                                <template x-if="!product.image">
                                                    <i data-lucide="box" class="w-8 h-8 text-white/10 group-hover:text-white/40 transition-colors"></i>
                                                </template>
                                            </div>
                                            <div>
                                                <p class="font-black text-lg text-white tracking-tighter uppercase mb-1" x-text="product.name"></p>
                                                <p class="text-[9px] text-white/20 font-bold uppercase tracking-widest">ID: #<span x-text="product.id.toString().padStart(4, '0')"></span></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-12 py-8">
                                        <span class="px-5 py-2 bg-white/5 border border-white/10 rounded-full text-[9px] font-black uppercase tracking-[0.2em] text-white/40" x-text="product.category.name"></span>
                                    </td>
                                    <td class="px-12 py-8">
                                        <div class="flex flex-col">
                                            <span class="font-black text-xl text-white tracking-tight" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(product.price)"></span>
                                            <span class="text-[9px] text-white/20 font-bold uppercase tracking-widest">Retail Price</span>
                                        </div>
                                    </td>
                                    <td class="px-12 py-8">
                                        <div class="flex items-center gap-4">
                                            <div class="h-2 w-16 bg-white/5 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full transition-all duration-1000" 
                                                     :class="product.stock < 10 ? 'bg-red-500 w-1/3' : 'bg-indigo-500 w-full'"
                                                     :style="'width: ' + Math.min(100, (product.stock/50)*100) + '%'"></div>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-black text-lg" :class="product.stock < 10 ? 'text-red-400' : 'text-white'" x-text="product.stock"></span>
                                                <span class="text-[9px] text-white/20 uppercase font-bold tracking-widest">Units</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-12 py-8 text-right">
                                        <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all duration-500 translate-x-4 group-hover:translate-x-0">
                                            <button @click="selectedProduct = product.id; showRestock = true" class="px-6 py-3 rounded-2xl bg-white/5 border border-white/10 text-[9px] font-black uppercase tracking-widest hover:bg-white text-white hover:text-black transition-all flex items-center gap-2">
                                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                                                Restock
                                            </button>
                                            <button @click="openEditModal(product)" class="w-12 h-12 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-white hover:text-black transition-all">
                                                <i data-lucide="edit-3" class="w-5 h-5"></i>
                                            </button>
                                            <form :action="'/inventory/' + product.id" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('Archive this entity?')" class="w-12 h-12 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <template x-if="filteredProducts.length === 0">
                    <div class="py-32 text-center flex flex-col items-center justify-center opacity-20">
                        <i data-lucide="inbox" class="w-16 h-16 mb-6"></i>
                        <p class="font-black uppercase tracking-[0.4em] text-xs">No matching entities found</p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Ultra-Premium Modals -->
        <div x-show="showAddProduct" class="fixed inset-0 z-[200] flex items-center justify-center p-8 bg-black/90 backdrop-blur-xl" x-transition.opacity x-cloak>
            <div @click.away="showAddProduct = false" class="bg-[#080808] border border-white/10 p-12 rounded-[4rem] max-w-xl w-full space-y-10 shadow-[0_0_100px_rgba(255,255,255,0.05)]">
                <div class="text-center">
                    <h3 class="text-4xl font-black tracking-tighter uppercase text-white">Create Entity</h3>
                    <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.3em] mt-2">New Product Registration</p>
                </div>
                <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <div class="grid grid-cols-1 gap-8">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Classification</label>
                            <select name="category_id" class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40 appearance-none cursor-pointer">
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name" class="bg-black text-white"></option>
                                </template>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Product Name</label>
                            <input type="text" name="name" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="e.g. Dark Roast Espresso">
                        </div>
                        <div class="grid grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Base Valuation</label>
                                <input type="number" name="price" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="0">
                            </div>
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Initial Stock</label>
                                <input type="number" name="stock" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="0">
                            </div>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Entity Visual (Optional)</label>
                            <input type="file" name="image" class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                        </div>
                    </div>
                    <div class="pt-8 flex gap-6">
                        <button type="button" @click="showAddProduct = false" class="flex-1 py-5 border border-white/10 text-white/40 font-black rounded-3xl uppercase text-[10px] tracking-widest hover:text-white hover:bg-white/5 transition-all">Cancel</button>
                        <button type="submit" class="flex-1 py-5 bg-white text-black font-black rounded-3xl uppercase text-[10px] tracking-widest hover:scale-105 transition-all shadow-[0_20px_40px_rgba(255,255,255,0.1)]">Execute Store</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div x-show="showEditProduct" class="fixed inset-0 z-[200] flex items-center justify-center p-8 bg-black/90 backdrop-blur-xl" x-transition.opacity x-cloak>
            <div @click.away="showEditProduct = false" class="bg-[#080808] border border-white/10 p-12 rounded-[4rem] max-w-xl w-full space-y-10 shadow-[0_0_100px_rgba(255,255,255,0.05)]">
                <div class="text-center">
                    <h3 class="text-4xl font-black tracking-tighter uppercase text-white">Edit Entity</h3>
                    <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.3em] mt-2">Modify Product Parameters</p>
                </div>
                <form :action="'/inventory/' + editingProduct.id" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-8">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Classification</label>
                            <select name="category_id" x-model="editingProduct.category_id" class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40 appearance-none cursor-pointer">
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name" class="bg-black text-white"></option>
                                </template>
                            </select>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Product Name</label>
                            <input type="text" name="name" x-model="editingProduct.name" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="e.g. Dark Roast Espresso">
                        </div>
                        <div class="grid grid-cols-2 gap-8">
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Base Valuation</label>
                                <input type="number" name="price" x-model="editingProduct.price" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="0">
                            </div>
                            <div class="space-y-3">
                                <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Current Stock</label>
                                <input type="number" name="stock" x-model="editingProduct.stock" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="0">
                            </div>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Update Visual (Optional)</label>
                            <input type="file" name="image" class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-white/10 file:text-white hover:file:bg-white/20">
                        </div>
                    </div>
                    <div class="pt-8 flex gap-6">
                        <button type="button" @click="showEditProduct = false" class="flex-1 py-5 border border-white/10 text-white/40 font-black rounded-3xl uppercase text-[10px] tracking-widest hover:text-white hover:bg-white/5 transition-all">Cancel</button>
                        <button type="submit" class="flex-1 py-5 bg-indigo-600 text-white font-black rounded-3xl uppercase text-[10px] tracking-widest hover:scale-105 transition-all shadow-[0_20px_40px_rgba(79,70,229,0.2)]">Update Entity</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Manage Categories Modal -->
        <div x-show="showManageCategories" class="fixed inset-0 z-[200] flex items-center justify-center p-8 bg-black/90 backdrop-blur-xl" x-transition.opacity x-cloak>
            <div @click.away="showManageCategories = false" class="bg-[#080808] border border-white/10 p-12 rounded-[4rem] max-w-lg w-full space-y-10">
                <div class="text-center">
                    <h3 class="text-4xl font-black tracking-tighter uppercase text-white">Classifications</h3>
                    <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.3em] mt-2">Manage System Categories</p>
                </div>
                <form action="{{ route('categories.store') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="name" placeholder="New classification name..." required class="flex-1 bg-white/5 border border-white/10 rounded-[1.5rem] py-4 px-8 text-sm text-white focus:ring-0 focus:border-white/40">
                    <button type="submit" class="w-16 h-16 bg-white text-black rounded-[1.5rem] flex items-center justify-center hover:scale-105 transition-all"><i data-lucide="plus" class="w-6 h-6 stroke-[3px]"></i></button>
                </form>
                <div class="space-y-3 max-h-80 overflow-y-auto pr-4 no-scrollbar">
                    <template x-for="cat in categories" :key="cat.id">
                        <div class="flex justify-between items-center p-6 bg-white/5 border border-white/5 rounded-[2rem] group hover:border-white/20 transition-all">
                            <span class="text-sm font-black text-white uppercase tracking-tight" x-text="cat.name"></span>
                            <form :action="'/categories/' + cat.id" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-10 h-10 rounded-xl bg-red-500/10 text-red-500 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center hover:bg-red-500 hover:text-white">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </template>
                </div>
                <button @click="showManageCategories = false" class="w-full py-5 border border-white/10 text-white/40 font-black rounded-3xl uppercase text-[10px] tracking-widest hover:text-white transition-all">Terminate View</button>
            </div>
        </div>

        <!-- Restock Modal -->
        <div x-show="showRestock" class="fixed inset-0 z-[200] flex items-center justify-center p-8 bg-black/90 backdrop-blur-xl" x-transition.opacity x-cloak>
            <div @click.away="showRestock = false" class="bg-[#080808] border border-white/10 p-12 rounded-[4rem] max-w-md w-full space-y-10">
                <div class="text-center">
                    <h3 class="text-4xl font-black tracking-tighter uppercase text-white">Replenish</h3>
                    <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.3em] mt-2">Adjust Availability Units</p>
                </div>
                <form action="{{ route('inventory.restock') }}" method="POST" class="space-y-8">
                    @csrf
                    <input type="hidden" name="product_id" :value="selectedProduct">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Units to Inject</label>
                        <input type="number" name="qty" required class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-2xl font-black text-white focus:ring-0 focus:border-white/40" placeholder="0">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] ml-2">Origin / Source</label>
                        <input type="text" name="supplier" class="w-full bg-white/5 border border-white/10 rounded-[1.5rem] py-5 px-8 text-sm text-white focus:ring-0 focus:border-white/40" placeholder="Internal Transfer / Vendor">
                    </div>
                    <button type="submit" class="w-full py-6 bg-white text-black font-black rounded-[2rem] uppercase text-[10px] tracking-[0.3em] hover:scale-105 transition-all shadow-[0_20px_40px_rgba(255,255,255,0.1)]">Execute Injection</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function inventorySystem() {
            return {
                products: @json($products),
                categories: @json($categories),
                search: '',
                selectedCategory: 'all',
                showAddProduct: false,
                showEditProduct: false,
                showManageCategories: false,
                showRestock: false,
                selectedProduct: null,
                editingProduct: {},

                openEditModal(product) {
                    this.editingProduct = { ...product };
                    this.showEditProduct = true;
                },

                get filteredProducts() {
                    return this.products.filter(p => {
                        const matchSearch = p.name.toLowerCase().includes(this.search.toLowerCase());
                        const matchCategory = this.selectedCategory === 'all' || p.category_id === this.selectedCategory;
                        return matchSearch && matchCategory;
                    });
                }
            }
        }
    </script>
    <style>[x-cloak] { display: none !important; }</style>
</x-app-layout>
