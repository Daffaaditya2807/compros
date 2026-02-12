<x-layout-admin>
    @section('heading', 'Tag Artikel')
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
                            <h4>{{ $article->title }}</h4>
                            <div
                                class="d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                                <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"
                                    data-article-id="{{ $article->id }}"><i class="fa fa-add"></i>
                                    Tambah Tag
                                </button>
                                <form action="">
                                    <div class="input-group">
                                        <span class="input-group-text align-items-start" id="basic-addon1"><i
                                                class="bi bi-search"></i></span>
                                        <input type="text" name="q" class="form-control" placeholder="Cari Tag"
                                            aria-label="Cari Tag" aria-describedby="button-addon2"
                                            value="{{ $_GET['q'] ?? '' }}">
                                        <button class="btn btn-outline-secondary" type="button"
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
                                            <th>Tag</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pivots as $index => $item)
                                            <tr>
                                                <td>{{ $pivots->firstItem() + $index }}</td>
                                                <td>{{ $item->tag->name }}</td>
                                                <td>
                                                    <form action="/admin/artikel/tag/delete/{{ $item->id }}"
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
                                                <td colspan="5" class="text-center text-muted">Tidak ada sub
                                                    sub-kategori
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-12 d-flex justify-content-end">
                                    {{ $pivots->links('pagination::bootstrap-5') }}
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
                    <h4 class="modal-title" id="myModalLabel33">Tambah Tag</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="/admin/artikel/tag/add" method="POST" id="formTambah">
                    @csrf
                    <input type="hidden" name="article_id" id="articleId" value="{{ $article->id }}">
                    <div class="modal-body">
                        <label for="email" class="mb-2">Nama Tag&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="name" name="name" placeholder="Masukkan Nama Tag" class="form-control">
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
                const articleId = form.querySelector('#articleId').value;
                const name = form.querySelector('#name').value.trim();

                const url = form.getAttribute("action");

                let errors = [];
                if (!name) {
                    errors.push("Nama Tag harus diisi");
                } else if (name.length > 255) {
                    errors.push("Nama Tag tidak boleh lebih dari 255 karakter");
                } else if (name.length < 3) {
                    errors.push("Nama Tag harus lebih dari 3 karakter");
                }

                if (errors.length > 0) {
                    Swal.fire({
                        icon: "error",
                        title: "Validasi Gagal",
                        html: errors.join("<br>"),
                    });
                    return;
                }

                console.log(url);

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
                        console.log(error.response.data);
                        Swal.fire("Error", "Terjadi kesalahan server", "error");
                    });
            });

            document.querySelector('.btn-tambah').addEventListener('click', () => {
                const form = document.getElementById('formTambah');
                form.reset();
                form.setAttribute('action', '/admin/artikel/tag/add');
                document.getElementById('formMethod')?.remove();

                document.querySelector("#myModalLabel33").innerText = "Tambah Tag";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            // document.querySelectorAll(".btn-edit").forEach(button => {
            //     button.addEventListener("click", () => {
            //         const id = button.dataset.id;
            //         const name = button.dataset.name;

            //         document.querySelector('#tagId').value = id;
            //         document.querySelector('#name').value = name;

            //         document.querySelector("#myModalLabel33").innerText = "Edit Tag";

            //         const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
            //         modal.show();
            //     });
            // });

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
                pondInstance.removeFiles();
                document.getElementById('previewFoto').classList.add('d-none');
                document.getElementById('formTambah').reset();
            });
        </script>
    @endsection
</x-layout-admin>
