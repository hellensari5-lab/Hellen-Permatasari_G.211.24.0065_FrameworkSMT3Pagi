@extends('layouts.app') 

@section('content')
<style>
    /* Styling Dasar Non-Tailwind untuk Konsistensi */
    .container {
        /* Memastikan container di tengah */
        margin-left: auto;
        margin-right: auto;
        padding: 1rem; /* p-4 */
        max-width: 576px; /* max-w-lg */
    }

    .bg-white {
        background-color: #ffffff;
    }

    .shadow-xl {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .rounded-lg {
        border-radius: 0.5rem;
    }

    .p-6 {
        padding: 1.5rem;
    }

    h1 {
        color: #007bff; /* Mengubah warna header agar seragam */
        font-size: 1.5rem; /* text-2xl */
        font-weight: 700; /* font-bold */
        margin-bottom: 1.5rem; /* mb-6 */
        text-align: center; /* Tambahkan agar di tengah */
    }

    /* Form Group Styling */
    .mb-4, .mb-6 {
        margin-bottom: 1rem;
    }

    label {
        display: block;
        color: #4a5568; /* text-gray-700 */
        font-size: 0.875rem; /* text-sm */
        font-weight: 600; /* font-semibold */
        margin-bottom: 0.5rem; /* mb-2 */
    }

    /* Input & Select Styling */
    input[type="date"], select {
        width: 100%; /* w-full */
        padding: 0.5rem 0.75rem; /* py-2 px-3 */
        border: 1px solid #e2e8f0; /* border */
        border-radius: 0.25rem; /* rounded */
        color: #4a5568; /* text-gray-700 */
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); /* shadow */
        line-height: 1.25; /* leading-tight */
        transition: all 0.15s ease-in-out;
    }

    /* Focus State */
    input:focus, select:focus {
        outline: none;
        border-color: #3b82f6; /* focus:ring-blue-500 */
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.4); /* focus:ring-2 focus:ring-blue-500 */
    }

    /* Error State */
    .border-red-500 {
        border-color: #ef4444;
    }

    .text-red-500 {
        color: #ef4444;
    }
    
    .text-xs {
        font-size: 0.75rem;
    }

    .mt-1 {
        margin-top: 0.25rem;
    }

    /* Tombol Aksi */
    .flex {
        display: flex;
    }
    .items-center {
        align-items: center;
    }
    .justify-between {
        justify-content: space-between;
    }

    button[type="submit"], .btn-kembali {
        font-weight: 700; /* font-bold */
        padding: 0.5rem 1rem; /* py-2 px-4 */
        border-radius: 0.25rem; /* rounded */
        transition: all 0.15s ease-in-out; /* duration-150 */
        text-decoration: none;
        text-align: center;
    }

    /* Tombol Update */
    button[type="submit"] {
        background-color: #4f46e5; /* bg-indigo-600 */
        color: white;
    }
    button[type="submit"]:hover {
        background-color: #4338ca; /* hover:bg-indigo-700 */
    }

    /* Tombol Kembali */
    .btn-kembali {
        background-color: #6b7280; /* bg-gray-500 */
        color: white;
    }
    .btn-kembali:hover {
        background-color: #4b5563; /* hover:bg-gray-700 */
    }
</style>

<div class="container mx-auto p-4 max-w-lg">
    <div class="bg-white shadow-xl rounded-lg p-6">
        <h1>Form Edit Transaksi Peminjaman</h1>
        
        <form action="{{ url('/pinjam/update/' . $data_pinjam->ID_Pinjam) }}" method="POST">
            @csrf 

            <div class="mb-4">
                <label for="ID_Anggota">Anggota:</label>
                <select name="ID_Anggota" id="ID_Anggota" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('ID_Anggota') border-red-500 @enderror btn-kembali">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($list_anggota as $id => $nama)
                        <option value="{{ $id }}" 
                                {{ (old('ID_Anggota', $data_pinjam->ID_Anggota) == $id) ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
                @error('ID_Anggota')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="ID_Buku">Buku:</label>
                <select name="ID_Buku" id="ID_Buku" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('ID_Buku') border-red-500 @enderror btn-kembali">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($list_buku as $id => $judul)
                        <option value="{{ $id }}" 
                                {{ (old('ID_Buku', $data_pinjam->ID_Buku) == $id) ? 'selected' : '' }}>
                            {{ $judul }}
                        </option>
                    @endforeach
                </select>
                @error('ID_Buku')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tgl_pinjam">Tanggal Pinjam:</label>
                <input type="date" name="tgl_pinjam" id="tgl_pinjam" 
                        value="{{ old('tgl_pinjam', $data_pinjam->tgl_pinjam) }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tgl_pinjam') border-red-500 @enderror">
                @error('tgl_pinjam')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="tgl_kembali">Tanggal Kembali:</label>
                <input type="date" name="tgl_kembali" id="tgl_kembali" 
                        value="{{ old('tgl_kembali', $data_pinjam->tgl_kembali) }}" required
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tgl_kembali') border-red-500 @enderror">
                @error('tgl_kembali')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150">
                    Update Data
                </button>
                <a href="{{ url('/pinjam') }}" class="btn-kembali">
                    Batal / Kembali ke Daftar Transaksi
                </a>
            </div>
        </form>
    </div>
</div>
@endsection