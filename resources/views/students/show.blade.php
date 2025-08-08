@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')


<div class="max-w-2xl mx-auto p-6">
    <div class="max-w-xl mx-auto custom-card p-4 rounded shadow border mb-4">
        <img src="{{ asset($student['foto']) }}" alt="{{ $student['nama'] }}" class="w-full cover h-52 mx-auto mt-4">
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-2">{{ $student['nama'] }}</h1>
             <p class="text-pink-500 mb-1">Username: {{ $student['username'] }}</p>
            <p><strong>Kelas:</strong> {{ $student['kelas'] }}</p>
            <p><strong>Hobi:</strong> {{ $student['hobi'] }}</p>
            <p class="mt-4">{{ $student['deskripsi'] }}</p>
            <a href="{{ route('students.index') }}" class="inline-block mt-6 text-cyan-600 hover:underline">&larr; Kembali ke daftar siswa</a>
        </div>
    </div>
</div>

@endsection