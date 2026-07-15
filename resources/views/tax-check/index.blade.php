<x-app-layout>
<div class="tax-container">
    <div class="tax-check-content">
        <h1>Cek Pajak Kendaraan</h1>
        <div class="tax-check-form">
            <form id="taxCheckForm" onsubmit="return checkTax(event)">
                <div class="form-group">
                    <label for="plat">Masukkan Nomor Polisi</label>
                    <input type="text" id="plat" name="plat" placeholder="Contoh: B 1234 ABC" required>
                </div>
                <button type="submit" class="btn-tax-primary">Cek Pajak</button>
            </form>
            <div id="result" class="result-box"></div>
        </div>
    </div>
</div>

<script>
function checkTax(event) {
    event.preventDefault();
    const plat = document.getElementById('plat').value;
    const resultDiv = document.getElementById('result');

    if (!plat) {
        resultDiv.innerHTML = '<div class="alert alert-warning">Silakan masukkan nomor polisi</div>';
        return false;
    }

    fetch(`{{ route('cekpajak') }}?plat=${encodeURIComponent(plat)}`)
        .then(response => response.text())
        .then(data => {
            if (data === 'ada') {
                localStorage.setItem("plat", plat);
                window.location.href = "{{ route('vehicle-list') }}?plat=" + encodeURIComponent(plat);
            } else {
                resultDiv.innerHTML = '<div class="alert alert-danger">❌ Kendaraan tidak ditemukan. Periksa kembali nomor polisi Anda.</div>';
            }
        })
        .catch(error => {
            resultDiv.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>';
        });

    return false;
}
</script>
</x-app-layout>