<x-layout-admin>
    @section('heading', 'List Spesifikasi')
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
                            <h4>{{ $feature->name }}</h4>
                            <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"><i
                                    class="fa fa-add"></i>
                                Tambah Spesifikasi
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" id="data-banner">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Spesfikasi</th>
                                            <th>Deskripsi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($featureSpecifications as $index => $item)
                                            <tr>
                                                <td>{{ $featureSpecifications->firstItem() + $index }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->description }}</td>
                                                <td>
                                                    <a type="button" class="btn btn-success rounded-circle btn-edit"
                                                        data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                                        data-description="{{ $item->description }}"><i
                                                            class="fas fa-edit"></i></a>
                                                    <form
                                                        action="/admin/produk/fitur/spesifikasi/delete/{{ $item->id }}"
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
                                                <td colspan="4" class="text-center text-muted">Tidak ada spesifikasi
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $featureSpecifications->firstItem() }} -
                                        {{ $featureSpecifications->lastItem() }} dari
                                        {{ $featureSpecifications->total() }} data
                                    </div>
                                    <div>
                                        {{ $featureSpecifications->onEachSide(1)->links('pagination::bootstrap-5') }}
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
                    <h4 class="modal-title" id="myModalLabel33">Tambah List Spesifikasi</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="" method="POST" id="formTambah">
                    @csrf
                    <input type="hidden" name="product_feature_id" id="productFeatureId" value="{{ $feature->id }}">
                    <input type="hidden" name="id" id="specificationId">
                    <div class="modal-body">
                        <label for="email" class="mb-2">Spesfikasi</label>
                        <div class="form-group">
                            <input id="name" name="name" type="text" placeholder="Masukkan Spesifikasi"
                                class="form-control">
                        </div>
                        <label for="email" class="mb-2">Deskripsi</label>
                        <div class="form-group">
                            <input id="description" name="description" type="text"
                                placeholder="Masukkan Deskripsi Spesifikasi" class="form-control">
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
                const id = document.getElementById("specificationId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/produk/fitur/spesifikasi/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                const name = form.querySelector('#name').value;
                const description = form.querySelector('#description').value;

                let errors = [];
                if (!name) {
                    errors.push("Nama spesifikasi wajib diisi");
                } else if (name.length > 255) {
                    errors.push("Nama spesifikasi tidak boleh lebih dari 255 karakter");
                }

                if (!description) {
                    errors.push("Deskripsi wajib diisi");
                } else if (description.length > 255) {
                    errors.push("Deskripsi tidak boleh lebih dari 255 karakter");
                }

                if (errors.length > 0) {
                    Swal.fire({
                        icon: "error",
                        title: "Validasi Gagal",
                        html: errors.join("<br>"),
                    });
                    return;
                }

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
                form.setAttribute('action', '/admin/produk/fitur/spesifikasi/add');
                document.getElementById('specificationId').value = '';
                document.getElementById('formMethod')?.remove();

                document.querySelector("#myModalLabel33").innerText = "Tambah Spesifikasi";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            document.querySelectorAll(".btn-edit").forEach(button => {
                button.addEventListener("click", () => {
                    const id = button.dataset.id;
                    const name = button.dataset.name;
                    const description = button.dataset.description;

                    document.querySelector('#specificationId').value = id;
                    document.querySelector('#name').value = name;
                    document.querySelector('#description').value = description;

                    document.querySelector("#myModalLabel33").innerText = "Edit Spesifikasi";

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
