<x-app-layout>
    <x-slot name="header">
        Admin Arsenal Management
    </x-slot>

    <div x-data="{ showModal: false }" class="relative">
        <div class="product-card rounded-2xl p-8 reveal">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-black italic uppercase tracking-widest text-sm">Product Inventory</h3>
                <button @click="showModal = true" class="bg-nitro-accent text-black font-black uppercase text-[10px] tracking-widest px-6 py-3 rounded-lg hover:bg-white transition-all shadow-[0_0_20px_rgba(184,255,44,0.2)]">
                    Add New Tactical Item
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-nitro-textMuted border-b border-nitro-gray">
                            <th class="pb-4">Image</th>
                            <th class="pb-4">System Name</th>
                            <th class="pb-4">Category</th>
                            <th class="pb-4 text-center">Stock</th>
                            <th class="pb-4 text-center">Price</th>
                            <th class="pb-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        @foreach($products as $product)
                        <tr class="border-b border-nitro-gray/50 hover:bg-nitro-accent/5 transition-colors group">
                            <td class="py-4">
                                <div class="w-12 h-12 bg-nitro-dark rounded-lg overflow-hidden border border-nitro-gray p-1">
                                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" class="w-full h-full object-contain">
                                </div>
                            </td>
                            <td class="py-4 font-black uppercase tracking-tight">{{ $product->name }}</td>
                            <td class="py-4 font-bold text-nitro-textMuted">{{ $product->category->name }}</td>
                            <td class="py-4 text-center">
                                <span class="px-3 py-1 rounded-full font-black {{ $product->stock < 10 ? 'bg-red-500/20 text-red-500 shadow-[0_0_10px_rgba(239,68,68,0.2)]' : 'bg-nitro-accent/10 text-nitro-accent' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="py-4 text-center font-black italic">${{ number_format($product->price, 2) }}</td>
                            <td class="py-4 text-right">
                                <div class="flex justify-end gap-2 text-[10px]">
                                    <button class="w-8 h-8 rounded-lg bg-nitro-gray flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="w-8 h-8 rounded-lg bg-nitro-gray flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>

        <!-- Add Product Modal -->
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showModal" @click="showModal = false" class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" aria-hidden="true"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showModal" class="inline-block align-bottom bg-nitro-dark border border-white/10 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                    
                    <form action="{{ route('admin.products.store') }}" method="POST">
                        @csrf
                        <div class="px-6 pt-5 pb-6">
                            <h3 class="text-xl leading-6 font-black uppercase tracking-tighter italic text-white mb-6">Deploy <span class="text-nitro-accent">New Asset</span></h3>
                            
                            <div class="space-y-4 text-xs font-bold font-sans">
                                <div>
                                    <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2">Asset Name</label>
                                    <input type="text" name="name" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-nitro-accent">
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2">Category</label>
                                        <select name="category_id" required class="w-full bg-nitro-gray border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-nitro-accent">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2">Price ($)</label>
                                        <input type="number" step="0.01" min="0" name="price" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-nitro-accent">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2">Initial Stock</label>
                                        <input type="number" min="0" name="stock" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-nitro-accent">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2 flex justify-between">
                                            <span>Featured Asset</span>
                                        </label>
                                        <div class="mt-2 flex items-center">
                                            <input type="checkbox" name="is_featured" class="w-5 h-5 bg-white/5 border-white/10 text-nitro-accent focus:ring-nitro-accent rounded">
                                            <span class="ml-2 text-nitro-textMuted">Prioritize in Showcase</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2">Image Target URL</label>
                                    <input type="url" name="image_url" placeholder="https://..." class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-nitro-accent text-[10px]">
                                </div>

                                <div>
                                    <label class="block text-[10px] uppercase tracking-widest text-nitro-textMuted mb-2">Operational Description</label>
                                    <textarea name="description" rows="3" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-nitro-accent"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 flex justify-end gap-3">
                            <button type="button" @click="showModal = false" class="px-6 py-3 rounded-xl border border-white/10 text-white hover:bg-white/5 text-[10px] font-black uppercase tracking-widest transition-all">Cancel</button>
                            <button type="submit" class="bg-nitro-accent text-black font-black uppercase tracking-widest px-8 py-3 rounded-xl hover:bg-white transition-all shadow-[0_0_15px_rgba(184,255,44,0.3)] text-[10px]">Deploy to Arsenal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
