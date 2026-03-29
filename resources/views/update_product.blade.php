@extends('layouts.app')
@section('content')
	<div class="add_product_form">
		<div class="card card-body">
		<form class="form-horizontal forms-sample" method="POST" action="{{route('update_product')}}">
			@csrf
			<input type="hidden" name="token2" value="{{$product->id}}" autocomplete="off">
			<div class="form-group market_name_field">
				<label>Mahsulot nomi</label>
				<input type="text" style="text-transform: capitalize;" value="{{$product->product_name}}" name="product_name" class="form-control @error('product_name') is-invalid @enderror" maxlength="30" id="product_name" onkeyup="check_product_name()" required>
				@error('product_name')
        	<span class="invalid-feedback" role="alert">
          	<strong>{{ $message }}</strong>
          </span>
        @enderror
			</div>
			<div class="form-group">
				<label>Mahsulot narxi</label>
				<input type="number" name="narx" class="form-control @error('narx') is-invalid @enderror" id="narx" value="{{$product->narx}}">
				@error('narx')
        	<span class="invalid-feedback" role="alert">
          	<strong>{{ $message }}</strong>
          </span>
        @enderror
      </div>
      <div class="form-group">
				<label>Mahsulot turi</label>
				<input type="text" name="turi" onkeyup="check_product_type()" class="form-control @error('turi') is-invalid @enderror" id="turi" value="{{$product->turi}}">
				@error('turi')
        	<span class="invalid-feedback" role="alert">
          	<strong>{{ $message }}</strong>
          </span>
        @enderror
      </div>
			<div class="form-group">
				<button type="submit" id="save_btn" class="btn btn-outline-success btn-lg" disabled>O'zgartirish</button>
			</div>
      </div>
		</form>
	</div>
	<script type="text/javascript">
		if ({{$product->user_id}} == {{Auth::user()->id}}) {
			''
		}
		else{
			$(".container-scroller").empty();
			$(".container-scroller").append('<h2>Kirish taqiqlangan!</h2>');
		}
	</script>
	<script src="{{asset('my_scripts/update_product.js')}}"></script>
@endsection
@section('title')
Mahsulotni o'zgartirish oynasi
@endsection
@section('close_btn')
<a href="{{route('products')}}" class="btn btn-outline-danger">Qaytish</a>
@endsection