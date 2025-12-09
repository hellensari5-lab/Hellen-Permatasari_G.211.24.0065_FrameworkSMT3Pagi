<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <style>
        /* -------------------------------------------
        /* GLOBAL STYLES
        /* ------------------------------------------- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 30px;
            /* Pusatkan konten utama (form) */
            display: flex;
            justify-content: center;
            align-items: center; 
            min-height: 100vh;
        }

        form {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
        }

        h1 {
            /* Warna dan penataan judul */
            color: #007bff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
        }

        /* Menghilangkan tag <br> yang tidak diperlukan */
        br {
            display: none;
        }

        /* -------------------------------------------
        /* INPUT FIELD & LABEL
        /* ------------------------------------------- */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }

        /* -------------------------------------------
        /* TOMBOL AKSI
        /* ------------------------------------------- */
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        input[type="submit"], .btn-kembali {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: background-color 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        /* Tombol Simpan */
        input[name="btn_simpan"] {
            background-color: #28a745;
            color: white;
            flex-grow: 1;
        }

        input[name="btn_simpan"]:hover {
            background-color: #218838;
        }

        /* Tombol Kembali/Batal */
        .btn-kembali {
            background-color: #6c757d;
            color: white;
            flex-grow: 1;
        }

        .btn-kembali:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <form action="{{ url('buku/save') }}" method="post" accept-charset="utf-8">
        @csrf
        
        <h1>Edit Buku</h1>
        
        {{-- INI ADALAH BAGIAN INPUT HIDDEN --}}
        <input type="hidden" name="id" value="{{ $query->ID_Buku ?? '' }}" />
        <input type="hidden" name="is_update" value="{{ $is_update ?? 0 }}" />

        {{-- Field Judul --}}
        <div class="form-group">
            <label for="Judul">Judul:</label>
            {{-- Menggunakan null coalescing untuk fallback jika data $query kosong --}}
            <input type="text" name="Judul" id="Judul" value="{{ old('Judul', $query->Judul ?? '') }}" maxlength='100' />
        </div>
        
        {{-- Field Pengarang --}}
        <div class="form-group">
            <label for="Pengarang">Pengarang:</label>
            <input type="text" name="Pengarang" id="Pengarang" value="{{ old('Pengarang', $query->Pengarang ?? '') }}" maxlength='150' />
        </div>
        
        {{-- Field Kategori --}}
        <div class="form-group">
            <label for="Kategori">Kategori:</label>
            <select name="Kategori" id="Kategori">
                {{-- Tambahkan opsi placeholder --}}
                <option value="" @if (old('Kategori', $query->Kategori ?? '') == '') selected @endif>-Pilih salah satu-</option>
                @foreach($optkategori as $key => $value)
                    {{-- INI ADALAH BAGIAN LOGIKA SELECTION --}}
                    {{-- Menggunakan old() dengan fallback ke $query->Kategori untuk retensi data --}}
                    <option value="{{ $key }}" @if (old('Kategori', $query->Kategori ?? '') == $key) selected @endif>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="button-group">
            <input type="submit" name="btn_simpan" value="Simpan" />
            
            {{-- Tombol Kembali ke list.blade.php --}}
            <a href="{{ url('buku') }}" class="btn-kembali">Kembali ke Daftar Buku</a>
        </div>
    </form>
</body>
</html>