@extends('admin.layouts.app')

@section('title', 'Manage Products')
@section('page-title', 'Manage Products')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Products</span>
                <i class="fas fa-box text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $totalProducts }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Categories</span>
                <i class="fas fa-tags text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $totalCategories }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Active Status</span>
                <i class="fas fa-check-circle text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $totalProducts }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-accent/10 p-5 transition hover:border-accent/20 bg-accent/[0.02] cursor-pointer group"
            onclick="openAddModal()">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-accent/60 uppercase tracking-wider">Quick Action</span>
                <i class="fas fa-plus text-accent/30 group-hover:scale-110 transition-transform"></i>
            </div>
            <h3 class="text-base font-bold text-accent tracking-tight">Add New Product</h3>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg border border-gray-200 p-1 mb-8">
        <form action="{{ route('admin.products') }}" method="GET"
            class="flex flex-col sm:flex-row items-stretch sm:items-center">
            <div class="flex-1 relative border-b sm:border-b-0 sm:border-r border-gray-100">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search products, descriptions..."
                    class="w-full pl-11 pr-4 py-3 text-sm text-gray-600 bg-transparent focus:outline-none placeholder-gray-400">
            </div>

            <div class="flex-1 sm:max-w-[240px] border-b sm:border-b-0 sm:border-r border-gray-100 flex items-center pr-1">
                <select name="kategori"
                    class="w-full px-4 py-3 text-sm text-gray-600 bg-transparent focus:outline-none appearance-none cursor-pointer">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->nama_kategori }}" {{ request('kategori') == $cat->nama_kategori ? 'selected' : '' }}>
                            {{ __($cat->nama_kategori) }}
                        </option>
                    @endforeach
                </select>
                <button type="button" onclick="openCategoryModal()"
                    class="p-2 text-gray-400 hover:text-purple-600 transition" title="Manage Categories">
                    <i class="fas fa-folder-plus text-xs"></i>
                </button>
            </div>

            <div class="p-1 flex gap-1">
                <button type="submit"
                    class="bg-gray-800 text-white px-5 py-2 rounded text-xs font-semibold hover:bg-black transition">
                    Apply Filter
                </button>
                @if(request('search') || request('kategori'))
                    <a href="{{ route('admin.products') }}"
                        class="bg-gray-100 text-gray-500 px-5 py-2 rounded text-xs font-semibold hover:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Image</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Product Info</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">Category</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-right">Price</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="py-5 px-6">
                                <div class="relative group w-14 h-14">
                                    <img src="{{ asset($product->foto) }}" alt="{{ $product->nama_produk }}"
                                        class="w-full h-full object-cover rounded shadow-sm group-hover:shadow-md transition-shadow">
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <span class="block text-sm font-semibold text-gray-900 mb-0.5 tracking-tight uppercase">{{ $product->nama_produk }}</span>
                                <span class="block text-[11px] text-gray-400 line-clamp-1 max-w-[300px] leading-relaxed italic">{{ $product->deskripsi }}</span>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex justify-center">
                                    <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-purple-50 text-purple-700 rounded border border-purple-100">
                                        {{ __($product->kategori->nama_kategori) }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-5 px-6 text-right">
                                <span class="text-sm font-bold text-gray-900 tracking-tight">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="openEditModal('{{ $product->nama_produk }}')"
                                        class="p-2 text-gray-400 hover:text-accent hover:bg-accent/5 rounded-lg transition-all duration-200"
                                        title="Edit Product">
                                        <i class="fas fa-cog text-xs"></i>
                                    </button>
                                    <form action="{{ route('admin.products.destroy', $product->nama_produk) }}" method="POST"
                                        onsubmit="return confirm('Delete this product permanently?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="ref_search" value="{{ request('search') }}">
                                        <input type="hidden" name="ref_kategori" value="{{ request('kategori') }}">
                                        <button type="submit" 
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200"
                                            title="Delete Product">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <i class="fas fa-box-open text-4xl mb-4"></i>
                                    <p class="text-xs font-semibold uppercase tracking-widest">No products found</p>
                                    <p class="text-[10px] mt-1">Add items to begin showcasing your collection.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="px-6 py-4 bg-gray-50/30 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} items
                    </span>
                    <div class="flex gap-1">
                        @if ($products->onFirstPage())
                            <span class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-300 pointer-events-none">Prev</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}"
                                class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-600 hover:text-black hover:bg-gray-100 rounded-md transition">Prev</a>
                        @endif

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}"
                                class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-600 hover:text-black hover:bg-gray-100 rounded-md transition">Next</a>
                        @else
                            <span class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-300 pointer-events-none">Next</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Product Modal -->
    <div id="productModal"
        class="hidden fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-all duration-300">
        <div class="bg-white rounded-lg border border-gray-200 shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-gray-900 uppercase tracking-widest">Add Product</h3>
                    <p class="text-[10px] text-gray-400 font-mono mt-1 font-bold italic">Fields marked with * are required</p>
                </div>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-900 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="productForm" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <input type="hidden" id="method" name="_method" value="POST">
                <input type="hidden" name="ref_search" value="{{ request('search') }}">
                <input type="hidden" name="ref_kategori" value="{{ request('kategori') }}">

                <div class="p-8 overflow-y-auto custom-scrollbar space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Product Name *</label>
                                <input type="text" name="nama_produk" id="nama_produk" required
                                    class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition placeholder-gray-300">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Category *</label>
                                <select name="kategori_nama" id="kategori_nama" required
                                    class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->nama_kategori }}">{{ __($cat->nama_kategori) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Price (IDR) *</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Rp</span>
                                    <input type="number" name="harga" id="harga" required min="0"
                                        class="w-full pl-10 pr-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 border-b border-gray-100 pb-2">Product Image <span id="fotoRequired">*</span></label>
                            <div class="relative group">
                                <div id="imageDropzone" class="w-full h-48 border-2 border-dashed border-gray-200 rounded-lg flex flex-col items-center justify-center bg-gray-50/30 group-hover:border-gray-300 transition-colors overflow-hidden">
                                    <img id="previewImage" src="" alt="Preview" class="hidden w-full h-full object-cover">
                                    <div id="dropzonePlaceholder" class="flex flex-col items-center">
                                        <i class="fas fa-cloud-upload-alt text-2xl text-gray-300 mb-2"></i>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Upload Photo</span>
                                    </div>
                                    <input type="file" name="foto" id="foto" accept="image/*"
                                        class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                                <p class="text-[9px] text-gray-400 mt-2 italic text-center">Recommended: 800x800px (Max 2MB)</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Description *</label>
                        <textarea name="deskripsi" id="deskripsi" required rows="4"
                            placeholder="Enter detailed product description..."
                            class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition resize-none"></textarea>
                    </div>
                </div>

                <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-100 flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-gray-900 text-white py-3 rounded text-[10px] font-bold uppercase tracking-widest hover:bg-black transition shadow-sm">
                        <i class="fas fa-save mr-2 opacity-50"></i> Save Product
                    </button>
                    <button type="button" onclick="closeModal()"
                        class="px-8 bg-white text-gray-500 py-3 border border-gray-200 rounded text-[10px] font-bold uppercase tracking-widest hover:text-gray-900 hover:border-gray-400 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Modal -->
    <div id="categoryModal"
        class="hidden fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-all duration-300">
        <div class="bg-white rounded-lg border border-gray-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Manage Category</h3>
                <button onclick="closeCategoryModal()" class="text-gray-400 hover:text-gray-900 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="categoryForm" method="POST" action="{{ route('admin.categories.store') }}" class="p-8">
                @csrf
                
                <div class="mb-8">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Category Name *</label>
                    <input type="text" name="nama_kategori" id="nama_kategori" required 
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition"
                        placeholder="e.g. Wedding Bouquets">
                </div>
                
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-gray-900 text-white py-3 rounded text-[10px] font-bold uppercase tracking-widest hover:bg-black transition shadow-sm">
                        <i class="fas fa-plus mr-2 opacity-50"></i> Add Category
                    </button>
                    <button type="button" onclick="closeCategoryModal()" class="px-6 bg-white text-gray-500 py-3 border border-gray-200 rounded text-[10px] font-bold uppercase tracking-widest hover:text-gray-900 hover:border-gray-400 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openAddModal() {
                document.getElementById('modalTitle').textContent = 'Add Product';
                document.getElementById('productForm').action = '{{ route('admin.products.store') }}';
                document.getElementById('method').value = 'POST';
                document.getElementById('productForm').reset();
                document.getElementById('foto').required = true;
                document.getElementById('fotoRequired').textContent = '*';
                document.getElementById('previewImage').classList.add('hidden');
                document.getElementById('dropzonePlaceholder').classList.remove('hidden');
                document.getElementById('productModal').classList.remove('hidden');
            }

            function openEditModal(id) {
                fetch(`/admin/products/${id}/edit`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('modalTitle').textContent = 'Edit Product';
                        document.getElementById('productForm').action = `/admin/products/${id}`;
                        document.getElementById('method').value = 'PUT';
                        document.getElementById('nama_produk').value = data.nama_produk;
                        document.getElementById('kategori_nama').value = data.kategori_nama;
                        document.getElementById('harga').value = data.harga;
                        document.getElementById('deskripsi').value = data.deskripsi;
                        document.getElementById('foto').required = false;
                        document.getElementById('fotoRequired').textContent = '';

                        if (data.foto) {
                            document.getElementById('previewImage').src = '/' + data.foto;
                            document.getElementById('previewImage').classList.remove('hidden');
                            document.getElementById('dropzonePlaceholder').classList.add('hidden');
                        } else {
                            document.getElementById('previewImage').classList.add('hidden');
                            document.getElementById('dropzonePlaceholder').classList.remove('hidden');
                        }

                        document.getElementById('productModal').classList.remove('hidden');
                    });
            }

            function closeModal() {
                document.getElementById('productModal').classList.add('hidden');
            }

            // Preview image logic
            document.getElementById('foto').addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        document.getElementById('previewImage').src = e.target.result;
                        document.getElementById('previewImage').classList.remove('hidden');
                        document.getElementById('dropzonePlaceholder').classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Category Modal Functions
            function openCategoryModal() {
                document.getElementById('categoryModal').classList.remove('hidden');
                document.getElementById('nama_kategori').value = '';
            }

            function closeCategoryModal() {
                document.getElementById('categoryModal').classList.add('hidden');
            }
        </script>
    @endpush
@endsection