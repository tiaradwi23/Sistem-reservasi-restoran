<?php
namespace Tests\Unit;
use App\Models\Reservation;
use PHPUnit\Framework\TestCase;
class ReservationLabelTest extends TestCase
{
    public function test_label_status_dan_area_bahasa_indonesia(): void
    {
        $reservation = new Reservation(['status' => Reservation::STATUS_MENUNGGU, 'area' => 'lesehan']);
        $this->assertSame('Menunggu Verifikasi', $reservation->status_label);
        $this->assertFalse($reservation->can_show_qr);
        $reservation->status = Reservation::STATUS_DIKONFIRMASI;
        $this->assertSame('Dikonfirmasi', $reservation->status_label);
        $this->assertTrue($reservation->can_show_qr);
    }
}
