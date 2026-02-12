<x-layout-admin>
    @section('heading', 'Setting Logo')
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
                            <form class="form" action="/admin/setting/setting-logo/update" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row align-items-start">
                                    <div class="col-md-6 col-12">
                                        <label for="basicInput">Logo</label>
                                        <div class="d-flex justify-content-center">
                                            @if ($company !== null && $company->logo)
                                                <img src="{{ asset('storage/' . $company->logo) }}"
                                                    class="img-thumbnail mb-2"
                                                    style="height: 250px; width: 250px; object-fit: contain;">
                                            @endif
                                        </div>
                                        <input type="file" class="image-preview-filepond" name="logo">
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="basicInput">Logo Text</label>
                                            <div class="d-flex justify-content-center">
                                                @if ($company !== null && $company->logo_text)
                                                    <img src="{{ asset('storage/' . $company->logo_text) }}"
                                                        class="img-thumbnail mb-2"
                                                        style="height: 250px; width: 250px; object-fit: contain;">
                                                @endif
                                            </div>
                                            <input type="file" class="image-preview-filepond-text" name="logo_text">
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end mt-3">
                                        <button type="submit"
                                            class="btn btn-primary me-1 mb-1">{{ $company !== null ? 'Update' : 'Simpan' }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @section('myScript')
        <script src="{{ asset('assets/extensions/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}">
        </script>
        <script src="{{ asset('assets/extensions/filepond/filepond.js') }}"></script>
        <script src="{{ asset('assets/static/js/pages/filepond.js') }}"></script>
    @endsection
</x-layout-admin>
