@extends('layouts.app')
@section('content')
 			<div class="form-group">
				<input id="search" type="search" placeholder="Qidirish" class="form-control">
			</div>
	<div class="deliveries table-responsive" style="max-height: calc(400px);">
 		<div class="card card-body table-responsive">
 			<table class="table table-striped table-hover">
 				<thead class="table-bordered">
 					<tr>
 						<td>Mahsulot</td>
 						<td>Umumiy narx</td>
 						<td>Miqdor</td>
 						<td>Do'kon</td>
 						<td></td>
 					</tr>
 				</thead>
 				<tbody id="deliveries">
 					@forelse($delivery as $d)
 					<?
 						if ($d->qarz == 0) {
 							echo "<tr id='delivery_tr".$d->id."' class=' table-danger'>";
 						}
 						else{
 							echo "<tr id='delivery_tr".$d->id."'>";
 						}
 					?>
 						<td style="text-transform: capitalize;">
 							<span style="cursor: pointer;" id="product_more" data-toggle="dropdown">{{$d->product_name}}</span>
 							<div class="dropdown-menu" aria-labelledby="product_more">
              					<center>{{$d->product_type}}</center>
            				</div>
 						</td>
 						<td>{{$d->all_cost}}</td>
 						<td><?=number_format($d->amount)?></td>
 						<td>
 							<span style="cursor: pointer;" id="market_more" data-toggle="dropdown">{{$d->market_name}}</span>
 							<div class="dropdown-menu" aria-labelledby="market_more">
              					<span class="dropdown-item">{{$d->market_phone_number}}</span>
            				</div>
 						</td>
 						<td>
 							<button class="btn btn-danger btn-sm" type="button" id="delete_delivery_btn{{$d->id}}" onclick="delete_delivery({{$d->id}})"><i class="mdi mdi-minus"></i></button>
								<script src="{{asset('my_scripts/deliveryHome.js')}}"></script>
 							<?
 								if ($d->qarz == 0) {
 									echo "<button id='delete_deliverer".$d->id."' class='btn btn-success btn-sm' onclick='qarz_tulash(".$d->id.")'><i class='mdi mdi-cash-multiple'></i></button>";
 								}
 								else{
 									null;
 								}
 							?>
 						</td>
 					</tr>
 					@empty
 						<h4 class="alert alert-danger">Yetkazmalar mavjud emas!</h4>
 					@endforelse
 				</tbody>
 			</table>
 		</div>
	</div>
@endsection
@section('title')
Barcha yetkazmalar
@endsection