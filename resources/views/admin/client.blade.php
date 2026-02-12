<x-layout-admin>
    @section('heading', 'Klien')
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div
                            class="card-header d-flex flex-column flex-md-row justify-content-start justify-content-md-between">
                            <button class="btn icon icon-left btn-success btn-tambah" data-bs-toggle="modal"><i
                                    class="fa fa-add"></i>
                                Tambah Klien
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
                                            <th>Logo</th>
                                            <th>Klien</th>
                                            <th>Foto</th>
                                            <th>PIC</th>
                                            <th>Feedback</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($clients as $index => $item)
                                            <tr>
                                                <td>{{ $clients->firstItem() + $index }}</td>
                                                <td>
                                                    <img src="{{ asset('storage/' . $item->image_client) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 150px; width: 150px; object-fit: contain;">
                                                </td>
                                                <td>{{ $item->company_name }}</td>
                                                <td>
                                                    @if ($item->image_pic != null)
                                                        <img src="{{ asset('storage/' . $item->image_pic) }}"
                                                            class="img-thumbnail mb-2"
                                                            style="height: 150px; width: 150px; object-fit: contain;">
                                                    @else
                                                        Tidak ada foto
                                                    @endif

                                                </td>
                                                <td>{{ $item->pic_name ?? 'Tidak ada nama pic' }}</td>
                                                <td>{{ $item->feedback }}</td>
                                                <td>
                                                    <a type="button"
                                                        class="btn btn-success rounded-circle mt-1 btn-edit"
                                                        data-id="{{ $item->id }}"
                                                        data-company-name="{{ $item->company_name }}"
                                                        data-image-client="{{ asset('storage/' . $item->image_client) }}"
                                                        data-pic-name="{{ $item->pic_name }}"
                                                        data-image-pic="{{ asset('storage/' . $item->image_pic) }}"
                                                        data-feedback="{{ $item->feedback }}"><i
                                                            class="fas fa-edit"></i></a>
                                                    <form action="/admin/klien/delete/{{ $item->id }}"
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
                                                <td colspan="7" class="text-center text-muted">Tidak ada klien
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{-- 🔽 Tambahkan Pagination di sini --}}
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        Menampilkan {{ $clients->firstItem() }} -
                                        {{ $clients->lastItem() }} dari
                                        {{ $clients->total() }} data
                                    </div>
                                    <div>
                                        {{ $clients->onEachSide(1)->links('pagination::bootstrap-5') }}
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
                    <h4 class="modal-title" id="myModalLabel33">Tambah Foto</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="" method="POST" enctype="multipart/form-data" id="formTambah">
                    @csrf
                    <input type="hidden" name="id" id="clientId">
                    <div class="modal-body">
                        <label for="email" class="mb-2">Logo Klien atau Perusahaan&nbsp;<span
                                class="text-danger">*</span></label>
                        <div class="d-flex justify-content-center">
                            <img id="previewLogo" class="img-thumbnail mb-2" style="width: 100%; object-fit: contain;">
                        </div>
                        <div class="form-group">
                            <input type="file" name="foto_company" class="image-preview-filepond">
                        </div>
                        <label for="email" class="mb-2">Nama Klien&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="companyName" name="company_name" type="text"
                                placeholder="Masukkan nama klien atau perusahaan" class="form-control">
                        </div>
                        <label for="email" class="mb-2">Foto PIC</label>
                        <div class="d-flex justify-content-center">
                            <img id="previewFoto" class="img-thumbnail mb-2 d-none"
                                style="width: 100%; object-fit: contain;">
                        </div>
                        <div class="form-group">
                            <input type="file" name="foto_pic" class="image-preview-fileponds">
                        </div>
                        <label for="email" class="mb-2">Nama PIC</label>
                        <div class="form-group">
                            <input id="picName" name="pic_name" type="text"
                                placeholder="Masukkan nama pic klien atau perusahaan" class="form-control">
                        </div>
                        <label for="email" class="mb-2">Feedback&nbsp;<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <input id="feedback" name="feedback" type="text"
                                placeholder="Masukkan feedback klien" class="form-control">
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
                const id = document.getElementById("clientId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/klien/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                const fileInputCompany = document.querySelector('input[name="foto_company"]');
                const fileCompany = fileInputCompany?.files?.[0];
                const fileInputPic = document.querySelector('input[name="foto_pic"]');
                const filePic = fileInputPic?.files?.[0];
                const companyName = form.querySelector('#companyName').value.trim();
                const picName = form.querySelector('#picName').value.trim();
                const feedback = form.querySelector('#feedback').value.trim();

                let errors = [];
                if (!companyName) {
                    errors.push("Nama klien wajib dipilih");
                } else if (companyName.length > 255) {
                    errors.push("Nama klien tidak boleh lebih dari 255 karakter");
                }

                if (!isEdit && !fileCompany) {
                    errors.push("Logo klien atau perusahaan wajib diunggah");
                } else if (fileCompany) {
                    const maxSize = 3 * 1024 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    if (fileCompany.size > maxSize) {
                        errors.push("Ukuran foto maksimal 3MB.");
                    }
                    if (!allowedTypes.includes(fileCompany.type)) {
                        errors.push("Format file harus JPG, JPEG, PNG, atau GIF.");
                    }
                }

                // if (!isEdit && !filePic) {
                //     errors.push("Foto pic wajib diunggah");
                // } else
                if (filePic) {
                    const maxSize = 3 * 1024 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    if (filePic.size > maxSize) {
                        errors.push("Ukuran foto maksimal 3MB.");
                    }
                    if (!allowedTypes.includes(filePic.type)) {
                        errors.push("Format file harus JPG, JPEG, PNG, atau GIF.");
                    }
                }

                // if (!picName) {
                //     errors.push("Nama klien wajib dipilih");
                // } else
                if (picName.length > 255) {
                    errors.push("Nama pic tidak boleh lebih dari 255 karakter");
                }

                if (!feedback) errors.push("Feedback wajib diisi");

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
                        console.log(error.response.data);
                        Swal.fire("Error", "Terjadi kesalahan server", "error");
                    });
            });

            document.querySelector('.btn-tambah').addEventListener('click', () => {
                const form = document.getElementById('formTambah');
                form.reset();
                form.setAttribute('action', '/admin/klien/add');
                document.getElementById('clientId').value = '';
                document.getElementById('formMethod')?.remove();

                const previewLogo = document.getElementById('previewLogo');
                previewLogo.src = '';
                previewLogo.classList.add('d-none');

                const previewImg = document.getElementById('previewFoto');
                previewImg.src = '';
                previewImg.classList.add('d-none');

                document.querySelector("#myModalLabel33").innerText = "Tambah Klien";

                const modal = new bootstrap.Modal(document.getElementById("inlineForm"));
                modal.show();
            });

            document.querySelectorAll(".btn-edit").forEach(button => {
                button.addEventListener("click", () => {
                    const id = button.dataset.id;
                    const companyName = button.dataset.companyName;
                    const imageClient = button.dataset.imageClient;
                    const picName = button.dataset.picName;
                    const imagePic = button.dataset.imagePic;
                    const feedback = button.dataset.feedback;

                    document.querySelector('#clientId').value = id;
                    document.querySelector('#companyName').value = companyName;
                    document.querySelector('#picName').value = picName;
                    document.querySelector('#feedback').value = feedback;

                    const previewLogo = document.getElementById('previewLogo');
                    if (imageClient != null) {
                        previewLogo.src = imageClient;
                        previewLogo.classList.remove('d-none');
                    }


                    const previewImg = document.getElementById('previewFoto');
                    if (imagePic != null) {
                        previewImg.src = imagePic;
                        previewImg.classList.remove('d-none');
                    }

                    document.querySelector("#myModalLabel33").innerText = "Edit Keunggulan";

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
                document.getElementById('formTambah').reset();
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
                acceptedFileTypes: ["image/png", "image/jpg", "image/jpeg", "image/webp"],
                fileValidateTypeDetectType: (source, type) =>
                    new Promise((resolve, reject) => {
                        resolve(type)
                    }),
                storeAsFile: true,
            });

            const pondInputs = document.querySelector(".image-preview-fileponds");
            const pondInstances = FilePond.create(pondInputs, {
                credits: null,
                allowImagePreview: true,
                allowImageFilter: false,
                allowImageExifOrientation: false,
                allowImageCrop: false,
                acceptedFileTypes: ["image/png", "image/jpg", "image/jpeg", "image/webp"],
                fileValidateTypeDetectType: (source, type) =>
                    new Promise((resolve, reject) => {
                        resolve(type)
                    }),
                storeAsFile: true,
            });
        </script>
    @endsection
</x-layout-admin>
