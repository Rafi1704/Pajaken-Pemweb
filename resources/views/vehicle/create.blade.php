<x-app-layout>
    <style>
        .av-title {
            padding: 80px 0 10px 25px;
        }

        .av-title h1 {
            font-size: 25px;
            font-weight: 600;
            color: #1f2937;
        }

        .av-form-wrapper {
            padding: 0 30px 50px;
        }

        .av-form-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .av-form-group {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .av-form-group.full {
            width: 100%;
            margin-bottom: 20px;
        }

        .av-form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 16px;
            color: #374151;
        }

        .av-form-group label .required {
            color: #ef4444;
        }

        .av-form-group input,
        .av-form-group select {
            padding: 15px;
            border-radius: 14px;
            border: 1px solid #ddd;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            background: white;
            font-family: 'Poppins', sans-serif;
        }

        .av-form-group input:focus,
        .av-form-group select:focus {
            border-color: #6200ff;
            box-shadow: 0 0 0 2px rgba(98, 0, 255, 0.1);
        }

        .av-form-group input.is-invalid,
        .av-form-group select.is-invalid {
            border-color: #ef4444;
        }

        .av-form-group .error-text {
            color: #ef4444;
            font-size: 13px;
            margin-top: 6px;
        }

        .av-form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .av-form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 12px;
        }

        .av-btn-cancel {
            padding: 15px 45px;
            border-radius: 14px;
            border: 1px solid #ccc;
            background: #eee;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
            color: #374151;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .av-btn-cancel:hover {
            background: #ddd;
        }

        .av-btn-save {
            padding: 15px 55px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #7b2cff, #6200ff);
            color: white;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .av-btn-save:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .av-alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .av-alert-success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #166534;
        }

        .av-alert-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .av-alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .av-alert-error li {
            margin-bottom: 2px;
        }

        @media (max-width: 768px) {
            .av-title {
                padding: 20px 16px;
            }

            .av-title h1 {
                font-size: 22px;
            }

            .av-form-wrapper {
                padding: 0 16px 30px;
            }

            .av-form-card {
                padding: 20px;
            }

            .av-form-row {
                flex-direction: column;
                gap: 0;
            }

            .av-form-actions {
                flex-direction: column;
                gap: 10px;
            }

            .av-btn-cancel,
            .av-btn-save {
                width: 100%;
                text-align: center;
                padding: 14px;
            }
        }

        @media (max-width: 480px) {
            .av-form-card {
                padding: 16px;
            }

            .av-form-group input,
            .av-form-group select {
                padding: 12px;
                font-size: 13px;
            }

            .av-title h1 {
                font-size: 20px;
            }
        }
    </style>

    <div class="av-title">
        <h1><i class="fa-solid fa-plus-circle" style="color: #6200ff; margin-right: 10px;"></i>Tambahkan Kendaraan</h1>
    </div>

    <div class="av-form-wrapper">
        <div class="av-form-card">

            <!-- Success Message -->
            @if(session('success'))
            <div class="av-alert av-alert-success">
                <i class="fa-solid fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
            <div class="av-alert av-alert-error">
                <i class="fa-solid fa-exclamation-circle"></i>
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form id="formKendaraan" action="{{ route('vehicles.store') }}" method="POST">
                @csrf

                <div class="av-form-row">
                    <!-- Plat Nomor -->
                    <div class="av-form-group">
                        <label>Plat Nomor Kendaraan <span class="required">*</span></label>
                        <input
                            name="no_polisi"
                            id="no_polisi"
                            type="text"
                            placeholder="Contoh: B 1234 XYZ"
                            value="{{ old('no_polisi') }}"
                            class="@error('no_polisi') is-invalid @enderror"
                            required>
                        @error('no_polisi')
                        <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Jenis Kendaraan -->
                    <div class="av-form-group">
                        <label>Jenis Kendaraan <span class="required">*</span></label>
                        <select
                            name="jenis"
                            id="jenis"
                            class="@error('jenis') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="motor" {{ old('jenis') == 'motor' ? 'selected' : '' }}>Motor</option>
                            <option value="mobil" {{ old('jenis') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                            <option value="truk" {{ old('jenis') == 'truk' ? 'selected' : '' }}>Truk</option>
                            <option value="bus" {{ old('jenis') == 'bus' ? 'selected' : '' }}>Bus</option>
                        </select>
                        @error('jenis')
                        <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="av-form-row">

                    <!-- Merk -->
                    <div class="av-form-group">
                        <label>Merk <span class="required">*</span></label>
                        <input
                            name="merk"
                            id="merk"
                            type="text"
                            placeholder="Contoh: Honda"
                            value="{{ old('merk') }}"
                            class="@error('merk') is-invalid @enderror"
                            required>
                        @error('merk')
                        <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Nomor Rangka -->
                    <div class="av-form-group">
                        <label>Nomor Rangka</label>
                        <input
                            name="no_rangka"
                            id="no_rangka"
                            type="text"
                            placeholder="Contoh: MH1JF1234K1234567"
                            value="{{ old('no_rangka') }}">
                    </div>
                </div>

                <div class="av-form-row">
                    <!-- Model/Tipe -->
                    <div class="av-form-group">
                        <label>Model/Tipe</label>
                        <input
                            name="model"
                            id="model"
                            type="text"
                            placeholder="Contoh: Vario 150"
                            value="{{ old('model') }}">
                    </div>

                    <!-- Tahun -->
                    <div class="av-form-group">
                        <label>Tahun</label>
                        <input
                            name="tahun"
                            id="tahun"
                            type="number"
                            placeholder="Contoh: 2020"
                            maxlength="4"
                            min="1980"
                            max="{{ date('Y') }}"
                            value="{{ old('tahun') }}">
                    </div>
                </div>

                <div class="av-form-row">
                    <!-- Warna -->
                    <div class="av-form-group">
                        <label>Warna</label>
                        <input
                            name="warna"
                            id="warna"
                            type="text"
                            placeholder="Contoh: Hitam"
                            value="{{ old('warna') }}">
                    </div>

                    <!-- Nomor Mesin -->
                    <div class="av-form-group">
                        <label>Nomor Mesin</label>
                        <input
                            name="no_mesin"
                            id="no_mesin"
                            type="text"
                            placeholder="Contoh: JF1234567890"
                            value="{{ old('no_mesin') }}">
                    </div>
                </div>

                <div class="av-form-row">
                    <!-- Bahan Bakar -->
                    <div class="av-form-group">
                        <label>Bahan Bakar</label>
                        <input
                            name="bahan_bakar"
                            id="bahan_bakar"
                            type="text"
                            placeholder="Contoh: Bensin"
                            value="{{ old('bahan_bakar') }}">
                    </div>

                    <!-- Status -->
                    <div class="av-form-group">
                        <label>Status <span class="required">*</span></label>
                        <select
                            name="status"
                            id="status"
                            class="@error('status') is-invalid @enderror"
                            required>
                            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="akan_jatuh_tempo" {{ old('status') == 'akan_jatuh_tempo' ? 'selected' : '' }}>Akan Jatuh Tempo</option>
                            <option value="jatuh_tempo" {{ old('status') == 'jatuh_tempo' ? 'selected' : '' }}>Jatuh Tempo</option>
                        </select>
                        @error('status')
                        <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="av-form-row">
                    <!-- Pajak Jatuh Tempo -->
                    <div class="av-form-group">
                        <label>Pajak Jatuh Tempo <span class="required">*</span></label>
                        <input
                            name="tanggal_pajak"
                            id="tanggal_pajak"
                            type="date"
                            value="{{ old('tanggal_pajak') }}"
                            class="@error('tanggal_pajak') is-invalid @enderror"
                            required>
                        @error('tanggal_pajak')
                        <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="av-form-actions">
                    <a href="{{ route('vehicles.index') }}" class="av-btn-cancel">
                        <i class="fa-solid fa-times"></i> Batal
                    </a>
                    <button type="submit" class="av-btn-save">
                        <i class="fa-solid fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputPlat = document.getElementById('no_polisi');
            const form = document.getElementById('formKendaraan');

            // Format plat huruf besar otomatis
            if (inputPlat) {
                inputPlat.addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
            }

            // Validasi form
            if (form) {
                form.addEventListener('submit', function(event) {
                    const plat = document.getElementById('no_polisi').value.trim();
                    const jenis = document.getElementById('jenis').value;
                    const merk = document.getElementById('merk').value.trim();
                    const tanggal = document.getElementById('tanggal_pajak').value;

                    // Validasi field wajib
                    if (!plat || !jenis || !merk || !tanggal) {
                        event.preventDefault();
                        alert('Field bertanda * wajib diisi!');
                        return false;
                    }

                    // Validasi format plat (opsional, bisa disesuaikan)
                    const regexPlat = /^[A-Z]{1,2}\s\d{1,4}\s[A-Z]{1,3}$/;
                    if (!regexPlat.test(plat)) {
                        event.preventDefault();
                        alert('Format plat salah! Contoh: B 1234 XYZ (Gunakan spasi)');
                        return false;
                    }

                    // Validasi tahun
                    const tahun = document.getElementById('tahun').value;
                    if (tahun && (tahun < 1980 || tahun > new Date().getFullYear())) {
                        event.preventDefault();
                        alert('Tahun harus antara 1980 - ' + new Date().getFullYear());
                        return false;
                    }

                    return true;
                });
            }
        });
    </script>
    @endpush
</x-app-layout>