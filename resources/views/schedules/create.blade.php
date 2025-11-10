@extends("be.master")
@section('schedules')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Modal Tambah Poli -->
    <div class="modal fade" id="tambahPoliModal" tabindex="-1" aria-labelledby="tambahPoliModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahPoliModalLabel">Tambah Poli Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="poliForm" action="{{ route('service.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="poli" class="form-label">Nama Poli</label>
                            <input type="text" class="form-control" id="poli" name="poli" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Dokter -->
    <div class="modal fade" id="tambahDokterModal" tabindex="-1" aria-labelledby="tambahDokterModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahDokterModalLabel">Tambah Dokter Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="dokterForm" action="{{ route('dokter.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Dokter</label>
                            <input type="text" name="nama_dokter" class="form-control" id="nama_dokter" placeholder="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gelar Depan</label>
                            <input type="text" name="gelar_depan" class="form-control" id="gelar_depan" placeholder="gelar" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gelar Belakang</label>
                            <input type="text" name="gelar_belakang" class="form-control" id="gelar_belakang" placeholder="gelar" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Spesialis</label>
                            <input type="text" name="spesialis" class="form-control" id="spesialis" placeholder="spesialis" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select" name="jk" id="jk">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" id="alamat" placeholder="alamat" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" id="telepon" placeholder="telepon" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Agama</label>
                            <select class="form-select" name="agama" id="agama">
                                <option value="">Pilih Agama</option>
                                <option value="I">Islam</option>
                                <option value="P">Protestan</option>
                                <option value="K">Katolik</option>
                                <option value="H">Hindu</option>
                                <option value="B">Budha</option>
                                <option value="L">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" name="gambar" class="form-control" id="gambar" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="scheduleForm" action="{{ route('schedules.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">
                    <h4 class="page-title">Tambah Jadwal Layanan</h4>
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

        <div class="container-fluid mt-4 rounded">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4 text-center">Form Input Jadwal Layanan</h4>

                            {{-- SweetAlert jika validasi server-side gagal --}}
                            @if ($errors->any())
                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Validasi Gagal',
                                        text: 'Harap lengkapi semua field yang wajib diisi!',
                                        confirmButtonColor: '#d33',
                                    });
                                </script>
                            @endif

                            {{-- Input Layanan (Poli) --}}
                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label text-end">Layanan (Poli)</label>
                                <div class="col-sm-9 d-flex gap-2">
                                    <select name="id_layanan" class="form-select">
                                        @foreach($services as $s)
                                            <option value="{{ $s->id }}">{{ $s->poli }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" 
                                        data-bs-target="#tambahPoliModal">Tambah Poli</button>
                                </div>

                            </div>

                            {{-- Input Dokter --}}
                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label text-end">Dokter</label>
                                <div class="col-sm-9 d-flex gap-2">
                                    <select name="id_dokter" class="form-select">
                                        @foreach($doctors as $d)
                                            <option value="{{ $d->id }}">{{ $d->nama_dokter }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                                        data-bs-target="#tambahDokterModal">Tambah Dokter</button>
                                </div>
                            </div>

                            {{-- Nama Layanan --}}
                        </div>

                    </div>

                    {{-- Nama Layanan --}}
                    <div class="form-group row mb-3">
                        <label class="col-sm-3 col-form-label text-end">Nama Layanan</label>
                        <div class="col-sm-9">
                            <input type="text" name="nama_layanan" class="form-control" placeholder="Masukkan nama layanan"
                                required>
                        </div>
                    </div>

                    {{-- Biaya Layanan --}}
                    <div class="form-group row mb-3">
                        <label class="col-sm-3 col-form-label text-end">Biaya Layanan</label>
                        <div class="col-sm-9">
                            <input type="number" name="biaya_layanan" class="form-control"
                                placeholder="Masukkan biaya layanan" required>
                        </div>
                    </div>

                    {{-- Foto --}}
                    <div class="form-group row mb-3">
                        <label class="col-sm-3 col-form-label text-end">Foto Layanan</label>
                        <div class="col-sm-9">
                            @for($i = 1; $i <= 5; $i++)
                                <input type="file" name="foto{{ $i }}" class="form-control mb-2">
                            @endfor
                        </div>
                    </div>

                    {{-- Detail Schedule --}}
                    <h5 class="text-center mb-3">Detail Schedule</h5>
                    <div class="form-group row mb-3">
                        <label class="col-sm-3 col-form-label text-end">Hari & Waktu</label>
                        <div class="col-sm-9" id="jadwal-container">
                            <div class="row g-2 mb-2 align-items-center jadwal-row">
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
                                    <button type="button" class="btn btn-danger btn-sm remove-jadwal" style="display: none;">Hapus</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-9 offset-sm-3">
                            <button type="button" class="btn btn-secondary mt-2" id="tambah-jadwal">Tambah Jadwal</button>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="text-end">
                        <button type="submit" class="btn btn-success text-white">Simpan</button>
                    </div>

                </div>
            </div>
        </div>
        </div>
        </div>
    </form>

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
@endsection