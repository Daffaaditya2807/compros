<x-layout-admin>
    @section('heading', 'Galeri')
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div
                            class="card-header d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                            <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"
                                data-bs-target="#inlineForm"><i class="fa fa-add"></i>
                                Tambah Foto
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
                                            <th>Judul</th>
                                            <th>Foto</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($galeries as $index => $item)
                                            <tr>
                                                <td>{{ $galeries->firstItem() + $index }}</td>
                                                <td>{{ $item->title }}</td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->image_url) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 150px; width: 150px; object-fit: contain;">
                                                </td>
                                                <td>
                                                    <form action="/admin/galeri/delete/{{ $item->id }}"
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
                                                <td colspan="4" class="text-center text-muted">Tidak ada foto</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $galeries->firstItem() }} -
                                        {{ $galeries->lastItem() }} dari
                                        {{ $galeries->total() }} data
                                    </div>
                                    <div>
                                        {{ $galeries->onEachSide(1)->links('pagination::bootstrap-5') }}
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
                    <h4 class="modal-title" id="myModalLabel33">Tambah Foto</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="/admin/galeri/add" method="POST" enctype="multipart/form-data" id="formTambah">
                    @csrf
                    <div class="modal-body">
                        <label for="email">Foto&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input type="file" name="foto" class="image-preview-filepond">
                        </div>
                        <label for="email">Judul Foto&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="title" name="title" type="text" placeholder="Masukkan Judul Foto"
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
            document.getElementById("formTambah").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formTambah");
                const formData = new FormData(form);
                const fileInput = document.querySelector('input[name="foto"]');
                const file = fileInput?.files?.[0];
                const title = form.querySelector('#title').value.trim();

                let errors = [];
                if (!file) {
                    errors.push("Foto harus diunggah");
                } else if (file) {
                    const maxSize = 3 * 1024 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                    if (file.size > maxSize) {
                        errors.push("Ukuran foto maksimal 3MB.");
                    }

                    if (!allowedTypes.includes(file.type)) {
                        errors.push("Format file harus JPG, JPEG, PNG, atau WEBP.");
                    }
                }

                if (!title) {
                    errors.push("Judul foto wajib diisi");
                } else if (title.length > 255) {
                    errors.push("Judul foto tidak boleh lebih dari 255 karakter");
                }

                if (errors.length > 0) {
                    Swal.fire({
                        icon: "error",
                        title: "Validasi Gagal",
                        html: errors.join("<br>"),
                    });
                    return;
                }

                fetch(form.action, {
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

            const modalElement = document.getElementById('inlineForm');

            modalElement.addEventListener('hidden.bs.modal', () => {
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                pondInstance.removeFiles();
                document.getElementById('formTambah').reset();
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
