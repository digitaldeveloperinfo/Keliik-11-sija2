@extends('be.master')
@section('dokter')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Edit Dokter</h4>
            <div class="ms-auto text-end">
                <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('dokter.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="judul1">Nama Dokter</label>
                    <input type="text" name="nama_dokter" class="form-control" value="{{ old('nama_dokter', $data->nama_dokter) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="gelar_depan">Gelar Depan</label>
                    <input type="text" name="gelar_depan" class="form-control" value="{{ old('gelar_depan', $data->gelar_depan) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="judul3">Gelar Belakang</label>
                    <input type="text" name="gelar_belakang" class="form-control" value="{{ old('gelar_belakang', $data->gelar_belakang) }}" required>
                </div>

                <label for="spesialis" class="col-sm-3">Spesialis</label>
                            <div class="col-sm-9">
                                <input type="text" name="spesialis" class="form-control" value="{{ old('spesialis', $data->spesialis) }}" required >
                            </div>

                 <label for="jk" class="col-sm-3">Jenis Kelamin</label>
                            <div class="col-sm-9">
                               <select class="form-select" name="jk" id="jk">
                                <option></option>
                                    <option value="L" @if ($data->jk == 'L') selected @endif>Laki-Laki</option>
                                    <option value="P" @if ($data->jk == 'P') selected @endif>Perempuan</option>
                                </select>
                            </div>

                 <label for="alamat" class="col-sm-3">Alamat</label>
                            <div class="col-sm-9">
                                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $data->alamat) }}" required />
                            </div>

                <label for="telepon" class="col-sm-3">Telepon</label>
                            <div class="col-sm-9">
                                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $data->telepon) }}" required />
                            </div>

                <label for="agama" class="col-sm-3">Agama</label>
                            <div class="col-sm-9">
                               <select class="form-select" name="agama" id="agama">
                                <option></option>
                                    <option value="I" @if ($data->agama == 'I') selectes @endif>Islam</option>
                                    <option value="P" @if ($data->agama == 'P') selectes @endif>Protestan</option>
                                    <option value="K" @if ($data->agama == 'K') selectes @endif>Katolik</option>
                                    <option value="H" @if ($data->agama == 'H') selectes @endif>Hindu</option>
                                    <option value="B" @if ($data->agama == 'B') selectes @endif>Budha</option>
                                    <option value="L" @if ($data->agama == 'L') selectes @endif>Lainnya</option>
                                </select>
                            </div>
                
                <div class="form-group
                    <label for="foto">Foto (biarkan kosong jika tidak ingin diganti)</label><br>
                    @if ($data->foto)
                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Current Image" class="img-thumbnail mb-2" style="width: 150px;">
                    @endif
                    <input type="file" name="foto" class="form-control-file">
                </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
