@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="container mx-auto p-6">
    <!-- Card untuk menampilkan detail siswa -->
    <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Gambar Siswa -->
        <img class="w-full h-48 object-cover" src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}">

        <!-- Konten Card -->
        <div class="px-6 py-4">
            <!-- Nama Siswa -->
            <div class="font-bold text-2xl mb-4">{{ $student['nama'] }}</div>

            <!-- Informasi Siswa -->
            <div class="text-gray-700 text-base">
                <p><strong>Username:</strong> {{ $student['username'] }}</p>
                <p><strong>Kelas:</strong> {{ $student['kelas'] }}</p>
                <p><strong>Hobi:</strong> {{ $student['hobi'] }}</p>
                <p><strong>Deskripsi:</strong> {{ $student['deskripsi'] }}</p>
            </div>
        </div>

        <!-- Tombol untuk kembali ke daftar siswa -->
        <div class="px-6 py-4">
            <a href="{{ route('students.index') }}" class="inline-block bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600">
                Kembali ke Daftar Siswa
            </a>
        </div>
    </div>
</div>
@endsection
