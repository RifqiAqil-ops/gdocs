<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <label for="update_password_current_password" class="form-label">Password Saat Ini</label>
        <input
            id="update_password_current_password"
            name="current_password"
            type="password"
            class="form-control @if($errors->updatePassword->get('current_password')) is-invalid @endif"
            autocomplete="current-password"
        >
        @if ($errors->updatePassword->get('current_password'))
            <div class="invalid-feedback d-block">
                {{ $errors->updatePassword->first('current_password') }}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="update_password_password" class="form-label">Password Baru</label>
        <input
            id="update_password_password"
            name="password"
            type="password"
            class="form-control @if($errors->updatePassword->get('password')) is-invalid @endif"
            autocomplete="new-password"
            placeholder="Minimal 8 karakter"
        >
        @if ($errors->updatePassword->get('password'))
            <div class="invalid-feedback d-block">
                {{ $errors->updatePassword->first('password') }}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="update_password_password_confirmation" class="form-label">Konfirmasi Password</label>
        <input
            id="update_password_password_confirmation"
            name="password_confirmation"
            type="password"
            class="form-control"
            autocomplete="new-password"
        >
    </div>

    <div class="d-flex align-items-center gap-3 mt-4">
        <button type="submit" class="btn btn-google-primary">
            Ubah Password
        </button>
        @if (session('status') === 'password-updated')
            <span class="text-success" style="font-size:13px">✓ Password diperbarui</span>
        @endif
    </div>
</form>
