<x-app-layout>

    <div class="container py-4" style="max-width: 680px;">

        <div class="mb-4">
            <a href="{{ route('dashboard') }}" class="text-google-blue text-decoration-none" style="font-size:14px">
                ← Kembali ke Dashboard
            </a>
        </div>

        <h4 class="fw-500 mb-4" style="color:#202124; font-size:20px">Pengaturan Profil</h4>

        {{-- Update Profile Info --}}
        <div class="card border mb-4" style="border-color:#dadce0 !important; border-radius:8px;">
            <div class="card-body p-4">
                <h6 class="fw-600 mb-1" style="color:#202124">Informasi Akun</h6>
                <p style="font-size:13px; color:#5f6368" class="mb-3">Perbarui nama dan alamat email akun Anda.</p>

                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Update Password --}}
        <div class="card border mb-4" style="border-color:#dadce0 !important; border-radius:8px;">
            <div class="card-body p-4">
                <h6 class="fw-600 mb-1" style="color:#202124">Ubah Password</h6>
                <p style="font-size:13px; color:#5f6368" class="mb-3">Gunakan password yang kuat dan unik.</p>

                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Delete Account --}}
        <div class="card border" style="border-color:#fadce0 !important; border-radius:8px; background:#fffafa;">
            <div class="card-body p-4">
                <h6 class="fw-600 mb-1" style="color:#d93025">Hapus Akun</h6>
                <p style="font-size:13px; color:#5f6368" class="mb-3">Tindakan ini permanen dan tidak dapat dibatalkan.</p>

                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>

</x-app-layout>
