<?php

namespace App\Models;

use App\Services\QrisGenerator;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Eloquent untuk tabel "orders" (menyimpan transaksi pesanan, metode pembayaran digital,
 * kode referensi/VA, status pembayaran Terbayar/Belum Bayar, dan status pengiriman).
 */
#[Fillable([
    'order_code',
    'user_id',
    'customer_name',
    'customer_phone',
    'shipping_address',
    'payment_method',
    'payment_status',
    'payment_reference',
    'paid_at',
    'notes',
    'total_amount',
    'status',
])]
class Order extends Model
{
    public const PAYMENT_STATUS_UNPAID = 'belum_bayar';

    public const PAYMENT_STATUS_PAID = 'terbayar';

    public const PAYMENT_STATUSES = [
        self::PAYMENT_STATUS_UNPAID => 'Belum Bayar',
        self::PAYMENT_STATUS_PAID => 'Terbayar',
    ];

    public const STATUSES = [
        'menunggu' => 'Menunggu Konfirmasi',
        'diproses' => 'Sedang Diproses',
        'dikirim' => 'Dalam Pengiriman',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PAYMENT_METHODS = [
        'qris' => 'QRIS Instan',
        'gopay' => 'GoPay',
        'ovo' => 'OVO',
        'dana' => 'DANA',
        'shopeepay' => 'ShopeePay',
        'transfer_bca' => 'BCA Virtual Account',
        'va_mandiri' => 'Mandiri Virtual Account',
        'va_bri' => 'BRI Virtual Account (BRIVA)',
        'va_bni' => 'BNI Virtual Account',
        'cod_toko' => 'Ambil & Bayar di Toko',
    ];

    public const PAYMENT_CATALOG = [
        'qris' => [
            'label' => 'QRIS Instan',
            'group' => 'ewallet',
            'group_label' => 'Dompet Digital & QRIS',
            'logo' => '/images/payments/qris.svg',
            'subtitle' => 'Scan QR dari semua e-wallet & m-banking',
            'account_label' => 'ID Merchant QRIS simakomputer.',
            'account_number' => 'ID1026000088991',
            'instruction' => 'Pindai kode QRIS melalui GoPay, OVO, DANA, ShopeePay, atau aplikasi mobile banking apa pun lalu klik konfirmasi pembayaran.',
        ],
        'gopay' => [
            'label' => 'GoPay',
            'group' => 'ewallet',
            'group_label' => 'Dompet Digital & QRIS',
            'logo' => '/images/payments/gopay.svg',
            'subtitle' => 'Bayar instan via aplikasi GoPay / Gojek',
            'account_label' => 'Nomor Tujuan GoPay',
            'account_number' => '0812-8800-5160',
            'instruction' => 'Kirim nominal tepat ke akun GoPay simakomputer. Official (0812-8800-5160) atau pindai QR GoPay lalu konfirmasi pembayaran.',
        ],
        'ovo' => [
            'label' => 'OVO',
            'group' => 'ewallet',
            'group_label' => 'Dompet Digital & QRIS',
            'logo' => '/images/payments/ovo.svg',
            'subtitle' => 'Transfer saldo OVO Cash bebas ribet',
            'account_label' => 'Nomor Tujuan OVO',
            'account_number' => '0812-8800-5160',
            'instruction' => 'Buka aplikasi OVO, transfer sesuai total tagihan ke 0812-8800-5160 a.n. simakomputer. Official lalu tekan konfirmasi pembayaran.',
        ],
        'dana' => [
            'label' => 'DANA',
            'group' => 'ewallet',
            'group_label' => 'Dompet Digital & QRIS',
            'logo' => '/images/payments/dana.svg',
            'subtitle' => 'Bayar langsung dari saldo DANA',
            'account_label' => 'Nomor Tujuan DANA',
            'account_number' => '0812-8800-5160',
            'instruction' => 'Kirim saldo melalui aplikasi DANA ke nomor 0812-8800-5160 a.n. simakomputer. Official sesuai nominal pesanan.',
        ],
        'shopeepay' => [
            'label' => 'ShopeePay',
            'group' => 'ewallet',
            'group_label' => 'Dompet Digital & QRIS',
            'logo' => '/images/payments/shopeepay.svg',
            'subtitle' => 'Pembayaran cepat via saldo ShopeePay',
            'account_label' => 'Nomor Tujuan ShopeePay',
            'account_number' => '0812-8800-5160',
            'instruction' => 'Buka ShopeePay, pilih Transfer ke 0812-8800-5160 a.n. simakomputer. Official lalu klik konfirmasi pembayaran.',
        ],
        'transfer_bca' => [
            'label' => 'BCA Virtual Account',
            'group' => 'bank',
            'group_label' => 'Transfer & Virtual Account Bank',
            'logo' => '/images/payments/bca.svg',
            'subtitle' => 'myBCA, m-BCA, KlikBCA, ATM BCA',
            'account_label' => 'Nomor Virtual Account BCA',
            'account_number' => '3901 0812 8800 5160',
            'instruction' => 'Masuk ke m-BCA / myBCA, pilih m-Transfer > BCA Virtual Account, masukkan nomor VA dan bayar sesuai total tagihan.',
        ],
        'va_mandiri' => [
            'label' => 'Mandiri Virtual Account',
            'group' => 'bank',
            'group_label' => 'Transfer & Virtual Account Bank',
            'logo' => '/images/payments/mandiri.svg',
            'subtitle' => 'Livin by Mandiri & ATM Mandiri',
            'account_label' => 'Nomor Virtual Account Mandiri',
            'account_number' => '8950 8812 8800 5160',
            'instruction' => 'Buka Livin by Mandiri, pilih menu Bayar > Virtual Account, masukkan nomor VA simakomputer. lalu selesaikan transaksi.',
        ],
        'va_bri' => [
            'label' => 'BRI Virtual Account (BRIVA)',
            'group' => 'bank',
            'group_label' => 'Transfer & Virtual Account Bank',
            'logo' => '/images/payments/bri.svg',
            'subtitle' => 'BRImo & ATM Bank BRI',
            'account_label' => 'Nomor BRIVA',
            'account_number' => '8881 0812 8800 5160',
            'instruction' => 'Buka aplikasi BRImo, pilih menu BRIVA, masukkan nomor pembayaran lalu konfirmasi transaksi sesuai total tagihan.',
        ],
        'va_bni' => [
            'label' => 'BNI Virtual Account',
            'group' => 'bank',
            'group_label' => 'Transfer & Virtual Account Bank',
            'logo' => '/images/payments/bni.svg',
            'subtitle' => 'wondr by BNI & ATM BNI',
            'account_label' => 'Nomor Virtual Account BNI',
            'account_number' => '8277 0812 8800 5160',
            'instruction' => 'Masuk ke wondr by BNI / BNI Mobile, pilih Transfer > Virtual Account Billing, masukkan nomor VA dan selesaikan pembayaran.',
        ],
        'cod_toko' => [
            'label' => 'Ambil & Bayar di Toko',
            'group' => 'store',
            'group_label' => 'Bayar di Showroom',
            'logo' => null,
            'subtitle' => 'Cek unit langsung & bayar di kasir showroom',
            'account_label' => 'Lokasi Showroom',
            'account_number' => 'Showroom simakomputer. Salatiga',
            'instruction' => 'Tunjukkan kode pesanan Anda saat datang ke showroom simakomputer. untuk cek fisik unit dan pelunasan di kasir.',
        ],
    ];

    /**
     * Mengatur konversi tipe data total tagihan (integer) dan waktu bayar paid_at (datetime).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Relasi Many-to-One: pengguna (pelanggan) pemilik pesanan ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi One-to-Many: seluruh baris produk yang dibeli dalam pesanan ini.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Memformat total tagihan pesanan ke format Rupiah Indonesia.
     */
    public function formattedTotal(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    /**
     * Mengembalikan label status pemrosesan/pengiriman pesanan yang mudah dibaca.
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Mengembalikan nama metode pembayaran yang dipilih pelanggan.
     */
    public function paymentLabel(): string
    {
        return self::PAYMENT_CATALOG[$this->payment_method]['label']
            ?? self::PAYMENT_METHODS[$this->payment_method]
            ?? $this->payment_method;
    }

    /**
     * Mengambil metadata lengkap metode pembayaran (logo, label rekening/VA, nomor, dan instruksi).
     *
     * @return array<string, mixed>
     */
    public function paymentMeta(): array
    {
        return self::PAYMENT_CATALOG[$this->payment_method] ?? [
            'label' => $this->paymentLabel(),
            'group' => 'bank',
            'group_label' => 'Pembayaran Digital',
            'logo' => null,
            'subtitle' => 'Pembayaran digital',
            'account_label' => 'Kode Pembayaran',
            'account_number' => $this->payment_reference ?: '-',
            'instruction' => 'Selesaikan pembayaran sesuai nominal tagihan lalu konfirmasi status pembayaran.',
        ];
    }

    /**
     * Mengembalikan path file logo SVG resmi metode pembayaran (null jika Bayar di Toko).
     */
    public function paymentLogo(): ?string
    {
        return self::PAYMENT_CATALOG[$this->payment_method]['logo'] ?? null;
    }

    /**
     * Mengecek apakah pembayaran pesanan sudah dikonfirmasi sebagai Terbayar.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_PAID;
    }

    /**
     * Mengembalikan label status konfirmasi pembayaran ("Terbayar" atau "Belum Bayar").
     */
    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? 'Belum Bayar';
    }

    /**
     * Mengecek apakah pesanan ini menggunakan metode pembayaran QRIS Instan.
     */
    public function isQris(): bool
    {
        return $this->payment_method === 'qris';
    }

    /**
     * Menghasilkan string payload EMVCo QRIS dinamis sesuai total tagihan dan kode pesanan.
     */
    public function qrisPayload(): string
    {
        return QrisGenerator::buildPayload($this->total_amount, $this->order_code);
    }

    /**
     * Menghasilkan QR code SVG asli (data URI Base64) untuk pesanan QRIS ini.
     */
    public function qrisSvgDataUri(): string
    {
        return QrisGenerator::toSvgDataUri($this->total_amount, $this->order_code);
    }

    /**
     * Mengelompokkan katalog pembayaran ke 3 kategori (Dompet Digital & QRIS, Virtual Account Bank, Showroom)
     * untuk ditampilkan pada halaman checkout.
     *
     * @return array<string, array{title: string, methods: array<string, array<string, mixed>>}>
     */
    public static function groupedPaymentCatalog(): array
    {
        $groups = [
            'ewallet' => ['title' => 'Dompet Digital & QRIS', 'methods' => []],
            'bank' => ['title' => 'Transfer & Virtual Account Bank', 'methods' => []],
            'store' => ['title' => 'Bayar di Showroom', 'methods' => []],
        ];

        foreach (self::PAYMENT_CATALOG as $key => $meta) {
            $groupKey = $meta['group'] ?? 'bank';
            $groups[$groupKey]['methods'][$key] = $meta;
        }

        return $groups;
    }

    /**
     * Membuat kode referensi pembayaran / nomor Virtual Account unik dari metode bayar dan kode pesanan.
     */
    public static function generatePaymentReference(string $method, string $orderCode): string
    {
        $suffix = substr(preg_replace('/\D+/', '', md5($orderCode)) ?: '516088', 0, 6);

        return match ($method) {
            'qris' => 'QRIS-' . $orderCode,
            'transfer_bca' => '39010812' . $suffix,
            'va_mandiri' => '89508812' . $suffix,
            'va_bri' => '88810812' . $suffix,
            'va_bni' => '82770812' . $suffix,
            'gopay', 'ovo', 'dana', 'shopeepay' => '0812-8800-5160',
            default => $orderCode,
        };
    }
}
