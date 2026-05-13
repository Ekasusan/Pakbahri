@extends('layouts.app')

@section('content')

<div class="card-box">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="mb-1">
                Data Lansia
            </h3>

            <small class="text-muted">
                Monitoring lokasi lansia
            </small>

        </div>

        <a href="{{ route('lansia.create') }}"
           class="btn btn-primary">

            <i class="fa fa-plus"></i>
            Tambah Data

        </a>

    </div>

    <div class="row mb-4">

        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <h3 class="text-success">
                        {{ $lansias->where('status','dikonfirmasi')->count() }}
                    </h3>

                    <p>Dikonfirmasi</p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <h3 class="text-warning">
                        {{ $lansias->where('status','menunggu')->count() }}
                    </h3>

                    <p>Menunggu</p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <h3 class="text-danger">
                        {{ $lansias->where('status','ditolak')->count() }}
                    </h3>

                    <p>Ditolak</p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <h3 class="text-dark">
                        {{ $lansias->where('status','meninggal')->count() }}
                    </h3>

                    <p>Meninggal</p>

                </div>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="mb-3">
                Maps Lokasi Lansia
            </h5>

            <div id="map"
                 style="height:500px; border-radius:10px;">
            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">

                <h5>
                    Tabel Data Lansia
                </h5>

                <form method="GET">

                    <div class="input-group">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama...">

                        <button class="btn btn-success">

                            <i class="fa fa-search"></i>

                        </button>

                    </div>

                </form>

            </div>

            <table class="table table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Umur</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($lansias as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->nik }}</td>

                        <td>{{ $item->umur }}</td>

                        <td>

                            {{ $item->desa }},
                            {{ $item->kecamatan }},
                            {{ $item->kabupaten }}

                        </td>

                        <td>

                            @if($item->status == 'dikonfirmasi')

                                <span class="badge bg-success">
                                    Dikonfirmasi
                                </span>

                            @elseif($item->status == 'menunggu')

                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>

                            @elseif($item->status == 'ditolak')

                                <span class="badge bg-danger">
                                    Ditolak
                                </span>

                            @else

                                <span class="badge bg-dark">
                                    Meninggal
                                </span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('lansia.edit',$item->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="fa fa-edit"></i>

                            </a>

                            <form action="{{ route('lansia.destroy',$item->id) }}"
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

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://maps.googleapis.com/maps/api/js"></script>

<script>

    function initMap(){

        var center = {
            lat: -8.6500,
            lng: 116.3249
        };

        var map = new google.maps.Map(
            document.getElementById('map'),
            {
                zoom: 11,
                center: center
            }
        );

        @foreach($lansias as $item)

        var marker = new google.maps.Marker({

            position: {
                lat: {{ $item->latitude }},
                lng: {{ $item->longitude }}
            },

            map: map,

            title: "{{ $item->nama }}"

        });

        @endforeach

    }

    window.onload = initMap;

</script>

@endsection