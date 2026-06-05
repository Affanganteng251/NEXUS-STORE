@extends('layouts.app')

@section('content')
{{-- Tambahan CSS untuk membuat teks placeholder menjadi putih --}}
<style>
    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.7) !important; /* Warna putih dengan sedikit transparansi */
        opacity: 1 !important;
    }
    /* Memastikan teks yang diinput user juga tetap putih murni */
    .form-control {
        color: #ffffff !important; 
    }
</style>

<div class="container-fluid px-4 py-4">
<div class="row g-4">

    {{-- ═══════════ KIRI: FORM ═══════════ --}}
    <div class="col-lg-8">

        {{-- STEP 1 --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;">
                <span class="me-2">1</span> Masukkan ID Akun
            </div>
            <div class="p-4" style="background:#1a1a2e;">
                <div class="row g-3">
                    <div class="col-md-{{ $product->game == 'Mobile Legends' ? '6' : '12' }}">
                        <label class="form-label text-white fw-bold">ID Game</label>
                        <input type="text" id="game_id_input" class="form-control"
                               style="background:#0d1117;border:1px solid #2d2d4e;padding:12px;"
                               placeholder="Masukkan ID akun game kamu">
                        <small style="color:#aaa;">Contoh: 123456789</small>
                    </div>
                    @if($product->game == 'Mobile Legends')
                    <div class="col-md-6">
                        <label class="form-label text-white fw-bold">Server ID <span style="color:#aaa;">(opsional)</span></label>
                        <input type="text" id="server_id_input" class="form-control"
                               style="background:#0d1117;border:1px solid #2d2d4e;padding:12px;"
                               placeholder="Masukkan Server ID">
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- STEP 2: PILIH NOMINAL --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:linear-gradient(135deg,#ffa500,#ff6b00);color:#000;">
                <span class="me-2">2</span> Pilih Nominal
            </div>
            <div class="p-4" style="background:#1a1a2e;">
                @php
                $gameProducts = \App\Models\Product::where('game', $product->game)->where('is_active', true)->get();
                $itemImages = [
                    'Mobile Legends' => '/images/diamondml.png',
                    'Free Fire'      => '/images/diamondff.jpg',
                    'Genshin Impact' => '/images/crystal.jpg',
                    'PUBG Mobile'    => '/images/ucpubg.jpg',
                    'Valorant'       => '/images/vpvalo.jpg',
                    'Roblox'         => '/images/robux.png',
                ];
                $itemImg = $itemImages[$product->game] ?? '/images/logo.png';
                @endphp
                <div class="row g-3">
                    @foreach($gameProducts as $item)
                    <div class="col-md-4 col-6">
                        <div class="rounded-3 p-3 text-center nominal-card"
                             style="background:#0d1117;border:2px solid {{ $item->id == $product->id ? '#ffa500' : '#2d2d4e' }};cursor:pointer;transition:.2s;"
                             onclick="selectNominal({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, this)">
                            <img src="{{ $itemImg }}" alt="{{ $item->name }}"
                                 style="width:52px;height:52px;object-fit:contain;margin-bottom:8px;filter:drop-shadow(0 0 6px rgba(255,165,0,0.4));">
                            <div class="fw-bold text-white" style="font-size:.88rem;">{{ $item->name }}</div>
                            <div style="color:#ffa500;font-size:1rem;font-weight:700;">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- STEP 3: JUMLAH --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:#2d2d4e;color:#fff;">
                <span class="me-2">3</span> Masukkan Jumlah Pembelian
            </div>
            <div class="p-4" style="background:#1a1a2e;">
                <div class="d-flex align-items-center gap-3">
                    <button onclick="changeQty(-1)" type="button" class="btn fw-bold"
                            style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;width:45px;height:45px;">−</button>
                    <input type="number" id="qty_input" value="1" min="1"
                           class="form-control text-center fw-bold"
                           style="background:#0d1117;border:1px solid #2d2d4e;width:80px;height:45px;">
                    <button onclick="changeQty(1)" type="button" class="btn fw-bold"
                            style="background:#ffa500;border:none;color:#000;width:45px;height:45px;">+</button>
                </div>
            </div>
        </div>

        {{-- STEP 4: PEMBAYARAN --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:#2d2d4e;color:#fff;">
                <span class="me-2">4</span> Pilih Pembayaran
            </div>
            <div class="p-4" style="background:#1a1a2e;">
                @php
                // Data Kategori Pembayaran Baru
                $paymentCategories = [
                    'qris' => [
                        'title' => 'QRIS',
                        'best_price' => true,
                        'methods' => [
                            ['id' => 'qris_bni', 'name' => 'QRIS BNI', 'logo' => '/images/payments/qris_bni.png', 'fee' => 0, 'desc' => 'QRIS BNI'],
                            ['id' => 'qris_dana', 'name' => 'QRIS Dana', 'logo' => '/images/payments/qris_dana.png', 'fee' => 0, 'desc' => 'QRIS Dana'],
                            ['id' => 'qris_mandiri', 'name' => 'QRIS Mandiri', 'logo' => '/images/payments/qris_mandiri.png', 'fee' => 0, 'desc' => 'QRIS Mandiri'],
                            ['id' => 'qris_bca', 'name' => 'QRIS BCA', 'logo' => '/images/payments/qris_bca.png', 'fee' => 0, 'desc' => 'QRIS BCA'],
                            ['id' => 'qris_ovo', 'name' => 'QRIS OVO', 'logo' => '/images/payments/qris_ovo.png', 'fee' => 0, 'desc' => 'QRIS OVO'],
                            ['id' => 'qris_gopay', 'name' => 'QRIS Gopay', 'logo' => '/images/payments/qris_gopay.png', 'fee' => 0, 'desc' => 'QRIS Gopay'],
                            ['id' => 'qris_linkaja', 'name' => 'QRIS LinkAja', 'logo' => '/images/payments/qris_linkaja.png', 'fee' => 0, 'desc' => 'QRIS LinkAja'],
                            ['id' => 'qris_shopeepay', 'name' => 'QRIS ShopeePay', 'logo' => '/images/payments/qris_shopeepay.png', 'fee' => 0, 'desc' => 'QRIS ShopeePay'],
                        ]
                    ],
                    'cstore' => [
                        'title' => 'Convenience Store',
                        'best_price' => false,
                        'methods' => [
                            ['id' => 'superindo', 'name' => 'SUPERINDO', 'logo' => '/images/payments/superindo.png', 'fee' => 3000, 'desc' => 'SUPERINDO'],
                            ['id' => 'indomaret', 'name' => 'Indomaret', 'logo' => '/images/payments/indomaret.png', 'fee' => 3000, 'desc' => 'Biaya Layanan +3000'],
                            ['id' => 'alfamart', 'name' => 'Alfamart', 'logo' => '/images/payments/alfamart.png', 'fee' => 2000, 'desc' => 'Proses Otomatis'],
                            ['id' => 'lawson', 'name' => 'Lawson', 'logo' => '/images/payments/lawson.png', 'fee' => 2000, 'desc' => 'Lawson'],
                            ['id' => 'alfamidi', 'name' => 'Alfamidi', 'logo' => '/images/payments/alfamidi.png', 'fee' => 2000, 'desc' => 'Alfamidi'],
                        ]
                    ],
                    'transfer_bank' => [
                        'title' => 'Transfer Bank',
                        'best_price' => false,
                        'methods' => [
                            ['id' => 'tf_bri', 'name' => 'Transfer BRI', 'logo' => '/images/payments/bri.png', 'fee' => 0, 'desc' => 'Cek Otomatis 1-3 Menit'],
                        ]
                    ],
                    'ewallet' => [
                        'title' => 'E-Wallet',
                        'best_price' => false,
                        'methods' => [
                            ['id' => 'ovo', 'name' => 'OVO', 'logo' => '/images/payments/ovo.png', 'fee' => 550, 'desc' => 'Proses Otomatis'],
                            ['id' => 'shopeepay', 'name' => 'ShopeePay', 'logo' => '/images/payments/shopeepay.png', 'fee' => 550, 'desc' => 'ShopeePay'],
                            ['id' => 'dana', 'name' => 'DANA', 'logo' => '/images/payments/dana.png', 'fee' => 550, 'desc' => 'Proses Otomatis'],
                            ['id' => 'linkaja', 'name' => 'LinkAja', 'logo' => '/images/payments/linkaja.png', 'fee' => 550, 'desc' => 'LinkAja'],
                        ]
                    ],
                    'virtual_account' => [
                        'title' => 'Virtual Account',
                        'best_price' => false,
                        'methods' => [
                            ['id' => 'va_danamon', 'name' => 'Danamon VA', 'logo' => '/images/payments/danamon.png', 'fee' => 2625, 'desc' => 'Proses Otomatis'],
                            ['id' => 'va_permata', 'name' => 'Permata VA', 'logo' => '/images/payments/permata.png', 'fee' => 2625, 'desc' => 'Proses Otomatis'],
                            ['id' => 'va_cimb', 'name' => 'CIMB Niaga VA', 'logo' => '/images/payments/cimb.png', 'fee' => 2625, 'desc' => 'Proses Otomatis'],
                            ['id' => 'va_bca', 'name' => 'BCA VA', 'logo' => '/images/payments/bca.png', 'fee' => 4000, 'desc' => 'Proses Otomatis'],
                            ['id' => 'va_briva', 'name' => 'BRIVA', 'logo' => '/images/payments/briva.png', 'fee' => 2625, 'desc' => 'Proses Otomatis'],
                        ]
                    ],
                ];
                @endphp

                <div class="accordion accordion-flush" id="accordionPayment">
                    @foreach($paymentCategories as $catKey => $category)
                    <div class="mb-3 position-relative rounded-3 overflow-hidden shadow-sm" style="background:#4b4b54;">
                        
                        {{-- Badge Best Price --}}
                        @if($category['best_price'])
                        <div style="position:absolute;top:10px;right:-30px;background:#ff6b00;color:#fff;padding:4px 30px;font-size:.7rem;font-weight:900;transform:rotate(45deg);z-index:2;box-shadow:0 2px 4px rgba(0,0,0,0.3);">
                            BEST PRICE
                        </div>
                        @endif

                        {{-- Header Kategori --}}
                        <div class="px-4 py-3 d-flex justify-content-between align-items-center fw-bold text-white collapsed"
                             data-bs-toggle="collapse"
                             data-bs-target="#collapse_{{ $catKey }}"
                             style="cursor:pointer; background:#5b5b63; border-bottom:1px solid #4a4a54;">
                            <span>{{ $category['title'] }}</span>
                            <span class="fs-5">⌄</span>
                        </div>

                        {{-- Body Kategori --}}
                        <div id="collapse_{{ $catKey }}" class="collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#accordionPayment">
                            <div class="p-3" style="background:#4b4b54;">
                                <div class="row g-3">
                                    @foreach($category['methods'] as $method)
                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="payment-card d-flex flex-column p-3 rounded-3 h-100"
                                             style="background:#5b5b63; border:2px solid transparent; cursor:pointer; transition:.2s;"
                                             onclick="selectPayment('{{ $method['id'] }}', '{{ $method['name'] }}', {{ $method['fee'] }}, this)">
                                            
                                            <div class="bg-white rounded-2 d-flex align-items-center justify-content-center mb-3 p-1" style="height:45px;">
                                                <img src="{{ $method['logo'] }}" alt="{{ $method['name'] }}" 
                                                     style="max-height:100%; max-width:100%; object-fit:contain;"
                                                     onerror="this.outerHTML='<span class=\'text-dark fw-bold px-2 text-center\' style=\'font-size:.8rem;\'>{{ $method['name'] }}</span>'">
                                            </div>

                                            <div class="text-white fw-bold mb-2 price-display" data-fee="{{ $method['fee'] }}" style="font-size: 1rem;">
                                                Rp {{ number_format($product->price + $method['fee'], 0, ',', '.') }}
                                            </div>

                                            <hr style="border-top:1px dashed #8b8b93; margin:0 0 10px 0; opacity:1;">

                                            <div class="mt-auto" style="color:#d1d1d6; font-size:0.75rem; font-style:italic;">
                                                {{ $method['desc'] }}
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- STEP 5: KODE PROMO --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:#2d2d4e;color:#fff;">
                <span class="me-2">5</span> Kode Promo
            </div>
            <div class="p-4" style="background:#1a1a2e;">
                <div class="input-group">
                    <input type="text" id="promo_code" class="form-control"
                           style="background:#0d1117;border:1px solid #2d2d4e;padding:12px;"
                           placeholder="Ketik Kode Promo Kamu">
                    <button type="button" class="btn fw-bold px-4"
                            style="background:linear-gradient(135deg,#ffa500,#ff6b00);border:none;color:#000;">
                        Gunakan
                    </button>
                </div>
            </div>
        </div>

        {{-- STEP 6: KONTAK --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:#2d2d4e;color:#fff;">
                <span class="me-2">6</span> Detail Kontak
            </div>
            <div class="p-4" style="background:#1a1a2e;">
                <label class="form-label text-white fw-bold">No. WhatsApp</label>
                <div class="input-group">
                    <span class="input-group-text fw-bold"
                          style="background:#0d1117;border:1px solid #2d2d4e;color:#fff;">🇮🇩 +62</span>
                    <input type="text" id="whatsapp_input" class="form-control"
                           style="background:#0d1117;border:1px solid #2d2d4e;padding:12px;"
                           placeholder="8xx xxxx xxxx">
                </div>
                <small style="color:#aaa;">**Nomor ini akan dihubungi jika terjadi masalah</small>
            </div>
        </div>

        {{-- DESKRIPSI --}}
        <div class="rounded-3 mb-3 overflow-hidden" style="border:1px solid #2d2d4e;">
            <div class="px-4 py-3 fw-bold" style="background:#2d2d4e;color:#fff;">
                📋 Deskripsi {{ $product->game }}
            </div>
            <div class="p-4" style="background:#1a1a2e;color:#aaa;line-height:1.8;">
                Top Up {{ $product->game }} Official<br>
                &nbsp;&nbsp;• Masukkan ID {{ $product->game == 'Mobile Legends' ? '& Server' : '' }}<br>
                &nbsp;&nbsp;• Pilih Nominal<br>
                &nbsp;&nbsp;• Pilih Pembayaran<br>
                &nbsp;&nbsp;• Masukkan Kode Promo (jika ada)<br>
                &nbsp;&nbsp;• Klik Pesan Sekarang & Lakukan Pembayaran<br>
                &nbsp;&nbsp;• Diamond akan otomatis masuk ke akun kamu<br><br>
                <strong style="color:#fff;">Layanan CS:</strong><br>
                WhatsApp: +62 812-1234-5678<br>
                Instagram: @nexus_store
            </div>
        </div>

    </div>{{-- end col-lg-8 --}}

    {{-- ═══════════ KANAN: RINGKASAN ═══════════ --}}
    <div class="col-lg-4">
        <div class="sticky-top" style="top:80px;">

            {{-- Rating --}}
            <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                <div class="fw-bold text-white mb-2">Ulasan dan rating</div>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:2.5rem;font-weight:900;color:#fff;">4.99</span>
                    <div>
                        <div style="color:#ffa500;font-size:1.2rem;">★★★★★</div>
                        <small style="color:#aaa;">Berdasarkan total 6.92jt rating</small>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Order --}}
            <div class="rounded-3 p-4 mb-3" style="background:#1a1a2e;border:1px solid #2d2d4e;">
                @php
                $summaryImages = [
                    'Mobile Legends' => '/images/ml.jpg',
                    'Free Fire'      => '/images/ff.png',
                    'Genshin Impact' => '/images/gensin.jpg',
                    'PUBG Mobile'    => '/images/pubg.webp',
                    'Valorant'       => '/images/valorant.png',
                    'Roblox'         => '/images/roblox.jpg',
                ];
                @endphp
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="{{ $summaryImages[$product->game] ?? '/images/logo.png' }}"
                         style="width:55px;height:55px;border-radius:10px;object-fit:cover;">
                    <div>
                        <div class="fw-bold text-white">{{ $product->game }}</div>
                        <div id="summary_name" style="color:#aaa;font-size:.9rem;">{{ $product->name }}</div>
                    </div>
                </div>
                <hr style="border-color:#2d2d4e;">
                <table class="w-100" style="color:#aaa;">
                    <tr>
                        <td class="py-1">Metode Pembayaran</td>
                        <td class="text-end text-white fw-bold" id="summary_payment">-</td>
                    </tr>
                    <tr>
                        <td class="py-1">Harga Item</td>
                        <td class="text-end text-white fw-bold" id="summary_price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="py-1">Biaya Layanan</td>
                        <td class="text-end text-white fw-bold" id="summary_fee">Rp 0</td>
                    </tr>
                    <tr>
                        <td class="py-1">Jumlah</td>
                        <td class="text-end text-white fw-bold" id="summary_qty">1</td>
                    </tr>
                </table>
                <hr style="border-color:#2d2d4e;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-white">Total Pembayaran</span>
                    <span id="summary_total" style="color:#ffa500;font-weight:700;font-size:1.2rem;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- FORM + TOMBOL --}}
            <form method="POST" action="{{ route('orders.store', $product) }}" id="order_form">
                @csrf
                <input type="hidden" name="product_id"     id="hidden_product_id" value="{{ $product->id }}">
                <input type="hidden" name="game_id"        id="hidden_game_id">
                <input type="hidden" name="server_id"      id="hidden_server_id">
                <input type="hidden" name="payment_method" id="hidden_payment">
                <input type="hidden" name="quantity"       id="hidden_qty" value="1">
                <button type="button" id="btn_pesan" onclick="openConfirmModal()"
                        class="btn w-100 fw-bold py-3"
                        style="background:linear-gradient(135deg,#ffa500,#ff6b00);border:none;
                               color:#000;font-size:1.1rem;border-radius:10px;cursor:pointer;">
                    🛒 Pesan Sekarang!
                </button>
            </form>

        </div>
    </div>{{-- end col-lg-4 --}}

</div>{{-- end row --}}
</div>{{-- end container-fluid --}}

{{-- ═══════════ MODAL KONFIRMASI ═══════════ --}}
<div id="confirmModal"
     style="display:none;position:fixed;inset:0;z-index:9999;
            background:rgba(0,0,0,0.8);align-items:center;justify-content:center;
            pointer-events:none;">
    <div style="background:#1a1a2e;border:1px solid #2d2d4e;border-radius:16px;
                width:100%;max-width:460px;margin:20px;padding:36px 32px;
                position:relative;text-align:center;pointer-events:auto;">

        <button type="button" onclick="closeModal()"
                style="position:absolute;top:14px;right:18px;background:none;border:none;
                       color:#aaa;font-size:1.4rem;cursor:pointer;line-height:1;">✕</button>

        {{-- Icon centang --}}
        <div style="width:72px;height:72px;background:#22c55e;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;
                    margin:0 auto 20px;box-shadow:0 0 30px rgba(34,197,94,0.4);
                    font-size:2rem;color:#fff;">✓</div>

        {{-- Dekorasi --}}
        <div style="position:absolute;top:40px;left:40px;color:#ffa500;opacity:.6;font-size:1rem;">✦</div>
        <div style="position:absolute;top:30px;right:60px;color:#ff6a6a;opacity:.7;font-size:1.2rem;">✶</div>
        <div style="position:absolute;top:80px;left:60px;color:#aaa;opacity:.5;font-size:.7rem;">◇</div>
        <div style="position:absolute;top:60px;right:40px;color:#aaa;opacity:.5;font-size:.7rem;">◇</div>
        <div style="position:absolute;top:110px;right:70px;color:#ff6a6a;opacity:.5;font-size:1rem;">✶</div>

        <h5 class="fw-bold text-white mb-1">Buat Pesanan</h5>
        <p style="color:#aaa;font-size:.85rem;margin-bottom:24px;">
            Pastikan data akun Kamu dan produk yang Kamu pilih valid dan sesuai.
        </p>

        {{-- Tabel detail --}}
        <div style="background:#0d1117;border:1px solid #2d2d4e;border-radius:10px;
                    text-align:left;margin-bottom:20px;">
            <table style="width:100%;font-size:.88rem;border-collapse:collapse;">
                <tr style="border-bottom:1px solid #2d2d4e;">
                    <td style="padding:10px 16px;color:#888;">Username</td>
                    <td style="padding:10px 16px;color:#fff;font-weight:600;">{{ auth()->user()->name ?? '-' }}</td>
                </tr>
                <tr style="border-bottom:1px solid #2d2d4e;">
                    <td style="padding:10px 16px;color:#888;">ID</td>
                    <td style="padding:10px 16px;color:#fff;font-weight:600;" id="modal_game_id">-</td>
                </tr>
                
                @if($product->game == 'Mobile Legends')
                <tr style="border-bottom:1px solid #2d2d4e;">
                    <td style="padding:10px 16px;color:#888;">Server</td>
                    <td style="padding:10px 16px;color:#fff;font-weight:600;" id="modal_server">-</td>
                </tr>
                @endif
                
                <tr style="border-bottom:1px solid #2d2d4e;">
                    <td style="padding:10px 16px;color:#888;">Item</td>
                    <td style="padding:10px 16px;color:#fff;font-weight:600;" id="modal_item">-</td>
                </tr>
                <tr style="border-bottom:1px solid #2d2d4e;">
                    <td style="padding:10px 16px;color:#888;">Product</td>
                    <td style="padding:10px 16px;color:#fff;font-weight:600;" id="modal_product">-</td>
                </tr>
                <tr>
                    <td style="padding:10px 16px;color:#888;">Payment</td>
                    <td style="padding:10px 16px;color:#fff;font-weight:600;" id="modal_payment">-</td>
                </tr>
            </table>
        </div>

        {{-- Checkbox --}}
        <div class="d-flex align-items-start gap-2 mb-4 text-start" style="font-size:.8rem;color:#aaa;">
            <input type="checkbox" id="agree_check" style="margin-top:3px;accent-color:#ffa500;flex-shrink:0;">
            <label for="agree_check">
                Dengan mengklik <span style="color:#ffa500;">Pesan Sekarang</span>,
                kamu sudah menyetujui <a href="#" style="color:#ffa500;">Syarat &amp; Ketentuan</a> yang berlaku
            </label>
        </div>

        {{-- Tombol --}}
        <div class="d-flex gap-3">
            <button type="button" onclick="confirmOrder()"
                    style="flex:1;background:linear-gradient(135deg,#ffa500,#ff6b00);
                           border:none;color:#000;font-weight:700;padding:12px;
                           border-radius:10px;font-size:1rem;cursor:pointer;">
                Pesan Sekarang!
            </button>
            <button type="button" onclick="closeModal()"
                    style="flex:1;background:#1e1e3a;border:1px solid #2d2d4e;
                           color:#fff;font-weight:600;padding:12px;
                           border-radius:10px;font-size:1rem;cursor:pointer;">
                Batalkan
            </button>
        </div>
    </div>
</div>

<script>
let selectedProductId = {{ $product->id }};
let selectedPrice     = {{ $product->price }};
let selectedName      = '{!! addslashes($product->name) !!}';
let selectedPayment      = '';
let selectedPaymentLabel = '';
let selectedFee          = 0;
let qty = 1;

function selectNominal(id, name, price, el) {
    selectedProductId = id;
    selectedPrice     = price;
    selectedName      = name;
    
    // Reset border semua nominal
    document.querySelectorAll('.nominal-card').forEach(c => c.style.borderColor = '#2d2d4e');
    el.style.borderColor = '#ffa500';
    
    // Update Hidden Input & Ringkasan
    document.getElementById('summary_name').innerText  = name;
    document.getElementById('hidden_product_id').value = id;
    
    updateTotal();
}

function selectPayment(key, label, fee, el) {
    selectedPayment      = key;
    selectedPaymentLabel = label;
    selectedFee          = fee;
    
    // Reset background dan border border card payment
    document.querySelectorAll('.payment-card').forEach(c => c.style.borderColor = 'transparent');
    el.style.borderColor = '#ffa500';
    
    // Update ringkasan pembayaran & biaya
    document.getElementById('summary_payment').innerText = label;
    document.getElementById('summary_fee').innerText = 'Rp ' + fee.toLocaleString('id-ID');
    
    updateTotal();
}

function changeQty(val) {
    qty = Math.max(1, qty + val);
    document.getElementById('qty_input').value    = qty;
    document.getElementById('hidden_qty').value   = qty;
    document.getElementById('summary_qty').innerText = qty;
    updateTotal();
}

document.getElementById('qty_input').addEventListener('input', function() {
    qty = Math.max(1, parseInt(this.value) || 1);
    this.value = qty;
    document.getElementById('hidden_qty').value      = qty;
    document.getElementById('summary_qty').innerText = qty;
    updateTotal();
});

function updateTotal() {
    // Harga dasar total (Harga item * kuantitas)
    let baseTotal = selectedPrice * qty;
    let grandTotal = baseTotal + selectedFee;
    
    // Update ringkasan sebelah kanan
    document.getElementById('summary_price').innerText = 'Rp ' + baseTotal.toLocaleString('id-ID');
    document.getElementById('summary_total').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');

    // Update harga di dalam setiap card metode pembayaran agar otomatis terhitung
    document.querySelectorAll('.price-display').forEach(el => {
        let fee = parseInt(el.getAttribute('data-fee')) || 0;
        let priceWithFee = baseTotal + fee;
        el.innerText = 'Rp ' + priceWithFee.toLocaleString('id-ID');
    });
}

function openConfirmModal() {
    const gameId   = document.getElementById('game_id_input').value.trim();
    
    // Pengecekan server_id untuk mengantisipasi nilai null
    const serverIdEl = document.getElementById('server_id_input');
    const serverId = serverIdEl ? serverIdEl.value.trim() : '';

    if (!gameId)          { alert('Masukkan ID Game terlebih dahulu!');            return; }
    if (!selectedPayment) { alert('Pilih metode pembayaran terlebih dahulu!');   return; }

    document.getElementById('modal_game_id').innerText = gameId;
    
    const modalServer = document.getElementById('modal_server');
    if (modalServer) {
        modalServer.innerText = serverId || '-';
    }
    
    document.getElementById('modal_item').innerText    = selectedName;
    document.getElementById('modal_product').innerText = '{{ $product->game }}';
    document.getElementById('modal_payment').innerText = selectedPaymentLabel;

    const modal = document.getElementById('confirmModal');
    modal.style.display       = 'flex';
    modal.style.pointerEvents = 'auto';
}

function closeModal() {
    const modal = document.getElementById('confirmModal');
    modal.style.display       = 'none';
    modal.style.pointerEvents = 'none';
}

function confirmOrder() {
    const checkbox = document.getElementById('agree_check');
    if (!checkbox.checked) {
        alert('Centang syarat & ketentuan terlebih dahulu!');
        return;
    }
    
    document.getElementById('hidden_game_id').value    = document.getElementById('game_id_input').value;
    
    const serverIdEl = document.getElementById('server_id_input');
    document.getElementById('hidden_server_id').value  = serverIdEl ? serverIdEl.value : '';
    
    document.getElementById('hidden_payment').value    = selectedPayment;
    document.getElementById('hidden_product_id').value = selectedProductId;
    document.getElementById('order_form').submit();
}
</script>
@endsection