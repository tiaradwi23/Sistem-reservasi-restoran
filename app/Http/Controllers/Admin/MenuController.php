<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuRequest;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
class MenuController extends Controller
{
    public function index(Request $request): View {
        $categories = Category::orderBy('id')->get();
        $menus = Menu::with('category')
            ->when($request->filled('category'), fn($q)=>$q->whereHas('category',fn($c)=>$c->where('slug',$request->string('category'))))
            ->when($request->filled('search'), fn($q)=>$q->where('name','like','%'.$request->string('search').'%'))
            ->orderBy('sort_order')->orderBy('name')->paginate(12)->withQueryString();
        return view('admin.menus.index', compact('categories','menus'));
    }
    public function create(): View { return view('admin.menus.form',['menu'=>new Menu(['status'=>'tersedia']),'categories'=>Category::orderBy('id')->get()]); }
    public function store(MenuRequest $request): RedirectResponse {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('menus','public');
        Menu::create($data);
        return redirect()->route('admin.menus.index')->with('success','Menu berhasil ditambahkan.');
    }
    public function show(Menu $menu): View { return view('admin.menus.show',['menu'=>$menu->load('category')]); }
    public function edit(Menu $menu): View { return view('admin.menus.form',['menu'=>$menu,'categories'=>Category::orderBy('id')->get()]); }
    public function update(MenuRequest $request, Menu $menu): RedirectResponse {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'],$menu->id);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($request->hasFile('image')) {
            if ($menu->image && ! str_starts_with($menu->image,'images/')) Storage::disk('public')->delete($menu->image);
            $data['image'] = $request->file('image')->store('menus','public');
        } else unset($data['image']);
        $menu->update($data);
        return redirect()->route('admin.menus.index')->with('success','Menu berhasil diperbarui.');
    }
    public function destroy(Menu $menu): RedirectResponse {
        if ($menu->image && ! str_starts_with($menu->image,'images/')) Storage::disk('public')->delete($menu->image);
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success','Menu berhasil dihapus.');
    }
    private function uniqueSlug(string $name, ?int $ignoreId = null): string {
        $base = Str::slug($name); $slug = $base; $i = 2;
        while (Menu::where('slug',$slug)->when($ignoreId,fn($q)=>$q->where('id','!=',$ignoreId))->exists()) $slug = $base.'-'.$i++;
        return $slug;
    }
}
