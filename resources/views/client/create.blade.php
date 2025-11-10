@extends("be.master")

@section('client')
<form action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">Tambah Client</h4>
                <div class="ms-5">
                    <a href="{{ route('client.index') }}" class="btn btn-success text-white">Kembali ke Client</a>
                </div>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('client.index') }}">Client</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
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
                        <h5 class="card-title">Form Input Client</h5>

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
                            <label for="nama_lengkap" class="col-sm-3 text-center control-label col-form-label">Nama Lengkap</label>
                            <div class="col-sm-9">
                                <input type="text" name="nama_lengkap" class="form-control" id="nama_lengkap" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="no_hp" class="col-sm-3 text-center control-label col-form-label">Nomor HP</label>
                            <div class="col-sm-9">
                                <input type="text" name="no_hp" class="form-control" id="no_hp" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="alamat" class="col-sm-3 text-center control-label col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input type="text" name="alamat" class="form-control" id="alamat" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="jk" class="col-sm-3 text-center control-label col-form-label">Jenis Kelamin</label>
                            <div class="col-sm-9">
                                <select name="jk" class="form-control" id="jk" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="tgl_lahir" class="col-sm-3 text-center control-label col-form-label">Tanggal Lahir</label>
                            <div class="col-sm-9">
                                <input type="date" name="tgl_lahir" class="form-control" id="tgl_lahir" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="foto" class="col-sm-3 text-center control-label col-form-label">Foto</label>
                            <div class="col-sm-9">
                                <input type="file" name="foto" class="form-control" id="foto" accept="image/*" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-sm-3 text-center control-label col-form-label">Email</label>
                            <div class="col-sm-9">
                                <input type="email" name="email" class="form-control" id="email" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-sm-3 text-center control-label col-form-label">Password</label>
                            <div class="col-sm-9">
                                <input type="password" name="password" class="form-control" id="password" required minlength="6">
                            </div>
                        </div>

                        <div class="form-group row mt-4">
                            <div class="col-sm-12 text-end">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
