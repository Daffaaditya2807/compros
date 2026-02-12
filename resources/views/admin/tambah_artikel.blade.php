<x-layout-admin>
    @if ($detailArticle)
        @section('heading', 'Edit Artikel')
    @else
        @section('heading', 'Tambah Artikel')
    @endif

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
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <form action="/admin/artikel/tambah-artikel/add" method="POST" enctype="multipart/form-data"
                        id="formArticle">
                        @csrf
                        <input type="hidden" name="id" id="articleId"
                            value="{{ $detailArticle != null ? $detailArticle->id : '' }}">
                        <input type="hidden" name="oldFoto"
                            value="{{ $detailArticle != null ? $detailArticle->image_url : '' }}">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="basicInput" class="mb-2">Foto Artikel&nbsp;<span
                                                    class="text-danger">*</span></label>
                                            <div class="d-flex justify-content-center">
                                                @if ($detailArticle != null)
                                                    <img src="{{ asset('storage/' . $detailArticle->image_url) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 250px; width: 250px; object-fit: contain;">
                                                @endif
                                            </div>
                                            <input type="file" class="image-preview-filepond" name="foto">
                                            <span style="color: red;" class="error-message" id="error-foto"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Judul&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control"
                                        id="basicInput" placeholder="Masukkan Judul Artikel"
                                        value="{{ $detailArticle != null ? $detailArticle->title : old('title') }}">
                                    <span style="color: red;" class="error-message" id="error-title"></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="email-id-column" class="mb-2">Deskripsi&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <textarea type="text" name="description" id="description" class="form-control summernote">
                                        {{ $detailArticle != null ? $detailArticle->description : old('description') }}
                                    </textarea>
                                    <span style="color: red;" class="error-message" id="error-description"></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Keywords&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="keywords" id="keywords" class="form-control"
                                        id="basicInput" placeholder="Masukkan Keywords"
                                        value="{{ $detailArticle != null ? $detailArticle->keywords : old('keywords') }}">
                                    <span style="color: red;" class="error-message" id="error-keywords"></span>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1" id="btnSimpan">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
    @section('myScript')
        <script src="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}">
        </script>
        <script src="{{ asset('assets/extensions/filepond/filepond.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/filepond.js') }}"></script>
        <script src="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/sweetalert2.js') }}"></script>
        <script>
            document.getElementById("formArticle").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formArticle");
                const formData = new FormData(form);
                const id = document.getElementById("articleId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/artikel/edit-artikel/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                let hasError = false;

                const fileInput = document.querySelector('input[name="foto"]');
                const file = fileInput?.files?.[0];
                const fileError = document.getElementById("error-foto");
                fileError.innerText = "";

                if (!isEdit && !file) {
                    fileError.innerText = "File harus diunggah";
                    hasError = true;
                } else if (file) {
                    const maxSize = 3 * 1024 * 1024;
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

                    if (file.size > maxSize) {
                        fileError.innerText = "Ukuran file maksimal 3MB";
                        hasError = true;
                    }

                    if (!allowedTypes.includes(file.type)) {
                        fileError.innerText = "Format file harus JPG, JPEG, PNG, atau WEBP";
                        hasError = true;
                    }
                }

                const title = form.querySelector('#title').value;
                const titleError = document.getElementById("error-title");
                titleError.innerText = "";
                if (!title) {
                    titleError.innerText = "Judul artikel harus diisi.";
                    hasError = true;
                } else if (title.length > 255) {
                    titleError.innerText = "Judul artikel tidak boleh lebih dari 255 karakter";
                    hasError = true;
                }

                const rawDescription = $('#description').summernote('code');
                const descriptionError = document.getElementById("error-description");
                descriptionError.innerText = "";
                const plainDescription = $('<div>').html(rawDescription).text().trim();
                if (!plainDescription) {
                    descriptionError.innerText = "Deskripsi harus diisi";
                    hasError = true;
                }

                const keywords = form.querySelector('#keywords').value;
                const keywordsError = document.getElementById("error-keywords");
                keywordsError.innerText = "";
                if (!keywords) {
                    keywordsError.innerText = "Keyword harus diisi setidaknya satu";
                    hasError = true;
                }

                if (hasError) return;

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
                                window.location.href = "{{ route('article.index') }}";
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
        </script>
        <script>
            $('.summernote').summernote({
                tabsize: 2,
                height: 200,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
            });
        </script>
    @endsection
</x-layout-admin>
