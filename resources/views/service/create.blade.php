@extends('be.master')

@section('Service')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Tambah Service</h4>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

            <form action="{{ route('service.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="poli">Poli</label>
                    <input type="text" id="poli" name="poli" class="form-control" required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" required></textarea>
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
