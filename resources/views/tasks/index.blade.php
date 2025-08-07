@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard Task</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Task Jatuh Tempo dalam 3 Hari --}}
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <strong>Task Jatuh Tempo dalam 3 Hari</strong>
        </div>
        <div class="card-body">
            @if($dueSoonTasks->count())
                <ul class="list-group">
                    @foreach($dueSoonTasks as $task)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>
                                <strong>{{ $task->title }}</strong> - Deadline: {{ $task->deadline }}
                            </span>
                            <span class="badge bg-warning text-dark">Belum Selesai</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Tidak ada task yang jatuh tempo dalam 3 hari.</p>
            @endif
        </div>
    </div>

    {{-- Daftar Task Berdasarkan Status --}}
    @foreach(['Penting sekali', 'Menengah', 'Tidak harus'] as $status)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <strong>{{ $status }}</strong>
            </div>
            <div class="card-body p-0">
                @php
                    $statusTasks = $tasks->where('status', $status);
                @endphp

                @if($statusTasks->count())
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Selesai?</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statusTasks as $task)
                                <tr @if(!$task->is_completed) class="table-danger" @endif>
                                    <td>{{ $task->title }}</td>
                                    <td>{{ $task->deadline }}</td>
                                    <td>{{ $task->status }}</td>
                                    <td>{{ $task->is_completed ? 'Ya' : 'Belum' }}</td>
                                    <td>
                                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus task ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="p-3 mb-0 text-muted">Tidak ada task dengan status ini.</p>
                @endif
            </div>
        </div>
    @endforeach

    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Tambah Task</a>
</div>
@endsection
