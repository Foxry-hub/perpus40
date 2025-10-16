@extends('layouts.app')

@section('title', 'Tambah Buku Baru')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Buku Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="title" class="form-label">Judul Buku</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="author" class="form-label">Penulis</label>
                                <input type="text" class="form-control @error('author') is-invalid @enderror"
                                    id="author" name="author" value="{{ old('author') }}" required>
                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="publisher" class="form-label">Penerbit</label>
                                <input type="text" class="form-control @error('publisher') is-invalid @enderror"
                                    id="publisher" name="publisher" value="{{ old('publisher') }}">
                                @error('publisher')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select class="form-select @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="year_published" class="form-label">Tahun Terbit</label>
                                <input type="number" class="form-control @error('year_published') is-invalid @enderror"
                                    id="year_published" name="year_published" value="{{ old('year_published') }}" 
                                    min="1000" max="{{ date('Y') }}">
                                @error('year_published')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                                    id="isbn" name="isbn" value="{{ old('isbn') }}">
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="stock" class="form-label">Stok</label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror"
                                    id="stock" name="stock" value="{{ old('stock', 1) }}" min="0" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="cover_image" class="form-label">Cover Buku</label>
                                <input type="file" class="form-control @error('cover_image') is-invalid @enderror"
                                    id="cover_image" name="cover_image" accept="image/*">
                                <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB</div>
                                <div id="image-preview" class="mt-2"></div>
                                @error('cover_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="description" class="form-label">Sinopsis</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                    id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

{{-- Tabel Daftar Buku --}}
<div class="mt-5">
    <h5>Daftar Buku</h5>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Cover</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $index => $book)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->stock }}</td>
                <td>
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" width="50" alt="cover">
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <!-- Tombol Edit -->
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $book->id }}">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <!-- Tombol Delete -->
                    <form action="{{ route('buku.destroy', $book->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit Buku -->
            <div class="modal fade" id="editModal{{ $book->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $book->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('buku.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel{{ $book->id }}">Edit Buku</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="title{{ $book->id }}" class="form-label">Judul Buku</label>
                                    <input type="text" class="form-control" id="title{{ $book->id }}" name="title" value="{{ $book->title }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="author{{ $book->id }}" class="form-label">Penulis</label>
                                    <input type="text" class="form-control" id="author{{ $book->id }}" name="author" value="{{ $book->author }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="publisher{{ $book->id }}" class="form-label">Penerbit</label>
                                    <input type="text" class="form-control" id="publisher{{ $book->id }}" name="publisher" value="{{ $book->publisher }}">
                                </div>
                                <div class="mb-3">
                                    <label for="year_published{{ $book->id }}" class="form-label">Tahun Terbit</label>
                                    <input type="number" class="form-control" id="year_published{{ $book->id }}" name="year_published" value="{{ $book->year_published }}" min="1000" max="{{ date('Y') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="isbn{{ $book->id }}" class="form-label">ISBN</label>
                                    <input type="text" class="form-control" id="isbn{{ $book->id }}" name="isbn" value="{{ $book->isbn }}">
                                </div>
                                <div class="mb-3">
                                    <label for="category_id{{ $book->id }}" class="form-label">Kategori</label>
                                    <select class="form-select" id="category_id{{ $book->id }}" name="category_id" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="stock{{ $book->id }}" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stock{{ $book->id }}" name="stock" value="{{ $book->stock }}" min="0" required>
                                </div>
                                <div class="mb-3">
                                    <label for="cover_image{{ $book->id }}" class="form-label">Cover Buku</label>
                                    <input type="file" class="form-control" id="cover_image{{ $book->id }}" name="cover_image" accept="image/*">
                                    @if($book->cover_image)
                                        <img src="{{ asset('storage/' . $book->cover_image) }}" width="80" class="mt-2">
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label for="description{{ $book->id }}" class="form-label">Deskripsi</label>
                                    <textarea class="form-control" id="description{{ $book->id }}" name="description" rows="3">{{ $book->description }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview image before upload
    const coverInput = document.getElementById('cover_image');
    coverInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.createElement('img');
                preview.src = e.target.result;
                preview.style.maxWidth = '200px';
                preview.style.marginTop = '10px';
                
                const previewContainer = document.getElementById('image-preview');
                if (previewContainer) {
                    previewContainer.innerHTML = '';
                    previewContainer.appendChild(preview);
                } else {
                    const newPreviewContainer = document.createElement('div');
                    newPreviewContainer.id = 'image-preview';
                    newPreviewContainer.appendChild(preview);
                    coverInput.parentNode.appendChild(newPreviewContainer);
                }
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush