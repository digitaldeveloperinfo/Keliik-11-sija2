@extends("be.master")
@section('client')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Client</h4>
            <div class="ms-5">
                <a href="{{ route('client.create') }}" class="btn btn-success text-white">Tambah Client</a>
            </div>
            <div class="ms-auto text-end">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('client.index') }}">Client</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Client</li>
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
                    <h5 class="card-title">Daftar Client</h5>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Aksi</th>
                                    <th>Nama Lengkap</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tgl Lahir</th>
                                    <th>Foto</th>
                                    <th>Email</th>
                                    <th>Password</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($datas as $nmr => $data)
                                <tr>
                                    <td class="text-center align-middle">{{ $nmr + 1 }}</td>
                                    <td class="text-center align-middle">
                                        <a href="{{ route('client.edit', $data->id) }}" title="Ubah Data Ini">
                                            <i class="me-2 mdi mdi-autorenew fs-2 text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-link p-0 m-0 align-baseline text-danger swal-confirm" data-id="{{ $data->id }}">
                                            <i class="me-2 mdi mdi-delete fs-2"></i>
                                        </button>
                                        <form id="delete-form-{{ $data->id }}" action="{{ route('client.destroy', $data->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                    <td class="align-middle">{{ $data->nama_lengkap }}</td>
                                    <td class="align-middle">{{ $data->no_hp }}</td>
                                    <td class="align-middle">{{ $data->alamat }}</td>
                                    <td class="align-middle">
                                        {{ $data->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                    <td class="align-middle">{{ $data->tgl_lahir }}</td>
                                    <td class="text-center">
                                        <img class="img-thumbnail" width="100" src="{{ asset('storage/' . $data->foto) }}" alt="Foto">
                                    </td>
                                    <td class="align-middle">{{ $data->email }}</td>
                                    <td class="align-middle">{{ $data->password }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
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
@endpush
