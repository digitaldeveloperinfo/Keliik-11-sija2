@extends("be.master")
@section('medicines')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">{{ $title }}</h4>
            <div class="ms-5">
                <a href="{{ route('medicines.create') }}" class="btn btn-success text-white">Tambah Obat</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Obat</h5>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Obat</th>
                                    <th>Bentuk</th>
                                    <th>Satuan</th>
                                    <th>Golongan</th>
                                    <th>Produsen</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Kadaluwarsa</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($medicines as $nmr => $medicine)
                                <tr>
                                    <td>{{ $nmr + 1 }}</td>
                                    <td>{{ $medicine->nama_obat }}</td>
                                    <td>{{ $medicine->bentukObat?->bentuk_obat ?? '-' }}</td>
                                    <td>{{ $medicine->satuanObat?->satuan_obat ?? '-' }}</td>
                                    <td>{{ $medicine->golonganObat?->golongan_obat ?? '-' }}</td>
                                    <td>{{ $medicine->produsen?->produsen ?? '-' }}</td>
                                    <td>Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</td>
                                    <td>{{ $medicine->stok }}</td>
                                    <td>{{ $medicine->tgl_kadaluwarsa }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-sm btn-primary me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $medicine->id }})" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">Data obat belum ada.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus obat ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        var form = document.getElementById('deleteForm');   
        form.action = '/medicines/' + id;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    $(document).ready(function() {
        $('#zero_config').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true
        });
    });
</script>

@endsection
