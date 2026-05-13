@extends('layouts.app')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-header bg-dark text-white d-flex justify-content-between">

        <h4 class="mb-0">
            Peran & Izin
        </h4>

        <a href="{{ route('role.create') }}"
           class="btn btn-primary">

            <i class="fa fa-plus"></i>
            Tambah Role

        </a>

    </div>

    <div class="card-body">

        <table class="table table-hover">

            <thead class="table-dark">

                <tr>

                    <th>No</th>
                    <th>Nama Role</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($roles as $role)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $role->name }}

                        </span>

                    </td>

                    <td>

                        <a href="{{ route('role.edit',$role->id) }}"
                           class="btn btn-warning btn-sm">

                            <i class="fa fa-edit"></i>

                        </a>

                        <form action="{{ route('role.destroy',$role->id) }}"
                              method="POST"
                              style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                <i class="fa fa-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="3" class="text-center">

                        Belum ada role

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection