@extends("be.master")
@section('hero')
<form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">Hero</h4>
                <div class="ms-5">
                    <a href="{{route('hero.create')}}" class="btn btn-success text-white">Tambah ke Hero</a>
                </div>
                <div class="ms-auto text-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('hero.index') }}">Hero</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Hero</li>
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
                        <h5 class="card-title">Form Input Hero</h5>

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
                            <label for="judul1" class="col-sm-3 text-center control-label col-form-label">Judul 1</label>
                            <div class="col-sm-9">
                                <input type="text" name="judul1" class="form-control" id="judul1" placeholder="Judul 1" required />
                            </div>

                            <label for="judul2" class="col-sm-3 text-center control-label col-form-label">Judul 2</label>
                            <div class="col-sm-9">
                                <input type="text" name="judul2" class="form-control" id="judul2" placeholder="Judul 2" required />
                            </div>

                            <label for="judul3" class="col-sm-3 text-center control-label col-form-label">Judul 3</label>
                            <div class="col-sm-9">
                                <input type="text" name="judul3" class="form-control" id="judul3" placeholder="Judul 3" required />
                            </div>

                            <label for="gambar" class="col-sm-3 text-center control-label col-form-label">Gambar</label>
                            <div class="col-sm-9">
                                <input type="file" name="gambar" class="form-control" id="gambar" accept="image/*" required />
                            </div>

                            <label for="aktif" class="col-sm-3 text-center control-label col-form-label">Status Aktif</label>
                            <div class="col-sm-9">
                                <select name="aktif" id="aktif" class="form-control" required>
                                    <option value="1">Aktif</option>
                                    <option value="0">Tidak Aktif</option>
                                </select>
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
