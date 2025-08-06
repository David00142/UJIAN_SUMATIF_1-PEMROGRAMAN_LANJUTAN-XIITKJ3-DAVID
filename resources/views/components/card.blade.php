@props([
    'foto',
    'nama', 
    'username',
    'deskripsi',
    'studentId',
    'kelas' => null,
    'hobi' => null,
    'clickable' => true  // Prop baru untuk mengontrol klik
])

<div 
    @if($clickable) 
        onclick="window.location='{{ route('students.show', $studentId) }}'" 
        style="border:1px solid; border-radius:10px; margin:10px; padding:16px; width:350px; cursor:pointer;"
    @else
        style="border:1px solid; border-radius:10px; margin:10px; padding:16px; width:350px;"
    @endif
>
    <!-- Konten card -->
    <div style="display:flex; align-items:center; gap:12px;">
        <img
            src="{{ asset($foto) }}"
            alt="{{ $nama }}"
            style="width:64px; height:64px; border-radius:50%; object-fit:cover;"
        >
        <div style="flex:1; display:flex; flex-direction:column; justify-content:center;">
            <div style="font-weight:bold; font-size:16px;">{{ $nama }}</div>
            <div style="color:gray;">{{ $username }}</div>
        </div>
    </div>

    <div style="margin-top:12px; font-size:14px;">
        <p>{{ $deskripsi }}</p>
        @if($kelas)<p><strong>Kelas:</strong> {{ $kelas }}</p>@endif
        @if($hobi)<p><strong>Hobi:</strong> {{ $hobi }}</p>@endif
    </div>
</div>