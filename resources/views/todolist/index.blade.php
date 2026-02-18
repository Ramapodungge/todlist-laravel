@extends('layouts') {{-- "Aku mau pakai pigura layouts/app" --}}

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">TodoList</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">
                            <a href="javascript: void(0);">Todolist</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-all me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card">
        <div class="card-header bg-primary">
            <h5 class="text-white">Daftar List</h5>
        </div>
        <div class="card-body">
            <a href="{{ route('tasks.create') }}" class="mb-2 btn btn-primary shadow-sm">
                <i class=" fas fa-plus fa-sm text-white-50"></i> Tambah Tugas Baru
            </a>
            <div class="table-responsive">
                <table id="datatable" class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Tugas</th>
                            <th>Deskripsi</th>
                            <th width="15%">Status</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $key => $task)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <span
                                        class="{{ $task->is_completed ? 'text-decoration-line-through text-muted' : '' }}">
                                        {{ $task->title }}
                                    </span>
                                </td>
                                <td>{{ $task->description }}</td>
                                <td>
                                    @if ($task->is_completed == 1)
                                        <span class="badge p-2 bg-success-subtle text-primary">Selesai</span>
                                    @else
                                        <span class="badge p-2 bg-danger-subtle text-danger">Pending</span>
                                    @endif
                                </td>
                                <td class="d-flex justify-content-start gap-1">
                                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="mr-2">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-info" title="Tandai Selesai">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin mau hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada tugas. Yuk tambah tugas baru!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
