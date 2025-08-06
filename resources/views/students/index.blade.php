@extends('layouts.app')
 
@section('title', 'Daftar Siswa')
 
@section('content')
    @foreach($students as $data)
        <div class="student-card">
            <x-card
                :foto="$data['foto']"
                :nama="$data['nama']"
                :username="'@' . $data['username']"
                :deskripsi="$data['deskripsi']"
                :studentId="$data['id']"
            />
        </div>
    @endforeach
@endsection