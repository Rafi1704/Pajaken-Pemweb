<x-app-layout>

<style>
    .spasi { height: 80px; }
    .payment-title { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 30px; color: #1a1a2e; }
    .payment-card { background: white; border-radius: 12px; padding: 24px; max-width: 500px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
    .payment-header { display: flex; align-items: center; gap: 15px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0; margin-bottom: 20px; }
    .payment-header img { width: 60px; height: 60px; object-fit: contain; }
    .payment-header b { font-size: 18px; color: #1a1a2e; }
    .payment-header div { font-size: 14px; color: #666; }
    .payment-detail { display: flex; flex-direction: column; gap: 10px; }
    .payment-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 15px; color: #555; border-bottom: 1px solid #f5f5f5; }
    .payment-row:last-child { border-bottom: none; }
    .payment-row span:first-child { color: #777; }
    .payment-row span:last-child { font-weight: 500; color: #1a1a2e; }
    .payment-total { border-top: 2px solid #e0e0e0 !important; padding-top: 15px !important; margin-top: 5px !important; }
    .payment-total span:last-child { font-weight: bold; font-size: 18px; color: #e74c3c; }
    .bank-title { text-align: center; font-size: 18px; font-weight: bold; margin: 30px 0 20px; color: #1a1a2e; }
    .method { max-width: 500px; margin: 0 auto 30px; text-align: center; }
    .bank-btn { background: white; border: 2px solid #e2e8f0; border-radius: 10px; padding: 12px 28px; margin: 0 8px 10px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; min-width: 100px; color: #333; }
    .bank-btn:hover { border-color: #2563eb; background: #f0f4ff; transform: translateY(-2px); }
    .bank-btn.active { border-color: #2563eb; background: #dbeafe; color: #1d4ed8; }
    .transfer-box { background: #f8fafc; border-radius: 12px; padding: 20px 24px; max-width: 500px; margin: 0 auto 25px; border: 1px solid #eef2f6; }
    .transfer-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
    .transfer-top div { font-size: 14px; color: #555; line-height: 1.8; }
    .transfer-top b { color: #1a1a2e; }
    #btnSalin { background: #10b981; border: none; border-radius: 8px; padding: 8px 20px; color: white; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s ease; }
    #btnSalin:hover { background: #059669; transform: translateY(-2px); }
    .transfer-box p { font-size: 13px; color: #666; margin: 10px 0; line-height: 1.6; }
    .transfer-box p b { color: #e74c3c; font-size: 15px; }
    .action { display: flex; justify-content: center; gap: 15px; max-width: 500px; margin: 0 auto 30px; }
    .action button { padding: 12px 40px; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; border: none; min-width: 150px; }
    #btnBatal { background: #f1f3f5; color: #6b7280; }
    #btnBatal:hover { background: #e5e7eb; }
    #btnBayar { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; box-shadow: 0 4px 14px rgba(37,99,235,0.25); }
    #btnBayar:hover { background: linear-gradient(135deg, #1d4ed8, #1e40af); transform: translateY(-2px); }
    @media (max-width: 600px) {
        .bank-btn { padding: 10px 18px; margin: 0 5px 8px; min-width: 70px; font-size: 13px; }
        .transfer-top { flex-direction: column; gap: 10px; }
        #btnSalin { align-self: flex-start; }
        .action { flex-direction: column; align-items: center; }
        .action button { width: 100%; max-width: 300px; }
    }
</style>

<div class="spasi"></div>

<h2 class="payment-title">Pembayaran Pajak Kendaraan</h2>

<div class="payment-card">
    <div class="payment-header">
        <img src="{{ asset('motor.webp') }}" alt="motor">
        <div>
            <b id="platNomor">{{ $kendaraan->no_polisi }}</b><br>
            Jatuh Tempo: {{ \Carbon\Carbon::parse($kendaraan->tax_due_date)->format('d M Y') }}
        </div>
    </div>

    <div class="payment-detail">
        <div class="payment-row">
            <span>Jumlah Total Pajak</span>
            <span>Rp {{ number_format($kendaraan->tax_amount, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row">
            <span>Biaya Administrasi</span>
            <span>Rp {{ number_format($kendaraan->admin_fee, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row">
            <span>SWDKLLJ</span>
            <span>Rp {{ number_format($kendaraan->swdkllj, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row">
            <span>Denda (Jika Ada)</span>
            <span>Rp {{ number_format($kendaraan->penalty, 0, ',', '.') }}</span>
        </div>
        <div class="payment-row payment-total">
            <span>Total Pembayaran</span>
            <span>Rp {{ number_format($totalBayar ?? 0, 0, ',', '.') }}</span>
        </div>
    </div>
</div>

<div class="method">
    <h3 class="bank-title">Pilih Bank</h3>
    <button class="bank-btn" data-bank="bca">BCA</button>
    <button class="bank-btn" data-bank="bri">BRI</button>
    <button class="bank-btn" data-bank="mandiri">Mandiri</button>
    <button class="bank-btn" data-bank="bni">BNI</button>
</div>

<div class="transfer-box">
    <div class="transfer-top">
        <div>
            Pilih Bank Tujuan: <b id="namaBank">-</b><br>
            No Rekening: <b id="noRek">-</b><br>
            PT. PAJAKIN
        </div>
        <button type="button" id="btnSalin">Salin</button>
    </div>

    <p>Lakukan transfer sesuai total pembayaran ke nomor rekening di atas sebelum waktu yang ditentukan.</p>
    <p>Sisa Waktu Pembayaran: <b id="waktuSisa">2 Jam 45 Menit</b></p>
</div>

<div class="action">
    <button type="button" id="btnBatal">Batalkan</button>
    <button type="button" id="btnBayar">Cek Pembayaran</button>
</div>

<script>
    const dataBank = {
        bca: { nama: "BCA", norek: "1234 5678 9012" },
        bri: { nama: "BRI", norek: "9876 5432 1000" },
        mandiri: { nama: "Mandiri", norek: "1111 2222 3333" },
        bni: { nama: "BNI", norek: "4444 5555 6666" }
    };

    let selectedBank = null;
    let plat = "{{ $kendaraan->no_polisi }}";

    document.querySelectorAll(".bank-btn").forEach(btn => {
        btn.addEventListener("click", function() {
            document.querySelectorAll(".bank-btn").forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const kode = this.dataset.bank;
            selectedBank = kode;
            document.getElementById("namaBank").innerText = dataBank[kode].nama;
            document.getElementById("noRek").innerText = dataBank[kode].norek;
        });
    });

    document.getElementById("btnSalin").addEventListener("click", function() {
        const noRek = document.getElementById("noRek").innerText;
        if (noRek === "-") {
            alert("Pilih bank dulu!");
            return;
        }
        navigator.clipboard.writeText(noRek).then(() => {
            alert("Nomor rekening berhasil disalin!");
        }).catch(() => {
            alert("Gagal menyalin nomor rekening");
        });
    });

    document.getElementById("btnBayar").addEventListener("click", function() {
        if (!selectedBank) {
            alert("Silakan pilih bank terlebih dahulu!");
            return;
        }

        if (!plat) {
            alert("Data kendaraan tidak ditemukan!");
            return;
        }

        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '⏳ Memproses...';

        fetch("{{ route('process-payment') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                plat: plat,
                bank: selectedBank
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("✅ " + data.message);
                window.location.href = "{{ route('payment-success') }}";
            } else {
                alert("❌ " + data.message);
                btn.disabled = false;
                btn.innerHTML = 'Cek Pembayaran';
            }
        })
        .catch(error => {
            alert("❌ Terjadi kesalahan. Silakan coba lagi.");
            console.error(error);
            btn.disabled = false;
            btn.innerHTML = 'Cek Pembayaran';
        });
    });

    document.getElementById("btnBatal").addEventListener("click", function() {
        if (confirm("Yakin ingin membatalkan pembayaran?")) {
            window.location.href = "{{ route('tax-check') }}";
        }
    });

    function startCountdown(minutes) {
        let totalSeconds = minutes * 60;
        const timerElement = document.getElementById('waktuSisa');

        const interval = setInterval(() => {
            const hours = Math.floor(totalSeconds / 3600);
            const mins = Math.floor((totalSeconds % 3600) / 60);
            const secs = totalSeconds % 60;
            timerElement.textContent = `${hours} Jam ${mins} Menit ${secs} Detik`;
            if (totalSeconds <= 0) {
                clearInterval(interval);
                timerElement.textContent = "Waktu Habis!";
                timerElement.style.color = "red";
            }
            totalSeconds--;
        }, 1000);
    }

    startCountdown(165);
</script>

</x-app-layout>