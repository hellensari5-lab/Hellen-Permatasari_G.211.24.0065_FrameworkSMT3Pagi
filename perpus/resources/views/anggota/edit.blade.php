<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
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
    <form action="{{ url('anggota/save') }}" method="post" accept-charset="utf-8">
        @csrf
        
        <h1>Form Edit Anggota</h1>
        
        {{-- Input Hidden untuk ID dan Status Update --}}
        <input type="hidden" name="id" value="{{ $query->ID_Anggota ?? '' }}" />
        <input type="hidden" name="is_update" value="1" />
        
        {{-- Field NIM --}}
        <div class="form-group">
            <label for="nim">Nim:</label> 
            {{-- Menggunakan old() untuk retensi data jika validasi gagal --}}
            <input type="text" id="nim" name="nim" value="{{ old('nim', $query->nim ?? '') }}" maxlength='13' required />
        </div>
        
        {{-- Field Nama --}}
        <div class="form-group">
            <label for="nama">Nama:</label> 
            <input type="text" id="nama" name="nama" value="{{ old('nama', $query->nama ?? '') }}" maxlength='30' required />
        </div>
        
        {{-- Field Progdi --}}
        <div class="form-group">
            <label for="progdi">Progdi:</label> 
            <select id="progdi" name="progdi" required>
                {{-- Tambahkan opsi default placeholder --}}
                <option value="" @if (old('progdi', $query->progdi ?? '') == '') selected @endif>- Pilih Program Studi -</option>
                @foreach($optprogdi as $key => $value)
                    {{-- LOGIKA SELECTION: Menggunakan old() dengan fallback ke $query->progdi --}}
                    @if (old('progdi', $query->progdi ?? '') == $key) 
                        <option value="{{ $key }}" selected>{{ $value }}</option>
                    @else
                        <option value="{{ $key }}">{{ $value }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        
        {{-- Grup Tombol --}}
        <div class="button-group">
            <input type="submit" name="btn_simpan" value="Simpan Perubahan" />
            
            {{-- Tombol Kembali ke Daftar Anggota --}}
            <a href="{{ url('/anggota') }}" class="btn-kembali">Kembali ke Daftar Anggota</a>
        </div>
    </form>
</body>
</html>