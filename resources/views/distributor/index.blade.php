@extends("be.master")
@section('distributor')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Data Distributor</h4>
            <div class="ms-5">
                <a href="{{route('distributor.create')}}" class="btn btn-success text-white">Tambah Distributor</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Daftar Distributor</h5>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Distributor</th>
                                    <th>No. Telepon</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($distributors->count() > 0)
                                    @foreach($distributors as $nmr => $distributor)
                                    <tr>
                                        <td>{{ $nmr + 1 }}</td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $distributor->nama_distributor ?? '-' }}">
                                            {{ $distributor->nama_distributor ?? '-' }}
                                        </td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $distributor->no_telpon ?? '-' }}">
                                            {{ $distributor->no_telpon ?? '-' }}
                                        </td>
                                        <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $distributor->alamat ?? '-' }}">
                                            {{ Str::limit($distributor->alamat ?? '-', 50) }}
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button type="button" class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $distributor->id }}" title="Edit Distributor">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $distributor->id }})" title="Hapus Distributor">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <!-- Edit Modal -->
                                            <div class="modal fade" id="editModal{{ $distributor->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $distributor->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title" id="editModalLabel{{ $distributor->id }}"><i class="fas fa-edit me-2"></i>Edit Distributor</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('distributor.update', $distributor->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="mb-3">
                                                                            <label for="nama_distributor" class="form-label">Nama Distributor</label>
                                                                            <input type="text" class="form-control" id="nama_distributor" name="nama_distributor" value="{{ $distributor->nama_distributor }}" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="mb-3">
                                                                            <label for="no_telpon" class="form-label">No. Telepon</label>
                                                                            <input type="text" class="form-control" id="no_telpon" name="no_telpon" value="{{ $distributor->no_telpon }}" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="mb-3">
                                                                            <label for="alamat" class="form-label">Alamat</label>
                                                                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ $distributor->alamat }}</textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary">
                                                                    <i class="fas fa-save me-1"></i>Simpan
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5" class="text-center">Data distributor belum ada.</td>
                                    </tr>
                                @endif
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
                Apakah Anda yakin ingin menghapus distributor ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize Bootstrap tooltips with proper positioning
    document.addEventListener('DOMContentLoaded', function () {
        // Destroy any existing tooltips first
        const existingTooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        existingTooltips.forEach(el => {
            const existingTooltip = bootstrap.Tooltip.getInstance(el);
            if (existingTooltip) {
                existingTooltip.dispose();
            }
        });

        // Initialize tooltips with proper options - always positioned to the right
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipTriggerList.forEach(el => {
            new bootstrap.Tooltip(el, {
                container: el.closest('td') || el.closest('th') || 'body',
                placement: 'right',
                trigger: 'hover',
                html: true,
                delay: {
                    show: 100,
                    hide: 50
                },
                fallbackPlacements: ['left', 'top', 'bottom'],
                boundary: 'clippingParents',
                popperConfig: {
                    strategy: 'fixed',
                    modifiers: [
                        {
                            name: 'preventOverflow',
                            options: {
                                boundary: 'clippingParents',
                                rootBoundary: 'viewport',
                                padding: 8,
                                altAxis: true,
                                tether: false
                            }
                        },
                        {
                            name: 'flip',
                            options: {
                                fallbackPlacements: ['left', 'top', 'bottom'],
                                padding: 8
                            }
                        },
                        {
                            name: 'offset',
                            options: {
                                offset: [0, 10]
                            }
                        },
                        {
                            name: 'computeStyles',
                            options: {
                                adaptive: true,
                                gpuAcceleration: false
                            }
                        }
                    ]
                }
            });
        });

        // Event listeners are now handled via event delegation in separate functions below
    });

    // Function to handle delete confirmation
    let deleteId = null;
    function confirmDelete(id) {
        deleteId = id;
        var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (deleteId) {
            // Create a form to submit the delete request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/distributor/${deleteId}`;

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);

            // Add method spoofing for DELETE
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);

            document.body.appendChild(form);
            form.submit();
        }
    });

    // Initialize the DataTable after the page loads
    $(document).ready(function() {
        $('#zero_config').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 10,
            "lengthMenu": [5, 10, 25, 50, 100]
        });
    });
</script>

@endsection