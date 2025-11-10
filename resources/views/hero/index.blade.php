@extends("be.master")
@section('hero')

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
                        <li class="breadcrumb-item active" aria-current="page">
                            Data Hero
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
                                        <th>NO</th>
                                        <th>Aksi</th>
                                        <th>Judul 1</th>
                                        <th>Judul 2</th>
                                        <th>Judul 3</th>
                                        <th>Gambar</th>
                                        <th>Aktif</th>
                                    </tr>
                                </thead>
                                <tbody>
                               @foreach($datas as $nmr => $data)
<tr>
    <td class="text-center align-middle">{{ $nmr + 1 }}</td>
    <td class="text-center align-middle">
        <a href="{{ route('hero.edit', $data->id) }}" title="Ubah Data Ini">
            <i class="me-2 mdi mdi-autorenew fs-2 text-warning"></i>
        </a>

        <button type="button" class="btn btn-link p-0 m-0 align-baseline text-danger swal-confirm" data-id="{{ $data->id }}">
            <i class="me-2 mdi mdi-delete fs-2"></i>
        </button>

        <form id="delete-form-{{ $data->id }}" action="{{ route('hero.destroy', $data->id) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </td>
    <td class="align-middle">{{ $data->judul1 }}</td>
    <td class="align-middle">{{ $data->judul2 }}</td>
    <td class="align-middle">{{ $data->judul3 }}</td>
    <td class="text-center">
        <img class="img-thumbnail w-25" src="{{ asset('storage/' . $data->url_img) }}" alt="">
    </td>
    <td class="text-center align-middle">
        {{ $data->aktif === 1 ? 'ya' : 'tidak' }}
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
