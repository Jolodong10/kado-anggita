<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class BirthdayController extends Controller
{
    public function index()
    {
        
        // $birthDate = Carbon::create(2003, 2, 16);
        // $age = $birthDate->age; 
        $age = 23;

        $data = [
            'meta' => [
                'title' => 'Happy Birthday Anggita',
                'music_src' => asset('assets/music/bgm.mp3'), // Pastikan file ada
            ],
            'hero' => [
                'name' => 'Anggita Putri Iriyanti',
                'age' => $age, 
                'tagline' => 'The world is beautiful, but you make it meaningful.',
                'image' => asset('assets/img/hero.jpeg'),
            ],
            'intro' => "Selamat ulang tahun yang ke-$age. Website ini bukan sekadar ucapan, tapi museum kecil untuk merayakan betapa indahnya perjalanan hidupmu sejauh ini.",
            'traits' => [
                [
                    'title' => 'The Achiever',
                    'desc' => 'Melihat kamu dengan toga itu mengingatkanku bahwa kamu adalah wanita yang punya mimpi besar. Your ambition looks good on you, Anggita.',
                    'image' => asset('assets/img/trait-ambition.jpeg')
                ],
                [
                    'title' => 'The Gentle Soul',
                    'desc' => 'Di tengah dunia yang berisik, caramu tersenyum dan menunduk tenang selalu bisa mendamaikan hatiku. Sisi lembutmu adalah rumah.',
                    'image' => asset('assets/img/trait-calm.jpeg')
                ],
                [
                    'title' => 'The Pure Joy',
                    'desc' => 'Secantik bunga Lily yang kamu pegang. Senyummu tulus, ceria, dan selalu berhasil menularkan kebahagiaan ke orang di sekitarmu.',
                    'image' => asset('assets/img/trait-joy.jpeg')
                ]
            ],
            'gallery_extra' => asset('assets/img/style.jpeg'), // Foto di Hutan Lokal
            'wishes' => [
                'opening' => "Dear, Anggita...",
                'body' => "Di usiamu yang ke-$age ini, aku berdoa semoga semesta selalu memelukmu dengan hal-hal baik.\n\nTerima kasih sudah lahir tanggal 16 Februari 2003. Terima kasih sudah tumbuh menjadi wanita hebat, kuat, dan penyayang. Aku bangga sekali bisa melihat prosesmu.",
                'closing' => 'Always supporting you,',
                'us_photo' => asset('assets/img/us.jpeg')
            ]
        ];

        return view('birthday', compact('data'));
    }
}