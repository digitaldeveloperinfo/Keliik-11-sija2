@extends("be.master")
@section('dokter')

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
                        <li class="breadcrumb-item active" aria-current="page">
                            Data Dokter
                        </li>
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
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Basic Datatable</h5>
                        <div class="table-responsive">
                            <table
                                id="zero_config"
                                class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Aksi</th>
                                        <th>Nama dokter</th>
                                        <th>Gelar depan</th>
                                        <th>Gelar belakang</th>
                                        <th>Spesialis</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Alamat</th>
                                        <th>Telepon</th>
                                        <th>Agama</th>
                                         <th>Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                               @foreach($datas as $nmr => $data)
<tr>
    <td class="text-center align-middle">{{ $nmr + 1 }}</td>
    <td class="text-center align-middle">
        <a href="{{ route('dokter.edit', $data->id) }}" title="Ubah Data Ini">
            <i class="me-2 mdi mdi-autorenew fs-2 text-warning"></i>
        </a>

        <button type="button" class="btn btn-link p-0 m-0 align-baseline text-danger swal-confirm" data-id="{{ $data->id }}">
            <i class="me-2 mdi mdi-delete fs-2"></i>
        </button>

        <form id="delete-form-{{ $data->id }}" action="{{ route('dokter.destroy', $data->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </td> 
    <td class="align-middle">{{ $data->nama_dokter }}</td>
    <td class="align-middle">{{ $data->gelar_depan }}</td>
    <td class="align-middle">{{ $data->gelar_belakang }}</td>
    <td class="align-middle">{{ $data->spesialis }}</td>
    <td class="align-middle">{{ $data->jk }}</td>
    <td class="align-middle">{{ $data->alamat }}</td>
    <td class="align-middle">{{ $data->telepon }}</td>
    <td class="align-middle">{{ $data->agama }}</td>
    <td class="text-center">
        <img class="img-thumbnail" width="200" src="{{ asset('storage/' . $data->foto) }}" alt="">
    </td>
</tr>
@endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endsection
            
                <script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.swal-confirm');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#f1c40f',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            });
        });
    });
</script>

@push('scripts')
<script>
// script SweetAlert di sini
</script>
@endpush
