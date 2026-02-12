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
                    <form action="/admin/setting/setting-akun/update" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Email</label>
                                    <input type="text" name="email" class="form-control" id="basicInput"
                                        placeholder="" value="{{ $user !== null ? $user->email : '' }}">
                                    @error('email')
                                        <span class="error" style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Password Lama</label>
                                    <input type="password" name="old_password" class="form-control" id="basicInput"
                                        placeholder="Masukkan Password Lama">
                                    @error('new_password')
                                        <span class="error" style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control" id="basicInput"
                                        placeholder="Masukkan Password Baru">
                                    @error('new_password')
                                        <span class="error" style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="basicInput">Konfirmasi Password</label>
                                    <input type="password" name="konfirmasi_password" class="form-control"
                                        id="basicInput" placeholder="Masukkan Konfirmasi Password">
                                    @error('konfirmasi_password')
                                        <span class="error" style="color: red;">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-layout-admin>
