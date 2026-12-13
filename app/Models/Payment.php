<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
class Payment extends Model
{
    use HasFactory;
    public const STATUS_MENUNGGU = 'menunggu_verifikasi';
    public const STATUS_LUNAS = 'lunas_dp';
    public const STATUS_DITOLAK = 'ditolak';
    protected $fillable = ['reservation_id','sender_name','amount','proof_image','status','verified_by','verified_at','rejection_note'];
    protected function casts(): array { return ['amount'=>'integer','verified_at'=>'datetime']; }
    public function reservation(): BelongsTo { return $this->belongsTo(Reservation::class); }
    public function verifier(): BelongsTo { return $this->belongsTo(User::class,'verified_by'); }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
            self::STATUS_LUNAS => 'Lunas DP',
            self::STATUS_DITOLAK => 'Pembayaran Ditolak',
            default => ucfirst(str_replace('_',' ',$this->status)),
        };
    }
    public function getStatusBadgeClassAttribute(): string {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'badge-peach',
            self::STATUS_LUNAS => 'badge-green',
            self::STATUS_DITOLAK => 'badge-pink',
            default => 'badge-cream',
        };
    }
    public function getFormattedAmountAttribute(): string { return 'Rp'.number_format($this->amount,0,',','.'); }
    public function getProofUrlAttribute(): string {
        return str_starts_with($this->proof_image,'images/') ? asset($this->proof_image) : Storage::disk('public')->url($this->proof_image);
    }
}
