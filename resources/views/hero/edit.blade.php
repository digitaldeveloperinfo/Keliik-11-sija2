@extends('be.master')
@section('hero')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Edit Hero</h4>
            <div class="ms-auto text-end">
                <a href="{{ route('hero.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('hero.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="judul1">Judul 1</label>
                    <input type="text" name="judul1" class="form-control" value="{{ old('judul1', $data->judul1) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="judul2">Judul 2</label>
                    <input type="text" name="judul2" class="form-control" value="{{ old('judul2', $data->judul2) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="judul3">Judul 3</label>
                    <input type="text" name="judul3" class="form-control" value="{{ old('judul3', $data->judul3) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="gambar">Gambar (biarkan kosong jika tidak ingin diganti)</label><br>
                    @if ($data->url_img)
                        <img src="{{ asset('storage/' . $data->url_img) }}" alt="Current Image" class="img-thumbnail mb-2" style="width: 150px;">
                    @endif
                    <input type="file" name="gambar" class="form-control-file">
                </div>

                <div class="form-group mb-3">
                    <label for="aktif">Status Aktif</label>
                    <select name="aktif" class="form-control" required>
                        <option value="1" {{ $data->aktif == 1 ? 'selected' : '' }}>Ya</option>
                        <option value="0" {{ $data->aktif == 0 ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
