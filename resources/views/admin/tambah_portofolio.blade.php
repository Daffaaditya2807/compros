<x-layout-admin>
    @if ($detailPortfolio)
        @section('heading', 'Edit Portofolio')
    @else
        @section('heading', 'Tambah Portofolio')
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
                    <form action="/admin/portofolio/tambah-portofolio/add" method="POST" enctype="multipart/form-data"
                        id="formPortfolio">
                        @csrf
                        <input type="hidden" name="id" id="portfolioId"
                            value="{{ $detailPortfolio != null ? $detailPortfolio->id : '' }}">
                        <input type="hidden" name="oldFoto"
                            value="{{ $detailPortfolio != null ? $detailPortfolio->image_url : '' }}">
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="basicInput" class="mb-2">Foto Portofolio&nbsp;<span
                                                    class="text-danger">*</span></label>
                                            <div class="d-flex justify-content-center">
                                                @if ($detailPortfolio != null)
                                                    <img src="{{ asset('storage/' . $detailPortfolio->image_url) }}"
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
                                    <label for="basicInput" class="mb-2">Nama Portofolio&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        id="basicInput" placeholder="Masukkan Nama Portofolio"
                                        value="{{ $detailPortfolio != null ? $detailPortfolio->name : old('name') }}">
                                    <span style="color: red;" class="error-message" id="error-name"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Kategori Portofolio&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" name="categoryId" id="categoryId">
                                        <option value="" selected disabled>Pilih Kategori</option>
                                        @foreach ($productCategories as $item)
                                            <option value="{{ $item->id }}" @selected(old('categoryId') == $item->id || (isset($detailPortfolio) && $detailPortfolio->category_id == $item->id))>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span style="color: red;" class="error-message" id="error-category"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Sub Kategori Portofolio&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" name="subCategoryId" id="subCategoryId">
                                        <option value="">Pilih Sub Kategori</option>
                                        @if (old('categoryId') || isset($detailPortfolio))
                                            @php
                                                $selectedCategoryId =
                                                    old('categoryId') ?? ($detailPortfolio->category_id ?? null);
                                                $selectedSubCategoryId =
                                                    old('subCategoryId') ?? ($detailPortfolio->sub_category_id ?? null);
                                                $subCategories = [];
                                                if ($selectedCategoryId) {
                                                    $subCategories = \App\Models\ProductSubCategory::where(
                                                        'category_id',
                                                        $selectedCategoryId,
                                                    )->get();
                                                }
                                            @endphp
                                            @foreach ($subCategories as $item)
                                                <option value="{{ $item->id }}" @selected($item->id == $selectedSubCategoryId)>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span style="color: red;" class="error-message" id="error-sub-category"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Tanggal Mulai&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="date" id="start_date" name="start_date" class="form-control"
                                        id="basicInput"
                                        value="{{ $detailPortfolio != null ? \Carbon\Carbon::parse($detailPortfolio->start_date)->format('Y-m-d') : old('start_date') }}">
                                    <span style="color: red;" class="error-message" id="error-start-date"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Tanggal Selesai&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="date" id="end_date" name="end_date" class="form-control"
                                        id="basicInput"
                                        value="{{ $detailPortfolio != null ? \Carbon\Carbon::parse($detailPortfolio->end_date)->format('Y-m-d') : old('end_date') }}">
                                    <span style="color: red;" class="error-message" id="error-end-date"></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="email-id-column" class="mb-2">Deskripsi&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <textarea type="text" name="description" id="description" class="form-control summernote">
                                        {{ $detailPortfolio != null ? $detailPortfolio->description : old('description') }}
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
                                        value="{{ $detailPortfolio != null ? $detailPortfolio->keywords : '' }}">
                                    <span style="color: red;" class="error-message" id="error-keywords"></span>
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1"
                                    id="btnSimpan">Simpan</button>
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
            let categoryId = document.querySelector('#categoryId');
            let subCategoryId = document.querySelector('#subCategoryId');

            categoryId.addEventListener('change', () => {
                $.ajax({
                    url: '/admin/get-sub-category-id/' + categoryId.value,
                    method: 'GET',
                    success: function(data) {
                        console.log(data);
                        subCategoryId.innerHTML = '';
                        const option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'Pilih Sub Kategori';
                        subCategoryId.appendChild(option);
                        data.forEach(item => {
                            const option = document.createElement('option');
                            option.value = item.id;
                            option.textContent = item.name;
                            subCategoryId.appendChild(option);
                        });
                    },
                    error: function(xhr, status, error) {
                        console.log(error.message);
                    }
                })
            })
        </script>
        <script>
            document.getElementById("formPortfolio").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formPortfolio");
                const formData = new FormData(form);
                const id = document.getElementById("portfolioId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/portofolio/edit-portofolio/update/${id}` :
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

                const name = form.querySelector('#name').value;
                const nameError = document.getElementById("error-name");
                nameError.innerText = "";
                if (!name) {
                    nameError.innerText = "Nama Produk harus diisi.";
                    hasError = true;
                } else if (name.length > 255) {
                    nameError.innerText = "Nama Produk tidak boleh lebih dari 255 karakter";
                    hasError = true;
                }

                const category = form.querySelector('#categoryId').value;
                const categoryError = document.getElementById("error-category");
                categoryError.innerText = "";
                if (!category) {
                    categoryError.innerText = "Kategori harus dipilih";
                    hasError = true;
                }

                const subCategory = form.querySelector('#subCategoryId').value;
                const subCategoryError = document.getElementById("error-sub-category");
                subCategoryError.innerText = "";
                if (!subCategory) {
                    subCategoryError.innerText = "Sub kategori harus dipilih";
                    hasError = true;
                }

                const startDate = form.querySelector('#start_date').value;
                const startDateError = document.getElementById("error-start-date");
                startDateError.innerText = "";
                if (!startDate) {
                    startDateError.innerText = "Tanggal mulai harus diisi";
                    hasError = true;
                }

                const endDate = form.querySelector('#end_date').value;
                const endDateError = document.getElementById("error-end-date");
                endDateError.innerText = "";
                if (!endDate) {
                    endDateError.innerText = "Tanggal selesai harus diisi";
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
                                window.location.href = "{{ route('portfolio.index') }}";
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
