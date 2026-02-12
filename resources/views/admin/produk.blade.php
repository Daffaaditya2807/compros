<x-layout-admin>
    @section('heading', 'Daftar Produk')
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 20px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 10px;
            width: 10px;
            left: 5px;
            bottom: 5px;
            background-color: white;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:checked+.slider:before {
            transform: translateX(20px);
        }

        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
    </style>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <span id="alert-message">{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('errorServer'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <span id="alert-message">{{ session('errorServer') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div
                            class="card-header d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                            <a href="/admin/produk/tambah-produk" class="btn icon icon-left btn-success"><i
                                    class="fa fa-add"></i>
                                Tambah Produk
                            </a>
                            <form action="" method="GET">
                                <div class="input-group">
                                    <span class="input-group-text align-items-start" id="basic-addon1"><i
                                            class="bi bi-search"></i></span>
                                    <input type="text" class="form-control" placeholder="Cari Judul"
                                        aria-label="Cari Judul" aria-describedby="button-addon2" name="q"
                                        value="{{ request('q') }}">
                                    <button class="btn btn-outline-secondary" type="submit"
                                        id="button-addon2">Cari</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" id="data-banner">
                                <table class="table" id="example">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Produk</th>
                                            <th>Kategori</th>
                                            <th>Sub Kategori</th>
                                            <th>Deskripsi</th>
                                            <th>Recommended</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($products as $index => $item)
                                            <tr>
                                                <td>{{ $products->firstItem() + $index }}</td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->image_url) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 150px; width: 150px; object-fit: contain;">
                                                </td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->category->name ?? '-' }}</td>
                                                <td>{{ $item->subCategory->name ?? '-' }}</td>
                                                <td>{{ Str::limit(strip_tags($item->description), 100, '...') }}</td>
                                                <td class="text-center">
                                                    <label class="switch">
                                                        <input type="checkbox" class="toggle-rekomen"
                                                            data-id="{{ $item->id }}"
                                                            {{ $item->recommended ? 'checked' : '' }}>
                                                        <span class="slider round"></span>
                                                    </label>
                                                </td>
                                                <td>
                                                    <a href="/admin/produk/edit-produk/{{ $item->id }}"
                                                        class="btn btn-success rounded-circle mb-2" data-id=""><i
                                                            class="fas fa-edit"></i></a>
                                                    <a href="/admin/produk/fitur/{{ $item->id }}"
                                                        class="btn btn-info rounded-circle mb-2" data-id=""><i
                                                            class="fas fa-clipboard-list"></i></a>
                                                    <a href="/admin/produk/keunggulan/{{ $item->id }}"
                                                        class="btn btn-light rounded-circle mb-2" data-id=""><i
                                                            class="fa-solid fa-briefcase"></i></a>
                                                    <a href="/admin/produk/galeri/{{ $item->id }}"
                                                        class="btn btn-warning rounded-circle btn-edit mb-2"
                                                        data-id=""><i class="fas fa-image"></i></a>
                                                    <form action="/admin/produk/delete/{{ $item->id }}"
                                                        method="POST" style="display: inline;"
                                                        id="deleteForm-{{ $item->id }}">
                                                        @csrf
                                                        <button type="button"
                                                            class="btn btn-danger rounded-circle mb-2"
                                                            onclick="confirmDelete({{ $item->id }})"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">Tidak ada produk
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $products->firstItem() ?? 0 }} -
                                        {{ $products->lastItem() ?? 0 }} dari
                                        {{ $products->total() }} data
                                    </div>
                                    <div>
                                        {{ $products->onEachSide(1)->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @section('myScript')
        <script src="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/sweetalert2.js') }}"></script>
        <script>
            function confirmDelete(id) {
                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Data ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('deleteForm-' + id).submit();
                    }
                })
            }

            $(document).ready(function() {
                $('#example').on('change', '.toggle-rekomen', function() {
                    var is_rekomen = $(this).is(':checked');
                    var productId = $(this).data('id');
                    $.ajax({
                        url: '/admin/produk/update-recommended/' + productId,
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            is_rekomen: is_rekomen ? 1 : 0
                        },
                    });
                });
            });
        </script>
    @endsection
</x-layout-admin>
