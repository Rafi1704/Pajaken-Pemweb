<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil - {{ config('app.name', 'Pajaken') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <!-- Profile Header Banner -->
    <div class="profile-header">
        <div class="profile-header-content">
            <a href="{{ url()->previous() != url()->current() ? url()->previous() : route('homepage.index') }}" class="back-btn">
                <img width="22" height="22" src="https://img.icons8.com/ios-filled/50/ffffff/back.png" alt="back" />
                Kembali
            </a>

            <div class="nav-right-icons">

            </div>
        </div>
        <div class="avatar">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'User') }}&background=4f46e5&color=ffffff&size=200" alt="profile" />
        </div>
    </div>

    <!-- Profile Info -->
    <div class="profile-info">
        <h1>{{ $user->name ?? 'User' }}</h1>
        @if($user->city && $user->province)
        <p>{{ $user->city }}, {{ $user->province }}</p>
        @else
        <p>Belum ada data alamat</p>
        @endif
    </div>

    <!-- Forms -->
    <div class="profile-form-container">
        <!-- Informasi Profil -->
        <div class="profile-card">
            <div class="card-header">
                <h3>Informasi Profil</h3>
                <button class="edit-btn" onclick="toggleEdit(this, 'profileInfoGrid')">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Edit
                </button>
            </div>
            <form
                id="profileInfoGrid"
                method="POST"
                action="{{ route('profile.updateProfile') }}">
                @csrf
                @method('PATCH')
                @php
                $firstName = $user->first_name ?? '';
                $lastName = $user->last_name ?? '';
                @endphp
                <div class="form-grid">
                    <div class="form-field">
                        <label>Nama Depan</label>
                        <input type="text" name="first_name" value="{{ $firstName }}" disabled />
                    </div>
                    <div class="form-field">
                        <label>Nama Belakang</label>
                        <input type="text" name="last_name" value="{{ $lastName }}" disabled />
                    </div>
                    <div class="form-field">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" disabled />
                    </div>
                    <div class="form-field">
                        <label>No. Handphone</label>
                        <input type="text" name="phone" value="{{ $user->phone }}" disabled />
                    </div>
                </div>
                @if (session('status') === 'profile-updated')
                <p class="success-message">Profil berhasil diperbarui!</p>
                @endif
                <div class="form-actions hidden" id="profileInfoGridActions">
                    <button type="submit" class="btn-save-profile">Simpan</button>
                    <button type="button" class="btn-cancel" onclick="cancelEdit('profileInfoGrid', 'profileInfoGridActions')">Batalkan</button>
                </div>
            </form>
        </div>

        <!-- Alamat -->
        <div class="profile-card">
            <div class="card-header">
                <h3>Alamat</h3>
                <button class="edit-btn" onclick="toggleEdit(this, 'addressGrid')">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Edit
                </button>
            </div>
            <form
                id="addressGrid"
                method="POST"
                action="{{ route('profile.updateAddress') }}">
                @csrf
                @method('PATCH')
                <div class="form-grid">
                    <div class="form-field">
                        <label>Provinsi</label>
                        <input type="text" name="province" value="{{ $user->province }}" disabled />
                    </div>
                    <div class="form-field">
                        <label>Kab/Kota</label>
                        <input type="text" name="city" value="{{ $user->city }}" disabled />
                    </div>
                    <div class="form-field">
                        <label>Kecamatan</label>
                        <input type="text" name="district" value="{{ $user->district }}" disabled />
                    </div>
                    <div class="form-field">
                        <label>Kelurahan</label>
                        <input type="text" name="village" value="{{ $user->village }}" disabled />
                    </div>
                    <div class="form-field full-width">
                        <label>Detail Alamat</label>
                        <textarea name="address_detail" disabled>{{ $user->address_detail }}</textarea>
                    </div>
                </div>
                @if (session('status') === 'profile-updated')
                <p class="success-message">Alamat berhasil diperbarui!</p>
                @endif
                <div class="form-actions hidden" id="addressGridActions">
                    <button type="submit" class="btn-save-profile">Simpan</button>
                    <button type="button" class="btn-cancel" onclick="cancelEdit('addressGrid', 'addressGridActions')">Batalkan</button>
                </div>
            </form>
        </div>

        <div class="profile-card">
            <form action="{{ route('logout') }}" method="POST" class="logout-form" onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

    </div>

    <script>
        function toggleEdit(btn, formId) {
            const form = document.getElementById(formId);
            const inputs = form.querySelectorAll('input:not([type="hidden"]), select, textarea');
            const actionsId = formId + 'Actions';
            const actions = document.getElementById(actionsId);
            const isEditing = !inputs[0].disabled;

            inputs.forEach(input => input.disabled = isEditing);
            if (actions) actions.classList.toggle('hidden', isEditing);

            if (isEditing) {
                btn.innerHTML = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit`;
                btn.style.background = '#f3f4f6';
                btn.style.color = '#4f46e5';
            } else {
                btn.innerHTML = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg> Batal`;
                btn.style.background = '#fee2e2';
                btn.style.color = '#ef4444';
                inputs[0].focus();
            }
        }

        function cancelEdit(formId, actionsId) {
            const form = document.getElementById(formId);
            const inputs = form.querySelectorAll('input:not([type="hidden"]), select, textarea');
            const actions = document.getElementById(actionsId);
            const card = form.closest('.profile-card');
            const editBtn = card ? card.querySelector('.edit-btn') : null;

            inputs.forEach(input => input.disabled = true);
            if (actions) actions.classList.add('hidden');
            if (editBtn) {
                editBtn.innerHTML = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Edit`;
                editBtn.style.background = '#f3f4f6';
                editBtn.style.color = '#4f46e5';
            }
        }

        function toggleNotificationDropdown() {
            const dropdown = document.getElementById('notificationDropdown');
            const overlay = document.getElementById('dropdownOverlay');
            dropdown.classList.toggle('hidden');
            overlay.classList.toggle('hidden');
        }

        function closeNotificationDropdown() {
            document.getElementById('notificationDropdown').classList.add('hidden');
            document.getElementById('dropdownOverlay').classList.add('hidden');
        }

        function openDeleteModal() {
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
</body>

</html>