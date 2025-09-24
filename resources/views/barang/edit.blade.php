<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Barang</title>
    @vite('resources/sass/app.scss', 'resources/js/app.js')
</head>
<body>
<div class="card shadow mx-auto mt-5" style="max-width: 50%;">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Edit Data Barang</h3>
        </div>
        {{-- flash massage --}}
        @if (session('success'))
            <div class="alert alert-success m-3" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="card-body">
            <form action="{{ route('barangs.update', $barang) }}"  class="" method="post">
                @csrf
                @method('PUT')
                {{-- input nama barang --}}
                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" value="{{ $barang->nama_barang }}" class="form-control" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang">
                </div>
                {{-- combo box satuan (pcs, box, kg, liter) --}}
                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <select class="form-select" id="satuan" name="satuan">
                        <option value="pcs" {{ $barang->satuan == 'pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="box" {{ $barang->satuan == 'box' ? 'selected' : '' }}>Box</option>
                        <option value="kg" {{ $barang->satuan == 'kg' ? 'selected' : '' }}>Kg</option>
                        <option value="liter" {{ $barang->satuan == 'liter' ? 'selected' : '' }}>Liter</option>
                    </select>
                </div>
                {{-- <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Masukkan satuan">
                </div> --}}
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" value="{{ $barang->harga }}" class="form-control" id="harga" name="harga" placeholder="Masukkan harga">
                </div>
                <button type="submit" class="btn btn-success w-100">Submit</button>
                {{-- button kembali --}}
                <a href="{{ route('barangs.index') }}" class="btn btn-warning text-white w-100 mt-2">Kembali</a>
            </form>
        </div>
</body>
</html>