<x-layout-admin>
    @if ($detail)
        @section('heading', 'Edit Keunggulan')
    @else
        @section('heading', 'Tambah Keunggulan')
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
                    <form action="/admin/keunggulan/add" method="POST" id="formStrenght">
                        @csrf
                        <input type="hidden" name="id" id="strenghtId"
                            value="{{ $detail != null ? $detail->id : '' }}">
                        <div class="row">
                            <div class="col-sm-12 d-flex flex-row justify-content-center mb-3">
                                <i id="IconPreview" class="{{ $detail ? $detail->icon : 'fas fa-icons' }}"
                                    style="font-size: 50px;"></i>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label for="first-name-column" class="mb-2">Icon&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="icon" id="IconInput"
                                            value="{{ $detail != null ? $detail->icon : old('icon') }}" readonly>
                                        <button class="btn btn-primary" type="button" id="GetIconPicker"
                                            data-iconpicker-input="input#IconInput"
                                            data-iconpicker-preview="i#IconPreview">Pilih
                                            Icon</button>
                                    </div>
                                    <span style="color: red;" class="error-message" id="error-icon"></span>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Judul&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input id="title" name="title" type="text"
                                        placeholder="Masukkan Keunggulan" class="form-control"
                                        value="{{ $detail != null ? $detail->title : old('title') }}">
                                    <span style="color: red;" class="error-message" id="error-title"></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="email-id-column" class="mb-2">Deskripsi&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <textarea name="description" id="description" class="form-control">{{ $detail ? $detail->description : old('description') }}</textarea>
                                    <span style="color: red;" class="error-message" id="error-description"></span>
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
        <script src="{{ asset('assets/extensions/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/sweetalert2.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/@furcan/iconpicker@1.5.0/dist/iconpicker-1.5.0.min.js"></script>
        <script>
            IconPicker.Init({
                jsonUrl: '/icon-picker/iconpicker-1.5.0.json',
                searchPlaceholder: 'Search Icon',
                showAllButton: 'Show All',
                cancelButton: 'Cancel',
                noResultsFound: 'No results found.',
                borderRadius: '20px',
            });
            IconPicker.Run('#GetIconPicker');

            document.addEventListener('DOMContentLoaded', function() {
                const iconInput = document.getElementById("IconInput");
                const iconPreview = document.getElementById("IconPreview");

                // Set awal saat halaman load
                iconPreview.className = iconInput.value || "fas fa-icons";

                // Update saat value berubah
                iconInput.addEventListener("change", function() {
                    iconPreview.className = iconInput.value || "fas fa-icons";
                });
            });
        </script>
        <script>
            document.getElementById("formStrenght").addEventListener("submit", function(e) {
                e.preventDefault();
                const form = document.getElementById("formStrenght");
                const formData = new FormData(form);
                const id = document.getElementById("strenghtId").value;
                const isEdit = id !== "";

                const url = isEdit ?
                    `/admin/keunggulan/update/${id}` :
                    form.getAttribute("action");

                if (isEdit) {
                    formData.append("_method", "PUT");
                }

                const icon = form.querySelector('#IconInput').value;
                const iconError = document.getElementById("error-icon");
                iconError.innerText = "";

                if (!icon) {
                    iconError.innerText = "Icon harus dipilih.";
                }

                const title = form.querySelector('#title').value;
                const titleError = document.getElementById("error-title");
                titleError.innerText = "";
                if (!title) {
                    titleError.innerText = "Judul artikel harus diisi.";
                } else if (title.length > 255) {
                    titleError.innerText = "Judul artikel tidak boleh lebih dari 255 karakter";
                }

                const description = form.querySelector('#description').value.trim();
                const descriptionError = document.getElementById("error-description");
                descriptionError.innerText = "";
                if (!description) {
                    descriptionError.innerText = "Deskripsi harus diisi.";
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
                                window.location.href = "{{ route('strenght.index') }}";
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

    @endsection
</x-layout-admin>
