@extends('layouts') {{-- "Aku mau pakai pigura layouts/app" --}}

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">TodoList</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">
                            <a href="/todolist">Todolist</a>
                        </li>
                        <li class="breadcrumb-item active">Create Todolist</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Buat Tugas Baru</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Judul Tugas</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        placeholder="Contoh: Belajar Laravel 12">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <label class="mt-2">Deskripsi</label>
                    <textarea name="description" class="form-control  @error('description') is-invalid @enderror" id=""
                        cols="30" rows="10" placeholder="Harus Diisi yaa"></textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="mt-2 btn btn-primary">Simpan Tugas</button>
            </form>
        </div>
    </div>
@endsection
