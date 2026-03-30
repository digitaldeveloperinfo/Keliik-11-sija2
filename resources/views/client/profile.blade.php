@extends('be.master')

@section('profile')

<div class="container-fluid">
    <div class="row">
        <div class="col-4">
            <div class="card m-3 pt-3 pb-3" style="width: 18rem;">

                {{-- FOTO --}}
                @if (!isset($data) || empty($data->foto) || $data->foto === 'client_img/default.jpg')
                    <img src="{{ asset('storage/client_img/default.jpg') }}" class="card-img-top" alt="Profile Photo">
                @else
                    <img src="{{ asset('storage/' . $data->foto) }}" class="card-img-top" alt="Profile Photo">
                @endif
                
                <div class="card-body">
                    <h2 class="card-title text-info text-center">
                        {{ $data->nama_lengkap ?? '-' }}
                    </h2>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        Email: {{ $data->email ?? '-' }}
                    </li>
                    <li class="list-group-item">
                        Phone: {{ $data->no_hp ?? '-' }}
                    </li>
                    <li class="list-group-item">
                        Address: {{ $data->alamat ?? '-' }}
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-8">
            <div class="card mt-3 me-5">
                <div class="card-body">
                    <h3 class="card-title text-info">Change My Profile</h3>
                </div>

                <div class="card-body ms-5 me-5">
                    <form action="{{ route('client.profile.update') }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- FULL NAME --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Full Name</label>
                            <div class="col">
                                <input type="text" 
                                       name="nama_lengkap" 
                                       class="form-control"
                                       value="{{ old('nama_lengkap', $data->nama_lengkap ?? '') }}">
                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Email</label>
                            <div class="col">
                                <input type="email" 
                                       name="email" 
                                       class="form-control"
                                       value="{{ old('email', $data->email ?? '') }}">
                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Password</label>
                            <div class="col">
                                <input type="password" 
                                       name="password" 
                                       class="form-control">
                                <small class="text-muted">
                                    Kosongkan jika tidak ingin mengubah password
                                </small>
                            </div>
                        </div>

                        {{-- GENDER --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Gender</label>
                            <div class="col">
                                <select class="form-select" name="jk">
                                    <option value="">Select Gender</option>
                                    <option value="L"
                                        {{ (old('jk', $data->jk ?? '') == 'L') ? 'selected' : '' }}>
                                        Male
                                    </option>
                                    <option value="P"
                                        {{ (old('jk', $data->jk ?? '') == 'P') ? 'selected' : '' }}>
                                        Female
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- BIRTH DATE --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Birth Date</label>
                            <div class="col">
                                <input type="date"
                                       name="tgl_lahir"
                                       class="form-control"
                                       value="{{ old('tgl_lahir', $data->tgl_lahir ?? '') }}">
                            </div>
                        </div>

                        {{-- ADDRESS --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Address</label>
                            <div class="col">
                                <textarea rows="3" 
                                          name="alamat" 
                                          class="form-control">{{ old('alamat', $data->alamat ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- PHONE --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Phone Number</label>
                            <div class="col">
                                <input type="text" 
                                       name="no_hp" 
                                       class="form-control"
                                       value="{{ old('no_hp', $data->no_hp ?? '') }}">
                            </div>
                        </div>

                        {{-- PHOTO --}}
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Photo</label>
                            <div class="col">
                                <input type="file" name="foto" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col text-end">
                                <button type="submit" class="btn btn-success">
                                    Update My Profile
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
