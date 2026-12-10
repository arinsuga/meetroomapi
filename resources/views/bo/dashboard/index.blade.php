@extends('layouts.appbo')

@section('content_title', 'Dashboard')

@section('toolbar')
@endsection

@section('control_sidebar')
@endsection

@section('content')

    <div style="margin-top: 10px;">

        <div class="row align-items-stretch">
            <div class="col-sm-12 col-md-6">
                <div class="card h-100">
                    <div class="card-header border-1 bg-danger">
                        <div class="d-flex justify-content-between">
                            <h3 class="card-title">Hari Ini</h3>
                        </div>
                    </div>
                    <div class="card-body" style="overflow-x: scroll !important;">
                        <div class="row">
                            <div class="col-md-12">@include('bo.dashboard.index-items-today')</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-6">
                <div class="card h-100">
                    <div class="card-header border-1 bg-warning">
                        <div class="d-flex justify-content-between">
                            <h3 class="card-title">Besok</h3>
                        </div>
                    </div>
                    <div class="card-body" style="overflow-x: scroll !important;">
                        <div class="row">
                            <div class="col-md-12">@include('bo.dashboard.index-items-tomorrow')</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.row -->

        <br>

        <div class="card">
          <div class="card-header border-1 bg-info">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">Minggu Ini</h3>
            </div>
          </div>
          <div class="card-body" style="overflow-x: scroll !important;">
                <div class="row">
                    <div class="col-md-12">@include('bo.dashboard.index-items-week')</div>
                </div>
            </div>
        </div>
        <!-- /.card -->

    </div>


@endsection

@section('js')

    @include('bo.dashboard._script')

@endsection
