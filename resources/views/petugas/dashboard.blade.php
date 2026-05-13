@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">
                Dashboard Petugas
            </h3>

            <small class="text-muted">
                Monitoring data lansia
            </small>

        </div>

        <a href="{{ route('lansia.index') }}"
           class="btn btn-primary">

            <i class="fa fa-users"></i>
            Data Lansia

        </a>

    </div>

    <div class="row">

        <div class="col-md-3 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa fa-users fa-2x text-primary mb-2"></i>

                    <h3>{{ $total }}</h3>

                    <p>Total Lansia</p>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa fa-check fa-2x text-success mb-2"></i>

                    <h3>{{ $dikonfirmasi }}</h3>

                    <p>Dikonfirmasi</p>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa fa-clock fa-2x text-warning mb-2"></i>

                    <h3>{{ $menunggu }}</h3>

                    <p>Menunggu</p>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <i class="fa fa-times fa-2x text-danger mb-2"></i>

                    <h3>{{ $ditolak }}</h3>

                    <p>Ditolak</p>

                </div>

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="mb-3">

                Peta Lokasi Lansia

            </h5>

            <div id="map"
                 style="height:500px; border-radius:10px;">
            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-header bg-dark text-white">

            Data Lansia Terbaru

        </div>

        <div class="card-body">

            <table class="table table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Umur</th>
                        <th>Status</th>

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

    new google.maps.Marker({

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