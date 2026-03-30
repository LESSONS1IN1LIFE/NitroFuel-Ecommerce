<x-app-layout>
    <x-slot name="header">
        Admin Category Management
    </x-slot>

    <div class="product-card rounded-2xl p-8 reveal">
        <div class="flex justify-between items-center mb-8">
            <h3 class="font-black italic uppercase tracking-widest text-sm">Product Categories</h3>
            <button class="bg-nitro-accent text-black font-black uppercase text-[10px] tracking-widest px-6 py-3 rounded-lg hover:bg-white transition-all shadow-[0_0_20px_rgba(184,255,44,0.2)]">
                Add New Category
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-nitro-textMuted border-b border-nitro-gray">
                        <th class="pb-4">Category Name</th>
                        <th class="pb-4 text-center">Description</th>
                        <th class="pb-4 text-center">Total Products</th>
                        <th class="pb-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @foreach($categories as $category)
                    <tr class="border-b border-nitro-gray/50 hover:bg-nitro-accent/5 transition-colors group">
                        <td class="py-4 font-black uppercase tracking-tight">{{ $category->name }}</td>
                        <td class="py-4 font-bold text-nitro-textMuted text-center">{{ $category->description ?? 'N/A' }}</td>
                        <td class="py-4 text-center">
                            <span class="px-3 py-1 rounded-full font-black bg-nitro-accent/10 text-nitro-accent">
                                {{ $category->products()->count() }}
                            </span>
                        </td>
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
            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
