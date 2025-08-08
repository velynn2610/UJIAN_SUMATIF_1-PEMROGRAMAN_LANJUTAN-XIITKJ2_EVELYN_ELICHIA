@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold text-center text-pink-600 mb-8">Daftar Siswa</h1>

@foreach($students as $student)

   <div class="max-w-xl mx-auto custom-card p-6 rounded shadow border mb-4">
        <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" class="w-full h-60 object-cover rounded mb-4">
        <h1 class="text-2xl font-bold">{{ $student['nama'] }}</h1>
        <p class="text-pink-500 mb-1">Username: {{ $student['username'] }}</p>
        <p class="mb-4">Deskripsi: {{ $student['deskripsi'] }}</p>
        
        <x-button color="pink" href="{{ route('students.students.show', ['studentsId' => $student['id']]) }}">
            Lihat Profile
        </x-button>
    </div>
@endforeach
@endsection


