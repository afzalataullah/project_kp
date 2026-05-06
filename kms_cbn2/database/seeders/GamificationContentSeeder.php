<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Subchapter;
use App\Models\Event;
use App\Models\Material;
use App\Models\Mission;

class GamificationContentSeeder extends Seeder
{
    public function run()
    {
        // 1. Subject
        $subject = Subject::firstOrCreate([
            'name' => 'Sejarah Indonesia',
            'description' => 'Mata pelajaran Sejarah Indonesia khusus kelas 6 SDN Cibinong 2.',
            'image' => 'default.png'
        ]);

        // 2. Chapter
        $chapter = Chapter::firstOrCreate([
            'subject_id' => $subject->id,
            'title' => 'Bab 1: Masa Penjajahan dan Proklamasi',
            'description' => 'Mempelajari era kolonial hingga kemerdekaan RI.'
        ]);

        // 3. Subchapter
        $subchapter = Subchapter::firstOrCreate([
            'chapter_id' => $chapter->id,
            'title' => 'Peristiwa Rengasdengklok',
            'description' => 'Penculikan Soekarno-Hatta ke Rengasdengklok oleh golongan muda.'
        ]);

        // 4. Event
        $event = Event::firstOrCreate([
            'subchapter_id' => $subchapter->id,
            'title' => 'Malam Sebelum Kemerdekaan',
            'description' => 'Ketegangan antara golongan tua dan muda.',
            'date_marker' => '16 Agustus 1945'
        ]);

        // 5. Material (Video)
        $material = Material::firstOrCreate([
            'event_id' => $event->id,
            'type' => 'video',
            'title' => 'Video Animasi Rengasdengklok',
            'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ' // Dummy video
        ]);

        // 6. Mission (Refleksi)
        Mission::firstOrCreate([
            'material_id' => $material->id,
            'title' => 'Tulis Refleksi: Apa perasaanmu?',
            'description' => 'Setelah menonton video ketegangan Rengasdengklok, tuliskan menurutmu mengapa golongan muda begitu mendesak Soekarno?',
            'point_reward' => 150
        ]);
    }
}
