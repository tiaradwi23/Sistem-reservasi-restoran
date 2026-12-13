<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    protected function prepareForValidation(): void {
        $this->merge([
            'customer_name' => trim((string)$this->input('customer_name')),
            'email' => strtolower(trim((string)$this->input('email'))),
            'phone' => trim((string)$this->input('phone')),
            'amount' => $this->input('amount') !== null ? (int) preg_replace('/\D/','',(string)$this->input('amount')) : null,
        ]);
    }
    public function rules(): array {
        $dp = (int) config('reservation.dp_amount');
        return [
            'customer_name' => ['required','string','min:3','max:100'],
            'email' => ['required','email','max:150'],
            'phone' => ['required','string','regex:/^[0-9+\-\s]{9,20}$/'],
            'reservation_date' => ['required','date','after_or_equal:today'],
            'reservation_time' => ['required','date_format:H:i','after_or_equal:'.config('reservation.open_time'),'before_or_equal:'.config('reservation.last_reservation_time')],
            'guest_count' => ['required','integer','min:1','max:50'],
            'area' => ['required', Rule::in(array_keys(config('reservation.areas')))],
            'table_capacity' => ['required','integer', Rule::in(config('reservation.capacities'))],
            'notes' => ['nullable','string','max:1000'],
            'proof_image' => ['required','image','mimes:jpg,jpeg,png','max:2048'],
            'sender_name' => ['required','string','min:3','max:100'],
            'amount' => ['required','integer','min:'.$dp],
        ];
    }
    public function withValidator($validator): void {
        $validator->after(function ($validator) {
            if ((int)$this->input('guest_count') > (int)$this->input('table_capacity')) {
                $validator->errors()->add('guest_count','Jumlah pengunjung tidak boleh melebihi kapasitas meja yang dipilih.');
            }
            if ($this->input('reservation_date') === today()->toDateString() && $this->input('reservation_time')) {
                $when = \Carbon\Carbon::parse($this->input('reservation_date').' '.$this->input('reservation_time'));
                if ($when->isPast()) $validator->errors()->add('reservation_time','Jam reservasi untuk hari ini harus lebih dari jam sekarang.');
            }
        });
    }
    public function messages(): array {
        return [
            'customer_name.required'=>'Nama lengkap wajib diisi.',
            'email.required'=>'Email wajib diisi.','email.email'=>'Format email tidak valid.',
            'phone.required'=>'Nomor handphone wajib diisi.','phone.regex'=>'Nomor handphone hanya boleh berisi angka, spasi, tanda + atau - (9-20 karakter).',
            'reservation_date.required'=>'Tanggal reservasi wajib diisi.','reservation_date.after_or_equal'=>'Tanggal reservasi tidak boleh tanggal yang sudah lewat.',
            'reservation_time.required'=>'Jam reservasi wajib diisi.','reservation_time.date_format'=>'Format jam reservasi tidak valid.',
            'reservation_time.after_or_equal'=>'Jam reservasi paling awal pukul '.config('reservation.open_time').' WIB.',
            'reservation_time.before_or_equal'=>'Jam reservasi paling akhir pukul '.config('reservation.last_reservation_time').' WIB.',
            'guest_count.required'=>'Jumlah pengunjung wajib diisi.',
            'area.required'=>'Pilihan area wajib dipilih.',
            'table_capacity.required'=>'Kapasitas meja wajib dipilih.',
            'proof_image.required'=>'Bukti pembayaran DP wajib diunggah.','proof_image.image'=>'Bukti pembayaran harus berupa gambar.','proof_image.mimes'=>'Bukti pembayaran harus berformat JPG atau PNG.','proof_image.max'=>'Ukuran bukti pembayaran maksimal 2MB.',
            'sender_name.required'=>'Nama pengirim wajib diisi.',
            'amount.required'=>'Nominal transfer wajib diisi.','amount.min'=>'Nominal transfer minimal Rp'.number_format(config('reservation.dp_amount'),0,',','.').'.',
        ];
    }
}
