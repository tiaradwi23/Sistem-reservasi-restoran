<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Aman untuk deploy ulang: data yang sudah ada tidak ditimpa.
        $admin = User::firstOrCreate(
            ['email'=>'admin@ciptanuansa.id'],
            ['name'=>'Raka Pratama','password'=>Hash::make('password'),'role'=>User::ROLE_ADMIN,'is_admin'=>true]
        );

        $categories = collect([
            ['name'=>'Makanan','slug'=>'makanan','description'=>'Hidangan utama khas Nusantara'],
            ['name'=>'Minuman','slug'=>'minuman','description'=>'Minuman segar dan hangat'],
            ['name'=>'Paket Keluarga','slug'=>'paket-keluarga','description'=>'Paket untuk makan bersama keluarga'],
            ['name'=>'Dessert','slug'=>'dessert','description'=>'Hidangan penutup'],
        ])->mapWithKeys(fn($c)=>[$c['slug']=>Category::firstOrCreate(['slug'=>$c['slug']],$c)]);

        // [nama, kategori, harga, badge, featured, status, deskripsi, file gambar]
        $menus = [
            ['Gurame Bakar Madu','makanan',88000,'best_seller',true,'tersedia','Ikan gurame segar dibakar dengan olesan madu hutan dan sambal terasi khas.','gurame-bakar-madu.jpg'],
            ['Paket Nasi Liwet Keluarga','paket-keluarga',195000,'menu_favorit',true,'tersedia','Sajian lengkap untuk 4–5 orang dengan ayam goreng, tahu tempe, dan lalapan.','paket-nasi-liwet-keluarga.jpg'],
            ['Sate Maranggi Cipta Nuansa','makanan',58000,'best_seller',false,'tersedia','Sate daging sapi empuk berbumbu ketumbar dengan sambal kecap segar.','sate-maranggi.jpg'],
            ['Sop Buntut Rempah Hangat','makanan',75000,null,false,'tersedia','Kuah kaldu bening kaya rempah dengan potongan buntut sapi empuk dan emping.','sop-buntut.jpg'],
            ['Ayam Bakar Bambu Nusantara','makanan',45000,null,true,'tersedia','Ayam kampung ungkep bumbu kuning dibakar dengan kecap manis khas.','ayam-bakar-bambu.jpg'],
            ['Es Cendol Dawet Gula Aren','minuman',24000,'menu_favorit',true,'tersedia','Cendol pandan lembut dipadu santan segar dan sirup gula aren murni.','es-cendol.jpg'],
            ['Es Kelapa Muda Jeruk','minuman',22000,null,false,'tersedia','Daging kelapa muda segar disajikan dingin dengan perasan jeruk nipis.','es-kelapa-muda.jpg'],
            ['Wedang Jahe Sereh Hangat','minuman',19000,null,false,'tersedia','Seduhan jahe merah, batang serai, kayu manis, dan gula batu alami.','wedang-jahe.jpg'],
            ['Es Jeruk Nipis Mint Segar','minuman',18000,null,true,'tersedia','Perasan jeruk nipis segar dengan daun mint pilihan dan madu alami.','es-jeruk-nipis.jpg'],
            ['Pisang Goreng Keju & Klepon','dessert',32000,'menu_favorit',true,'habis','Pisang kepok renyah tabur keju cokelat dipadu klepon gula merah.','pisang-goreng-klepon.jpg'],
        ];
        foreach ($menus as $i=>[$name,$cat,$price,$badge,$featured,$status,$desc,$img]) {
            Menu::firstOrCreate(['slug'=>Str::slug($name)],[
                'category_id'=>$categories[$cat]->id,'name'=>$name,'description'=>$desc,'price'=>$price,
                'image'=>'images/menus/'.$img,'status'=>$status,'badge'=>$badge,'is_featured'=>$featured,'sort_order'=>$i+1,
            ]);
        }

        // [kode, nama, telepon, email, hari relatif, jam, area, pengunjung, kapasitas, status, status payment, nominal]
        $reservations = [
            ['CN-2026-0411','Bapak Hendra Wijaya','0813-9012-7745','hendra.wijaya@example.com',0,'12:30','outdoor',6,6,Reservation::STATUS_DIKONFIRMASI,Payment::STATUS_LUNAS,150000],
            ['CN-2026-0412','Ibu Ratna Sari','0812-8834-1120','ratna.sari@example.com',0,'18:30','lesehan',8,8,Reservation::STATUS_MENUNGGU,Payment::STATUS_MENUNGGU,250000],
            ['CN-2026-0413','Budi Santoso','0857-2219-4401','budi.santoso@example.com',1,'12:00','outdoor',6,6,Reservation::STATUS_MENUNGGU,Payment::STATUS_MENUNGGU,150000],
            ['CN-2026-0408','Keluarga Besar Santoso','0811-7765-3302','keluarga.santoso@example.com',0,'19:30','lesehan',14,14,Reservation::STATUS_DIKONFIRMASI,Payment::STATUS_LUNAS,300000],
            ['CN-2026-0410','Nadia Kusuma','0821-4450-8891','nadia.kusuma@example.com',-1,'19:00','indoor',4,4,Reservation::STATUS_SELESAI,Payment::STATUS_LUNAS,150000],
            ['CN-2026-0409','Dimas Prasetyo','0878-3310-6512','dimas.prasetyo@example.com',-1,'13:00','indoor',5,6,Reservation::STATUS_DIBATALKAN,Payment::STATUS_DITOLAK,150000],
        ];
        foreach ($reservations as [$code,$name,$phone,$email,$offset,$time,$area,$guests,$capacity,$status,$payStatus,$amount]) {
            $reservation = Reservation::firstOrCreate(['code'=>$code],[
                'customer_name'=>$name,'email'=>$email,'phone'=>$phone,
                'reservation_date'=>today()->addDays($offset)->toDateString(),'reservation_time'=>$time,
                'guest_count'=>$guests,'area'=>$area,'table_capacity'=>$capacity,'notes'=>null,'status'=>$status,
            ]);
            Payment::firstOrCreate(['reservation_id'=>$reservation->id],[
                'sender_name'=>$name,'amount'=>$amount,'proof_image'=>'images/payments/bukti-dp-contoh.svg',
                'status'=>$payStatus,
                'verified_by'=>$payStatus===Payment::STATUS_MENUNGGU ? null : $admin->id,
                'verified_at'=>$payStatus===Payment::STATUS_MENUNGGU ? null : now(),
                'rejection_note'=>$payStatus===Payment::STATUS_DITOLAK ? 'Bukti pembayaran tidak dapat diverifikasi.' : null,
            ]);
        }
    }
}
