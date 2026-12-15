<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
class Reservation extends Model
{
    use HasFactory;
    public const STATUS_MENUNGGU = 'menunggu_verifikasi';
    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';
    public const ACTIVE_STATUSES = [self::STATUS_MENUNGGU, self::STATUS_DIKONFIRMASI];
    protected $fillable = ['user_id','code','customer_name','email','phone','reservation_date','reservation_time','guest_count','area','table_capacity','notes','status'];
    protected function casts(): array { return ['reservation_date'=>'date','guest_count'=>'integer','table_capacity'=>'integer']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function payment(): HasOne { return $this->hasOne(Payment::class); }
    public function getStatusLabelAttribute(): string {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu Verifikasi',
            self::STATUS_DIKONFIRMASI => 'Dikonfirmasi',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst(str_replace('_',' ',$this->status)),
        };
    }
    public function getStatusBadgeClassAttribute(): string {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'badge-peach',
            self::STATUS_DIKONFIRMASI => 'badge-green',
            self::STATUS_SELESAI => 'badge-blue',
            self::STATUS_DIBATALKAN => 'badge-pink',
            default => 'badge-cream',
        };
    }
    public function getAreaLabelAttribute(): string { return config('reservation.areas')[$this->area] ?? ucfirst($this->area); }
    public function getAreaDetailLabelAttribute(): string { return config('reservation.area_details')[$this->area] ?? $this->area_label; }
    public function getFormattedDateAttribute(): string {
        return $this->reservation_date->locale('id')->translatedFormat('d M Y');
    }
    public function getFormattedTimeAttribute(): string { return substr((string)$this->reservation_time,0,5); }
    public function getCanShowQrAttribute(): bool { return in_array($this->status,[self::STATUS_DIKONFIRMASI,self::STATUS_SELESAI],true); }
    public function qrPayload(): string {
        return "Restoran Cipta Nuansa\nKode: {$this->code}\nNama: {$this->customer_name}\nTanggal: {$this->formatted_date}\nJam: {$this->formatted_time} WIB\nArea: {$this->area_detail_label}\nPengunjung: {$this->guest_count} orang";
    }
    public static function generateCode(): string {
        $year = now()->format('Y');
        $max = 407;
        foreach (self::where('code','like',"CN-{$year}-%")->pluck('code') as $code) {
            if (preg_match('/-(\d+)$/',$code,$m)) $max = max($max,(int)$m[1]);
        }
        do { $max++; $candidate = sprintf('CN-%s-%04d',$year,$max); }
        while (self::where('code',$candidate)->exists());
        return $candidate;
    }
}
