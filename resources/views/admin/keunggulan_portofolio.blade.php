<x-layout-admin>
    @section('heading', 'Keunggulan Portofolio')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <span id="alert-message">{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Pesan error dari catch Exception --}}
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
                        <div class="card-header">
                            <h4>{{ $portfolio->name }}</h4>
                            <div
                                class="d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                                <a href="/admin/portofolio/keunggulan/{{ $portfolio->id }}/tambah"
                                    class="btn icon icon-left btn-success btn-tambah"><i class="fa fa-add"></i>
                                    Tambah Keunggulan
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

                        </div>
                        <div class="card-body">
                            <div class="table-responsive" id="data-banner">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Icon</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($strenghts as $index => $item)
                                            <tr>
                                                <td>{{ $strenghts->firstItem() + $index }}</td>
                                                <td><i class="{{ $item->icon }}"></i></td>
                                                <td>{{ $item->title }}</td>
                                                <td>{{ Str::limit(strip_tags($item->description), 50, '...') }}</td>
                                                <td>
                                                    <a href="/admin/portofolio/keunggulan/{{ $portfolio->id }}/edit/{{ $item->id }}"
                                                        type="button"
                                                        class="btn btn-success rounded-circle btn-edit mb-2 mb-lg-0"
                                                        data-id="{{ $item->id }}" data-icon="{{ $item->icon }}"
                                                        data-title="{{ $item->title }}"
                                                        data-description="{{ $item->description }}"><i
                                                            class="fas fa-edit"></i></a>
                                                    <form
                                                        action="/admin/portofolio/keunggulan/delete/{{ $item->id }}"
                                                        method="POST" style="display: inline;"
                                                        id="deleteForm-{{ $item->id }}">
                                                        @csrf
                                                        <button type="button" class="btn btn-danger rounded-circle"
                                                            onclick="confirmDelete({{ $item->id }})"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Tidak ada keunggulan
                                                    portofolio
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $strenghts->firstItem() }} -
                                        {{ $strenghts->lastItem() }} dari
                                        {{ $strenghts->total() }} data
                                    </div>
                                    <div>
                                        {{ $strenghts->onEachSide(1)->links('pagination::bootstrap-5') }}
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
                    title: 'Apakah kamu yakin?',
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

            const modalElement = document.getElementById('inlineForm');

            modalElement.addEventListener('hidden.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.getElementById('formTambah').reset();
            });
        </script>
    @endsection
</x-layout-admin>
