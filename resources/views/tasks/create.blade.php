@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Task Baru</h1>

    {{-- Tampilkan error jika ada --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        {{-- Input deadline --}}
        <div class="form-group mb-3">
            <label for="deadline">Tanggal Jatuh Tempo</label>
            <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}" required>
        </div>

        {{-- Dropdown status --}}
        <div class="form-group mb-3">
            <label for="status">Status</label>
            <select name="status" class="form-control" required>
                <option value="">-- Pilih Status --</option>
                <option value="Penting sekali" {{ old('status') == 'Penting sekali' ? 'selected' : '' }}>Penting sekali</option>
                <option value="Menengah" {{ old('status') == 'Menengah' ? 'selected' : '' }}>Menengah / setengah penting</option>
                <option value="Tidak harus" {{ old('status') == 'Tidak harus' ? 'selected' : '' }}>Tidak harus</option>
            </select>
        </div>

        {{-- Judul --}}
        <div class="form-group mb-3">
            <label for="title">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        {{-- Deskripsi --}}
        <div class="form-group mb-3">
            <label for="description">Deskripsi</label>
            <textarea name="description" class="form-control" required>{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
