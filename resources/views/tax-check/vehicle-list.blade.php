<x-app-layout>

<style>
    .spasi { height: 80px; }
    .vehicle-container { max-width: 800px; margin: 0 auto; padding: 20px 24px 60px; font-family: 'Segoe UI', system-ui, sans-serif; background: #f8fafc; min-height: 80px; }
    .list-title { font-size: 28px; font-weight: 700; color: #1a1a2e; margin: 0 0 24px 0; display: flex; align-items: center; gap: 12px; }
    .list-title::after { content: ''; flex: 1; height: 2px; background: linear-gradient(to right, #e2e8f0, transparent); }
    .vehicle-menu { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 28px; background: white; padding: 16px 20px; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); }
    .menu-btn { padding: 8px 18px; border: 1.5px solid #e2e8f0; border-radius: 10px; background: white; color: #475569; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.25s ease; }
    .menu-btn:hover { border-color: #2563eb; color: #2563eb; background: #f0f4ff; transform: translateY(-1px); }
    .vehicle-card { background: white; border-radius: 20px; padding: 24px 28px 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); transition: all 0.3s ease; margin-bottom: 20px; border: 1px solid rgba(226, 232, 240, 0.6); }
    .vehicle-card:hover { box-shadow: 0 8px 40px rgba(0,0,0,0.08); border-color: #dbeafe; }
    .vehicle-header { display: flex; align-items: center; gap: 18px; padding-bottom: 20px; border-bottom: 2px solid #f1f5f9; flex-wrap: wrap; }
    .vehicle-image { width: 64px; height: 64px; background: linear-gradient(135deg, #f0f4ff, #e8edf5); border-radius: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .vehicle-image img { width: 50px; height: 50px; object-fit: contain; }
    .vehicle-info { flex: 1; min-width: 150px; }
    .vehicle-info h3 { font-size: 22px; font-weight: 700; color: #0f172a; margin: 0 0 4px 0; }
    .vehicle-info p { font-size: 14px; color: #64748b; margin: 0; display: flex; align-items: center; gap: 6px; }
    .vehicle-status { background: #fef3c7; color: #b45309; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; border: 1px solid #fde68a; white-space: nowrap; }
    .vehicle-detail { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px 24px; padding: 20px 0 16px; }
    .vehicle-detail > div { display: flex; flex-direction: column; gap: 2px; }
    .vehicle-detail > div span { font-size: 12px; color: #94a3b8; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
    .vehicle-detail > div h3 { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0; }
    .vehicle-detail > div:last-child h3 { color: #dc2626; }
    .vehicle-detail .payment-total { grid-column: 1 / -1; border-top: 2px solid #e5e7eb; padding-top: 15px; margin-top: 5px; text-align: right; padding-right: 40px; }
    .vehicle-detail .payment-total span { font-size: 14px; font-weight: 600; color: #1f2937; text-transform: none; }
    .vehicle-detail .payment-total h3 { font-size: 22px; color: #dc2626; font-weight: 800; }
    .vehicle-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 18px; border-top: 2px solid #f1f5f9; flex-wrap: wrap; gap: 12px; }
    .vehicle-footer span { font-size: 14px; color: #64748b; font-weight: 400; }
    .btn-bayar { padding: 12px 32px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; border: none; border-radius: 12px; font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25); white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; }
    .btn-bayar::after { content: '→'; font-size: 18px; transition: transform 0.3s ease; }
    .btn-bayar:hover { background: linear-gradient(135deg, #1d4ed8, #1e40af); box-shadow: 0 6px 24px rgba(37, 99, 235, 0.35); transform: translateY(-2px); color: white; text-decoration: none; }
    .alert { padding: 18px 24px; border-radius: 14px; font-size: 15px; font-weight: 500; margin: 20px 0; }
    .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .cara-cek { display: inline-flex; align-items: center; gap: 6px; color: #2563eb; font-size: 14px; font-weight: 500; text-decoration: none; transition: all 0.2s ease; margin-top: 8px; padding: 8px 4px; }
    .cara-cek:hover { color: #1d4ed8; gap: 10px; }
    .cara-cek::after { content: '→'; font-size: 16px; transition: transform 0.2s ease; }
    .cara-cek:hover::after { transform: translateX(4px); }
    @media (max-width: 640px) {
        .vehicle-container { padding: 12px 16px 40px; }
        .list-title { font-size: 22px; }
        .vehicle-menu { padding: 12px 14px; gap: 8px; }
        .menu-btn { font-size: 12px; padding: 6px 14px; }
        .vehicle-card { padding: 18px 18px 22px; }
        .vehicle-header { gap: 12px; }
        .vehicle-image { width: 52px; height: 52px; }
        .vehicle-image img { width: 40px; height: 40px; }
        .vehicle-info h3 { font-size: 18px; }
        .vehicle-detail { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .vehicle-detail > div h3 { font-size: 16px; }
        .vehicle-footer { flex-direction: column; align-items: stretch; gap: 14px; }
        .vehicle-footer span { text-align: center; }
        .btn-bayar { justify-content: center; padding: 14px 24px; }
    }
</style>

<div class="spasi"></div>

<div class="vehicle-container">

    <h2 class="list-title">Daftar Kendaraan</h2>

    <div class="vehicle-menu">
        <button class="menu-btn">+ Daftar Kendaraan</button>
        <button class="menu-btn">Verifikasi Data</button>
        <button class="menu-btn">Sinkronisasi</button>
        <button class="menu-btn">Jatuh Tempo Dekat</button>
    </div>

    @if($kendaraan)

    <div class="vehicle-card">

        <div class="vehicle-header">

            <div class="vehicle-image">
                <img src="{{ asset('motor.webp') }}" alt="Motor">
            </div>

            <div class="vehicle-info">
                <h3>{{ $kendaraan->no_polisi }}</h3>
                <p>Jatuh Tempo : {{ \Carbon\Carbon::parse($kendaraan->tax_due_date)->format('d M Y') }}</p>
            </div>

            <div class="vehicle-status">
                {{ $kendaraan->status ?? 'Aktif' }}
            </div>

        </div>

        <div class="vehicle-detail">

            <div>
                <span>Jumlah Total Pajak</span>
                <h3>Rp {{ number_format($kendaraan->tax_amount ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div>
                <span>Biaya Admin</span>
                <h3>Rp {{ number_format($kendaraan->admin_fee ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div>
                <span>SWDKLLJ</span>
                <h3>Rp {{ number_format($kendaraan->swdkllj ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div>
                <span>Denda</span>
                <h3>Rp {{ number_format($kendaraan->penalty ?? 0, 0, ',', '.') }}</h3>
            </div>

            <div class="payment-total">
                <span>Total Pembayaran</span>
                <h3>Rp {{ number_format(
                    ($kendaraan->tax_amount ?? 0) +
                    ($kendaraan->admin_fee ?? 0) +
                    ($kendaraan->swdkllj ?? 0) +
                    ($kendaraan->penalty ?? 0),
                    0, ',', '.'
                ) }}</h3>
            </div>

        </div>

        <div class="vehicle-footer">

            <span>Pembayaran pajak tahunan kendaraan Anda</span>

            <a href="{{ route('payment', ['plat' => $kendaraan->no_polisi]) }}" class="btn-bayar">
                Bayar Sekarang
            </a>

        </div>

    </div>

    @else

        <div class="alert alert-danger">
            Kendaraan tidak ditemukan.
        </div>

    @endif

    <a href="#" class="cara-cek">
        Cara Cek Pajak Kendaraan Online >
    </a>

</div>

</x-app-layout>