<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
class ReservationController extends Controller
{
    public function index(Request $request): View {
        $stats = [
            'today' => Reservation::whereDate('reservation_date',today())->count(),
            'waiting' => Reservation::where('status',Reservation::STATUS_MENUNGGU)->count(),
            'confirmed' => Reservation::where('status',Reservation::STATUS_DIKONFIRMASI)->count(),
            'completed' => Reservation::where('status',Reservation::STATUS_SELESAI)->count(),
        ];
        $reservations = Reservation::with('payment')
            ->when($request->filled('status'), fn($q)=>$q->where('status',$request->string('status')))
            ->when($request->filled('date'), fn($q)=>$q->whereDate('reservation_date',$request->string('date')))
            ->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w->where('customer_name','like','%'.$request->string('search').'%')->orWhere('code','like','%'.$request->string('search').'%')->orWhere('phone','like','%'.$request->string('search').'%')))
            ->orderBy('reservation_date')->orderBy('reservation_time')->paginate(15)->withQueryString();
        return view('admin.reservations.index', compact('stats','reservations'));
    }
    public function show(Reservation $reservation, QrCodeService $qr): View {
        $reservation->load('payment');
        return view('admin.reservations.show',['reservation'=>$reservation,'qrDataUri'=>$qr->dataUriForReservation($reservation)]);
    }
    public function approvePayment(Request $request, Reservation $reservation): RedirectResponse {
        abort_unless($reservation->status === Reservation::STATUS_MENUNGGU && $reservation->payment?->status === Payment::STATUS_MENUNGGU, 422, 'Pembayaran ini tidak lagi menunggu verifikasi.');
        DB::transaction(function() use ($request,$reservation){
            $reservation->payment->update(['status'=>Payment::STATUS_LUNAS,'verified_by'=>$request->user()->id,'verified_at'=>now(),'rejection_note'=>null]);
            $reservation->update(['status'=>Reservation::STATUS_DIKONFIRMASI]);
        });
        return back()->with('success','Pembayaran DP disetujui. Reservasi '.$reservation->code.' sekarang Dikonfirmasi dan QR Code check-in tersedia.');
    }
    public function rejectPayment(Request $request, Reservation $reservation): RedirectResponse {
        $request->validate(['rejection_note'=>['nullable','string','max:500']]);
        abort_unless($reservation->status === Reservation::STATUS_MENUNGGU && $reservation->payment?->status === Payment::STATUS_MENUNGGU, 422, 'Pembayaran ini tidak lagi menunggu verifikasi.');
        DB::transaction(function() use ($request,$reservation){
            $reservation->payment->update(['status'=>Payment::STATUS_DITOLAK,'verified_by'=>$request->user()->id,'verified_at'=>now(),'rejection_note'=>$request->input('rejection_note')]);
            $reservation->update(['status'=>Reservation::STATUS_DIBATALKAN]);
        });
        return back()->with('success','Pembayaran DP ditolak dan reservasi '.$reservation->code.' dibatalkan.');
    }
    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse {
        $data = $request->validate(['status'=>['required',Rule::in([Reservation::STATUS_DIKONFIRMASI,Reservation::STATUS_SELESAI,Reservation::STATUS_DIBATALKAN])]]);
        $allowed = [
            Reservation::STATUS_MENUNGGU => [Reservation::STATUS_DIBATALKAN],
            Reservation::STATUS_DIKONFIRMASI => [Reservation::STATUS_SELESAI,Reservation::STATUS_DIBATALKAN],
            Reservation::STATUS_SELESAI => [],
            Reservation::STATUS_DIBATALKAN => [],
        ];
        if (! in_array($data['status'],$allowed[$reservation->status] ?? [],true)) {
            return back()->withErrors(['status'=>'Perubahan status dari '.$reservation->status_label.' tidak diizinkan. Verifikasi DP terlebih dahulu untuk mengonfirmasi reservasi.']);
        }
        $reservation->update(['status'=>$data['status']]);
        return back()->with('success','Status reservasi '.$reservation->code.' diubah menjadi '.$reservation->fresh()->status_label.'.');
    }
}
