@extends('layouts.panel')

@section('title', 'Dashboard operasional')

@section('content')
<div class="lw-kel-dashboard-page">
    @include('panel.population-monitoring')

    <div class="lw-kel-dashboard-operations">
        @include('panel.operational-dashboard')
    </div>
</div>
@endsection
