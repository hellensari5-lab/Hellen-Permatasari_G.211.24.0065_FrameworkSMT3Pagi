@extends('layouts.app')

@section('content')
<style>
    /* -------------------------------------------
    /* GLOBAL & CONTAINER STYLES
    /* ------------------------------------------- */
    h2 {
        color: #007bff;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 20px;
        font-size: 28px;
    }

    /* Message Success */
    .success-message {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 10px 15px;
        margin-bottom: 20px;
        border-radius: 4px;
    }

    /* -------------------------------------------
    /* ACTION BUTTONS (Wrapper)
    /* ------------------------------------------- */
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        align-items: center;
    }

    /* Tombol Tambah Transaksi */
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

    /* Tombol Kembali ke Dashboard */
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

    /* -------------------------------------------
    /* TABLE STYLES
    /* ------------------------------------------- */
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
        background-color: #f8f9fa;
    }

    tbody tr:hover {
        background-color: #e9ecef;
    }

    /* Aksi Column Styling */
    td:last-child {
        white-space: nowrap;
        text-align: center;
        /* Menggunakan flex untuk mengatur Edit dan Hapus berdampingan */
        display: flex; 
        justify-content: center;
        gap: 5px;
        align-items: center;
    }

    td a {
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
        color: #ffc107; /* Edit link */
    }

    td a:hover {
        color: #e0a800;
    }

    td form {
        display: contents; /* Menghilangkan border form */
        margin: 0;
    }

    td button {
        background: none;
        border: none;
        color: #dc3545; /* Hapus button */
        cursor: pointer;
        padding: 0;
        font-weight: 600;
        transition: color 0.3s ease;
        margin-left: 5px; /* Memberi jarak dari separator */
    }
    
    /* Separator manual karena | dihapus */
    .separator {
        color: #6c757d;
        margin: 0 5px;
    }

    td button:hover {
        color: #c82333;
    }

    /* -------------------------------------------
    /* PAGINATION 
    /* ------------------------------------------- */
    .pagination-container {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        /* Agar pagination Laravel terlihat rapi, biasanya perlu CSS khusus
           yang menargetkan class output dari $data->links() */
    }
</style>

    <h2>Daftar Transaksi Pinjam</h2>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- KELOMPOK TOMBOL AKSI --}}
    <div class="action-buttons">
        <a href="{{ url('/') }}" class="btn-back">Kembali ke Dashboard</a>
        <a href="{{ url('/pinjam/add') }}" class="btn-add">+ Tambah Transaksi Pinjam</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $row)
                <tr>
                    <td>{{ $row->ID_Pinjam }}</td>
                    <td>{{ $row->NamaAnggota }}</td>
                    <td>{{ $row->JudulBuku }}</td>
                    <td>{{ $row->tgl_pinjam }}</td>
                    <td>{{ $row->tgl_kembali }}</td>
                    <td>
                        <a href="{{ url('/pinjam/edit/' . $row->ID_Pinjam) }}">Edit</a>
                        <span class="separator">|</span>
                        <form action="{{ url('/pinjam/delete/' . $row->ID_Pinjam) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($data->lastPage() > 1)
        <div class="pagination-container">
            {{ $data->links() }}
        </div>
    @endif

@endsection