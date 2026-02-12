<x-layout-admin>
    @section('heading', 'Fitur Produk')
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
                        <div class="card-header">
                            <h4>{{ $product->name }}</h4>
                            <div
                                class="d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                                <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"><i
                                        class="fa fa-add"></i>
                                    Tambah Fitur
                                </button>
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
                                            <th>Fitur</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($features as $index => $item)
                                            <tr>
                                                <td>{{ $features->firstItem() + $index }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td>
                                                    <a type="button" class="btn btn-success rounded-circle btn-edit"
                                                        data-id="{{ $item->id }}" data-name="{{ $item->name }}"><i
                                                            class="fas fa-edit"></i></a>
                                                    <a href="/admin/produk/fitur/spesifikasi/{{ $item->id }}"
                                                        class="btn btn-info rounded-circle" data-id=""><i
                                                            class="fas fa-list"></i></a>
                                                    <form action="/admin/produk/fitur/delete/{{ $item->id }}"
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
                                                <td colspan="4" class="text-center text-muted">Tidak ada fitur
                                                    produk
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $features->firstItem() }} -
                                        {{ $features->lastItem() }} dari
                                        {{ $features->total() }} data
                                    </div>
                                    <div>
                                        {{ $features->onEachSide(1)->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Tambah Fitur</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="" method="POST" id="formTambah">
                    @csrf
                    <input type="hidden" name="product_id" id="productId" value="{{ $product->id }}">
                    <input type="hidden" name="id" id="featureId">
                    <div class="modal-body">
                        <label for="email" class="mb-2">Nama Fitur</label>
                        <div class="form-group">
                            <input id="name" name="name" type="text" placeholder="Masukkan Nama Fitur"
                                class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Close</span>
                        </button>
                        <button type="submit" id="btnSimpan" class="btn btn-primary ms-1">
                            <span class="d-block">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @section('myScript')
        <script src="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/sweetalert2.js') }}"></script>
        <script>
            document.getElementById("formTambah").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formTambah");
                const formData = new FormData(form);
                const id = document.getElementById("featureId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/produk/fitur/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                const name = form.querySelector('#name').value;

                let errors = [];
                if (!name) {
                    errors.push("Nama fitur wajib diisi");
                } else if (name.length > 255) {
                    errors.push("Nama fitur tidak boleh lebih dari 255 karakter");
                }

                if (errors.length > 0) {
                    Swal.fire({
                        icon: "error",
                        title: "Validasi Gagal",
                        html: errors.join("<br>"),
                    });
                    return;
                }
                // Kirim form ke backend
                fetch(url, {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                        }
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            throw data;
                        }
                        return data;
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: "success",
                                title: "Berhasil",
                                text: data.message,
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire("Gagal", data.message || "Terjadi kesalahan saat menyimpan data", "error");
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        Swal.fire("Error", "Terjadi kesalahan server", "error");
                    });
            });

            document.querySelector('.btn-tambah').addEventListener('click', () => {
                const form = document.getElementById('formTambah');
                form.reset();
                form.setAttribute('action', '/admin/produk/fitur/add');
                document.getElementById('featureId').value = '';
                document.getElementById('formMethod')?.remove();

                document.querySelector("#myModalLabel33").innerText = "Tambah Fitur";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            document.querySelectorAll(".btn-edit").forEach(button => {
                button.addEventListener("click", () => {
                    const id = button.dataset.id;
                    const name = button.dataset.name;

                    // Isi nilai ke dalam modal
                    document.querySelector('#featureId').value = id;
                    document.querySelector('#name').value = name;

                    document.querySelector("#myModalLabel33").innerText = "Edit Fitur";

                    const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                    modal.show();
                });
            });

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
