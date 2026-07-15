<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .dk-title {
            padding: 80px 0 10px 25px;
        }

        .dk-title h1 {
            font-size: 25px;
            font-weight: 600;
            color: #1f2937;
        }

        .dk-search-box {
            padding: 0 30px 20px;
        }

        .dk-search-box form {
            display: flex;
            width: 100%;
            gap: 0;
        }

        .dk-search-box input {
            flex: 1;
            padding: 15px 20px;
            border: 1px solid #ddd;
            border-right: none;
            border-radius: 14px 0 0 14px;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
            font-family: 'Poppins', sans-serif;
        }

        .dk-search-box input:focus {
            border-color: #6200ff;
            box-shadow: 0 0 0 2px rgba(98, 0, 255, 0.1);
        }

        .dk-search-btn {
            padding: 15px 20px;
            background: #6200ff;
            color: white;
            border: none;
            border-radius: 0 14px 14px 0;
            cursor: pointer;
            font-size: 16px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dk-search-btn:hover {
            background: #4a00cc;
        }

        .dk-vehicle-list {
            padding: 0 30px 40px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .dk-vehicle-item {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            border: 2px solid transparent;
            position: relative;
        }

        .dk-vehicle-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(98, 0, 255, 0.1);
            border-color: #6200ff;
        }

        .dk-vehicle-link {
            display: flex;
            align-items: center;
            flex: 1;
            min-width: 0;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        .dk-vehicle-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7b2cff, #6200ff);
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .dk-vehicle-icon.motor {
            background: linear-gradient(135deg, #7b2cff, #6200ff);
        }

        .dk-vehicle-icon.mobil {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
        }

        .dk-vehicle-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .dk-vehicle-info {
            flex: 1;
            min-width: 0;
        }

        .dk-vehicle-info h2 {
            margin: 0;
            font-size: 16px;
            color: #333;
            font-weight: 600;
        }

        .dk-vehicle-info p {
            margin: 4px 0;
            font-size: 13px;
            color: #777;
        }

        .dk-vehicle-info .dk-detail {
            font-size: 11px;
            color: #999;
        }

        .dk-vehicle-status {
            margin-left: 10px;
            flex-shrink: 0;
        }

        .dk-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 500;
        }

        .dk-badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .dk-badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .dk-badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .dk-empty {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .dk-empty svg {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            display: block;
            color: #d1d5db;
        }

        .dk-empty p {
            font-size: 16px;
            color: #9ca3af;
        }

        .dk-empty .dk-empty-link {
            color: #6200ff;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            margin-top: 8px;
        }

        .dk-empty .dk-empty-link:hover {
            text-decoration: underline;
        }

        .dk-alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin: 0 30px 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dk-alert-success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #166534;
        }

        .dk-vehicle-actions {
            display: flex;
            gap: 8px;
            margin-left: 12px;
            flex-shrink: 0;
            align-items: center;
            z-index: 5;
        }

        .dk-btn-edit,
        .dk-btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            font-size: 15px;
        }

        .dk-btn-edit {
            background: #eff6ff;
            color: #3b82f6;
            border: 1px solid #bfdbfe;
        }

        .dk-btn-edit:hover {
            background: #3b82f6;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
        }

        .dk-btn-delete {
            background: #fef2f2;
            color: #ef4444;
            border: 1px solid #fecaca;
        }

        .dk-btn-delete:hover {
            background: #ef4444;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
        }

        .dk-delete-form {
            display: inline;
            line-height: 0;
        }

        @media (max-width: 768px) {
            .dk-title {
                padding: 20px 16px;
            }

            .dk-title h1 {
                font-size: 22px;
            }

            .dk-search-box {
                padding: 0 16px 20px;
            }

            .dk-vehicle-list {
                padding: 0 16px 30px;
            }

            .dk-vehicle-item {
                flex-wrap: wrap;
                padding: 16px;
            }

            .dk-vehicle-icon {
                width: 45px;
                height: 45px;
                margin-right: 12px;
            }

            .dk-vehicle-icon svg {
                width: 20px;
                height: 20px;
            }

            .dk-vehicle-info h2 {
                font-size: 14px;
            }

            .dk-vehicle-info p {
                font-size: 12px;
            }

            .dk-vehicle-actions {
                margin-left: 0;
                margin-top: 8px;
                width: 100%;
                justify-content: flex-end;
            }

            .dk-alert {
                margin: 0 16px 20px;
                padding: 12px;
                font-size: 13px;
            }
        }
    </style>

    <div class="dk-title">
        <h1>Daftar Kendaraan Terdaftar</h1>
    </div>

    @if(session('success'))
    <div class="dk-alert dk-alert-success">
        <i class="fa-solid fa-check-circle"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="dk-search-box">
        <form method="GET" action="{{ route('vehicles.index') }}">
            <input type="text" name="cari" placeholder="Cari plat nomor..." value="{{ request('cari') }}">
            <button type="submit" class="dk-search-btn">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="M21 21l-4.35-4.35"></path>
                </svg>
            </button>
        </form>
    </div>

    <div class="dk-vehicle-list">
        @forelse($vehicles as $vehicle)
            @php
                $iconClass = match($vehicle->jenis) {
                    'motor' => 'motor',
                    'mobil' => 'mobil',
                    default => 'motor'
                };

                // Gunakan today() untuk mengabaikan waktu dan ceil() untuk membulatkan ke atas.
                $diffDays = ceil(now()->diffInDays($vehicle->tanggal_pajak, false));

                if ($diffDays < 0) {
                    $badgeClass = 'dk-badge-danger';
                    $badgeText = 'Jatuh Tempo';
                } elseif ($diffDays <= 30) {
                    $badgeClass = 'dk-badge-warning';
                    $badgeText = 'H-' . (int)$diffDays . ' Hari';
                } else {
                    $badgeClass = 'dk-badge-success';
                    $badgeText = 'Aktif';
                }
            @endphp

            <div class="dk-vehicle-item">
                <a href="#" class="dk-vehicle-link">
                    <div class="dk-vehicle-icon {{ $iconClass }}">
                        @if($vehicle->jenis === 'motor')
                            <svg viewBox="0 0 24 24"><path d="M17.5 10.5c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm-11 0c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm7-2.5l-2-2h-4l-2 2h8zm-7 0c-1.7 0-3 1.3-3 3v4h16v-4c0-1.7-1.3-3-3-3h-10z"/></svg>
                        @else
                            <svg viewBox="0 0 24 24"><path d="M5 11l1.5-4.5h11l1.5 4.5M5 11h14M5 11l-1 7h2l.5-2h11l.5 2h2l-1-7M8 13.5h.01M16 13.5h.01"/></svg>
                        @endif
                    </div>

                    <div class="dk-vehicle-info">
                        <h2>{{ ucfirst($vehicle->jenis) }} - {{ $vehicle->no_polisi }}</h2>
                        <p>Merk/Model: {{ $vehicle->merk ?? '-' }} {{ $vehicle->model ?? '' }}</p>
                        <span class="dk-detail">
                            Tahun: {{ $vehicle->tahun ?? '-' }} | 
                            Warna: {{ $vehicle->warna ?? '-' }}
                        </span>
                    </div>

                    <div class="dk-vehicle-status">
                        <span class="dk-badge {{ $badgeClass }}">{{ $badgeText }}</span>
                    </div>
                </a>

                <div class="dk-vehicle-actions">
                    <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="dk-btn-edit" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" class="dk-delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kendaraan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dk-btn-delete" title="Hapus">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="dk-empty">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9zm-6 13a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                </svg>
                <p>Belum ada data kendaraan</p>
                @if(request('cari'))
                    <p style="font-size: 14px; margin-top: 8px;">
                        Tidak ditemukan hasil untuk "{{ request('cari') }}"
                    </p>
                    <a href="{{ route('vehicles.index') }}" class="dk-empty-link">
                        Tampilkan semua
                    </a>
                @endif
            </div>
        @endforelse
    </div>
</x-app-layout>