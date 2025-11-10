@extends("be.master")
@section('Laporan Service Schedule')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Jadwal Layanan Section (tetap di bawah) -->
    <form id="scheduleForm" action="{{ route('schedules.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">
                    <h4 class="page-title">Laporan Service Schedule</h4>
                    <div class="ms-5">
                        <a href="{{ route('schedules.index') }}" class="btn btn-success text-white">Kembali ke Jadwal</a>
                    </div>
                    <div class="ms-auto text-end">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('schedules.index') }}">Jadwal</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Tambah Data</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- ...existing code for jadwal layanan... -->
    </form>

    <!-- Filter Laporan Section (Card Style) -->
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="mb-2 ps-1 pt-2"><h5 class="fw-bold mb-2">Service Schedule Report</h5></div>
                <div class="card shadow-sm border-0" style="background: #fff; border-radius: 8px;">
                    <div class="card-body" style="padding: 28px 24px 18px 24px;">
                        <form class="mb-0">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-2 col-4">
                                    <label for="report_type" class="form-label fw-bold">Select report</label>
                                </div>
                                <div class="col-md-10 col-8">
                                    <select id="report_type" class="form-select">
                                        <option value="all">All</option>
                                        <option value="service_schedule">Doctor</option>
                                        <!-- Tambah opsi lain jika perlu -->
                                    </select>
                                </div>
                            </div>
                            <div class="row align-items-center mb-3">
                                <div class="col-md-2 col-4">
                                    <label for="doctor_id" class="form-label fw-bold">Doctor's Name</label>
                                </div>
                                <div class="col-md-10 col-8">
                                    <select id="doctor_id" class="form-select">
                                        <option value="">Choose a Doctor</option>
                                        @foreach($dokter ?? [] as $d)
                                            <option value="{{ $d->id }}">{{ $d->nama_dokter }}</option>
                                        @endforeach
                                    </select>
    <script>
    $(document).ready(function() {
        function toggleDoctorSelect() {
            if ($('#report_type').val() === 'all') {
                $('#doctor_id').prop('disabled', true).val('');
            } else {
                $('#doctor_id').prop('disabled', false);
            }
        }
        // Initial state
        toggleDoctorSelect();
        // On change
        $('#report_type').on('change', toggleDoctorSelect);
    });
    </script>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-primary" onclick="previewReport()">Preview Report</button>
                                <button type="button" class="btn btn-danger" onclick="printReport()">Print Report</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

    <script>
        // Handle form submission for poli
        $(document).ready(function () {
            $('#poliForm').on('submit', function (e) {
                e.preventDefault();

                // Validate required fields
                let isValid = true;
                if (!$('#poli').val()) {
                    $('#poli').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#poli').removeClass('is-invalid');
                }
                
                if (!$('#deskripsi').val()) {
                    $('#deskripsi').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('#deskripsi').removeClass('is-invalid');
                }

                if (!isValid) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Harap lengkapi semua field yang wajib diisi!',
                        confirmButtonColor: '#d33',
                    });
                    return;
                }

                let formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            // Add the new poli to the select options
                            let newOption = new Option(response.service.poli, response.service.id);
                            $('select[name="id_layanan"]').append(newOption).val(response.service.id);

                            // Close modal and show success message
                            $('#tambahPoliModal').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Data poli berhasil ditambahkan',
                            });

                            // Reset form and validation
                            ('#poliForm')[0].reset();
                            $('#tambahPoliModal').modal('hide');
                            $('.is-invalid').removeClass('is-invalid');
                        }
                    },
                    error: function (xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan data poli!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: errorMessage,
                        });
                    }
                });
            });
        });

        // Handle form submission for dokter
        $(document).ready(function () {
            $('#dokterForm').on('submit', function (e) {
                e.preventDefault();

                // Validate required fields
                let requiredFields = ['nama_dokter', 'gelar_depan', 'gelar_belakang', 'spesialis', 'jk', 'alamat', 'telepon', 'agama'];
                let isValid = true;

                requiredFields.forEach(field => {
    if (!$(`#${field}`).val()) {
        isValid = false;
        $(`#${field}`).addClass('is-invalid');
    } else {
        $(`#${field}`).removeClass('is-invalid');
    }
});


                if (!$('#gambar')[0].files.length) {
                    isValid = false;
                    $('#gambar').addClass('is-invalid');
                } else {
                    $('#gambar').removeClass('is-invalid');
                }

                if (!isValid) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Harap lengkapi semua field yang wajib diisi!',
                        confirmButtonColor: '#d33',
                    });
                    return;
                }

                let formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if (response.success) {
                            // Add the new doctor to the select options
                            let newOption = new Option(response.doctor.nama_dokter, response.doctor.id, true, true);
$('select[name="id_dokter"]').append(newOption).trigger('change');



                            // Close modal and show success message
                            $('#tambahDokterModal').modal('hide');
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Data dokter berhasil ditambahkan',
                            });

                            // Reset form and validation
                            $('#dokterForm')[0].reset();
                            $('.is-invalid').removeClass('is-invalid');
                        }
                    },
                    error: function (xhr) {
                        let errorMessage = 'Terjadi kesalahan saat menyimpan data dokter!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: errorMessage,
                        });
                    }
                });
            });
        });

        // SweetAlert Client-Side & Konfirmasi Submit
        document.getElementById('scheduleForm').addEventListener('submit', function (e) {
            e.preventDefault();
            let nama = document.querySelector('input[name="nama_layanan"]').value.trim();
            let biaya = document.querySelector('input[name="biaya_layanan"]').value.trim();
            if (nama === '' || biaya === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Harap isi semua field sebelum menyimpan!',
                    confirmButtonColor: '#f39c12',
                });
                return;
            }
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data akan disimpan!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // Functionality for adding multiple schedule entries
        document.getElementById('tambah-jadwal').addEventListener('click', function() {
            const container = document.getElementById('jadwal-container');
            const newRow = document.createElement('div');
            newRow.className = 'row g-2 mb-2 align-items-center jadwal-row';
            newRow.innerHTML = `
                <div class="col-md-4">
                    <select name="hari[]" class="form-select" required>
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
                    <input type="time" name="waktu_mulai[]" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <input type="time" name="waktu_selesai[]" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-jadwal">Hapus</button>
                </div>
            `;
            container.appendChild(newRow);
            // Show remove buttons since there are now multiple rows
            document.querySelectorAll('.remove-jadwal').forEach(button => {
                button.style.display = 'block';
            });
        });

        // Event delegation for removing schedule entries
        document.getElementById('jadwal-container').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-jadwal')) {
                const row = e.target.closest('.jadwal-row');
                if (document.querySelectorAll('.jadwal-row').length > 1) {
                    row.remove();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tidak Bisa Dihapus',
                        text: 'Minimal harus ada satu jadwal!',
                        confirmButtonColor: '#f39c12',
                    });
                }
            }
        });
    </script>
    
    <script>
        function previewReport() {
            const reportType = document.getElementById('report_type').value;
            let doctorId = '';
            
            if (reportType === 'service_schedule') {
                doctorId = document.getElementById('doctor_id').value;
                if (!doctorId) {
                    alert('Silakan pilih dokter terlebih dahulu!');
                    return;
                }
            } else {
                doctorId = 'all';
            }
            
            const url = `/laporan/service_schedule/preview-${doctorId}`;
            window.open(url, '_blank');
        }
        
        function printReport() {
            const reportType = document.getElementById('report_type').value;
            let doctorId = '';
            
            if (reportType === 'service_schedule') {
                doctorId = document.getElementById('doctor_id').value;
                if (!doctorId) {
                    alert('Silakan pilih dokter terlebih dahulu!');
                    return;
                }
            } else {
                doctorId = 'all';
            }
            
            // For print/download, we use 'download' to trigger the download in controller
            const url = `/laporan/service_schedule/download-${doctorId}`;
            window.open(url, '_blank');
        }
    </script>
@endsection