<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'course_code' => 'CS101',
                'name' => 'Pemrograman Dasar',
                'sks' => 3,
                'lecturer' => 'Dr. Ahmad Santoso',
                'description' => 'Mata kuliah ini membahas konsep dasar pemrograman menggunakan bahasa pemrograman C++',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS102',
                'name' => 'Struktur Data',
                'sks' => 3,
                'lecturer' => 'Dr. Budi Prasetyo',
                'description' => 'Mempelajari berbagai struktur data seperti array, linked list, stack, queue, tree, dan graph',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS201',
                'name' => 'Pemrograman Web',
                'sks' => 3,
                'lecturer' => 'Prof. Siti Nurhaliza',
                'description' => 'Mata kuliah yang membahas pengembangan aplikasi web menggunakan HTML, CSS, JavaScript, dan PHP',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS202',
                'name' => 'Basis Data',
                'sks' => 3,
                'lecturer' => 'Dr. Rizki Ramadhan',
                'description' => 'Membahas konsep database relational, SQL, normalisasi, dan manajemen database',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS301',
                'name' => 'Algoritma dan Kompleksitas',
                'sks' => 3,
                'lecturer' => 'Prof. Dewi Lestari',
                'description' => 'Mempelajari analisis algoritma, kompleksitas waktu dan ruang, serta algoritma sorting dan searching',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS302',
                'name' => 'Sistem Operasi',
                'sks' => 3,
                'lecturer' => 'Dr. Eko Wibowo',
                'description' => 'Membahas konsep sistem operasi, manajemen proses, memori, file system, dan keamanan',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS303',
                'name' => 'Jaringan Komputer',
                'sks' => 3,
                'lecturer' => 'Dr. Fitri Handayani',
                'description' => 'Mempelajari protokol jaringan, model OSI, TCP/IP, routing, dan keamanan jaringan',
                'category' => 'Wajib',
            ],
            [
                'course_code' => 'CS401',
                'name' => 'Machine Learning',
                'sks' => 3,
                'lecturer' => 'Prof. Gunawan Hidayat',
                'description' => 'Membahas konsep machine learning, supervised learning, unsupervised learning, dan deep learning',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS402',
                'name' => 'Keamanan Siber',
                'sks' => 3,
                'lecturer' => 'Dr. Hendra Wijaya',
                'description' => 'Mempelajari teknik keamanan informasi, kriptografi, ethical hacking, dan cybersecurity',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS403',
                'name' => 'Mobile Application Development',
                'sks' => 3,
                'lecturer' => 'Dr. Indah Permata',
                'description' => 'Pengembangan aplikasi mobile untuk Android dan iOS menggunakan Flutter dan React Native',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS404',
                'name' => 'Cloud Computing',
                'sks' => 3,
                'lecturer' => 'Prof. Joko Susilo',
                'description' => 'Membahas konsep cloud computing, AWS, Azure, Google Cloud Platform, dan containerization',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS405',
                'name' => 'Kecerdasan Buatan',
                'sks' => 4,
                'lecturer' => 'Prof. Kartika Sari',
                'description' => 'Mempelajari konsep AI, search algorithms, knowledge representation, dan expert systems',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS406',
                'name' => 'Internet of Things',
                'sks' => 3,
                'lecturer' => 'Dr. Lukman Hakim',
                'description' => 'Pengembangan aplikasi IoT menggunakan Arduino, Raspberry Pi, dan sensor-sensor',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS407',
                'name' => 'Blockchain Technology',
                'sks' => 2,
                'lecturer' => 'Dr. Maya Anggraini',
                'description' => 'Membahas teknologi blockchain, cryptocurrency, smart contracts, dan aplikasi blockchain',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS408',
                'name' => 'Data Science',
                'sks' => 4,
                'lecturer' => 'Prof. Nurul Fadillah',
                'description' => 'Mempelajari analisis data, visualisasi data, statistik, dan tools seperti Python dan R',
                'category' => 'Peminatan',
            ],
            [
                'course_code' => 'CS409',
                'name' => 'Game Development',
                'sks' => 3,
                'lecturer' => 'Dr. Omar Abdullah',
                'description' => 'Pengembangan game menggunakan Unity dan Unreal Engine, termasuk game design dan programming',
                'category' => 'Peminatan',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
