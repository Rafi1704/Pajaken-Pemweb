<x-app-layout>
<div class="container" style="max-width: 600px; margin: 50px auto; text-align: center;">
    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <div style="font-size: 60px; margin-bottom: 20px;">✅</div>
        <h2 style="color: #10b981; margin-bottom: 10px;">Pembayaran Berhasil!</h2>
        <p style="color: #666; margin-bottom: 30px;">Pembayaran pajak kendaraan Anda telah berhasil diproses.</p>
        <a href="{{ route('vehicle-list') }}" style="display: inline-block; padding: 12px 32px; background: #2563eb; color: white; border-radius: 12px; text-decoration: none; font-weight: 600;">
            Kembali ke Daftar Kendaraan
        </a>
    </div>
</div>
</x-app-layout>