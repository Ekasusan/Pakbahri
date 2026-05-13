@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                <i class="fa fa-edit"></i>
                Edit Data Lansia

            </h4>

            <a href="{{ route('lansia.index') }}"
               class="btn btn-dark btn-sm">

                <i class="fa fa-arrow-left"></i>
                Kembali

            </a>

        </div>

        <div class="card-body">

            <form action="{{ route('lansia.update', $lansia->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="nama"
                                   value="{{ $lansia->nama }}"
                                   class="form-control"
                                   required>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                NIK
                            </label>

                            <input type="text"
                                   name="nik"
                                   value="{{ $lansia->nik }}"
                                   class="form-control"
                                   required>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4">

                        <div class="mb-3">

                            <label class="form-label">
                                Tanggal Lahir
                            </label>

                            <input type="date"
                                   name="tgl_lahir"
                                   value="{{ $lansia->tgl_lahir }}"
                                   class="form-control">

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="mb-3">

                            <label class="form-label">
                                Umur
                            </label>

                            <input type="number"
                                   name="umur"
                                   value="{{ $lansia->umur }}"
                                   class="form-control">

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="mb-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select name="status"
                                    class="form-control">

                                <option value="dikonfirmasi"
                                    {{ $lansia->status == 'dikonfirmasi' ? 'selected' : '' }}>

                                    Dikonfirmasi

                                </option>

                                <option value="menunggu"
                                    {{ $lansia->status == 'menunggu' ? 'selected' : '' }}>

                                    Menunggu

                                </option>

                                <option value="ditolak"
                                    {{ $lansia->status == 'ditolak' ? 'selected' : '' }}>

                                    Ditolak

                                </option>

                                <option value="meninggal"
                                    {{ $lansia->status == 'meninggal' ? 'selected' : '' }}>

                                    Meninggal

                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Provinsi
                            </label>

                            <input type="text"
                                   name="provinsi"
                                   value="{{ $lansia->provinsi }}"
                                   class="form-control">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Kabupaten
                            </label>

                            <input type="text"
                                   name="kabupaten"
                                   value="{{ $lansia->kabupaten }}"
                                   class="form-control">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Kecamatan
                            </label>

                            <input type="text"
                                   name="kecamatan"
                                   value="{{ $lansia->kecamatan }}"
                                   class="form-control">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Desa
                            </label>

                            <input type="text"
                                   name="desa"
                                   value="{{ $lansia->desa }}"
                                   class="form-control">

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Latitude
                            </label>

                            <input type="text"
                                   name="latitude"
                                   value="{{ $lansia->latitude }}"
                                   class="form-control">

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mb-3">

                            <label class="form-label">
                                Longitude
                            </label>

                            <input type="text"
                                   name="longitude"
                                   value="{{ $lansia->longitude }}"
                                   class="form-control">

                        </div>

                    </div>

                </div>

                <div class="mt-4 text-end">

                    <button type="submit"
                            class="btn btn-warning">

                        <i class="fa fa-save"></i>
                        Update Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection