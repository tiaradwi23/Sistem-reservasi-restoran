<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Reservation;
use Illuminate\View\View;
class DashboardController extends Controller
{
    public function index(): View {
        $today = today();
        $stats = [
            'total_reservations' => Reservation::count(),
            'today_reservations' => Reservation::whereDate('reservation_date',$today)->count(),
            'today_guests' => (int) Reservation::whereDate('reservation_date',$today)->sum('guest_count'),
            'waiting' => Reservation::where('status',Reservation::STATUS_MENUNGGU)->count(),
            'total_menus' => Menu::count(),
            'food_menus' => Menu::whereHas('category',fn($q)=>$q->where('slug','makanan'))->count(),
            'drink_menus' => Menu::whereHas('category',fn($q)=>$q->where('slug','minuman'))->count(),
        ];
        $recentReservations = Reservation::with('payment')->latest()->take(5)->get();
        $notifications = Reservation::with('payment')
            ->where(fn($q)=>$q->where('status',Reservation::STATUS_MENUNGGU)->orWhereDate('reservation_date',$today))
            ->latest()->take(5)->get();
        $monthly = collect(range(1,12))->map(function($month){
            return Reservation::whereYear('reservation_date',now()->year)->whereMonth('reservation_date',$month)->count();
        });
        return view('admin.dashboard', compact('stats','recentReservations','notifications','monthly'));
    }
}
