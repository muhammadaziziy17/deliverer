@extends('layouts.app')
@section('content')
 		<form class="form-group">
 			<label>Oyni tanlang</label>
 			<div style="display: flex;flex-direction: row;">
 				<!-- <select name="month" class="form-control" id="date"> 					
 					<option value="1" id="1">Yanvar</option>
 					<option value="2" id="2">Fevral</option>
 					<option value="3" id="3">Mart</option>
 					<option value="4" id="4">Aprel</option>
 					<option value="5" id="5">May</option>
 					<option value="6" id="6">Iyun</option>
 					<option value="7" id="7">Iyul</option>
 					<option value="8" id="8">Avgust</option>
 					<option value="9" id="9">Sentabr</option>
 					<option value="10" id="10">Oktabr</option> 
 					<option value="11" id="11">Noyabr</option>
 					<option value="12" id="12">Dekabr</option>
 				</select> -->
 				<input type="month" id="date" class="form-control" value="{{$date}}">
 				<button type="button" onclick="monitoring_month()" id="send_btn" class="btn btn-success">O'tish</button>
 			</div>
 		</form>
 	<div class="monitoring-field">
 		<div class="card card-body">
 			<div style="display: flex;justify-content: space-around;">
 				<h2 class="text-success"><i class="mdi mdi-arrow-up"></i><span id="sum_cash"><?=number_format($sum_cash)?></span></h2>
 				<h2 class="text-danger"><i class="mdi mdi-arrow-down"></i><span id="sum_debt""><?=number_format($sum_debt)?></span></h2>
 			</div>
 		</div>
 		<div class="card card-body">
 			<ul class="list-arrow">
 				<li>
 					Jami yetkazmalar soni <span class="badge badge-info" id="count_deliveries">{{$count_deliveries}}</span> ta
 				</li>
 				<li>
 					Shundan: <span class="badge badge-success" id="count_cash">{{$count_cash}} </span>tasi naqd. <span class="badge badge-danger" id="count_debt">{{$count_debt}} </span>tasi qarz
 				</li>
 			</ul>
 		</div>
 		<!-- <div class="card card-body" style="width: 200px!important;">
 			<canvas id="monitoring"></canvas>
 		</div>
 		<script type="text/javascript">

			const data = {
  			labels: [
    			'Naqd',
    			'Qarz'
  			],
  			datasets: [{
    			label: false,
   			 data: [{{$count_cash}}, {{$count_debt}}],
    			backgroundColor: [
      			'rgb(54, 162, 235)',
      			'rgb(255, 99, 132)'
    			],
    			hoverOffset: 4
  			}]
			};
			const config = {
  			type: 'pie',
  			data: data,
			};
			var pieChart = new Chart(document.getElementById('monitoring'), {
      			type: 'pie',
      			data: data
    			});
 		</script> -->
 	</div><br>
 	<div class="card card-body table-responsive">
 		<h4>Qarzdor yetkazmalar</h4>
 		<table class="table table-light table-bordered table-hover" id="table">
 			<tr>
 				<td>Do'kon nomi</td>
 				<td>Mahsulot</td>
 				<td>Summa</td>
 				<td></td>
 			</tr>
 			<tbody id="debt_deliveries_field">
 				@forelse($deliveries_debt as $d)
 				<tr id="debt_tr{{$d->id}}">
 					<td>{{$d->market_name}}</td>
 					<td class="text-capitalize">{{$d->product_name}}</td>
 					<td><?=number_format($d->all_cost)?></td>
 					<td><button class="btn btn-success btn-sm" id="pay_debt_button{{$d->id}}" type="button" onclick="pay_debt({{$d->id}})"><i class="mdi mdi-cash-multiple"></i></button></td>
 				</tr>
 				@empty
 				<h4 class="alert alert-danger" id="info_debt">Qarzdor yetkazmalar mavjud emas.</h4>
 				@endforelse
 			</tbody>
 		</table>
 	</div>
 	<script src="{{asset('/my_scripts/monitor.js')}}"></script>
@endsection
@section('title')
Monitoring
@endsection
@section('cdn')
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

