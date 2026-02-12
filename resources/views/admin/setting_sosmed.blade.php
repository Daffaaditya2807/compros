<x-layout-admin>
    @section('heading', 'Setting Akun')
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
                    <form action="/admin/setting/setting-sosmed/update" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Instagram</label>
                                    <input type="text" class="form-control" id="basicInput"
                                        placeholder="Masukkan Username Instagram" name="instagram"
                                        value="{{ $sosmed !== null ? $sosmed->instagram : '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Tiktok</label>
                                    <input type="text" class="form-control" id="basicInput"
                                        placeholder="Masukkan Username Tiktok" name="tiktok"
                                        value="{{ $sosmed !== null ? $sosmed->tiktok : '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Youtube</label>
                                    <input type="text" class="form-control" id="basicInput"
                                        placeholder="Masukkan Id Youtube" name="youtube"
                                        value="{{ $sosmed !== null ? $sosmed->youtube : '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Twitter</label>
                                    <input type="text" class="form-control" id="basicInput"
                                        placeholder="Masukkan Username Twitter" name="twitter"
                                        value="{{ $sosmed !== null ? $sosmed->twitter : '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Facebook</label>
                                    <input type="text" class="form-control" id="basicInput"
                                        placeholder="Masukkan Username Facebook" name="facebook"
                                        value="{{ $sosmed !== null ? $sosmed->facebook : '' }}">
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit"
                                    class="btn btn-primary me-1 mb-1">{{ $sosmed !== null ? 'Update' : 'Simpan' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-layout-admin>
