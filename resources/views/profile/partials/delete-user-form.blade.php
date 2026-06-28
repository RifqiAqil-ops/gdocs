<div>
    <button
        type="button"
        class="btn btn-danger btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#deleteAccountModal"
    >
        Hapus Akun
    </button>
</div>

{{-- Modal Konfirmasi Hapus Akun --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:8px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title" id="deleteAccountModalLabel" style="color:#d93025; font-size:18px">
                    Hapus Akun?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:14px; color:#5f6368">
                    Setelah akun dihapus, semua data akan dihapus secara permanen.
                    Masukkan password Anda untuk mengonfirmasi.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                    @csrf
                    @method('delete')

                    <div class="mb-3">
                        <label for="delete_password" class="form-label">Password</label>
                        <input
                            id="delete_password"
                            name="password"
                            type="password"
                            class="form-control @if($errors->userDeletion->get('password')) is-invalid @endif"
                            placeholder="Masukkan password Anda"
                        >
                        @if ($errors->userDeletion->get('password'))
                            <div class="invalid-feedback d-block">
                                {{ $errors->userDeletion->first('password') }}
                            </div>
                        @endif
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-google-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" form="deleteAccountForm" class="btn btn-danger">
                    Ya, Hapus Akun
                </button>
            </div>
        </div>
    </div>
</div>
