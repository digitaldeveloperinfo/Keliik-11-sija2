@extends("be.master")
@section('dokter')
<form action="{{ route('dokter.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">Dokter</h4>
                <div class="ms-5">
                    <a href="{{route('dokter.create')}}" class="btn btn-success text-white">Tambah ke Dokter</a>
                </div>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dokter.index') }}">Dokter</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Dokter</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Form Input Dokter</h5>

                        {{-- Error Message --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group row">
                            <label for="nama_dokter" class="col-sm-3 text-center control-label col-form-label">Nama Dokter</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_dokter" class="form-control" id="nama_dokter" placeholder="nama" required />
                            </div>

                            <label for="gelar_depan" class="col-sm-3 text-center control-label col-form-label">Gelar Depan</label>
                            <div class="col-sm-9">
                                <input type="text" name="gelar_depan" class="form-control" id="gelar_depan" placeholder="gelar" required />
                            </div>

                            <label for="gelar_belakang" class="col-sm-3 text-center control-label col-form-label">Gelar Belakang</label>
                            <div class="col-sm-9">
                                <input type="text" name="gelar_belakang" class="form-control" id="gelar_belakang" placeholder="gelar" required />
                            </div>

                            <label for="spesialis" class="col-sm-3 text-center control-label col-form-label">Spesialis</label>
                            <div class="col-sm-9">
                                <input type="text" name="spesialis" class="form-control" id="spesialis" placeholder="spesialis" required />
                            </div>

                             <label for="jk" class="col-sm-3 text-center control-label col-form-label">Jenis Kelamin</label>
                            <div class="col-sm-9">
                               <select class="form-select" name="jk" id="jk">
                                <option></option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                            <label for="alamat" class="col-sm-3 text-center control-label col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input type="text" name="alamat" class="form-control" id="alamat" placeholder="alamat" required />
                            </div>

                             <label for="telepon" class="col-sm-3 text-center control-label col-form-label">Telepon</label>
                            <div class="col-sm-9">
                                <input type="text" name="telepon" class="form-control" id="telepon" placeholder="telepon" required />
                            </div>

                            <label for="agama" class="col-sm-3 text-center control-label col-form-label">Agama</label>
                            <div class="col-sm-9">
                               <select class="form-select" name="agama" id="agama">
                                <option></option>
                                    <option value="I">Islam</option>
                                    <option value="P">Protestan</option>
                                    <option value="K">Katolik</option>
                                    <option value="H">Hindu</option>
                                    <option value="B">Budha</option>
                                    <option value="L">Lainnya</option>
                                </select>
                            </div>

                            <label for="gambar" class="col-sm-3 text-center control-label col-form-label">foto</label>
                            <div class="col-sm-9">
                                <input type="file" name="gambar" class="form-control" id="gambar" accept="image/*" required />
                            </div>
                        </div>

                        <div class="form-group row mt-4">
                            <div class="col-sm-12 text-end">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
