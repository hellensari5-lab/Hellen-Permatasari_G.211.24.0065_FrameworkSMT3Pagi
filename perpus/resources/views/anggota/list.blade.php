<!DOCTYPE html>
<html>
<head>
    <title>Daftar Anggota</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 30px;
        }

        h1 {
            color: #007bff;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 28px;
        }
        
        /* Menghilangkan tag <br/> dan <br> yang tidak diperlukan */
        br {
            display: none;
        }

        /* -------------------------------------------
        /* Tombol Aksi (Wrapper)
        /* ------------------------------------------- */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        /* -------------------------------------------
        /* Tombol Tambah Anggota (btn-add)
        /* ------------------------------------------- */
        .btn-add { 
            text-decoration: none;
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: 600;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .btn-add:hover {
            background-color: #218838;
        }
        
        /* -------------------------------------------
        /* Tombol Kembali (btn-back)
        /* ------------------------------------------- */
        .btn-back {
            text-decoration: none;
            background-color: #6c757d;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: 600;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }

        /* --- CSS Tabel --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        thead th {
            background-color: #007bff;
            color: white;
            padding: 15px 10px;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 14px;
        }

        tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid #dee2e6;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tbody tr:hover {
            background-color: #e9ecef;
        }

        td:last-child {
            white-space: nowrap;
        }

        td a {
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
            margin: 0 5px;
        }

        td a[href*="/edit/"] {
            color: #ffc107; /* Kuning untuk Edit */
        }

        td a[href*="/edit/"]:hover {
            color: #e0a800;
        }

        td a[href*="/delete/"] {
            color: #dc3545; /* Merah untuk Hapus */
        }

        td a[href*="/delete/"]:hover {
            color: #c82333;
        }

        /* --- CSS Pagination --- */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .pagination li {
            margin: 0 2px; 
        }

        .pagination li span,
        .pagination li a {
            text-decoration: none;
            padding: 8px 12px;
            border: 1px solid #007bff;
            border-radius: 4px;
            color: #007bff;
            background-color: #fff;
            transition: all 0.3s ease;
            display: block;
            font-size: 14px;
            min-width: 30px; 
            text-align: center;
        }

        .pagination .active span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            font-weight: bold;
        }
        
        .pagination .disabled span {
            color: #6c757d;
            background-color: #e9ecef;
            border-color: #dee2e6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <h1>Daftar Anggota</h1>
    
    {{-- CONTAINER UNTUK TOMBOL AKSI --}}
    <div class="action-buttons">
        {{-- Tombol Kembali ke Dashboard (Main) --}}
        <a href="{{ url('/') }}" class="btn-back">Kembali ke Dashboard</a>
        
        {{-- Tombol Tambah Anggota --}}
        <a href="{{ url('/anggota/add') }}" class="btn-add">Tambah Anggota</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Progdi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Menggunakan firstItem() untuk mendapatkan nomor urut yang benar
                $no = $query->firstItem() - 1; 
            @endphp

            @foreach($query as $row)
            @php
                $no++;
            @endphp
            <tr>
                <td>{{ $no }}</td>
                <td>{{ $row->nim ?? '' }}</td> 
                <td>{{ $row->nama ?? '' }}</td>
                {{-- Menampilkan nama Progdi --}}
                <td>{{ $optprogdi[$row->progdi ?? ''] ?? 'Progdi Tidak Ditemukan' }}</td> 
                <td>
                    <a href="{{ url('anggota/edit/'.$row->ID_Anggota) }}">Edit</a>
                    <form action="{{ url('anggota/delete/' . $row->ID_Anggota) }}" method="POST" style="display:inline;">
                        @csrf 
                        @method('DELETE') 
                            <button type="submit" 
                                onclick="return confirm('Yakin menghapus anggota ini?')"
                                style="border: none; background: none; color: #dc3545; cursor: pointer;">
                                Hapus
                            </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Link pagination --}}
    <p>{{ $query->links() }}</p>

</body>
</html>