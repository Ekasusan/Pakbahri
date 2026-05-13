@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-3">

        <div class="card-box">

            <div class="small-box">

                <div class="icon-box green">
                    <i class="fa fa-check"></i>
                </div>

                <div>
                    <h4>{{ $dikonfirmasi }}</h4>
                    <small>Dikonfirmasi</small>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="small-box">

                <div class="icon-box blue">
                    <i class="fa fa-clock"></i>
                </div>

                <div>
                    <h4>{{ $menunggu }}</h4>
                    <small>Menunggu Konfirmasi</small>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="small-box">

                <div class="icon-box red">
                    <i class="fa fa-times"></i>
                </div>

                <div>
                    <h4>{{ $ditolak }}</h4>
                    <small>Ditolak</small>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card-box">

            <div class="small-box">

                <div class="icon-box yellow">
                    <i class="fa fa-user"></i>
                </div>

                <div>
                    <h4>{{ $meninggal }}</h4>
                    <small>Meninggal</small>
                </div>

            </div>

        </div>

    </div>

</div>

<div class="card-box mt-4">

    <div id="map"></div>

</div>

<script src="https://maps.googleapis.com/maps/api/js"></script>

<script>

    function initMap() {

        var center = {
            lat: -8.6500,
            lng: 116.3249
        };

        var map = new google.maps.Map(
            document.getElementById('map'),
            {
                zoom: 12,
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