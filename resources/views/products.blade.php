@extends('layouts.app')
@section('content')
	<div class="products table-responsive" style="max-height: calc(400px);">
	</div>
	<div class="add_product_form">
		<div class="card card-body">
		<form class="form-horizontal forms-sample" method="POST" action="{{route('save_product')}}">
			@csrf
			<div class="form-group market_name_field">
				<label>Mahsulot nomi</label>
				<input type="text" style="text-transform: capitalize;" name="product_name" class="form-control @error('product_name') is-invalid @enderror" maxlength="30" id="product_name" onkeyup="check_product_name()" required>
				@error('product_name')
        	<span class="invalid-feedback" role="alert">
          	<strong>{{ $message }}</strong>
          </span>
        @enderror
			</div>
			<div class="form-group">
				<label>Mahsulot narxi</label>
				<input type="number" name="product_cost" class="form-control @error('product_cost') is-invalid @enderror" id="product_cost" required disabled>
				@error('product_cost')
        	<span class="invalid-feedback" role="alert">
          	<strong>{{ $message }}</strong>
          </span>
        @enderror
      </div>
      <div class="form-group">
				<label>Mahsulot turi</label>
				<input type="text" name="product_type" onkeyup="check_product_type()" class="form-control @error('product_type') is-invalid @enderror" id="product_type">
				@error('product_type')
        	<span class="invalid-feedback" role="alert">
          	<strong>{{ $message }}</strong>
          </span>
        @enderror
      </div>
			<div class="form-group">
				<button type="submit" id="save_btn" onclick="save_market()" class="btn btn-outline-primary btn-lg" disabled>Saqlash</button>
			</div>
      </div>
		</form>
	</div>
	</div>
	<input type="hidden" id="user_id" value="{{Auth::user()->id}}">
		<script src="{{asset('/my_scripts/product.js')}}"></script>
@if(session()->has('product_saved'))
    <script type="text/javascript">
    	$(document).ready(function() {
    		new Notify ({
    status: 'success',
    title: "Mahsulot saqlandi",
    text: false,
	effect: 'slide',
    speed: 200,
	customClass: '',
	customIcon: '',
	showIcon: true,
	showCloseButton: true,
	autoclose: true,
    autotimeout: 2500,
    gap: 20,
	distance: 20,
    type: 1,
    position: 'right top'
	})
    	})
    </script>
@endif
@if(session()->has('product_updated'))
    <script type="text/javascript">
    	$(document).ready(function() {
    		new Notify ({
    status: 'success',
    title: "Mahsulot o'zgartirildi",
    text: false,
	effect: 'slide',
    speed: 200,
	customClass: '',
	customIcon: '',
	showIcon: true,
	showCloseButton: true,
	autoclose: true,
    autotimeout: 2500,
    gap: 20,
	distance: 20,
    type: 1,
    position: 'right top'
	})
    	})
    </script>
@endif
@endsection
@section('title')
Mahsulotlar
@endsection
@section('btn')
<button class="btn btn-info" onclick="add_product_form()">Qo'shish</button>
@endsection
@section('close_btn')
<button type="button" onclick="close_add_product_form()" class="btn btn-danger">Yopish</button>
@endsection