<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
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
        
        /* -------------------------------------------
        /* Tombol Aksi (Wrapper)
        /* ------------------------------------------- */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        /* -------------------------------------------
        /* Tombol Tambah Buku (btn-add)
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

        /* --- CSS Tabel Lama --- */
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
            color: #ffc107;
        }

        td a[href*="/edit/"]:hover {
            color: #e0a800;
        }

        td a[href*="/delete/"] {
            color: #dc3545;
        }

        td a[href*="/delete/"]:hover {
            color: #c82333;
        }

        /* --- CSS Pagination Lama --- */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .pagination li {
            margin: 0 4px;
        }

        .pagination li span,
        .pagination li a {
            text-decoration: none;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: #007bff;
            transition: all 0.3s ease;
            display: block;
        }

        .pagination li a:hover {
            background-color: #e9ecef;
        }

        .pagination .active span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
            font-weight: bold;
        }
        
        .pagination li:first-child a,
        .pagination li:last-child a,
        .pagination li:first-child span,
        .pagination li:last-child span {
            padding: 8px 10px;
            font-size: 14px;
            min-width: 70px;
            text-align: center;
        }
        .pagination .disabled span {
            color: #6c757d;
            background-color: #e9ecef;
            border-color: #dee2e6;
            cursor: not-allowed;
        }
        .pagination li a {
            color: #007bff;
            background-color: #fff;
            border-color: #007bff;
        }
        .pagination li:first-child a, .pagination li:first-child span {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .pagination li:last-child a, .pagination li:last-child span {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
    </style>
</head>
<body>
    <h1>Daftar Buku</h1>
    
    {{-- CONTAINER UNTUK TOMBOL AKSI --}}
    <div class="action-buttons">
        <a href="{{ url('/') }}" class="btn-back">Kembali ke Dashboard</a>
        <a href="{{ url('buku/add') }}" class="btn-add">Tambah Buku</a>
    </div>

    {{-- FORM PENCARIAN DIHAPUS --}}

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php 
                // Asumsi $query adalah object Paginator
                $no = ($query->currentPage() - 1) * $query->perPage() + 1; 
            @endphp
            
            @foreach($query as $buku)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $buku->Judul }}</td>
                <td>{{ $buku->Pengarang }}</td>
                <td>
                    {{ $optkategori[$buku->Kategori] ?? $buku->Kategori }}
                </td>
                <td>
                    <a href="{{ url('buku/edit/' . $buku->ID_Buku) }}">Edit</a> 
                    <form action="{{ url('buku/delete/' . $buku->ID_Buku) }}" method="POST" style="display:inline;">
                        @csrf 
                        @method('DELETE') 
                        <button type="submit" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                style="border: none; background: none; color: #dc3545; cursor: pointer;">
                            Delete
                      </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Link pagination --}}
    <p>{{ $query->appends(request()->query())->links() }}</p>

</body>
</html>