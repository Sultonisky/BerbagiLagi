@extends('backend.layouts.app')
@section('title', 'Edit Item')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN EDIT ITEM - FORM UPDATE BARANG -->
    <!-- ========================================== -->
    <!--
                                Halaman ini menampilkan form untuk mengedit barang yang sudah ada
                                Data $item dan $categories dikirim dari ItemController::edit() method
                                Form ini akan mengirim data ke ItemController::update() untuk diproses
                                -->
    <hr />
    {{-- <!-- 
    Form untuk mengupdate data barang
    action="{{ route('items.update', $item->id) }}" akan mengirim data ke ItemController::update() method
    method="POST" untuk mengirim data form ke server
    enctype="multipart/form-data" diperlukan untuk upload file foto
    $item->id adalah ID barang yang akan diupdate
    --> --}}
    <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        <!--
                                    csrf adalah directive Blade untuk menambahkan token keamanan CSRF
                                    Token ini mencegah serangan CSRF (Cross-Site Request Forgery)
                                    Laravel secara otomatis akan memvalidasi token ini di setiap request POST
                                    -->
        @csrf
        <!--
                                    method('PUT') adalah directive Blade untuk mengubah method form menjadi PUT
                                    Laravel menggunakan PUT untuk operasi update data
                                    Ini adalah konvensi RESTful API
                                    -->
        @method('PUT')

        <div class="row">
            <!-- Gambar di kiri -->
            <div class="col-md-4">
                <!--
                                            Preview gambar barang yang sudah ada
                                            Menggunakan accessor foto_url untuk mendukung seeder dan upload manual
                                            -->
                <img class="foto-preview img-fluid mb-3 " src="{{ $item->foto_url }}"
                    style="max-height: 250px; object-fit: cover; object-position: center;">

                <!--
                                            Input file untuk upload foto baru (opsional)
                                            Jika user upload foto baru, foto lama akan diganti
                                            -->
                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                    onchange="previewFoto()">
                @error('foto')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Form input di kanan -->
            <div class="col-md-8">
                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- <!--
                                    Input untuk nama barang
                                    name="name" adalah nama field yang akan dikirim ke controller
                                    value="{{ old('name', $item->name) }}" akan menampilkan nilai lama jika ada error, atau nilai dari database
                                    --> --}}
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $item->name) }}">
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <!--
                                                    Dropdown untuk memilih kategori barang
                                                    name="category_id" adalah nama field yang akan dikirim ke controller
                                                    Data $categories dikirim dari controller
                                                    -->
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- <!--
                                        Input untuk kondisi barang
                                        name="condition" adalah nama field yang akan dikirim ke controller
                                        value="{{ old('condition', $item->condition) }}" akan menampilkan nilai lama jika ada error, atau nilai dari database
                                        --> --}}
                        <label class="form-label">Condition</label>
                        <input type="text" name="condition" class="form-control @error('condition') is-invalid @enderror"
                            value="{{ old('condition', $item->condition) }}">
                        @error('condition')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        {{-- <!--
                                            Dropdown untuk memilih status barang
                                            name="status" adalah nama field yang akan dikirim ke controller
                                            value="{{ old('status', $item->status) }}" akan menampilkan nilai lama jika ada error, atau nilai dari database
                                            --> --}}
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="tersedia" {{ old('status', $item->status) == 'tersedia' ? 'selected' : '' }}>
                                Tersedia</option>
                            <option value="proses" {{ old('status', $item->status) == 'proses' ? 'selected' : '' }}>Proses
                            </option>
                            <option value="didonasikan"
                                {{ old('status', $item->status) == 'didonasikan' ? 'selected' : '' }}>Didonasikan
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    {{-- <!--
                                            Textarea untuk deskripsi barang
                                            name="description" adalah nama field yang akan dikirim ke controller
                                            value="{{ old('description', $item->description) }}" akan menampilkan nilai lama jika ada error, atau nilai dari database
                                            --> --}}
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $item->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <!--
                                                Button untuk submit form update barang
                                                type="submit" akan mengirim data form ke action yang sudah didefinisikan
                                                Saat diklik, data form akan dikirim ke ItemController::update() untuk diproses
                                                Controller akan melakukan validasi, update database, dan redirect dengan pesan sukses
                                                -->
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </div>
        </div>
    </form>

@endsection
