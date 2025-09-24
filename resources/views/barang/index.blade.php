<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <!-- buat form untuk tambah barang style menggunakan bootstrap -->
    {{-- card --}}
    <div class="card shadow mx-auto mt-5" style="max-width: 50%;">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Data Barang</h3>
        </div>
        {{-- flash massage --}}
        @if (session('success'))
            <div class="alert alert-success m-3" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="card-body">
            <form action="{{ route('barangs.store') }}" method="post" class="">
                @csrf
                @method('POST')
                {{-- input nama barang --}}
                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang">
                </div>
                {{-- combo box satuan (pcs, box, kg, liter) --}}
                <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <select class="form-select" id="satuan" name="satuan">
                        <option value="pcs">Pcs</option>
                        <option value="box">Box</option>
                        <option value="kg">Kg</option>
                        <option value="liter">Liter</option>
                    </select>
                </div>
                {{-- <div class="mb-3">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Masukkan satuan">
                </div> --}}
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="harga" name="harga" placeholder="Masukkan harga">
                </div>
                <button type="submit" class="btn btn-success w-100">Submit</button>
            </form>
            {{-- table menampilkan barang --}}
            <table class="table table-striped mt-4">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- loop data barang --}}
                    @foreach ($barangs as $barang)
                    <tr>
                        <th scope="row">{{ $barang->id }}</th>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->satuan }}</td>
                        <td>{{ $barang->harga }}</td>
                        {{-- buat link untuk edit dan delete --}}
                        <td>
                            <a href="{{ route('barangs.edit', $barang->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('barangs.destroy', $barang->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</button>
                            </form> 
                        </td>
                    </tr>
                    @endforeach
                </tbody>
        </div>
    </div>

</body>
</html>