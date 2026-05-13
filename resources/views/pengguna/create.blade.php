@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                <i class="fa fa-user-plus"></i>
                Tambah Pengguna

            </h4>

            <a href="{{ route('pengguna.index') }}"
               class="btn btn-light btn-sm">

                <i class="fa fa-arrow-left"></i>
                Kembali

            </a>

        </div>

        <div class="card-body">

            <form action="{{ route('pengguna.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Nama Pengguna
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Masukkan nama pengguna"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Masukkan email"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fa fa-save"></i>
                        Simpan Pengguna

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection