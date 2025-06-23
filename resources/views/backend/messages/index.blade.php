@extends('backend.layouts.app')
@section('title', 'List Contacts')
@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN INDEX MESSAGES - DAFTAR PESAN -->
    <!-- ========================================== -->
    <!-- 
    Halaman ini menampilkan daftar semua pesan/contact yang masuk
    Data $messages dikirim dari MessageController::index() method
    Admin bisa melihat, edit, dan hapus pesan dari sini
    -->
    <div class="d-flex align-items-center justify-content-between">
        <!-- 
        Tombol untuk menambah pesan baru
        route('messages.create') akan mengarahkan ke MessageController::create() method
        Method ini akan menampilkan form untuk membuat pesan baru
        -->
        <a href="{{ route('messages.create') }}" class="btn btn-success">Add Messages</a>
    </div>

    <hr />
    <!-- 
    Menampilkan pesan sukses jika ada
    Session::has('success') mengecek apakah ada pesan sukses di session
    Session::get('success') mengambil isi pesan sukses tersebut
    Pesan ini biasanya dikirim dari controller setelah operasi berhasil (create, update, delete)
    -->
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel untuk menampilkan daftar pesan -->
    <table class="table table-hover">
        <thead class="table-success">
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Messages</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <!-- 
            Mengecek apakah ada data pesan
            $messages->count() > 0 mengecek jumlah data pesan
            Jika ada data, tampilkan dalam loop foreach
            -->
            @if ($messages->count() > 0)
                <!-- 
                Loop untuk menampilkan setiap pesan
                $messages adalah collection dari model Message
                $message adalah object Message untuk setiap iterasi
                $loop->iteration adalah nomor urut (1, 2, 3, dst)
                -->
                @foreach ($messages as $message)
                    <tr>
                        <td class="align-middle">{{ $loop->iteration }}</td>
                        <!-- 
                        Menampilkan nama pengirim pesan
                        $message->name mengambil data nama dari object message
                        -->
                        <td class="align-middle">{{ $message->name }}</td>
                        <!-- 
                        Menampilkan email pengirim pesan
                        $message->email mengambil data email dari object message
                        -->
                        <td class="align-middle">{{ $message->email }}</td>
                        <!-- 
                        Menampilkan isi pesan
                        $message->messages mengambil data pesan dari object message
                        -->
                        <td class="align-middle">{{ $message->messages }}</td>
                        <td class="align-middle">
                            <!-- 
                            Group button untuk aksi pada setiap pesan
                            role="group" untuk accessibility
                            -->
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <!-- 
                                Tombol untuk melihat detail pesan
                                route('messages.show', $message->id) akan mengarahkan ke MessageController::show() method
                                $message->id adalah ID pesan yang akan ditampilkan detailnya
                                -->
                                <a href="{{ route('messages.show', $message->id) }}" type="button"
                                    class="btn btn-secondary">Detail</a>
                                <!-- 
                                Tombol untuk edit pesan
                                route('messages.edit', $message->id) akan mengarahkan ke MessageController::edit() method
                                Method ini akan menampilkan form edit dengan data pesan yang sudah ada
                                -->
                                <a href="{{ route('messages.edit', $message->id) }}" type="button"
                                    class="btn btn-warning">Edit</a>
                                <!-- 
                                Tombol untuk hapus pesan dengan konfirmasi modal
                                data-bs-toggle="modal" akan membuka modal Bootstrap
                                data-bs-target="#deleteModal{{ $message->id }}" menentukan modal mana yang akan dibuka
                                Setiap pesan memiliki modal konfirmasi yang unik berdasarkan ID
                                -->
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $message->id }}">
                                    Hapus
                                </button>

                                <!-- 
                                Modal konfirmasi hapus untuk setiap pesan
                                id="deleteModal{{ $message->id }}" adalah ID unik untuk setiap modal
                                Modal ini akan muncul saat tombol "Hapus" diklik
                                -->
                                <div class="modal fade" id="deleteModal{{ $message->id }}" tabindex="-1"
                                    aria-labelledby="deleteModalLabel{{ $message->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $message->id }}">Konfirmasi
                                                    Hapus</h5>
                                            </div>
                                            <div class="modal-body">
                                                <!-- 
                                                Pesan konfirmasi dengan nama pesan yang akan dihapus
                                                {{ $message->name }} menampilkan nama pengirim pesan
                                                -->
                                                Apakah kamu yakin ingin menghapus pesan dari
                                                <strong>{{ $message->name }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <!-- 
                                                Tombol batal untuk menutup modal
                                                data-bs-dismiss="modal" akan menutup modal tanpa melakukan apa-apa
                                                -->
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <!-- 
                                                Form untuk proses hapus pesan
                                                action="{{ route('messages.destroy', $message->id) }}" akan mengirim ke MessageController::destroy() method
                                                method="POST" untuk mengirim data form
                                                @csrf untuk keamanan CSRF
                                                @method('DELETE') untuk override method menjadi DELETE
                                                -->
                                                <form action="{{ route('messages.destroy', $message->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-success">Ya, Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <!-- 
                Menampilkan pesan jika tidak ada data pesan
                colspan="5" berarti cell ini akan mengambil 5 kolom
                -->
                <tr>
                    <td class="text-center" colspan="5">Message not found</td>
                </tr>

            @endif
        </tbody>
    </table>
@endsection
