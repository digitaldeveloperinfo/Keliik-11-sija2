@extends("be.master")
@section('medicines')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">{{ $title }}</h4>
            <div class="ms-5">
                <a href="{{ route('medicines.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Edit Obat</h5>
                    <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama_obat" class="form-label">Nama Obat</label>
                            <input type="text" class="form-control" id="nama_obat" name="nama_obat" value="{{ $medicine->nama_obat }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_bentuk_obat" class="form-label">Bentuk Obat</label>
                                <select class="form-control" id="id_bentuk_obat" name="id_bentuk_obat" required>
                                    <option value="">Pilih Bentuk Obat</option>
                                    @foreach($bentuk_obats as $item)
                                        <option value="{{ $item->id }}" {{ $medicine->id_bentuk_obat == $item->id ? 'selected' : '' }}>{{ $item->bentuk_obat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_satuan_obat" class="form-label">Satuan Obat</label>
                                <select class="form-control" id="id_satuan_obat" name="id_satuan_obat" required>
                                    <option value="">Pilih Satuan Obat</option>
                                    @foreach($satuan_obats as $item)
                                        <option value="{{ $item->id }}" {{ $medicine->id_satuan_obat == $item->id ? 'selected' : '' }}>{{ $item->satuan_obat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-6 mb-3">
                                <label for="id_golongan_obat" class="form-label">Golongan Obat</label>
                                <select class="form-control" id="id_golongan_obat" name="id_golongan_obat" required>
                                    <option value="">Pilih Golongan Obat</option>
                                    @foreach($golongan_obats as $item)
                                        <option value="{{ $item->id }}" {{ $medicine->id_golongan_obat == $item->id ? 'selected' : '' }}>{{ $item->golongan_obat }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_produsen" class="form-label">Produsen</label>
                                <select class="form-control" id="id_produsen" name="id_produsen" required>
                                    <option value="">Pilih Produsen</option>
                                    @foreach($produsens as $item)
                                        <option value="{{ $item->id }}" {{ $medicine->id_produsen == $item->id ? 'selected' : '' }}>{{ $item->produsen }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="harga_jual" class="form-label">Harga Jual</label>
                                <input type="number" class="form-control" id="harga_jual" name="harga_jual" value="{{ $medicine->harga_jual }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok" value="{{ $medicine->stok }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="tgl_kadaluwarsa" class="form-label">Tanggal Kadaluwarsa</label>
                            <input type="date" class="form-control" id="tgl_kadaluwarsa" name="tgl_kadaluwarsa" value="{{ $medicine->tgl_kadaluwarsa }}">
                        </div>
                        <div class="mb-3">
                            <label for="komposisi" class="form-label">Komposisi</label>
                            <textarea class="form-control" id="komposisi" name="komposisi" rows="3">{{ $medicine->komposisi }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
