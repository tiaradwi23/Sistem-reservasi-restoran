<?php
namespace Database\Factories;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
/** @extends Factory<\App\Models\Reservation> */
class ReservationFactory extends Factory {
    public function definition(): array {
        $guests = fake()->numberBetween(2,8);
        return [
            'code'=>'CN-'.now()->format('Y').'-'.fake()->unique()->numberBetween(1000,9999),
            'customer_name'=>fake('id_ID')->name(),'email'=>fake()->unique()->safeEmail(),
            'phone'=>'08'.fake()->numerify('##########'),
            'reservation_date'=>today()->addDays(fake()->numberBetween(1,14))->toDateString(),
            'reservation_time'=>fake()->randomElement(['11:00','12:30','18:30','19:00']),
            'guest_count'=>$guests,'area'=>fake()->randomElement(['indoor','outdoor','lesehan']),
            'table_capacity'=>collect(config('reservation.capacities'))->first(fn($c)=>$c>=$guests) ?? 14,
            'notes'=>null,'status'=>Reservation::STATUS_MENUNGGU,
        ];
    }
}
