<?php
namespace Database\Factories;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<\App\Models\Payment> */
class PaymentFactory extends Factory {
    public function definition(): array {
        return [
            'reservation_id'=>Reservation::factory(),'sender_name'=>fake('id_ID')->name(),
            'amount'=>config('reservation.dp_amount'),'proof_image'=>'images/payments/bukti-dp-contoh.svg',
            'status'=>Payment::STATUS_MENUNGGU,
        ];
    }
}
