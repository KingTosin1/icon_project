<x-app-layout>
    <div class="container-fluid py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="fw-bold mb-1 text-white">Edit Product</h1>
                        <p class="text-white-50 mb-0">Update product information</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-light">
                            <i class="fas fa-arrow-left me-1"></i>Back to Products
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                    <div class="card-header bg-gradient-warning text-white" style="background: linear-gradient(45deg, #ffc107, #e0a800);">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-edit me-2"></i>Edit Product: {{ $product->name }}
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('vendor.products.update', $product) }}" enctype="multipart/form-data" class="enhanced-form">
                            @csrf
                            @method('PUT')

                            <!-- Basic Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Basic Information
                                    </h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">Product Name *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                        <input type="text" class="form-control enhanced-input" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label fw-semibold">Category *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-folder"></i></span>
                                        <select class="form-select enhanced-input" id="category_id" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label fw-semibold">Price (₦) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-naira-sign"></i></span>
                                        <input type="number" class="form-control enhanced-input" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="stock" class="form-label fw-semibold">Stock Quantity *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                                        <input type="number" class="form-control enhanced-input" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                                    </div>
                                    <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label fw-semibold">Status *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                                        <select class="form-select enhanced-input" id="status" name="status" required>
                                            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label fw-semibold">Description *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                        <textarea class="form-control enhanced-input" id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                                    </div>
                                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Product Image -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-bold text-success mb-3">
                                        <i class="fas fa-image me-2"></i>Product Image
                                    </h6>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label for="image" class="form-label fw-semibold">Update Product Image (Optional)</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control enhanced-input" id="image" name="image" accept="image/*">
                                        <label class="input-group-text" for="image">
                                            <i class="fas fa-upload"></i>
                                        </label>
                                    </div>
                                    <div class="form-text">Leave empty to keep current image. Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
                                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="image-preview-container">
                                        <img id="imagePreview" src="{{ $product->image ? \Storage::url($product->image) : '#' }}" alt="Current Image" class="img-fluid rounded shadow-sm" style="display: {{ $product->image ? 'block' : 'none' }}; max-height: 200px; object-fit: cover;">
                                        <div id="imagePlaceholder" class="text-center p-4 border border-2 border-dashed rounded" style="background: #f8f9fa; display: {{ $product->image ? 'none' : 'block' }};">
                                            <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                            <p class="text-muted mt-2 mb-0">Current Image</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </a>
                                        <button type="submit" class="btn btn-warning btn-lg px-4 hover-lift">
                                            <i class="fas fa-save me-2"></i>Update Product
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Image preview functionality
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            const placeholder = document.getElementById('imagePlaceholder');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else {
                // Reset to original image
                preview.src = "{{ $product->image ? \Storage::url($product->image) : '#' }}";
                preview.style.display = "{{ $product->image ? 'block' : 'none' }}";
                placeholder.style.display = "{{ $product->image ? 'none' : 'block' }}";
            }
        });


    </script>

    <style>
        .enhanced-input {
            border: 2px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .enhanced-input:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255,193,7,0.25);
            transform: translateY(-2px);
        }
        .input-group-text {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px solid rgba(0,0,0,0.1);
            color: #6c757d;
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15) !important;
        }
        .image-preview-container {
            position: relative;
            min-height: 200px;
        }
        .border-dashed {
            border-style: dashed !important;
        }
    </style>
</x-app-layout>
