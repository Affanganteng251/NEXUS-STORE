@extends('layouts.app')

@section('content')

<style>
    .calc-wrapper {
        max-width: 720px;
        margin: 0 auto;
        padding: 0 16px;
    }
    .calc-title {
        font-size: 2rem;
        font-weight: 900;
        text-align: center;
        margin-bottom: 12px;
    }
    .calc-desc {
        text-align: center;
        color: var(--text-muted);
        font-size: 0.95rem;
        margin-bottom: 36px;
        line-height: 1.6;
    }
    .calc-field {
        margin-bottom: 20px;
    }
    .calc-label {
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 8px;
        display: block;
    }
    .calc-label .req {
        color: #e74c3c;
        margin-left: 2px;
    }
    .calc-input {
        background: #3a3a3a;
        border: none;
        border-radius: 10px;
        color: var(--text-main);
        font-size: 1rem;
        padding: 16px 20px;
        width: 100%;
        outline: none;
        transition: box-shadow 0.2s;
    }
    .calc-input::placeholder {
        color: #888;
    }
    .calc-input:focus {
        box-shadow: 0 0 0 2px #ff6a00;
    }
    .calc-input.is-invalid {
        box-shadow: 0 0 0 2px #e74c3c;
    }
    .calc-error {
        color: #e74c3c;
        font-size: 0.8rem;
        margin-top: 6px;
    }
    .calc-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 28px;
    }
    .btn-calc {
        background: linear-gradient(135deg, #ff6a00, #ff8c00);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 700;
        padding: 16px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-calc:hover { opacity: 0.9; transform: translateY(-1px); }
    .btn-joki {
        background: linear-gradient(135deg, #e67e00, #c0600a);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 700;
        padding: 16px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-joki:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

    .result-box {
        background: #1e1e2e;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 24px;
        margin-top: 28px;
        display: none;
    }
    .result-box.show { display: block; }
    .result-title {
        font-size: 0.85rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    .result-value {
        font-size: 2rem;
        font-weight: 900;
        color: #ff6a00;
    }
    .result-detail {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 6px;
    }
    .result-impossible {
        color: #e74c3c;
        font-weight: 700;
        font-size: 1rem;
    }
</style>

<div class="calc-wrapper">
    <h1 class="calc-title">Kalkulator Win Rate</h1>
    <p class="calc-desc">
        Digunakan untuk menghitung total jumlah pertandingan yang harus diambil untuk mencapai<br>
        target tingkat kemenangan yang diinginkan.
    </p>

    <div class="calc-field">
        <label class="calc-label">Total Pertandingan Kamu Saat Ini</label>
        <input type="number" id="totalMatch" class="calc-input" placeholder="Contoh: 223" min="0">
        <div class="calc-error" id="errMatch"></div>
    </div>

    <div class="calc-field">
        <label class="calc-label">Total Win Rate Kamu Saat Ini <span class="req">*</span></label>
        <input type="number" id="currentWR" class="calc-input" placeholder="Contoh: 54" min="0" max="100">
        <div class="calc-error" id="errWR"></div>
    </div>

    <div class="calc-field">
        <label class="calc-label">Win Rate Total yang Kamu Inginkan</label>
        <input type="number" id="targetWR" class="calc-input" placeholder="Contoh: 70" min="0" max="100">
        <div class="calc-error" id="errTarget"></div>
    </div>

    <div class="calc-buttons">
        <button class="btn-calc" onclick="calculate()">Hitung</button>
        <a href="{{ route('home') }}" class="btn-joki">Pesan Joki</a>
    </div>

    <div class="result-box" id="resultBox">
        <div class="result-title">Pertandingan yang harus dimenangkan</div>
        <div class="result-value" id="resultValue"></div>
        <div class="result-detail" id="resultDetail"></div>
    </div>
</div>

<script>
function calculate() {
    const totalMatch = parseFloat(document.getElementById('totalMatch').value);
    const currentWR = parseFloat(document.getElementById('currentWR').value);
    const targetWR  = parseFloat(document.getElementById('targetWR').value);

    let valid = true;

    document.getElementById('errMatch').textContent  = '';
    document.getElementById('errWR').textContent     = '';
    document.getElementById('errTarget').textContent = '';
    document.getElementById('totalMatch').classList.remove('is-invalid');
    document.getElementById('currentWR').classList.remove('is-invalid');
    document.getElementById('targetWR').classList.remove('is-invalid');

    if (isNaN(totalMatch) || totalMatch < 0) {
        document.getElementById('errMatch').textContent = 'Masukkan jumlah pertandingan yang valid.';
        document.getElementById('totalMatch').classList.add('is-invalid');
        valid = false;
    }
    if (isNaN(currentWR) || currentWR < 0 || currentWR > 100) {
        document.getElementById('errWR').textContent = 'Win rate harus antara 0 – 100.';
        document.getElementById('currentWR').classList.add('is-invalid');
        valid = false;
    }
    if (isNaN(targetWR) || targetWR < 0 || targetWR > 100) {
        document.getElementById('errTarget').textContent = 'Target win rate harus antara 0 – 100.';
        document.getElementById('targetWR').classList.add('is-invalid');
        valid = false;
    }
    if (!valid) return;

    const resultBox    = document.getElementById('resultBox');
    const resultValue  = document.getElementById('resultValue');
    const resultDetail = document.getElementById('resultDetail');

    resultBox.classList.add('show');

    if (targetWR <= currentWR) {
        resultValue.innerHTML  = '<span class="result-impossible">🎉 Target sudah tercapai!</span>';
        resultDetail.textContent = `Win rate kamu saat ini (${currentWR}%) sudah melebihi atau sama dengan target (${targetWR}%).`;
        return;
    }

    // currentWins = currentWR/100 * totalMatch
    // (currentWins + x) / (totalMatch + x) = targetWR / 100
    // Solve for x: x = (targetWR * totalMatch - 100 * currentWins) / (100 - targetWR)
    const currentWins = (currentWR / 100) * totalMatch;
    const denominator = 100 - targetWR;

    if (denominator === 0) {
        resultValue.innerHTML  = '<span class="result-impossible">Tidak mungkin mencapai 100% win rate.</span>';
        resultDetail.textContent = 'Target 100% membutuhkan kemenangan tak terbatas.';
        return;
    }

    const x = (targetWR * totalMatch - 100 * currentWins) / denominator;

    if (x < 0) {
        resultValue.innerHTML  = '<span class="result-impossible">🎉 Target sudah tercapai!</span>';
        resultDetail.textContent = `Win rate kamu saat ini sudah melebihi target.`;
        return;
    }

    const winsNeeded = Math.ceil(x);
    resultValue.textContent  = `${winsNeeded} kemenangan beruntun`;
    resultDetail.textContent = `Kamu perlu menang ${winsNeeded} pertandingan berturut-turut dari ${Math.round(totalMatch + winsNeeded)} total pertandingan untuk mencapai win rate ${targetWR}%.`;
}

// Allow Enter key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') calculate();
});
</script>

@endsection
