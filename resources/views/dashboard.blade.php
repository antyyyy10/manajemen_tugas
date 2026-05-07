<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>M-Tugas | Dashboard</title>

    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        {{-- SIDEBAR --}}
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
                <div class="sidebar-brand-icon"><i class="fas fa-tasks"></i></div>
                <div class="sidebar-brand-text mx-3">M-TUGAS</div>
            </a>

            <hr class="sidebar-divider my-0">
            <li class="nav-item {{ !request('course_id') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
            </li>

            <hr class="sidebar-divider">

            @if(auth()->user()->role == 'dosen')
                <div class="sidebar-heading">MENU DOSEN</div>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('tugas.print') }}" target="_blank">
                        <i class="fas fa-fw fa-print"></i><span>Cetak Semua Nilai</span>
                    </a>
                </li>
            @endif

            <div class="sidebar-heading">MENU MATA KULIAH</div>
            
            <li class="nav-item">
                <a class="nav-link {{ request('course_id') ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseMatkul">
                    <i class="fas fa-fw fa-book"></i><span>Daftar Mata Kuliah</span>
                </a>
                <div id="collapseMatkul" class="collapse {{ request('course_id') ? 'show' : '' }}" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item {{ request('course_id') == 1 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 1]) }}">Pemrograman Bergerak</a>
                        <a class="collapse-item {{ request('course_id') == 2 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 2]) }}">Pemrograman Web 2</a>
                        <a class="collapse-item {{ request('course_id') == 3 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 3]) }}">Anggaran</a>
                        <a class="collapse-item {{ request('course_id') == 4 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 4]) }}">Pemeriksaan Akuntansi</a>
                        <a class="collapse-item {{ request('course_id') == 5 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 5]) }}">Bahasa Inggris Bisnis</a>
                        <a class="collapse-item {{ request('course_id') == 6 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 6]) }}">Akuntansi Pemerintahan</a>
                        <a class="collapse-item {{ request('course_id') == 7 ? 'active font-weight-bold' : '' }}" href="{{ route('dashboard', ['course_id' => 7]) }}">Etika Profesi</a>
                    </div>
                </div>
            </li>

            <li class="nav-item {{ request()->is('mahasiswa*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('mahasiswa.index') }}">
                    <i class="fas fa-fw fa-users"></i><span>Data Mahasiswa</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">{{ auth()->user()->name }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset('sbadmin2/img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
                            {{ request('course_id') ? 'Kelas: ' . ($selectedCourse->course_name ?? 'Mata Kuliah') : 'Selamat Datang, ' . ucfirst(auth()->user()->role) . '!' }}
                        </h1>
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Status Login</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ auth()->user()->role }}</div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-user-shield fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Filter Saat Ini</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $selectedCourse ? $selectedCourse->course_name : 'Semua Mata Kuliah' }}
                                            </div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-book-open fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Mahasiswa</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahMahasiswa }} Anggota</div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3 {{ auth()->user()->role == 'dosen' ? 'bg-dark' : 'bg-primary' }} text-white d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold">
                                {{ auth()->user()->role == 'dosen' ? 'Daftar Tugas Masuk' : 'Riwayat Pengumpulan Tugas' }} 
                                {{ request('course_id') ? '(Filter Aktif)' : '' }}
                            </h6>
                            @if(auth()->user()->role == 'mahasiswa')
                            <button class="btn btn-sm btn-light text-primary font-weight-bold" data-toggle="modal" data-target="#uploadTugasModal">
                                <i class="fas fa-plus"></i> Upload Baru
                            </button>
                            @endif
                        </div>
                        <div class="card-body text-dark">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover text-dark">
                                    <thead class="bg-light text-center">
                                        <tr>
                                            <th>Nama Mahasiswa</th> 
                                            <th>Tugas</th>
                                            <th>NIM</th>
                                            <th>Waktu</th>
                                            <th>File</th>
                                            <th>Nilai</th>
                                            @if(auth()->user()->role == 'dosen') <th>Aksi</th> @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($tasks as $t)
                                        <tr class="text-center">
                                            <td class="text-left font-weight-bold">{{ $t->nama_mahasiswa }}</td> 
                                            <td class="text-left font-weight-bold">{{ $t->task_name }}</td>
                                            <td>{{ $t->nim }}</td>
                                            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                            <td><a href="{{ asset('storage/' . $t->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Lihat File</a></td>
                                            <td>
                                                <span class="badge {{ $t->nilai > 0 ? 'badge-success' : 'badge-danger' }} px-3 py-2">
                                                    {{ $t->nilai > 0 ? $t->nilai : 'Belum Dinilai' }}
                                                </span>
                                            </td>
                                            @if(auth()->user()->role == 'dosen')
                                            <td>
                                                <form action="{{ route('tugas.nilai', $t->id) }}" method="POST" class="form-inline justify-content-center">
                                                    @csrf
                                                    <input type="number" name="nilai" class="form-control form-control-sm mr-1" style="width: 60px" value="{{ $t->nilai }}">
                                                    <button type="submit" class="btn btn-sm btn-primary font-weight-bold">OK</button>
                                                </form>
                                            </td>
                                            @endif
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">Belum ada tugas di kelas ini.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                {{ $tasks->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>

                    <div class="text-center pb-4">
                        <button type="button" class="btn btn-sm {{ auth()->user()->role == 'mahasiswa' ? 'btn-warning' : 'btn-secondary' }} shadow-sm" data-toggle="modal" data-target="#confirmRoleModal">
                             <i class="fas fa-exchange-alt mr-1"></i> Switch ke {{ auth()->user()->role == 'mahasiswa' ? 'Dosen' : 'Mahasiswa' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL UPLOAD TUGAS (FIXED VERSION) --}}
    <div class="modal fade" id="uploadTugasModal" tabindex="-1" role="dialog">
        <div class="modal-dialog shadow-lg" role="document">
            <div class="modal-content border-0">
                <div class="modal-header bg-primary text-white text-center">
                    <h5 class="modal-title w-100 font-weight-bold">Form Pengumpulan Tugas</h5>
                    <button class="close text-white" type="button" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('tugas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- FIX: Mengirim course_id otomatis agar tidak NULL --}}
                    <input type="hidden" name="course_id" value="{{ request('course_id') }}">
                    {{-- FIX: Mengirim nama mahasiswa otomatis --}}
                    <input type="hidden" name="nama_mahasiswa" value="{{ auth()->user()->name }}">

                    <div class="modal-body text-dark">
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle mr-1"></i> Mengupload tugas untuk: 
                            <strong>{{ $selectedCourse ? $selectedCourse->course_name : 'Mata Kuliah Umum' }}</strong>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold small text-uppercase">Nama Tugas</label>
                            <input type="text" name="task_name" class="form-control border-left-primary" placeholder="Contoh: Latihan CRUD" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold small text-uppercase">NIM</label>
                            <input type="text" name="nim" class="form-control border-left-primary" placeholder="Masukkan NIM Anda" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold small text-uppercase">Upload File (PDF/ZIP)</label>
                            <input type="file" name="file_tugas" class="form-control-file border p-2 w-100" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button class="btn btn-secondary px-4" type="button" data-dismiss="modal">Batal</button>
                        <button class="btn btn-primary px-4 font-weight-bold shadow" type="submit">Kirim Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL SWITCH ROLE --}}
    <div class="modal fade" id="confirmRoleModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content border-0">
                <form action="{{ route('update.role') }}" method="POST">
                    @csrf
                    <div class="modal-body text-center py-5 text-dark">
                        <div class="mb-3"><i class="fas fa-user-cog fa-4x text-primary"></i></div>
                        <h5 class="font-weight-bold mb-3">Konfirmasi Role Baru</h5>
                        @if(auth()->user()->role == 'mahasiswa')
                            <p class="mb-4">Untuk menjadi <strong>Dosen</strong>, silakan verifikasi password Anda.</p>
                            <input type="password" name="password" class="form-control text-center shadow-sm" required placeholder="Ketik Password Anda">
                        @else
                            <p>Kembali ke role <strong>Mahasiswa</strong>?</p>
                            <input type="hidden" name="password" value="bypass">
                        @endif
                    </div>
                    <div class="modal-footer justify-content-center border-0 bg-light">
                        <button class="btn btn-light" type="button" data-dismiss="modal">Batal</button>
                        <button class="btn btn-primary px-5 shadow" type="submit">Konfirmasi Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
</body>
</html>