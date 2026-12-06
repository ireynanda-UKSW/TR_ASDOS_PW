<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrisGenerator
{
    public const MERCHANT_NAME = 'SIMAKOMPUTER';

    public const MERCHANT_CITY = 'SALATIGA';

    public const MERCHANT_POSTAL = '50711';

    public const MERCHANT_NMID = 'ID1026000088991';

    /**
     * Build a standards-compliant EMVCo / Bank Indonesia QRIS dynamic payload with CRC-16/CCITT-FALSE.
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
     * Render a real ISO/IEC 18004 QR Code as a base64 SVG data URI suitable for <img src="...">.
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
     * Encode an EMVCo Tag-Length-Value segment.
     */
    private static function tlv(string $tag, string $value): string
    {
        return $tag . str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT) . $value;
    }

    /**
     * Compute EMVCo CRC-16/CCITT-FALSE checksum (polynomial 0x1021, initial value 0xFFFF).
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
