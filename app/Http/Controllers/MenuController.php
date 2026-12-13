<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;
class MenuController extends Controller
{
    public function index(Request $request): View {
        $categories = Category::orderBy('id')->get();
        $menus = Menu::with('category')
            ->when($request->filled('category'), fn($q)=>$q->whereHas('category',fn($c)=>$c->where('slug',$request->string('category'))))
            ->when($request->filled('search'), fn($q)=>$q->where(fn($w)=>$w->where('name','like','%'.$request->string('search').'%')->orWhere('description','like','%'.$request->string('search').'%')))
            ->orderBy('sort_order')->orderBy('name')->get();
        $recommendations = Menu::with('category')->whereIn('slug',['paket-nasi-liwet-keluarga','gurame-bakar-madu'])->orderByRaw("CASE WHEN slug='paket-nasi-liwet-keluarga' THEN 0 ELSE 1 END")->get();
        return view('menus.index', compact('categories','menus','recommendations'));
    }
}
