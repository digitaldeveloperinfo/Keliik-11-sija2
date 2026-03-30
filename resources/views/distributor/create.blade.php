@extends('be.master')

@section('distributor')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Tambah Distributor</h4>
                <a href="{{ route('distributor.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            <form action="{{ route('distributor.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="nama_distributor">Nama Distributor</label>
                    <input type="text" id="nama_distributor" name="nama_distributor" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label for="no_telpon">No. Telepon</label>
                    <input type="text" id="no_telpon" name="no_telpon" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonColor: '#28a745'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: "{{ session('error') }}",
            icon: 'error',
            confirmButtonColor: '#d33'
        });
    @endif
</script>
@endpush