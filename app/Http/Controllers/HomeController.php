<?php
namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\View\View;
class HomeController extends Controller
{
    public function index(): View {
        $featuredMenus = Menu::with('category')->where('is_featured',true)->orderBy('sort_order')->take(6)->get();
        return view('home', compact('featuredMenus'));
    }
}
