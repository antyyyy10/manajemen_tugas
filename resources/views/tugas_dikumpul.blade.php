@extends('layouts.app') {{-- Sesuaikan dengan nama layout kamu --}}

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold"><i class="fas fa-users mr-2"></i> Data Pengumpulan Tugas</h6>
        </div>
        <div class="card-body">
            {{-- Bagian Search --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <form action="{{ route('tugas.dikumpul') }}" method="GET" class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIM..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-dark">
                    <thead class="bg-light text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Siswa</th>
                            <th>Tugas</th>
                            <th>File</th>
                            <th>Tgl Kumpul</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $key => $t)
                        <tr>
                            <td class="text-center">{{ $tasks->firstItem() + $key }}</td>
                            <td class="font-weight-bold">{{ $t->user->name }}</td>
                            <td>{{ $t->task_name }}</td>
                            <td class="text-center">
                                <a href="{{ asset('storage/' . $t->file_path) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </td>
                            <td class="text-center">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $t->nilai ? 'badge-success' : 'badge-danger' }} px-3 py-2">
                                    {{ $t->nilai ?? 'Belum Dinilai' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No data available in table</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $tasks->links() }}
            </div>
        </div>
    </div>
</div>
@endsection