<?php
namespace App\Services;
use App\Models\Reservation;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
class QrCodeService
{
    public function dataUriForReservation(Reservation $reservation): ?string
    {
        if (! $reservation->can_show_qr) return null;
        $qr = new QrCode(
            data: $reservation->qrPayload(),
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 320, margin: 12,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(33,26,20),
            backgroundColor: new Color(255,255,255),
        );
        return (new SvgWriter())->write($qr)->getDataUri();
    }
}
