@extends('layouts.app')
@section('title', 'Daftar Siswa')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold mb-8 text-center">Daftar Siswa</h1> <!-- Menambahkan margin bawah mb-8 -->

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($students as $student)
            <div class="max-w-sm rounded-lg overflow-hidden shadow-lg bg-white hover:shadow-xl transition-shadow duration-300">
                <!-- Foto Profil (diuncomment jika ingin menampilkan foto) -->
                {{-- <img class="w-full h-40 object-cover" src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}"> --}}
                
                <div class="px-6 py-4">
                    <div class="flex justify-between items-start">
                        <div class="font-bold text-xl mb-2 text-gray-800">{{ $student['nama'] }}</div>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $student['kelas'] }}</span>
                    </div>
                    
                    <div class="space-y-2 text-gray-700">
                        <p><span class="font-semibold">Username:</span> {{ $student['username'] }}</p>
                        <p><span class="font-semibold">Hobi:</span> {{ $student['hobi'] }}</p>
                        <p class="text-sm text-gray-600 line-clamp-2" title="{{ $student['deskripsi'] }}">
                            <span class="font-semibold">Deskripsi:</span> {{ $student['deskripsi'] }}
                        </p>
                    </div>
                </div>
                
                <!-- Menambahkan Margin Bawah untuk Memberikan Jarak Lebih Besar -->
                <div class="px-6 pt-2 pb-6 mt-4 mb-6 text-center">
                    <a href="{{ route('students.show', $student['id']) }}" 
                       class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-300">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
