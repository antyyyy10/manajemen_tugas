<!DOCTYPE html>
<html>
<head>
    <title>Laporan Nilai Mahasiswa</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Daftar Nilai Tugas</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Tugas</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
            <tr>
                <td>{{ $task->nama_mahasiswa }}</td>
                <td>{{ $task->nim }}</td>
                <td>{{ $task->task_name }}</td>
                <td>{{ $task->nilai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>