<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
class Menu extends Model
{
    use HasFactory;
    public const STATUS_TERSEDIA = 'tersedia';
    public const STATUS_HABIS = 'habis';
    protected $fillable = ['category_id','name','slug','description','price','image','status','badge','is_featured','sort_order'];
    protected function casts(): array { return ['price'=>'integer','is_featured'=>'boolean','sort_order'=>'integer']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function getFormattedPriceAttribute(): string { return 'Rp'.number_format($this->price,0,',','.'); }
    public function getStatusLabelAttribute(): string { return $this->status === self::STATUS_TERSEDIA ? 'Tersedia' : 'Habis'; }
    public function getBadgeLabelAttribute(): ?string {
        return match($this->badge) { 'best_seller'=>'Best Seller','menu_favorit'=>'Menu Favorit', default=>null };
    }
    public function getImageUrlAttribute(): string {
        if (! $this->image) return asset('images/menus/placeholder.jpg');
        return str_starts_with($this->image, 'images/') ? asset($this->image) : Storage::disk('public')->url($this->image);
    }
}
