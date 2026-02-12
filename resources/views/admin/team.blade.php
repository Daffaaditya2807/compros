<x-layout-admin>
    @section('heading', 'Team')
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
                            <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"><i
                                    class="fa fa-add"></i>
                                Tambah Tim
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
                        <div class="card-body">
                            <div class="table-responsive" id="data-banner">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($teams as $index => $item)
                                            <tr>
                                                <td>{{ $teams->firstItem() + $index }}</td>
                                                <td><img src="{{ asset('storage/' . $item->image_url) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 150px; width: 150px; object-fit: contain;"></td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->position }}</td>
                                                <td>
                                                    <a type="button"
                                                        class="btn btn-success rounded-circle btn-edit mb-2 mb-md-0"
                                                        data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                                        data-position="{{ $item->position }}"
                                                        data-image-url="{{ asset('storage/' . $item->image_url) }}"><i
                                                            class="fas fa-edit"></i></a>
                                                    <form action="/admin/tim/delete/{{ $item->id }}" method="POST"
                                                        style="display: inline;" id="deleteForm-{{ $item->id }}">
                                                        @csrf
                                                        <button type="button" class="btn btn-danger rounded-circle"
                                                            onclick="confirmDelete({{ $item->id }})"><i
                                                                class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Tidak ada tim
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $teams->firstItem() }} - {{ $teams->lastItem() }} dari
                                        {{ $teams->total() }} data
                                    </div>
                                    <div>
                                        {{ $teams->onEachSide(1)->links('pagination::bootstrap-5') }}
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
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel33">Tambah Team</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data"
                    id="formTambahFoto">
                    @csrf
                    <input type="hidden" name="id" id="teamId">
                    <div class="modal-body">
                        <label for="email" class="mb-2">Foto&nbsp;<span class="text-danger">*</span></label>
                        <div class="d-flex justify-content-center">
                            <img id="previewFoto" class="img-thumbnail mb-2 d-none"
                                style="width: 100%; object-fit: contain;">
                        </div>
                        <input type="file" name="foto" class="image-preview-filepond">
                        <label for="email">Nama&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="name" name="name" type="text" placeholder="Masukkan Nama"
                                class="form-control">
                        </div>
                        <label for="email">Jabatan&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="position" name="position" type="text" placeholder="Masukkan Jabatan"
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
        <script src="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}">
        </script>
        <script src="{{ asset('assets/extensions/filepond/filepond.js') }}"></script>
        <script src="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/sweetalert2.js') }}"></script>
        <script>
            document.getElementById("formTambahFoto").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formTambahFoto");
                const formData = new FormData(form);
                const id = document.getElementById("teamId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/tim/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                const fileInput = document.querySelector('input[name="foto"]');
                const file = fileInput?.files?.[0];
                const name = form.querySelector('#name').value.trim();
                const position = form.querySelector('#position').value.trim();

                let errors = [];
                if (!isEdit && !file) {
                    errors.push("Foto wajib diunggah.");
                } else if (file) {
                    const maxSize = 3 * 1024 * 1024;
                    if (file.size > maxSize) {
                        errors.push("Ukuran foto maksimal 3MB.");
                    }
                }
                if (!name) errors.push("Nama tim wajib diisi");
                if (!position) errors.push("Jabatan tim wajib diisi");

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
                    .then(response => response.json())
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
                const form = document.getElementById('formTambahFoto');
                form.reset();
                form.setAttribute('action', '/admin/tim/add');
                document.getElementById('teamId').value = '';
                document.getElementById('formMethod')?.remove();

                const previewImg = document.getElementById('previewFoto');
                previewImg.src = '';
                previewImg.classList.add('d-none');

                FilePond.find(document.querySelector('input[name="foto"]'))?.removeFiles();

                document.querySelector("#myModalLabel33").innerText = "Tambah Tim";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            document.querySelectorAll(".btn-edit").forEach(button => {
                button.addEventListener("click", () => {
                    const id = button.dataset.id;
                    const name = button.dataset.name;
                    const position = button.dataset.position;
                    const imageUrl = button.dataset.imageUrl;

                    document.querySelector('#teamId').value = id;
                    document.querySelector('#name').value = name;
                    document.querySelector('#position').value = position;

                    const previewImg = document.getElementById('previewFoto');
                    previewImg.src = imageUrl;
                    previewImg.classList.remove('d-none');

                    document.querySelector("#myModalLabel33").innerText = "Edit Foto";

                    const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                    modal.show();
                });
            });

            const modalElement = document.getElementById('inlineForm');

            modalElement.addEventListener('hidden.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                pondInstance.removeFiles();
                document.getElementById('previewFoto').classList.add('d-none');
                document.getElementById('formTambahFoto').reset();
            });

            function confirmDelete(id) {
                Swal.fire({
                    title: 'Apakah kamu yakin?',
                    text: "Data ini akan dihapus permanen",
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

            FilePond.registerPlugin(
                FilePondPluginImagePreview,
            )

            const pondInput = document.querySelector(".image-preview-filepond");
            const pondInstance = FilePond.create(pondInput, {
                credits: null,
                allowImagePreview: true,
                allowImageFilter: false,
                allowImageExifOrientation: false,
                allowImageCrop: false,
                acceptedFileTypes: ["image/png", "image/jpg", "image/jpeg"],
                fileValidateTypeDetectType: (source, type) =>
                    new Promise((resolve, reject) => {
                        resolve(type)
                    }),
                storeAsFile: true,
            });
        </script>
    @endsection
</x-layout-admin>
