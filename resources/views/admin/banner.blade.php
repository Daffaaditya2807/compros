<x-layout-admin>
    @section('heading', 'Banner Halaman')
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"
                                data-bs-target="#inlineForm"><i class="fa fa-add"></i>
                                Tambah Banner
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive" id="data-banner">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Judul</th>
                                            <th>Halaman</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($banners as $index => $item)
                                            <tr>

                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->image_url) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 150px; width: 150px; object-fit: contain;">
                                                </td>
                                                <td>{{ $item->title }}</td>
                                                <td>{{ $item->page }}</td>
                                                <td>
                                                    <a type="button" class="btn btn-success rounded-circle btn-edit"
                                                        data-id="{{ $item->id }}" data-title="{{ $item->title }}"
                                                        data-page="{{ $item->page }}"
                                                        data-image-url="{{ asset('storage/' . $item->image_url) }}"><i
                                                            class="fas fa-edit"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Tidak ada banner
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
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
                    <h4 class="modal-title" id="myModalLabel33">Tambah Foto</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data"
                    id="formTambahBanner">
                    @csrf
                    <input type="hidden" name="id" id="bannerId">
                    <div class="modal-body">
                        <label for="email" class="mb-2">Foto&nbsp;<span class="text-danger">*</span></label>
                        <div class="d-flex justify-content-center">
                            <img id="previewBanner" class="img-thumbnail mb-2"
                                style="width: 100%; object-fit: contain;">
                        </div>
                        <div class="form-group">
                            <input type="file" name="banner" class="image-preview-filepond">
                        </div>
                        <label for="email" class="mb-2">Pilih Halaman&nbsp;<span
                                class="text-danger">*</span></label>
                        <fieldset class="form-group">
                            <select class="form-select" id="selectPage" name="page">
                                <option value="" selected>Pilih Halaman</option>
                                <option value="Home">Home</option>
                                <option value="Tentang Kami">Tentang Kami</option>
                                <option value="Produk">Produk</option>
                                <option value="Portofolio">Portofolio</option>
                                <option value="Artikel">Artikel</option>
                                <option value="Kontak">Kontak</option>
                            </select>
                        </fieldset>
                        <label for="email" class="mb-2">Judul Halaman&nbsp;<span
                                class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="title" type="text" placeholder="Masukkan Judul Halaman"
                                class="form-control" name="title">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Close</span>
                        </button>
                        <button type="submit" id="btnSimpan" class="btn btn-primary ms-1">
                            <i class="bx bx-check d-block d-sm-none"></i>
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
            document.getElementById("formTambahBanner").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formTambahBanner");
                const formData = new FormData(form);
                const id = document.getElementById("bannerId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/banner/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                // Validasi manual sebelum submit
                const fileInput = document.querySelector('input[name="banner"]');
                const file = fileInput?.files?.[0];
                const page = form.querySelector('#selectPage').value;
                const title = form.querySelector('#title').value.trim();

                let errors = [];
                if (!isEdit && !file) {
                    errors.push("Foto wajib diunggah.");
                } else if (file) {
                    const maxSize = 3 * 1024 * 1024; // 3MB dalam byte
                    if (file.size > maxSize) {
                        errors.push("Ukuran foto maksimal 3MB.");
                    }
                }
                if (!page) errors.push("Pilih halaman");
                if (!title) errors.push("Judul halaman wajib diisi");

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
                const form = document.getElementById('formTambahBanner');
                form.reset();
                form.setAttribute('action', '/admin/banner/add');
                document.getElementById('bannerId').value = '';
                document.getElementById('formMethod')?.remove(); // jika ada hidden method

                // Sembunyikan preview
                const previewImg = document.getElementById('previewBanner');
                previewImg.src = '';
                previewImg.classList.add('d-none');

                // Kosongkan FilePond jika ada
                FilePond.find(document.querySelector('input[name="banner"]'))?.removeFiles();

                document.querySelector("#myModalLabel33").innerText = "Tambah Foto";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            document.querySelectorAll(".btn-edit").forEach(button => {
                button.addEventListener("click", () => {
                    const id = button.dataset.id;
                    const title = button.dataset.title;
                    const page = button.dataset.page;
                    const imageUrl = button.dataset.imageUrl;

                    document.querySelector('#bannerId').value = id;
                    document.querySelector('#title').value = title;
                    document.querySelector('#selectPage').value = page;

                    const previewImg = document.getElementById('previewBanner');
                    previewImg.src = imageUrl;
                    previewImg.classList.remove('d-none');

                    document.querySelector("#myModalLabel33").innerText = "Edit Foto";

                    const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                    modal.show();
                });
            });

            const modalElement = document.getElementById('inlineForm');

            modalElement.addEventListener('hidden.bs.modal', () => {
                // Bersihkan backdrop jika tertinggal
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';

                // Tambahan: reset FilePond & preview juga bisa di sini
                pondInstance.removeFiles();
                document.getElementById('previewBanner').classList.add('d-none');
                document.getElementById('formTambahBanner').reset();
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
                        // Do custom type detection here and return with promise
                        resolve(type)
                    }),
                storeAsFile: true,
            });
        </script>
    @endsection
</x-layout-admin>
