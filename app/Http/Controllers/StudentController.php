<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Data siswa sebagai property class untuk menghindari duplikasi
    protected $students = [
        [
            'id' => 1,
            'username' => 'andi_tkj',
            'nama' => 'Andi Pratama',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://awsimages.detik.net.id/community/media/visual/2019/02/19/42393387-9c5c-4be4-97b8-49260708719e.jpeg?w=700&q=90',
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
        ],
        [
            'id' => 2,
            'username' => 'bella_code',
            'nama' => 'Bella Arumsari',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Ngoding',
            'foto' => 'https://i.pinimg.com/474x/fc/ce/b1/fcceb1b1b904ba355edccb958f12230e.jpg',
            'deskripsi' => 'Saya suka mempelajari bahasa pemrograman dan ingin menjadi software engineer.'
        ],
        [
            'id' => 3,
            'username' => 'cika_dance',
            'nama' => 'Cika Ramadhani',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Menari',
            'foto' => 'https://c.pxhere.com/images/09/16/6a6365d0bdb9fbe20a752cb34a5f-1666078.jpg!d',
            'deskripsi' => 'Menari adalah cara saya mengekspresikan diri dan semangat.'
        ],
        [
            'id' => 4,
            'username' => 'dani_design',
            'nama' => 'Dani Saputra',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Desain Grafis',
            'foto' => 'https://cdn.pixabay.com/photo/2017/05/19/22/11/person-2327690_1280.jpg',
            'deskripsi' => 'Saya senang membuat desain yang estetik dan fungsional.'
        ]
    ];

    // Menampilkan daftar siswa
    public function index()
    {
        return view('students.index', ['students' => $this->students]);
    }

    // Menampilkan detail siswa berdasarkan ID
    public function show($studentId)
    {
        $student = collect($this->students)->firstWhere('id', (int)$studentId);

        // Handle jika siswa tidak ditemukan
        if (!$student) {
            abort(404, 'Siswa tidak ditemukan');
        }

        return view('students.show', compact('student'));
    }
}