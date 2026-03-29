@extends('layouts.app')
@section('content')
	<form method="POST" action="{{route('save_delivery')}}">
		@csrf
		<div class="add_deliveries_form">
		<div class="form_market">
			<div class="card card-body">
			<label>Do'kon</label>
		<div class="form-group" style="display: grid;grid-template-columns: 1fr 1fr;">
			<div>
				<input type="text" required name="market_name" placeholder="Do'kon nomi" id="market_name" readonly class="form-control" style="text-transform: capitalize;"> 
			</div>
			<div>
				<input type="text" name="market_phone" required class="form-control" readonly placeholder="Do'kon telefon raqami" id="phone_number">
			</div>
		</div>
		<div class="">
			<div class="form-group">
				<input id="myInput" type="text" placeholder="Qidirish" class="form-control">
			</div>
		<div style="max-height: 100px!important;overflow: auto;">
		<table class="table">
  			<tbody id="myTable">
  			@foreach($market as $m)
  				<tr>
  					<td style="text-transform: capitalize;">
  						<span>{{$m->name}}</span>
  						<input type="hidden" id="market_name{{$m->id}}" value="{{$m->name}}">
  					</td>
  					<td>
  						<?
  							echo substr($m->phone_number, 0,2)."-";
  							echo substr($m->phone_number, 2,3)."-";
  							echo substr($m->phone_number, 5,2)."-";
  							echo substr($m->phone_number, 7,2);
  						?>
  					 <input type="hidden" id="phone_number{{$m->id}}" value="<?
  							echo substr($m->phone_number, 0,2)."-";
  							echo substr($m->phone_number, 2,3)."-";
  							echo substr($m->phone_number, 5,2)."-";
  							echo substr($m->phone_number, 7,2);
  						?>"></td>
  					<td><button type="button" class="btn btn-warning btn-sm" onclick="add_market({{$m->id}})"><i class="mdi mdi-check"></i></button></td>
  				</tr> 
  			@endforeach
			</tbody>
		</table>
		</div>
		</div>
		</div> 
		</div><br>
		<div class="form_product">
			<!-- <button class="btn btn-danger btn-sm"><i class="mdi mdi-minus"></i></button> -->
		<div class="card card-body">
			<label>Mahsulot</label>
		<div class="form-group delivery_product">
			<div>
				<input type="text" required name="product_name" placeholder="Mahsulot nomi" id="product_name" readonly class="form-control" style="text-transform: capitalize;"> 
			</div>
			<div>
				<input type="text" class="form-control" required name="product_type" readonly placeholder="Mahsulot turi" id="product_type">
			</div>
			<div>
				<input type="text" class="form-control" required name="all_cost" readonly placeholder="Umumiy narx" id="all_cost">
			</div>
			<input type="hidden" id="product_cost">
			<div style="display: flex;justify-content: space-around;">
				<button class="btn btn-danger btn-sm" disabled id="minus_btn" type="button" onclick="minus_value()" style="margin-left: 10px;"><i class="mdi mdi-minus"></i></button>
				<input type="number" disabled onkeyup="check_cost_value()" onchange="check_value()" required name="miqdor" id="miqdor" style="margin-left: 10px;" class="form-control">
				<button class="btn btn-success btn-sm" id="plus_btn" disabled type="button" onclick="plus_value()" style="margin-left: 10px;"><i class="mdi mdi-plus"></i></button>
			</div>
		</div>
		<div class="">
			<div class="form-group">
				<input id="myInput2" type="text" placeholder="Qidirish" class="form-control">
			</div>
		<div style="max-height: 100px!important;overflow: auto;">
		<table class="table" id="table">
  			<tbody id="myTable2">
  			@foreach($product as $p)
  				<tr>
  					<td style="text-transform: capitalize;">
  						<span>{{$p->product_name}}</span>
  						<input type="hidden" id="product_name{{$p->id}}" value="{{$p->product_name}}">
  					</td>
  					<td>
  						<span><?=number_format($p->narx)?> so'm</span>
  						<input type="hidden" id="product_cost{{$p->id}}" value="{{$p->narx}}">
  					</td>
  					<td>{{$p->turi}} <input type="hidden" id="product_type{{$p->id}}" value="{{$p->turi}}"></td>
  					<td><button type="button" class="btn btn-success btn-sm" onclick="add_product({{$p->id}})"><i class="mdi mdi-check"></i></button></td>
  				</tr> 
  			@endforeach
			</tbody>
		</table>
		</div><hr>
		<select class="form-control" name="qarz">
			<option selected value="1">Naqd</option>
			<option value="0">Qarz</option>
		</select>
		</div><hr>
		<button type="submit" disabled id="save_btn" class="btn btn-info btn-lg">Saqlash</button>
		</div>
		</div>
	</div>
	</form>
	@if(session()->has('delivery_saved'))
    <script type="text/javascript">
    	$(document).ready(function() {
    		new Notify ({
    status: 'success',
    title: "Yetkazma saqlandi",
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
	<script src="{{asset('my_scripts/deliveries.js')}}"></script>
@endsection
@section('title')
Yetkazish
@endsection
@section('btn')
<!-- <button class="btn btn-info" onclick="add_form_deliveries()">+</button> -->
@endsection