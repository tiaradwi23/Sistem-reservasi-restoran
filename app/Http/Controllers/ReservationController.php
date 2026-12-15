<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
class ReservationController extends Controller
{
    public function create(): View { return view('reservations.create'); }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $customerId = $request->user()->id;
        $proofPath = $request->file('proof_image')->store('payments','public');
        try {
            $reservation = DB::transaction(function () use ($data,$proofPath,$customerId) {
                $conflict = Reservation::where('area',$data['area'])
                    ->whereDate('reservation_date',$data['reservation_date'])
                    ->whereTime('reservation_time',$data['reservation_time'].':00')
                    ->whereIn('status',Reservation::ACTIVE_STATUSES)
                    ->lockForUpdate()->exists();
                if ($conflict) {
                    throw ValidationException::withMessages([
                        'reservation_time' => 'Maaf, area '.$data['area'].' pada tanggal dan jam tersebut sudah terisi. Silakan pilih jam atau area lain.',
                    ]);
                }
                $reservation = Reservation::create([
                    'user_id' => $customerId,
                    'code' => Reservation::generateCode(),
                    'customer_name'=>$data['customer_name'],'email'=>$data['email'],'phone'=>$data['phone'],
                    'reservation_date'=>$data['reservation_date'],'reservation_time'=>$data['reservation_time'],
                    'guest_count'=>$data['guest_count'],'area'=>$data['area'],'table_capacity'=>$data['table_capacity'],
                    'notes'=>$data['notes'] ?? null,'status'=>Reservation::STATUS_MENUNGGU,
                ]);
                Payment::create([
                    'reservation_id'=>$reservation->id,'sender_name'=>$data['sender_name'],
                    'amount'=>$data['amount'],'proof_image'=>$proofPath,'status'=>Payment::STATUS_MENUNGGU,
                ]);
                return $reservation;
            });
        } catch (ValidationException $e) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($proofPath);
            throw $e;
        }
        return redirect()->route('reservations.status',['code'=>$reservation->code])
            ->with('success','Reservasi berhasil dikirim. Simpan kode reservasi Anda dan tunggu verifikasi DP oleh admin.');
    }

    public function status(Request $request, QrCodeService $qr): View
    {
        $code = strtoupper(trim((string)$request->query('code','')));
        $reservation = null; $qrDataUri = null; $notFound = false;
        if ($code !== '') {
            $reservation = Reservation::with('payment')->where('code',$code)->first();
            $notFound = ! $reservation;
            if ($reservation) $qrDataUri = $qr->dataUriForReservation($reservation);
        }
        return view('reservations.status', compact('code','reservation','qrDataUri','notFound'));
    }
}
