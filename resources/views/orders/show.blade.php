@extends('layouts.app')
@section('content')
@php
$gameImages = [
    'Mobile Legends' => '/images/ml.jpg',
    'Free Fire'      => '/images/ff.png',
    'Genshin Impact' => '/images/gensin.jpg',
    'PUBG Mobile'    => '/images/pubg.webp',
    'Valorant'       => '/images/vpvalo.jpg',
    'Roblox'         => '/images/roblox.jpg',
];

$isCompleted  = $order->status === 'completed';
$isProcessing = $order->status === 'processing';
$isPending    = $order->status === 'pending';

$currentStep = match($order->status) {
    'pending'    => 1,
    'processing' => 2,
    'completed'  => 4, 
    default      => 1,
};

$invoiceNo   = 'NSX' . now()->format('Ymd') . strtoupper(substr(md5($order->id), 0, 10));
$completedAt = $order->updated_at->timezone('Asia/Jakarta')->format('d M Y H:i:s') . ' WIB';
$createdAt   = $order->created_at->timezone('Asia/Jakarta')->format('d M Y H:i:s');

// Menghitung sisa detik (24 Jam dari waktu pembuatan)
$remainingSeconds = max(0, $order->created_at->addHours(24)->timestamp - now()->timestamp);
@endphp

{{-- BANNER --}}
@if($isCompleted)
<div class="w-100 text-center position-relative overflow-hidden"
     style="background:#22c55e;min-height:280px;
            display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <div style="position:absolute;top:30px;left:200px;color:#fff;opacity:.5;font-size:.7rem;">◇</div>
    <div style="position:absolute;top:60px;left:350px;color:#fff;opacity:.7;font-size:1rem;">✶</div>
    <div style="position:absolute;top:20px;right:300px;color:#fff;opacity:.4;font-size:.7rem;">◇</div>
    <div style="position:absolute;top:50px;right:200px;color:#fff;opacity:.7;font-size:1.2rem;">✶</div>
    <div style="position:absolute;bottom:40px;left:250px;color:#fff;opacity:.4;font-size:.7rem;">◇</div>
    <div style="position:absolute;bottom:30px;right:250px;color:#fff;opacity:.5;font-size:.6rem;">◇</div>
    <div style="width:80px;height:80px;background:rgba(255,255,255,0.2);border-radius:50%;
                display:flex;align-items:center;justify-content:center;margin-bottom:20px;
                border:3px solid rgba(255,255,255,0.5);">
        <div style="width:60px;height:60px;background:#16a34a;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;
                    font-size:1.8rem;color:#fff;font-weight:700;">✓</div>
    </div>
    <h3 class="fw-bold mb-2" style="color:#fff;text-shadow:0 2px 8px rgba(0,0,0,0.2);">Pesanan Selesai!</h3>
    <p style="color:rgba(255,255,255,.9);font-size:.95rem;">Pesanan kamu sudah berhasil diproses!</p>
</div>
@elseif($isProcessing)
<div class="w-100 py-5 text-center"
     style="background:linear-gradient(135deg,#3b82f6,#1d4ed8);min-height:200px;
            display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <div style="font-size:3rem;margin-bottom:12px;">⚙️</div>
    <h4 class="fw-bold mb-2" style="color:#fff;">Sedang Diproses</h4>
    <p style="color:rgba(255,255,255,.8);font-size:.9rem;">
        Pembayaran diterima, diamond sedang dikirim ke akun kamu.
    </p>
</div>
@else
<div class="w-100 py-5 text-center"
     style="background:linear-gradient(135deg,#fbbf24,#f59e0b);min-height:200px;
            display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <div style="font-size:3rem;margin-bottom:12px;">🖥️</div>
    <h4 class="fw-bold mb-2" style="color:#000;">Menunggu Pembayaran</h4>
    <p style="color:rgba(0,0,0,.7);font-size:.9rem;">
        Silahkan untuk melakukan pembayaran dengan metode yang kamu pilih.
    </p>
</div>
@endif

<div class="container py-4" style="max-width:1100px;">
{{-- PROGRESS BAR --}}
<div class="mb-4">
    <div class="fw-bold text-white mb-3">Progress Transaksi</div>
    <div style="display:flex;align-items:flex-start;">
        @php
        $steps = [
            ['label' => 'Transaksi Dibuat', 'desc' => 'Transaksi telah berhasil dibuat.'],
            ['label' => 'Pembayaran',        'desc' => 'Silakan melakukan pembayaran.'],
            ['label' => 'Sedang Di Proses',  'desc' => 'Pembelian sedang dalam proses.'],
            ['label' => 'Transaksi Selesai', 'desc' => 'Transaksi telah berhasil dilakukan.'],
        ];
        @endphp

        @foreach($steps as $i => $step)
        @php
            $done   = $i < $currentStep;
            $active = $i === $currentStep;
        @endphp
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;position:relative;z-index:2;">
            <div class="step-circle" data-index="{{ $i }}"
                 style="width:38px;height:38px;border-radius:50%;
                        background:{{ $done ? '#22c55e' : ($active ? '#fbbf24' : '#2d2d4e') }};
                        border:2px solid {{ $done ? '#22c55e' : ($active ? '#fbbf24' : '#2d2d4e') }};
                        display:flex;align-items:center;justify-content:center;
                        color:{{ $active ? '#000' : '#fff' }};
                        font-size:.9rem;font-weight:700;
                        box-shadow:{{ $done ? '0 0 12px rgba(34,197,94,0.5)' : ($active ? '0 0 12px rgba(251,191,36,0.5)' : 'none') }};
                        transition:all 0.5s ease;">✓</div>
            <div class="mt-2 text-center" style="font-size:.75rem;padding:0 4px;">
                <div class="step-label" data-index="{{ $i }}"
                     style="color:{{ $done ? '#22c55e' : ($active ? '#fbbf24' : '#555') }};
                            font-weight:{{ $active ? '700' : '500' }};
                            transition:color 0.5s ease;">{{ $step['label'] }}</div>
                <div style="color:#555;font-size:.7rem;margin-top:2px;">{{ $step['desc'] }}</div>
            </div>
        </div>
        @if($i < count($steps) - 1)
        <div class="step-line" data-index="{{ $i }}"
             style="height:2px;flex:1;margin-top:18px;position:relative;z-index:1;
                    background:{{ $done ? '#22c55e' : '#2d2d4e' }};
                    transition:background 0.5s ease;"></div>
        @endif
        @endforeach
    </div>
</div>

{{-- TIMESTAMP --}}
<div class="mb-3" style="color:#aaa;font-size:.9rem;">{{ $createdAt }}</div>

{{-- COUNTDOWN --}}
@if($isPending || $isProcessing)
<div class="mb-4">
    <div id="countdown"
         style="display:inline-block;background:#ffa500;color:#000;
                font-weight:700;padding:8px 20px;border-radius:30px;font-size:1rem;">
        ⏱ Menghitung...
    </div>
</div>
@endif

<div class="row g-4">
    {{-- KIRI --}}
    <div class="col-lg-6">
        {{-- Info Akun --}}
        <div class="rounded-3 p-0 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;background:#1a1a2e;">
            <div class="p-4">
                <div class="fw-bold text-white mb-3">Informasi Akun</div>
                <div class="d-flex gap-3 align-items-start">
                    <div style="flex-shrink:0;text-align:center;">
                        <img src="{{ $gameImages[$order->product->game] ?? '/images/logo.png' }}"
                             style="width:90px;height:90px;border-radius:10px;object-fit:cover;display:block;">
                        <div style="margin-top:6px;font-size:.7rem;color:#aaa;line-height:1.4;">
                            {{ $order->product->game }}<br>
                            <span style="color:#ffa500;">{{ $order->product->name }}</span>
                        </div>
                    </div>
                    <table style="font-size:.88rem;flex:1;">
                        <tr>
                            <td style="padding:6px 12px 6px 0;color:#888;white-space:nowrap;">Nickname</td>
                            <td style="padding:6px 0;color:#fff;font-weight:600;">: {{ auth()->user()->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 12px 6px 0;color:#888;">ID</td>
                            <td style="padding:6px 0;color:#fff;font-weight:600;">: {{ $order->game_id }}</td>
                        </tr>
                        <tr>
                            <td style="padding:6px 12px 6px 0;color:#888;">Server</td>
                            <td style="padding:6px 0;color:#fff;font-weight:600;">: {{ $order->server_id ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Rincian Pembayaran --}}
        <div class="rounded-3 overflow-hidden mb-3" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 d-flex justify-content-between align-items-center"
                 style="background:#1a1a2e;cursor:pointer;" onclick="toggleSection('rincian','r_arrow')">
                <span class="fw-bold text-white">Rincian Pembayaran</span>
                <span id="r_arrow" style="color:#aaa;font-size:1.1rem;">▾</span>
            </div>
            <div id="rincian" style="background:#141428;padding:0 20px;">
                <table class="w-100" style="font-size:.88rem;border-collapse:collapse;">
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:12px 0;color:#888;">Harga</td>
                        <td style="padding:12px 0;text-align:right;color:#fff;">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:12px 0;color:#888;">Jumlah</td>
                        <td style="padding:12px 0;text-align:right;color:#fff;">{{ $order->quantity ?? 1 }}x</td>
                    </tr>
                    <tr style="border-bottom:1px solid #2d2d4e;">
                        <td style="padding:12px 0;color:#888;">Subtotal</td>
                        <td style="padding:12px 0;text-align:right;color:#fff;">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:12px 0;color:#888;">Biaya</td>
                        <td style="padding:12px 0;text-align:right;color:#fff;">Rp 0</td>
                    </tr>
                </table>
            </div>
            <div style="background:#1a1a2e;padding:14px 20px;border-top:1px solid #2d2d4e;
                        display:flex;justify-content:space-between;align-items:center;">
                <span class="fw-bold text-white">Total Pembayaran</span>
                <span style="color:#ffa500;font-weight:700;font-size:1.05rem;">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Instruksi --}}
        <div class="rounded-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 d-flex justify-content-between align-items-center"
                 style="background:#1a1a2e;cursor:pointer;" onclick="toggleSection('instruksi','i_arrow')">
                <span class="fw-bold text-white">Instruksi Pembayaran</span>
                <span id="i_arrow" style="color:#aaa;font-size:1.1rem;">▾</span>
            </div>
            <div id="instruksi" style="background:#141428;padding:16px 20px;color:#aaa;font-size:.85rem;line-height:2;">
                @if($isCompleted)
                    <strong style="color:#22c55e;">✓ Pembayaran telah berhasil dikonfirmasi.</strong><br>
                    Diamond / item sudah dikirim ke akun kamu. Terima kasih!
                @elseif(str_contains(strtolower($order->payment_method), 'qris') || str_contains(strtolower($order->payment_method), 'gopay'))
                    <strong style="color:#fff;">Cara Melakukan Pembayaran</strong><br>
                    1. Buka aplikasi GoPay / e-wallet kamu<br>
                    2. Download Code QR pembayaran<br>
                    3. Buka fitur scan QRIS di aplikasimu<br>
                    4. Upload / scan Image Code QR<br>
                    5. Masukkan nominal dan Bayar
                @else
                    <strong style="color:#fff;">Cara Melakukan Pembayaran</strong><br>
                    1. Pilih metode pembayaran yang tersedia<br>
                    2. Ikuti instruksi pembayaran<br>
                    3. Simpan bukti pembayaran<br>
                    4. Tunggu konfirmasi dari tim kami
                @endif
            </div>
        </div>
    </div>

    {{-- KANAN --}}
    <div class="col-lg-6">
        <div class="rounded-3 p-4" style="background:#1a1a2e;border:1px solid #2d2d4e;">
            <div class="mb-3">
                <div style="color:#888;font-size:.82rem;margin-bottom:3px;">Metode Pembayaran</div>
                <div class="fw-bold text-white">{{ strtoupper($order->payment_method) }}</div>
            </div>

            <div class="mb-3">
                <div style="color:#888;font-size:.82rem;margin-bottom:3px;">Nomor Invoice</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-white" style="font-size:.85rem;letter-spacing:.5px;"
                          id="invoice_text">{{ $invoiceNo }}</span>
                    <span style="color:#aaa;cursor:pointer;font-size:1rem;"
                          onclick="copyInvoice()" title="Salin">📋</span>
                </div>
            </div>

            <div class="d-flex gap-3 mb-4 flex-wrap">
                <div>
                    <div style="color:#888;font-size:.82rem;margin-bottom:4px;">Status Pembayaran</div>
                    <span id="badge_payment"
                          style="padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:700;
                                 background:{{ $isCompleted ? '#14532d' : '#7c3f00' }};
                                 color:{{ $isCompleted ? '#4ade80' : '#fbbf24' }};">
                        {{ $isCompleted ? 'PAID' : 'UNPAID' }}
                    </span>
                </div>
                <div>
                    <div style="color:#888;font-size:.82rem;margin-bottom:4px;">Status Transaksi</div>
                    <span id="badge_status"
                          style="padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:700;
                                 background:{{ $isCompleted ? '#14532d' : '#1e3a5f' }};
                                 color:{{ $isCompleted ? '#4ade80' : '#60a5fa' }};">
                        {{ $isCompleted ? 'SUCCESS' : strtoupper($order->status) }}
                    </span>
                </div>
            </div>

            <div class="mb-4">
                <div style="color:#888;font-size:.82rem;margin-bottom:3px;">Pesan</div>
                <div id="status_message" style="color:#fff;font-weight:600;font-size:.9rem;">
                    @if($isCompleted)
                        Transaction completed at {{ $completedAt }}
                    @else
                        Your order is being processed. Please wait!
                    @endif
                </div>
            </div>

            {{-- QR / Sukses --}}
            @if($isCompleted)
            <div class="text-center py-3">
                <div style="width:70px;height:70px;background:#14532d;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 16px;border:3px solid #22c55e;">
                    <span style="color:#4ade80;font-size:2rem;font-weight:700;">✓</span>
                </div>
                <div class="fw-bold mb-1" style="font-size:1.1rem;color:#22c55e;">Transaksi Berhasil!</div>
                <div style="color:#4ade80;font-size:.88rem;">Diamond telah dikirim ke akun kamu.</div>
            </div>
            @else
            <div class="text-center" id="qr_section">
                <div style="background:#fff;display:inline-block;padding:14px;border-radius:12px;margin-bottom:12px;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode('NEXUS-' . $invoiceNo . '-RP' . $order->total_price) }}"
                         alt="QR Code" style="width:160px;height:160px;display:block;">
                </div>
                <br>
                <a href="https://api.qrserver.com/v1/create-qr-code/?size=400x400&data={{ urlencode('NEXUS-' . $invoiceNo . '-RP' . $order->total_price) }}"
                   download="qr-{{ $invoiceNo }}.png"
                   style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;
                          font-weight:700;padding:10px 24px;border-radius:8px;
                          text-decoration:none;font-size:.9rem;">
                    ⬇ Unduh Kode QR
                </a>
                <p style="color:#555;font-size:.75rem;margin-top:8px;">
                    Screenshot jika QR Code tidak bisa di download.
                </p>
            </div>
            @endif

        </div>

        {{-- Tombol aksi --}}
        <div class="d-flex gap-3 mt-3">
            <a href="{{ route('orders.index') }}"
               style="flex:1;background:#1a1a2e;border:1px solid #2d2d4e;color:#fff;
                      font-weight:600;padding:12px;border-radius:10px;
                      text-align:center;text-decoration:none;font-size:.9rem;">
                📋 My Orders
            </a>
            <a href="{{ route('home') }}"
               style="flex:1;background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;
                      font-weight:700;padding:12px;border-radius:10px;
                      text-align:center;text-decoration:none;font-size:.9rem;">
                🛒 Top Up Lagi
            </a>
        </div>
    </div>
</div>
</div>

<script>
function toggleSection(id, arrowId) {
    const el    = document.getElementById(id);
    const arrow = document.getElementById(arrowId);
    const open  = el.style.display !== 'none';
    el.style.display = open ? 'none' : 'block';
    arrow.innerText  = open ? '▸' : '▾';
}

function copyInvoice() {
    const txt = document.getElementById('invoice_text').innerText;
    navigator.clipboard.writeText(txt).then(() => alert('Invoice disalin: ' + txt));
}

@if($isPending || $isProcessing)

const updateUrl  = '{{ route('orders.updateStatus', $order) }}';
const csrfToken  = '{{ csrf_token() }}';
const circles    = document.querySelectorAll('.step-circle');
const lines      = document.querySelectorAll('.step-line');
const stepLabels = document.querySelectorAll('.step-label');
const cdEl       = document.getElementById('countdown');

function setCircle(i, state) {
    const c = circles[i];
    const l = stepLabels[i];
    if (!c) return;
    if (state === 'done') {
        c.style.background  = '#22c55e';
        c.style.borderColor = '#22c55e';
        c.style.boxShadow   = '0 0 12px rgba(34,197,94,0.5)';
        c.style.color       = '#fff';
        if (l) { l.style.color = '#22c55e'; l.style.fontWeight = '500'; }
    } else if (state === 'active') {
        c.style.background  = '#fbbf24';
        c.style.borderColor = '#fbbf24';
        c.style.boxShadow   = '0 0 12px rgba(251,191,36,0.5)';
        c.style.color       = '#000';
        if (l) { l.style.color = '#fbbf24'; l.style.fontWeight = '700'; }
    } else {
        c.style.background  = '#2d2d4e';
        c.style.borderColor = '#2d2d4e';
        c.style.boxShadow   = 'none';
        c.style.color       = '#fff';
        if (l) { l.style.color = '#555'; l.style.fontWeight = '500'; }
    }
}

function setLine(i, done) {
    const line = lines[i];
    if (line) line.style.background = done ? '#22c55e' : '#2d2d4e';
}

function updateBadges(payTxt, txTxt, payColor, txColor, payBg, txBg) {
    const bp = document.getElementById('badge_payment');
    const bs = document.getElementById('badge_status');
    if (bp) { bp.innerText = payTxt; bp.style.color = payColor; bp.style.background = payBg; }
    if (bs) { bs.innerText = txTxt;  bs.style.color = txColor;  bs.style.background = txBg; }
}

async function pushStatus(status) {
    try {
        await fetch(updateUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ status })
        });
    } catch(e) { console.error(e); }
}

// Fungsi Countdown Format 24 Jam dengan Limit Proses 30 Detik
function startCountdown(displaySeconds, processLimit, label, onProcessDone) {
    let currentDisplay = displaySeconds;
    let elapsedProcess = 0; // Menghitung detik berjalan

    if (cdEl) {
        cdEl.style.background = '#ffa500';
        cdEl.style.color      = '#000';
    }

    const formatTime = (secs) => {
        let h = Math.floor(secs / 3600).toString().padStart(2, '0');
        let m = Math.floor((secs % 3600) / 60).toString().padStart(2, '0');
        let s = (secs % 60).toString().padStart(2, '0');
        return `${h}:${m}:${s}`;
    };
    
    if (cdEl && currentDisplay > 0) cdEl.innerText = `⏱ ${label} (${formatTime(currentDisplay)})`;

    const iv = setInterval(() => {
        currentDisplay--;
        elapsedProcess++;
        
        // 1. CEK BATAS PROSES LEBIH DULU
        if (elapsedProcess >= processLimit) {
            clearInterval(iv);
            if(onProcessDone) onProcessDone();
            return; // Hentikan fungsi disini agar tidak lanjut ke cek waktu habis
        }

        // 2. BARU CEK WAKTU TAMPILAN HABIS
        if (currentDisplay <= 0) { 
            clearInterval(iv); 
            if(cdEl) cdEl.innerText = '⏱ Waktu Habis';
            return;
        }

        // 3. Update tampilan waktu mundur
        if (cdEl) cdEl.innerText = `⏱ ${label} (${formatTime(currentDisplay)})`;

    }, 1000);
}

@if($isPending)
setCircle(0, 'done');   setLine(0, true);
setCircle(1, 'active');
setCircle(2, 'idle');
setCircle(3, 'idle');

// Tampilan mundur dari $remainingSeconds (24 Jam), tapi eksekusi pindah ke processing setelah 30 detik
startCountdown({{ $remainingSeconds }}, 30, 'Menunggu Pembayaran', async () => {
    setCircle(1, 'done'); setLine(1, true);
    setCircle(2, 'active');
    updateBadges('PAID', 'PROCESSING', '#4ade80', '#fbbf24', '#14532d', '#7c3f00');
    if (cdEl) { cdEl.style.background = '#3b82f6'; cdEl.style.color = '#fff'; }
    await pushStatus('processing');

    // Untuk Sedang Diproses, tampil 30 detik, eksekusi selesai di 30 detik
    startCountdown(30, 30, 'Sedang Diproses', async () => {
        setCircle(2, 'done'); setLine(2, true);
        setCircle(3, 'done');
        updateBadges('PAID', 'SUCCESS', '#4ade80', '#4ade80', '#14532d', '#14532d');
        if (cdEl) {
            cdEl.innerText        = '✓ Transaksi Selesai!';
            cdEl.style.background = '#22c55e';
            cdEl.style.color      = '#fff';
        }
        await pushStatus('completed');
        setTimeout(() => location.reload(), 2000); // Otomatis refresh memuat tampilan sukses utuh
    });
});

@elseif($isProcessing)
setCircle(0, 'done'); setLine(0, true);
setCircle(1, 'done'); setLine(1, true);
setCircle(2, 'active');
setCircle(3, 'idle');
updateBadges('PAID', 'PROCESSING', '#4ade80', '#fbbf24', '#14532d', '#7c3f00');

startCountdown(30, 30, 'Sedang Diproses', async () => {
    setCircle(2, 'done'); setLine(2, true);
    setCircle(3, 'done');
    updateBadges('PAID', 'SUCCESS', '#4ade80', '#4ade80', '#14532d', '#14532d');
    if (cdEl) {
        cdEl.innerText        = '✓ Transaksi Selesai!';
        cdEl.style.background = '#22c55e';
        cdEl.style.color      = '#fff';
    }
    await pushStatus('completed');
    setTimeout(() => location.reload(), 2000);
});
@endif

@endif
</script>
@endsection