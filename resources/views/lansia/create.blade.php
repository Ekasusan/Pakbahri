@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card">

        <div class="card-header bg-primary text-white">
            <h4>Tambah Data Lansia</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('lansia.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label>Nama</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>NIK</label>

                    <input type="text"
                           name="nik"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Tanggal Lahir</label>

                    <input type="date"
                           name="tgl_lahir"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Umur</label>

                    <input type="number"
                           name="umur"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Latitude</label>

                    <input type="text"
                           name="latitude"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Longitude</label>

                    <input type="text"
                           name="longitude"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Provinsi</label>

                    <input type="text"
                           name="provinsi"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Kabupaten</label>

                    <input type="text"
                           name="kabupaten"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Kecamatan</label>

                    <input type="text"
                           name="kecamatan"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Desa</label>

                    <input type="text"
                           name="desa"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Status</label>

                    <select name="status"
                            class="form-control">

                        <option value="dikonfirmasi">
                            Dikonfirmasi
                        </option>

                        <option value="menunggu">
                            Menunggu
                        </option>

                        <option value="ditolak">
                            Ditolak
                        </option>

                        <option value="meninggal">
                            Meninggal
                        </option>

                    </select>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-success">

                        Simpan Data

                    </button>

                    <a href="{{ route('lansia.index') }}"
                       class="btn btn-secondary">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection