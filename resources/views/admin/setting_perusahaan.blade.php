<x-layout-admin>
    @section('heading', 'Profile Perusahaan')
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
                    <form action="/admin/setting/perusahaan/update" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Nama Perusahaan&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" id="basicInput"
                                        placeholder="Masukkan Nama Perusahaan"
                                        value="{{ $company !== null ? $company->name : old('name') }}">
                                    @error('name')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="helpInputTop" class="mb-2">Email&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <small class="text-muted">eg.<i>someone@example.com</i></small>
                                    <input type="text" name="email" class="form-control" id="helpInputTop"
                                        placeholder="Masukkan Email Perusahaan"
                                        value="{{ $company !== null ? $company->email : old('email') }}">
                                    @error('email')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Telephone</label>
                                    <input type="text" name="no_telp" class="form-control inputNumber"
                                        id="basicInput" placeholder="Masukkan Telephone Perusahaan"
                                        value="{{ $company !== null ? $company->no_telp : old('no_telp') }}">
                                    @error('no_telp')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Whatsapp&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="no_whatsapp" class="form-control inputNumber"
                                        id="basicInput" placeholder="Masukkan Nomor Whatsapp"
                                        value="{{ $company !== null ? $company->no_whatsapp : old('no_whatsapp') }}">
                                    @error('no_whatsapp')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Alamat&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="address" class="form-control" id="basicInput"
                                        placeholder="Masukkan Alamat Perusahaan"
                                        value="{{ $company !== null ? $company->address : old('address') }}">
                                    @error('address')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Iframe Google Maps&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="iframe_gmaps" class="form-control" id="basicInput"
                                        placeholder="Masukkan Iframe Google Maps"
                                        value="{{ $company !== null ? $company->iframe_gmaps : old('iframe_gmaps') }}">
                                    @error('iframe_gmaps')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Tagline&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="tagline" class="form-control" id="basicInput"
                                        placeholder="Masukkan Tagline Perusahaan"
                                        value="{{ $company !== null ? $company->tagline : old('tagline') }}">
                                    @error('tagline')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="email-id-column" class="mb-2">Visi&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <textarea type="text" name="visi" class="form-control visi">
                                        {{ $company !== null ? $company->visi : old('visi') }}
                                    </textarea>
                                    @error('description')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="email-id-column" class="mb-2">Misi&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <textarea type="text" name="misi" class="form-control misi">
                                        {{ $company !== null ? $company->misi : old('misi') }}
                                    </textarea>
                                    @error('description')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="email-id-column" class="mb-2">Tentang Perusahaan&nbsp;<span
                                            class="text-danger">*</span></label>
                                    <textarea type="text" name="description" class="form-control summernote">
                                        {{ $company !== null ? $company->description : old('description') }}
                                    </textarea>
                                    @error('description')
                                        <span style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput" class="mb-2">Keywords</label>
                                    <input type="text" name="keywords" class="form-control" id="basicInput"
                                        placeholder="Masukkan Keywords"
                                        value="{{ $company !== null ? $company->keywords : old('keywords') }}">
                                    @error('keywords')
                                        <span
                                            style="color:
                                        red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit"
                                    class="btn btn-primary me-1 mb-1">{{ $company !== null ? 'Update' : 'Simpan' }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
    @section('myScript')
        <script>
            $('.inputNumber').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            $('.summernote').summernote({
                tabsize: 2,
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
            });
            $('.visi').summernote({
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
            $('.misi').summernote({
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
