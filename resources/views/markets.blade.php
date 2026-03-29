@extends('layouts.app')

@section('content')
	<div class="markets table-responsive" style="max-height: calc(400px);">
 
	</div>
	<div class="add_market_form">
		<div class="card card-body">
		<form class="form-horizontal forms-sample">
			@csrf
			<div class="form-group market_name_field">
				<label>Do'kon nomi</label>
				<input type="text" name="name" class="form-control" maxlength="30" id="market_name" onkeyup="check_market_name()">
			</div>
			<div class="form-group">
				<label>Do'kon telefon raqami</label>
                    <div class="input-group">
                      <div class="input-group-prepend" style="padding: 10px;">
                        <span class="text-light bg-info">+998</span>
                      </div>
				<input name="phone_number" class="form-control" id="phone_number" disabled onkeyup="check_market_phone_number()" onfocusin="disable_name()" onfocusout="undisable_name()" minlength="9" maxlength="9" max="9">
                    </div>
                  </div>
			<div class="form-group">
				<button type="button" id="save_btn" onclick="save_market()" class="btn btn-outline-primary btn-lg" disabled>Saqlash</button>
			</div>
		</form>
	</div>
	</div>
		<script src="{{asset('my_scripts/market.js')}}"></script>
@endsection
@section('title')
Do'konlar
@endsection
@section('btn')
<button class="btn btn-info" onclick="add_market_form()">Qo'shish</button>
@endsection
@section('close_btn')
<button type="button" onclick="close_add_market_form()" class="btn btn-danger">Yopish</button>
@endsection