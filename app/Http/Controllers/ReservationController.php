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

        // Privasi pelanggan: daftar dan pencarian status selalu dibatasi
        // pada reservasi milik akun yang sedang login. Kode milik pelanggan
        // lain (atau reservasi lama tanpa user_id) diperlakukan sama seperti
        // kode yang tidak ditemukan, tanpa membocorkan keberadaannya.
        $ownReservations = $request->user()->reservations()
            ->with('payment')
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->orderByDesc('id')
            ->get();

        if ($code !== '') {
            $reservation = $ownReservations->firstWhere('code', $code);
            $notFound = ! $reservation;
        } elseif ($ownReservations->count() === 1) {
            // Jika pelanggan baru memiliki satu reservasi, detailnya langsung
            // ditampilkan tanpa perlu memasukkan atau mencari kode. Pilihan
            // pencarian hanya diperlukan bila reservasi pelanggan lebih dari satu.
            $reservation = $ownReservations->first();
        }

        if ($reservation) $qrDataUri = $qr->dataUriForReservation($reservation);

        return view('reservations.status', compact('code','reservation','qrDataUri','notFound','ownReservations'));
    }
}
