@extends('backend.layouts.app')
@section('title', 'Show Messages')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN SHOW MESSAGE - DETAIL PESAN -->
    <!-- ========================================== -->
    <!--
            Halaman ini menampilkan detail lengkap dari satu pesan
            Data $message dikirim dari MessageController::show() method
            Semua field bersifat readonly (hanya bisa dilihat, tidak bisa diubah)
            -->
    <hr />
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Nama</label>
            {{-- <!-- 
            Input untuk menampilkan nama pengirim pesan
            value="{{ $message->name }}" mengambil data nama dari object message
            readonly berarti field ini tidak bisa diubah
            placeholder="Title" sepertinya tidak sesuai, seharusnya "Nama"
            --> --}}
            <input type="text" name="title" class="form-control" placeholder="Title" value="{{ $message->name }}" readonly>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <label class="form-label">Email</label>
            {{-- <!--
                Input untuk menampilkan email pengirim pesan
                type="email" untuk validasi format email di browser
                value="{{ $message->email }}" mengambil data email dari object message
                readonly berarti field ini tidak bisa diubah
                placeholder="Created At" sepertinya tidak sesuai, seharusnya "Email"
                --> --}}
            <input type="email" name="email" class="form-control" placeholder="Created At" value="{{ $message->email }}"
                readonly>
        </div>
        <div class="col mb-3">
            <label class="form-label">Messages</label>
            <!--
                    Textarea untuk menampilkan isi pesan
                    rows="3" menentukan tinggi textarea (3 baris)
                    old('description', $message->messages) akan menampilkan:
                    - Nilai lama jika ada error validasi
                    - Nilai dari database ($message->messages) jika tidak ada error
                    readonly berarti field ini tidak bisa diubah
                    name="description" sepertinya tidak sesuai, seharusnya "messages"
                    -->
            <textarea name="description" class="form-control" rows="3" readonly>{{ old('description', $message->messages) }}</textarea>
        </div>
    </div>
    <div class="row">
        <div class="col mb-3">
            <!--
                    Tombol untuk kembali ke halaman index messages
                    route('messages.index') akan mengarahkan ke MessageController::index() method
                    Method ini akan menampilkan daftar semua pesan
                    -->
            <a href="{{ route('messages.index') }}" class="btn btn-warning">back</a>
        </div>
    </div>
@endsection
