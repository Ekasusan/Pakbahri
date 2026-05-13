@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white">

            <h4 class="mb-0">

                <i class="fa fa-globe"></i>
                Pengaturan Website

            </h4>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <form action="{{ route('website.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Nama Website
                    </label>

                    <input type="text"
                           name="nama_website"
                           class="form-control"
                           value="{{ $setting->nama_website ?? '' }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Email Website
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $setting->email ?? '' }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nomor Telepon
                    </label>

                    <input type="text"
                           name="telepon"
                           class="form-control"
                           value="{{ $setting->telepon ?? '' }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Alamat
                    </label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="4">{{ $setting->alamat ?? '' }}</textarea>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fa fa-save"></i>
                        Simpan Pengaturan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection