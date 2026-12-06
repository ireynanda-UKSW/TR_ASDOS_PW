<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/**
 * Service pembuat payload QRIS standar EMVCo / Bank Indonesia dan QR code SVG asli.
 * Digunakan pada halaman checkout dan dashboard pelanggan untuk pembayaran QRIS dinamis.
 */
class QrisGenerator
{
    public const MERCHANT_NAME = 'SIMAKOMPUTER';

    public const MERCHANT_CITY = 'SALATIGA';

    public const MERCHANT_POSTAL = '50711';

    public const MERCHANT_NMID = 'ID1026000088991';

    /**
     * Merakit string payload QRIS dinamis sesuai standar EMVCo Merchant-Presented Mode (MPM):
     * - Tag 00/01 : Format payload (01) & metode dinamis (12 jika ada nominal).
     * - Tag 26/51 : Identitas jaringan ID.CO.QRIS.WWW dan NMID merchant simakomputer.
     * - Tag 52/53 : Kode kategori toko elektronik (5732) & mata uang IDR (360).
     * - Tag 54    : Nominal tagihan otomatis dalam Rupiah.
     * - Tag 58-62 : Negara (ID), nama merchant, kota, kode pos, dan referensi pesanan.
     * - Tag 63    : Checksum validasi CRC-16/CCITT-FALSE 4 digit heksadesimal.
     */
    public static function buildPayload(int $amount, string $reference = 'SMK-CHECKOUT'): string
    {
        $cleanRef = strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', $reference) ?: 'SMK-CHECKOUT');
        $cleanRef = substr($cleanRef, 0, 25);

        $merchantAccount = self::tlv('00', 'ID.CO.QRIS.WWW')
            . self::tlv('01', '936009153000088991')
            . self::tlv('02', self::MERCHANT_NMID)
            . self::tlv('03', 'UMI');

        $nationalMerchant = self::tlv('00', 'ID.CO.QRIS.WWW')
            . self::tlv('02', self::MERCHANT_NMID)
            . self::tlv('03', 'UMI');

        $additionalData = self::tlv('01', $cleanRef)
            . self::tlv('07', 'A01');

        $payload = self::tlv('00', '01')
            . self::tlv('01', $amount > 0 ? '12' : '11')
            . self::tlv('26', $merchantAccount)
            . self::tlv('51', $nationalMerchant)
            . self::tlv('52', '5732')
            . self::tlv('53', '360');

        if ($amount > 0) {
            $payload .= self::tlv('54', (string) $amount);
        }

        $payload .= self::tlv('58', 'ID')
            . self::tlv('59', self::MERCHANT_NAME)
            . self::tlv('60', self::MERCHANT_CITY)
            . self::tlv('61', self::MERCHANT_POSTAL)
            . self::tlv('62', $additionalData)
            . '6304';

        return $payload . self::crc16($payload);
    }

    /**
     * Mengubah payload QRIS menjadi gambar QR code asli ISO/IEC 18004 berbentuk
     * data URI Base64 SVG agar tajam di semua layar dan dapat langsung diunduh.
     */
    public static function toSvgDataUri(int $amount, string $reference = 'SMK-CHECKOUT'): string
    {
        $payload = self::buildPayload($amount, $reference);

        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => true,
            'eccLevel' => EccLevel::M,
            'quietzoneSize' => 2,
            'drawLightModules' => false,
            'svgAddXmlHeader' => false,
            'addQuietzone' => true,
        ]);

        return (string) (new QRCode($options))->render($payload);
    }

    /**
     * Menyusun satu segmen Tag-Length-Value (TLV) standar EMVCo: [2 digit tag][2 digit panjang][nilai].
     */
    private static function tlv(string $tag, string $value): string
    {
        return $tag . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
    }

    /**
     * Menghitung checksum 4 digit heksadesimal CRC-16/CCITT-FALSE (polinomial 0x1021, awal 0xFFFF)
     * agar QRIS terbaca valid oleh pemindai e-wallet dan mobile banking.
     */
    public static function crc16(string $data): string
    {
        $crc = 0xFFFF;
        $length = strlen($data);

        for ($i = 0; $i < $length; $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($bit = 0; $bit < 8; $bit++) {
                if (($crc & 0x8000) !== 0) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
