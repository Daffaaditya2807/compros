<x-layout-admin>
    @section('heading', 'Sub Kategori Produk')
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div
                            class="card-header d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                            <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"><i
                                    class="fa fa-add"></i>
                                Tambah Sub Kategori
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
                                            <th>Sub Kategori</th>
                                            <th>Kategori</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($productSubCategories as $index => $item)
                                            <tr>
                                                <td>{{ $productSubCategories->firstItem() + $index }}</td>
                                                <td>
                                                    @if ($item->image_url != null)
                                                        <img src="{{ asset('storage/' . $item->image_url) }}"
                                                            class="img-thumbnail mb-2"
                                                            style="height: 150px; width: 150px; object-fit: contain;">
                                                    @else
                                                        Tidak Ada Foto
                                                    @endif
                                                </td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->category->name }}</td>
                                                <td>
                                                    <a type="button"
                                                        class="btn btn-success rounded-circle mt-1 btn-edit"
                                                        data-id="{{ $item->id }}"
                                                        data-category-id="{{ $item->category_id }}"
                                                        data-name="{{ $item->name }}"
                                                        data-image-url="{{ asset('storage/' . $item->image_url) }}"><i
                                                            class="fas fa-edit"></i></a>
                                                    <form action="/admin/produk/sub-kategori/delete/{{ $item->id }}"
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
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $productSubCategories->firstItem() }} -
                                        {{ $productSubCategories->lastItem() }} dari
                                        {{ $productSubCategories->total() }} data
                                    </div>
                                    <div>
                                        {{ $productSubCategories->onEachSide(1)->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="modal fade text-left vh-100" id="inlineForm" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel33" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel33">Tambah Sub Kategori</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <i data-feather="x"></i>
                        </button>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data" id="formTambah">
                        @csrf
                        <input type="hidden" name="id" id="subKategoriId">
                        <div class="modal-body">
                            <label for="email" class="mb-2">Foto</label>
                            <div class="d-flex justify-content-center">
                                <img id="previewFoto" class="img-thumbnail mb-2 d-none"
                                    style="width: 100%; object-fit: contain;">
                            </div>
                            <input type="file" name="foto" class="image-preview-filepond">
                            <label for="email" class="mb-2">Pilih Kategori&nbsp;<span
                                    class="text-danger">*</span></label>
                            <div class="form-group">
                                <select class="form-select" name="categoryId" id="categoryId">
                                    <option value="" selected disabled>Pilih Kategori</option>
                                    @foreach ($productCategories as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label for="email" class="mb-2">Sub Kategori&nbsp;<span
                                    class="text-danger">*</span></label>
                            <div class="form-group">
                                <input id="name" name="name" placeholder="Masukkan Nama Sub Kategori"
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
    </div>
    @section('myScript')
        <script src="{{ asset('assets/extensions/choices.js/public/assets/scripts/choices.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/form-element-select.js') }}"></script>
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
                const id = document.getElementById("subKategoriId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/produk/sub-kategori/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                const fileInput = document.querySelector('input[name="foto"]');
                const file = fileInput?.files?.[0];
                const subKategori = form.querySelector('#name').value.trim();
                const categoryId = form.querySelector('#categoryId').value;

                let errors = [];
                if (file) {
                    const maxSize = 3 * 1024 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    if (file.size > maxSize) {
                        errors.push("Ukuran foto maksimal 3MB.");
                    }

                    if (!allowedTypes.includes(file.type)) {
                        errors.push("Format file harus JPG, JPEG, PNG, atau GIF.");
                    }
                }
                if (!categoryId) errors.push("Sub Kategori wajib dipilih");
                if (!subKategori) errors.push("Kategori wajib diisi");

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
                        console.log(error.response.data);
                        Swal.fire("Error", "Terjadi kesalahan server", "error");
                    });
            });

            document.querySelector('.btn-tambah').addEventListener('click', () => {
                const form = document.getElementById('formTambah');
                form.reset();
                form.setAttribute('action', '/admin/produk/sub-kategori/add');
                document.getElementById('subKategoriId').value = '';
                document.getElementById('formMethod')?.remove();

                const previewImg = document.getElementById('previewFoto');
                previewImg.src = '';
                previewImg.classList.add('d-none');

                document.querySelector("#myModalLabel33").innerText = "Tambah Sub Kategori";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            document.querySelectorAll(".btn-edit").forEach(button => {
                button.addEventListener("click", () => {
                    const id = button.dataset.id;
                    const name = button.dataset.name;
                    const imageUrl = button.dataset.imageUrl;
                    const categoryId = button.dataset.categoryId;

                    document.querySelector('#subKategoriId').value = id;
                    document.querySelector('#name').value = name;
                    document.querySelector('#categoryId').value = categoryId;

                    const previewImg = document.getElementById('previewFoto');
                    if (imageUrl != null) {
                        previewImg.src = imageUrl;
                        previewImg.classList.remove('d-none');
                    }

                    document.querySelector("#myModalLabel33").innerText = "Edit Sub Kategori";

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
                pondInstance.removeFiles();
                document.getElementById('previewFoto').classList.add('d-none');
                document.getElementById('formTambah').reset();
            });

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
