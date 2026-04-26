@extends('backend.layouts.app')
@section('title', 'Show item')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN SHOW ITEM - DETAIL BARANG -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan detail lengkap dari satu barang
    Data $item dan $categories dikirim dari ItemController::show() method
    Semua field bersifat readonly (tidak bisa diubah)
    -->
    <hr />
    <div class="row">
        <!-- Gambar di kiri -->
        <div class="col-md-4">
            <!-- 
            Menampilkan foto barang menggunakan accessor foto_url
            Accessor ini otomatis mendeteksi apakah foto berasal dari seeder atau upload manual
            -->
            <img src="{{ $item->foto_url }}" class="foto-preview img-fluid mb-3"
                style="max-height: 250px; object-fit: cover;">
            <!-- 
            Input file hanya untuk tampilan (disabled), tidak bisa diubah di halaman ini
            -->
            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
                value="{{ $item->foto }}" disabled>
        </div>

        <!-- Form input di kanan (readonly) -->
        <div class="col-md-8">
            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- 
                    Input nama barang (readonly)
                    value diambil dari $item->name
                    -->
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        placeholder="Name" value="{{ $item->name }}" disabled>
                </div>
                <div class="col-md-6">
                    <!-- 
                    Dropdown kategori barang (readonly)
                    Data $categories dikirim dari controller
                    -->
                    <select name="category_id" class="form-control" disabled>
                        <option value="" selected> - Select Category - </option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- 
                    Input kondisi barang (readonly)
                    value diambil dari $item->condition
                    -->
                    <input type="text" name="condition" class="form-control" placeholder="condition"
                        value="{{ $item->condition }}" readonly>
                </div>
                <div class="col-md-6">
                    <!-- 
                    Input alamat donatur (readonly)
                    value diambil dari $item->address
                    -->
                    <input type="text" name="address" class="form-control" placeholder="Address"
                        value="{{ $item->address }}" readonly>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <!-- 
                    Input nomor telepon donatur (readonly)
                    value diambil dari $item->phone
                    -->
                    <input type="number" name="phone" class="form-control" placeholder="phone"
                        value="{{ $item->phone }}" readonly>
                </div>
                <div class="col-md-6">
                    <!-- 
                    Input status barang (readonly)
                    value diambil dari $item->status
                    -->
                    <input type="text" class="form-control" value="{{ ucfirst($item->status) }}" readonly>
                </div>

            </div>

            <div class="mb-3">
                <!-- 
                Textarea deskripsi barang (readonly)
                value diambil dari $item->description
                -->
                <textarea class="form-control" name="description" placeholder="Descriptoin" readonly>{{ $item->description }}</textarea>
            </div>

            <div class="row">
                <div class="col mb-3">
                    <!-- 
                    Tombol untuk kembali ke halaman index items
                    route('items.index') akan mengarahkan ke ItemController::index() method
                    Method ini akan menampilkan daftar semua barang
                    -->
                    <a href="{{ route('items.index') }}" class="btn btn-success">back</a>
                </div>
            </div>
        </div>
    </div>
    </form>

@endsection
