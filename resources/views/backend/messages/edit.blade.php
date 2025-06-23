@extends('backend.layouts.app')
@section('title', 'Edit Message')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN EDIT MESSAGE - FORM UPDATE PESAN -->
    <!-- ========================================== -->
    <!--
                        Halaman ini menampilkan form untuk mengedit pesan yang sudah ada
                        Data $message dikirim dari MessageController::edit() method
                        Form ini akan mengirim data ke MessageController::update() untuk diproses
                        -->
    <hr>
    <!--
                        Form untuk mengupdate data pesan
                        action="{{ route('messages.update', $message->id) }}" akan mengirim data ke MessageController::update() method
                        method="POST" untuk mengirim data form ke server
                        $message->id adalah ID pesan yang akan diupdate
                        -->
    <form action="{{ route('messages.update', $message->id) }}" method="POST">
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

        <div class="mb-3">
            {{-- <!--
                Input untuk nama pengirim pesan
                name="name" adalah nama field yang akan dikirim ke controller
                value="{{ $message->name }}" menampilkan nilai nama yang sudah ada di database
                error('name') mengecek apakah ada error validasi untuk field name
                    is-invalid adalah class Bootstrap untuk styling error (border merah)
                    --> --}}
            <input type="text" name="name" value="{{ $message->name }}"
                class="form-control @error('name') is-invalid @enderror" placeholder="Name">
            <!--
                                    Menampilkan pesan error validasi jika ada
                                    error('name') akan mengecek apakah ada error untuk field 'name'
                                        $message berisi pesan error yang dikirim dari controller
                                        d-block memastikan pesan error selalu terlihat
                                        -->
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            {{-- <!--
                            Input untuk email pengirim pesan
                            type="email" akan memvalidasi format email secara otomatis di browser
                            name="email" adalah nama field yang akan dikirim ke controller
                            value="{{ $message->email }}" menampilkan nilai email yang sudah ada di database
                            --> --}}
            <input type="email" name="email" value="{{ $message->email }}"
                class="form-control @error('email') is-invalid @enderror" placeholder="Email">
            <!-- Menampilkan pesan error validasi jika ada -->
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            {{-- <!--
                                Textarea untuk isi pesan
                                name="messages" adalah nama field yang akan dikirim ke controller
                                rows="4" menentukan tinggi textarea (4 baris)
                                {{ $message->messages }} menampilkan isi pesan yang sudah ada di database
                                Textarea tidak memiliki value attribute, jadi isi langsung di dalam tag
                                --> --}}
            <textarea name="messages" rows="4" class="form-control @error('messages') is-invalid @enderror">{{ $message->messages }}</textarea>
            <!-- Menampilkan pesan error validasi jika ada -->
            @error('messages')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!--
                                    Button untuk submit form update pesan
                                    type="submit" akan mengirim data form ke action yang sudah didefinisikan
                                    Saat diklik, data form akan dikirim ke MessageController::update() untuk diproses
                                    Controller akan melakukan validasi, update database, dan redirect dengan pesan sukses
                                    -->
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
