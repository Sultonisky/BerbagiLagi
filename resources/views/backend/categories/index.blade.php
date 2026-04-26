@extends('backend.layouts.app')
@section('title', 'List Category')

@section('contents')
    <!-- ========================================== -->
    <!-- HALAMAN INDEX CATEGORIES - DAFTAR KATEGORI -->
    <!-- ========================================== -->

    <!-- Tombol untuk menambah kategori baru -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="{{ route('categories.create') }}" class="btn btn-success">Add Category</a>
    </div>

    <hr />

    <!-- Menampilkan pesan sukses dari session flash message -->
    @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel untuk menampilkan data kategori dengan DataTables -->
    <div class="table-responsive">
        <table id="categoriesTable" class="table table-hover table-striped">
            <!-- Header Tabel -->
            <thead class="table-success">
                <tr>
                    <th>No.</th>
                    <th>Category Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <!-- Isi Tabel -->
            <tbody>
                @if ($categories->count() > 0)
                    @foreach ($categories as $category)
                        <tr>
                            <td class="align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">{{ $category->name }}</td>
                            <!-- Tombol Aksi -->
                            <td class="align-middle">
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <!-- Tombol Detail -->
                                    <a href="{{ route('categories.show', $category->id) }}" type="button"
                                        class="btn btn-secondary btn-sm">Detail</a>
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('categories.edit', $category->id) }}" type="button"
                                        class="btn btn-warning btn-sm">Edit</a>
                                    <!-- Tombol Hapus -->
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal{{ $category->id }}">
                                        Hapus
                                    </button>

                                    <!-- Modal Konfirmasi Hapus -->
                                    <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1"
                                        aria-labelledby="deleteModalLabel{{ $category->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $category->id }}">
                                                        Konfirmasi Hapus</h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Apakah kamu yakin ingin menghapus kategori
                                                    <strong>{{ $category->name }}</strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                                        method="POST" class="d-inline">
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
                    <tr>
                        <td class="text-center" colspan="3">Category not found</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <!-- jQuery (required by DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#categoriesTable').DataTable({
                // Konfigurasi DataTables
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" // Bahasa Indonesia
                },
                "pageLength": 10, // Jumlah data per halaman
                "ordering": true, // Enable sorting
                "searching": true, // Enable search box
                "columnDefs": [{
                    "orderable": false, // Disable sorting untuk kolom Action
                    "targets": 2 // Index kolom Action (dimulai dari 0)
                }],
                "order": [
                    [1, 'asc']
                ] // Default sorting berdasarkan Category Name (ascending)
            });
        });
    </script>
@endpush
