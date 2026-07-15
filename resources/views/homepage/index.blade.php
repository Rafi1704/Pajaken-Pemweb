<x-app-layout>

<div class="home-container">
    <div class="page-title">
        <h1>Beranda</h1>
    </div>

    <div class="stats-cards">
        <div class="stat-card">
            <p>Total Kendaraan</p>
            <h1 class="stat-number blue">{{ $totalKendaraan }}</h1>
        </div>

        <div class="stat-card">
            <p>Pajak Jatuh Tempo</p>
            <h1 class="stat-number blue">{{ $pajakJatuhTempo }}</h1>
            <span class="stat-label">Akan jatuh tempo</span>
        </div>
    </div>

    <div class="action-cards">
        <a href="{{ route('vehicles.create') }}" class="action-link">
            <div class="action-card">
                <div class="action-header">
                    <img src="{{ asset('plus.png') }}" alt="Tambahkan">
                    <h2>Tambahkan</h2>
                </div>
                <p>
                    Tambahkan data kendaraan baru untuk diproses.<br>
                    Verifikasi semua pajak Anda di masa lalu.
                </p>
            </div>
        </a>

        <a href="{{ route('vehicles.index') }}" class="action-link">
            <div class="action-card">
                <div class="action-header">
                    <img src="{{ asset('Kaca.png') }}" alt="Cek Kendaraan">
                    <h2>Cek Kendaraan</h2>
                </div>
                <p>
                    Validasi dan simpan semua data kendaraan Anda.<br>
                    Pastikan data kendaraan Anda selalu terupdate.
                </p>
            </div>
        </a>
    </div>
</div>

</x-app-layout>
