@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                <i class="fa fa-edit"></i>
                Edit Role

            </h4>

            <a href="{{ route('role.index') }}"
               class="btn btn-dark btn-sm">

                <i class="fa fa-arrow-left"></i>
                Kembali

            </a>

        </div>

        <div class="card-body">

            <form action="{{ route('role.update', $role->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Nama Role
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ $role->name }}"
                           class="form-control"
                           required>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-warning">

                        <i class="fa fa-save"></i>
                        Update Role

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection