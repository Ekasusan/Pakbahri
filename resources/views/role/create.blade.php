@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                <i class="fa fa-plus"></i>
                Tambah Role

            </h4>

            <a href="{{ route('role.index') }}"
               class="btn btn-light btn-sm">

                <i class="fa fa-arrow-left"></i>
                Kembali

            </a>

        </div>

        <div class="card-body">

            <form action="{{ route('role.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Nama Role
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Masukkan nama role"
                           required>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fa fa-save"></i>
                        Simpan Role

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection