<x-layout-admin>
    @section('heading', 'Portofolio')
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div
                            class="card-header d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                            <a href="/admin/portofolio/tambah-portofolio" class="btn icon icon-left btn-success"><i
                                    class="fa fa-add"></i>
                                Tambah Portofolio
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
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Portofolio</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($portfolios as $index => $item)
                                            <tr>
                                                <td>{{ $portfolios->firstItem() + $index }}</td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->image_url) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 150px; width: 150px; object-fit: contain;">
                                                </td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ \Carbon\Carbon::parse($item->start_date)->format('d F Y') }} -
                                                    {{ \Carbon\Carbon::parse($item->end_date)->format('d F Y') }}
                                                </td>
                                                <td>
                                                    <a href="/admin/portofolio/edit-portofolio/{{ $item->id }}"
                                                        class="btn btn-success rounded-circle mb-2" data-id=""><i
                                                            class="fas fa-edit"></i></a>
                                                    <a href="/admin/portofolio/klien/{{ $item->id }}"
                                                        class="btn btn-info rounded-circle mb-2" data-id=""><i
                                                            class="fa-solid fas fa-handshake"></i></a>
                                                    <a href="/admin/portofolio/keunggulan/{{ $item->id }}"
                                                        class="btn btn-light rounded-circle mb-2" data-id=""><i
                                                            class="fa-solid fa-briefcase"></i></a>
                                                    <a href="/admin/portofolio/galeri/{{ $item->id }}"
                                                        class="btn btn-warning rounded-circle btn-edit mb-2"
                                                        data-id=""><i class="fas fa-image"></i></a>
                                                    <form action="/admin/portofolio/delete/{{ $item->id }}"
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
                                                <td colspan="5" class="text-center text-muted">Tidak ada portofolio
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $portfolios->firstItem() }} -
                                        {{ $portfolios->lastItem() }} dari
                                        {{ $portfolios->total() }} data
                                    </div>
                                    <div>
                                        {{ $portfolios->onEachSide(1)->links('pagination::bootstrap-5') }}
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
        </script>
    @endsection
</x-layout-admin>
