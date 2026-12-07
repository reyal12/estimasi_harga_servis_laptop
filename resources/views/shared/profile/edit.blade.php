<div class="page-heading profile-page-heading">
    <div>
        <span class="eyebrow">Pengaturan akun</span>
        <h1 class="mt-1">Profil saya</h1>
        <p>Perbarui identitas akun dan kata sandi yang digunakan untuk masuk.</p>
    </div>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            <div class="mx-auto mb-3 topbar-avatar" style="width:68px;height:68px;border-radius:20px;font-size:30px">
                <i class="bi bi-person-fill"></i>
            </div>
            <h2 class="section-title">{{ $user->name }}</h2>
            <p class="text-muted small mb-3">{{ $user->email }}</p>
            <span class="badge rounded-pill text-bg-primary align-self-center px-3 py-2">
                <i class="bi bi-shield-check me-1"></i>{{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}
            </span>
            <hr class="my-4">
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Bergabung sejak</span>
                <span class="fw-semibold">{{ $user->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header px-4 py-3 d-flex align-items-center justify-content-between gap-3">
                <div>
                    <h2 class="section-title"><i class="bi bi-person-vcard me-2"></i>Informasi akun</h2>
                    <p class="section-description">Nama dan email tampil pada akun Anda.</p>
                </div>
                <button id="editProfileButton" type="button" class="btn btn-outline-primary btn-sm text-nowrap">
                    <i class="bi bi-pencil-square me-1" data-edit-icon></i><span data-edit-label>Edit profil</span>
                </button>
            </div>
            <div class="card-body p-4">
                @php($profileEditing = $errors->has('name') || $errors->has('email'))
                <form id="profileInformationForm" class="profile-info-form" method="POST" action="{{ route('profile.update') }}"
                      data-editing="{{ $profileEditing ? 'true' : 'false' }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" autocomplete="name"
                               data-profile-field data-original-value="{{ $user->name }}" @unless($profileEditing) readonly @endunless required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" autocomplete="email"
                               data-profile-field data-original-value="{{ $user->email }}" @unless($profileEditing) readonly @endunless required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button id="saveProfileButton" type="submit" class="btn btn-primary px-4 {{ $profileEditing ? '' : 'd-none' }}">
                        <i class="bi bi-check2 me-1"></i>Simpan perubahan
                    </button>
                </form>
            </div>
        </div>

        @push('styles')
        <style>
            .profile-page-heading { margin-bottom:18px; }
            .profile-page-heading h1 { font-size:clamp(21px,2vw,25px);letter-spacing:-.4px; }
            .profile-page-heading p { margin-top:4px; }
            .profile-info-form .form-control { font-size:14px; }
            .profile-info-form .form-control[readonly] { background:#f8fafc;color:#475569;cursor:default; }
        </style>
        @endpush

        @push('scripts')
        <script>
        (() => {
            const form = document.getElementById('profileInformationForm');
            const toggle = document.getElementById('editProfileButton');
            const save = document.getElementById('saveProfileButton');
            if (!form || !toggle || !save) return;

            const fields = Array.from(form.querySelectorAll('[data-profile-field]'));
            const label = toggle.querySelector('[data-edit-label]');
            const icon = toggle.querySelector('[data-edit-icon]');

            const setEditing = editing => {
                form.dataset.editing = String(editing);
                fields.forEach(field => { field.readOnly = !editing; });
                toggle.classList.toggle('btn-outline-primary', !editing);
                toggle.classList.toggle('btn-outline-secondary', editing);
                label.textContent = editing ? 'Batal' : 'Edit profil';
                icon.classList.toggle('bi-pencil-square', !editing);
                icon.classList.toggle('bi-x-lg', editing);
                save.classList.toggle('d-none', !editing);
            };

            toggle.addEventListener('click', () => {
                const editing = form.dataset.editing === 'true';
                if (editing) fields.forEach(field => { field.value = field.dataset.originalValue; });
                setEditing(!editing);
                if (!editing) fields[0].focus();
            });

            setEditing(form.dataset.editing === 'true');
        })();
        </script>
        @endpush

        <div class="card">
            <div class="card-header px-4 py-3">
                <h2 class="section-title"><i class="bi bi-key me-2"></i>Ubah kata sandi</h2>
                <p class="section-description">Masukkan kata sandi saat ini untuk mengatur kata sandi baru.</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Kata sandi saat ini</label>
                        <div class="password-input-wrap">
                            <input type="password" id="current_password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   autocomplete="current-password" required>
                            <button type="button" class="password-toggle" data-password-toggle
                                    aria-controls="current_password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Kata sandi baru</label>
                            <div class="password-input-wrap">
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       autocomplete="new-password" required>
                                <button type="button" class="password-toggle" data-password-toggle
                                        aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi kata sandi</label>
                            <div class="password-input-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" autocomplete="new-password" required>
                                <button type="button" class="password-toggle" data-password-toggle
                                        aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary px-4">
                        <i class="bi bi-arrow-repeat me-1"></i>Perbarui kata sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
