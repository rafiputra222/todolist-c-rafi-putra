@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Task</h1>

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

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Input deadline --}}
        <div class="form-group mb-3">
            <label for="deadline">Tanggal Jatuh Tempo</label>
            <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline) }}" required>
        </div>

        {{-- Dropdown status --}}
        <div class="form-group mb-3">
            <label for="status">Status</label>
            <select name="status" class="form-control" required>
                <option value="Penting sekali" {{ old('status', $task->status) == 'Penting sekali' ? 'selected' : '' }}>Penting sekali</option>
                <option value="Menengah" {{ old('status', $task->status) == 'Menengah' ? 'selected' : '' }}>Menengah / setengah penting</option>
                <option value="Tidak harus" {{ old('status', $task->status) == 'Tidak harus' ? 'selected' : '' }}>Tidak harus</option>
            </select>
        </div>

        {{-- Judul --}}
        <div class="form-group mb-3">
            <label for="title">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
        </div>

        {{-- Deskripsi --}}
        <div class="form-group mb-3">
            <label for="description">Deskripsi</label>
            <textarea name="description" class="form-control" required>{{ old('description', $task->description) }}</textarea>
        </div>

        {{-- Checkbox selesai --}}
        <div class="form-check mb-3">
            <input type="checkbox" name="is_completed" class="form-check-input" {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
            <label class="form-check-label">Sudah Selesai</label>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
