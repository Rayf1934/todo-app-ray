<!-- resources/views/tasks/index.blade.php -->
@extends('layouts.app')

@section('content')
<!-- Form Tambah Task -->
<div class="mb-4">
    <h5>Tambah Task Baru</h5>
    <form action="{{ route('tasks.store') }}" method="POST" class="row g-3">
        @csrf
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Nama task..." required>
        </div>
        <div class="col-md-3">
            <select name="priority" class="form-select" required>
                <option value="low">Prioritas Rendah</option>
                <option value="medium" selected>Prioritas Medium</option>
                <option value="high">Prioritas Tinggi</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="due_date" class="form-control">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>
</div>

<!-- Daftar Tasks -->
<div>
    <h5>Daftar Task ({{ $tasks->count() }})</h5>
    
    @if($tasks->isEmpty())
        <div class="alert alert-info">
            Belum ada task. Tambahkan task baru di atas!
        </div>
    @else
        <div class="list-group">
            @foreach($tasks as $task)
                <div class="list-group-item priority-{{ $task->priority }} {{ $task->completed ? 'completed' : '' }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $task->name }}</h6>
                            <small class="text-muted">
                                Prioritas: {{ ucfirst($task->priority) }} | 
                                Due Date: {{ $task->due_date ? $task->due_date->format('d/m/Y') : '-' }} |
                                Dibuat: {{ $task->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        <div class="btn-group">
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $task->completed ? 'btn-warning' : 'btn-success' }}">
                                    {{ $task->completed ? 'Batal Selesai' : 'Tandai Selesai' }}
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal{{ $task->id }}">
                                Edit
                            </button>
                            
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus task ini?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal{{ $task->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Task</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Nama Task</label>
                                        <input type="text" name="name" class="form-control" value="{{ $task->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Prioritas</label>
                                        <select name="priority" class="form-select" required>
                                            <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Rendah</option>
                                            <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>Tinggi</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Due Date</label>
                                        <input type="date" name="due_date" class="form-control" 
                                               value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection