@extends("be.master")
@section('schedules')

<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Jadwal Layanan</h4>
            <div class="ms-5">
                <a href="{{route('schedules.create')}}" class="btn btn-success text-white">Tambah Jadwal</a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Data Jadwal Layanan</h5>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Poli</th>
                                    <th>Nama Dokter</th>
                                    <th>Spesialis</th>
                                    <th>Nama Layanan</th>
                                    <th>Deskripsi</th>
                                    <th>Hari dan Waktu</th>
                                    <th>Biaya Layanan</th>
                                    <th>Foto 1</th>
                                    <th>Foto 2</th>
                                    <th>Foto 3</th>
                                    <th>Foto 4</th>
                                    <th>Foto 5</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($datas as $nmr => $data)
                                <tr>
                                    <td>{{ $nmr + 1 }}</td>
                                    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $data->service->poli ?? '-' }}">
                                        {{ $data->service->poli ?? '-' }}
                                    </td>
                                    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $data->doctor->nama_dokter ?? '-' }}">
                                        {{ $data->doctor->nama_dokter ?? '-' }}
                                    </td>
                                    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $data->doctor->spesialis ?? '-' }}">
                                        {{ $data->doctor->spesialis ?? '-' }}
                                    </td>
                                    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $data->service->deskripsi ?? '-' }}">
                                        {{ $data->nama_layanan }}
                                    </td>
                                    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="{{ $data->service->deskripsi ?? '-' }}">
                                        {{ Str::limit($data->service->deskripsi ?? '-', 50) }}
                                    </td>
                                    <td style="min-width: 200px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-html="true" data-bs-title="@if($data->details->count() > 0)<div style='text-align: left;'>@foreach($data->details as $detail){{ ucfirst($detail->nama_hari) }}: {{ \Carbon\Carbon::parse($detail->waktu_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($detail->waktu_selesai)->format('H:i') }}@if(!$loop->last)<br>@endif @endforeach</div>@else - @endif">
                                        @if($data->details->count() > 0)
                                            @foreach($data->details as $detail)
                                                <div style="white-space: nowrap;">
                                                    <span style="display: inline-block; width: 55px;">{{ ucfirst($detail->nama_hari) }}</span>
                                                    {{ \Carbon\Carbon::parse($detail->waktu_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($detail->waktu_selesai)->format('H:i') }}
                                                </div>
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Rp {{ number_format($data->biaya_layanan, 0, ',', '.') }}">Rp {{ number_format($data->biaya_layanan, 0, ',', '.') }}</td>
                                    <td>
                                        <img src="{{ $data->foto1 ? asset('storage/'.$data->foto1) : asset('assets/img/no-image.png') }}" 
                                             class="img-thumbnail" 
                                             width="300" 
                                             onclick="openImageModal('{{ $data->foto1 ? asset('storage/'.$data->foto1) : asset('assets/img/no-image.png') }}')"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="right"
                                             data-bs-title="Klik untuk memperbesar gambar">
                                    </td>
                                    <td>
                                        <img src="{{ $data->foto2 ? asset('storage/'.$data->foto2) : asset('assets/img/no-image.png') }}" 
                                             class="img-thumbnail" 
                                             width="300" 
                                             onclick="openImageModal('{{ $data->foto2 ? asset('storage/'.$data->foto2) : asset('assets/img/no-image.png') }}')"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="right"
                                             data-bs-title="Klik untuk memperbesar gambar">
                                    </td>
                                    <td>
                                        <img src="{{ $data->foto3 ? asset('storage/'.$data->foto3) : asset('assets/img/no-image.png') }}" 
                                             class="img-thumbnail" 
                                             width="300" 
                                             onclick="openImageModal('{{ $data->foto3 ? asset('storage/'.$data->foto3) : asset('assets/img/no-image.png') }}')"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="right"
                                             data-bs-title="Klik untuk memperbesar gambar">
                                    </td>
                                    <td>
                                        <img src="{{ $data->foto4 ? asset('storage/'.$data->foto4) : asset('assets/img/no-image.png') }}" 
                                             class="img-thumbnail" 
                                             width="300" 
                                             onclick="openImageModal('{{ $data->foto4 ? asset('storage/'.$data->foto4) : asset('assets/img/no-image.png') }}')"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="right"
                                             data-bs-title="Klik untuk memperbesar gambar">
                                    </td>
                                    <td>
                                        <img src="{{ $data->foto5 ? asset('storage/'.$data->foto5) : asset('assets/img/no-image.png') }}" 
                                             class="img-thumbnail" 
                                             width="300" 
                                             onclick="openImageModal('{{ $data->foto5 ? asset('storage/'.$data->foto5) : asset('assets/img/no-image.png') }}')"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="right"
                                             data-bs-title="Klik untuk memperbesar gambar">
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <button type="button" class="btn btn-sm btn-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $data->id }}" title="Edit Jadwal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-success me-1" data-bs-toggle="modal" data-bs-target="#addScheduleModal{{ $data->id }}" title="Tambah Jadwal">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $data->id }})" title="Hapus Jadwal">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <!-- Add Schedule Modal -->
                                        <div class="modal fade" id="addScheduleModal{{ $data->id }}" tabindex="-1" aria-labelledby="addScheduleModalLabel{{ $data->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title" id="addScheduleModalLabel{{ $data->id }}"><i class="fas fa-calendar-plus me-2"></i>Tambah Jadwal Baru</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('schedules.addSchedule', $data->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="row mb-3">
                                                                <div class="col-md-6">
                                                                    <div class="card bg-light">
                                                                        <div class="card-body">
                                                                            <h6 class="card-title text-muted">Nama Poli</h6>
                                                                            <p class="card-text fw-bold">{{ $data->service->poli ?? '-' }}</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="card bg-light">
                                                                        <div class="card-body">
                                                                            <h6 class="card-title text-muted">Nama Dokter</h6>
                                                                            <p class="card-text fw-bold">{{ $data->doctor->nama_dokter ?? '-' }}</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row mb-3">
                                                                <div class="col-md-12">
                                                                    <h6 class="text-muted">Jadwal Saat Ini</h6>
                                                                    <div class="border rounded p-3 bg-light">
                                                                        @if($data->details->count() > 0)
                                                                            <div class="row">
                                                                                @foreach($data->details as $detail)
                                                                                    <div class="col-md-4 mb-2">
                                                                                        <span class="badge bg-info">{{ ucfirst($detail->nama_hari) }}: {{ $detail->waktu_mulai }} - {{ $detail->waktu_selesai }}</span>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @else
                                                                            <div class="alert alert-warning mb-0">Belum ada jadwal</div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <h6 class="text-muted">Tambah Jadwal Baru</h6>
                                                                    <div id="new-schedule-container-{{ $data->id }}">
                                                                        <div class="row g-2 mb-2 new-schedule-row align-items-center">
                                                                            <div class="col-md-4">
                                                                                <select class="form-select" name="hari[]" required>
                                                                                    <option value="">Pilih Hari</option>
                                                                                    <option value="senin">Senin</option>
                                                                                    <option value="selasa">Selasa</option>
                                                                                    <option value="rabu">Rabu</option>
                                                                                    <option value="kamis">Kamis</option>
                                                                                    <option value="jumat">Jumat</option>
                                                                                    <option value="sabtu">Sabtu</option>
                                                                                    <option value="minggu">Minggu</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <input type="time" class="form-control" name="waktu_mulai[]" required>
                                                                            </div>
                                                                            <div class="col-md-3">
                                                                                <input type="time" class="form-control" name="waktu_selesai[]" required>
                                                                            </div>
                                                                            <div class="col-md-2">
                                                                                <button type="button" class="btn btn-danger btn-sm w-100 remove-new-schedule">
                                                                                    <i class="fas fa-times"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="addNewScheduleRow({{ $data->id }})">
                                                                        <i class="fas fa-plus me-1"></i>Tambah Jadwal
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success">
                                                                <i class="fas fa-save me-1"></i>Simpan Jadwal
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal{{ $data->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $data->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title" id="editModalLabel{{ $data->id }}"><i class="fas fa-edit me-2"></i>Edit Jadwal Layanan</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('schedules.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="id_layanan" class="form-label">Nama Layanan</label>
                                                                        <select class="form-control" id="id_layanan" name="id_layanan" required>
                                                                            @foreach($services as $service)
                                                                                <option value="{{ $service->id }}" {{ $data->id_layanan == $service->id ? 'selected' : '' }}>{{ $service->poli }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="id_doctor" class="form-label">Nama Dokter</label>
                                                                        <select class="form-control" id="id_doctor" name="id_doctor" required>
                                                                            @foreach($doctors as $doctor)
                                                                                <option value="{{ $doctor->id }}" {{ $data->id_doctor == $doctor->id ? 'selected' : '' }}>{{ $doctor->nama_dokter }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="nama_layanan" class="form-label">Nama Layanan</label>
                                                                        <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" value="{{ $data->nama_layanan }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="biaya_layanan" class="form-label">Biaya Layanan</label>
                                                                        <input type="number" class="form-control" id="biaya_layanan" name="biaya_layanan" value="{{ $data->biaya_layanan }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label for="service_deskripsi" class="form-label">Deskripsi Layanan</label>
                                                                        <textarea class="form-control" id="service_deskripsi" name="service_deskripsi" rows="3" readonly>{{ $data->service->deskripsi ?? '-' }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Hari dan Waktu</label>
                                                                        <div id="hari-waktu-container">
                                                                            @foreach($data->details as $index => $detail)
                                                                            <div class="row mb-2 hari-waktu-row">
                                                                                <div class="col-md-4">
                                                                                    <select class="form-control" name="hari[]" required>
                                                                                        <option value="senin" {{ $detail->nama_hari == 'senin' ? 'selected' : '' }}>Senin</option>
                                                                                        <option value="selasa" {{ $detail->nama_hari == 'selasa' ? 'selected' : '' }}>Selasa</option>
                                                                                        <option value="rabu" {{ $detail->nama_hari == 'rabu' ? 'selected' : '' }}>Rabu</option>
                                                                                        <option value="kamis" {{ $detail->nama_hari == 'kamis' ? 'selected' : '' }}>Kamis</option>
                                                                                        <option value="jumat" {{ $detail->nama_hari == 'jumat' ? 'selected' : '' }}>Jumat</option>
                                                                                        <option value="sabtu" {{ $detail->nama_hari == 'sabtu' ? 'selected' : '' }}>Sabtu</option>
                                                                                        <option value="minggu" {{ $detail->nama_hari == 'minggu' ? 'selected' : '' }}>Minggu</option>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <input type="time" class="form-control" name="waktu_mulai[]" value="{{ $detail->waktu_mulai }}" required>
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <input type="time" class="form-control" name="waktu_selesai[]" value="{{ $detail->waktu_selesai }}" required>
                                                                                </div>
                                                                                @if(!$loop->first)
                                                                                <div class="col-md-1">
                                                                                    <button type="button" class="btn btn-danger btn-sm remove-hari-waktu">X</button>
                                                                                </div>
                                                                                @endif
                                                                            </div>
                                                                            @endforeach
                                                                        </div>
                                                                        <button type="button" class="btn btn-secondary btn-sm mt-2" id="add-hari-waktu">Tambah Jadwal</button>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label for="foto1" class="form-label">Foto 1</label>
                                                                        <input type="file" class="form-control" id="foto1" name="foto1">
                                                                        @if($data->foto1)
                                                                            <div class="mt-2">
                                                                                <img src="{{ asset('storage/'.$data->foto1) }}" class="img-thumbnail" width="100" alt="Current image" onclick="openImageModal('{{ asset('storage/'.$data->foto1) }}')">
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label for="foto2" class="form-label">Foto 2</label>
                                                                        <input type="file" class="form-control" id="foto2" name="foto2">
                                                                        @if($data->foto2)
                                                                            <div class="mt-2">
                                                                                <img src="{{ asset('storage/'.$data->foto2) }}" class="img-thumbnail" width="100" alt="Current image" onclick="openImageModal('{{ asset('storage/'.$data->foto2) }}')">
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label for="foto3" class="form-label">Foto 3</label>
                                                                        <input type="file" class="form-control" id="foto3" name="foto3">
                                                                        @if($data->foto3)
                                                                            <div class="mt-2">
                                                                                <img src="{{ asset('storage/'.$data->foto3) }}" class="img-thumbnail" width="100" alt="Current image" onclick="openImageModal('{{ asset('storage/'.$data->foto3) }}')">
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label for="foto4" class="form-label">Foto 4</label>
                                                                        <input type="file" class="form-control" id="foto4" name="foto4">
                                                                        @if($data->foto4)
                                                                            <div class="mt-2">
                                                                                <img src="{{ asset('storage/'.$data->foto4) }}" class="img-thumbnail" width="100" alt="Current image" onclick="openImageModal('{{ asset('storage/'.$data->foto4) }}')">
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <div class="mb-3">
                                                                        <label for="foto5" class="form-label">Foto 5</label>
                                                                        <input type="file" class="form-control" id="foto5" name="foto5">
                                                                        @if($data->foto5)
                                                                            <div class="mt-2">
                                                                                <img src="{{ asset('storage/'.$data->foto5) }}" class="img-thumbnail" width="100" alt="Current image" onclick="openImageModal('{{ asset('storage/'.$data->foto5) }}')">
                                                                            </div>
                                                                        @endif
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Lihat Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="Full size image">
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
                Apakah Anda yakin ingin menghapus jadwal ini?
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

    // Function to open image in modal
    function openImageModal(imageSrc) {
        document.getElementById('modalImage').src = imageSrc;
        var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
        imageModal.show();
    }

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
            form.action = `/schedules/${deleteId}`;
            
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
    
    // Handle adding day-time rows using event delegation
    document.addEventListener('click', function(e) {
        if(e.target.id === 'add-hari-waktu') {
            const modal = e.target.closest('.modal');
            const container = modal.querySelector('#hari-waktu-container');
            const newRow = document.createElement('div');
            newRow.className = 'row mb-2 hari-waktu-row';
            newRow.innerHTML = `
                <div class="col-md-4">
                    <select class="form-control" name="hari[]" required>
                        <option value="senin">Senin</option>
                        <option value="selasa">Selasa</option>
                        <option value="rabu">Rabu</option>
                        <option value="kamis">Kamis</option>
                        <option value="jumat">Jumat</option>
                        <option value="sabtu">Sabtu</option>
                        <option value="minggu">Minggu</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="time" class="form-control" name="waktu_mulai[]" required>
                </div>
                <div class="col-md-3">
                    <input type="time" class="form-control" name="waktu_selesai[]" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-hari-waktu">X</button>
                </div>
            `;
            container.appendChild(newRow);
        }
    });
    
    // Handle removing day-time rows using event delegation
    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-hari-waktu')) {
            const row = e.target.closest('.hari-waktu-row');
            const container = row.closest('#hari-waktu-container');
            if (container && container.querySelectorAll('.hari-waktu-row').length > 1) {
                row.remove();
            } else {
                alert('Minimal harus ada satu jadwal!');
            }
        }
    });
    
    // Function to add new schedule rows in the "Tambah Jadwal" modal
    function addNewScheduleRow(scheduleId) {
        const container = document.getElementById('new-schedule-container-' + scheduleId);
        const newRow = document.createElement('div');
        newRow.className = 'row g-2 mb-2 new-schedule-row align-items-center';
        newRow.innerHTML = `
            <div class="col-md-4">
                <select class="form-select" name="hari[]" required>
                    <option value="">Pilih Hari</option>
                    <option value="senin">Senin</option>
                    <option value="selasa">Selasa</option>
                    <option value="rabu">Rabu</option>
                    <option value="kamis">Kamis</option>
                    <option value="jumat">Jumat</option>
                    <option value="sabtu">Sabtu</option>
                    <option value="minggu">Minggu</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="time" class="form-control" name="waktu_mulai[]" required>
            </div>
            <div class="col-md-3">
                <input type="time" class="form-control" name="waktu_selesai[]" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm w-100 remove-new-schedule">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
    }
    
    // Handle removing new schedule rows using event delegation
    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-new-schedule')) {
            const row = e.target.closest('.new-schedule-row');
            if (row) {
                row.remove();
            }
        }
    });
</script>

@endsection