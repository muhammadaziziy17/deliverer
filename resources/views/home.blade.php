@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Deliverer</div>

                <div class="card-body">
                    Xush kelibsiz {{Auth::user()->name}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('title')
Xush kelibsiz
@endsection
