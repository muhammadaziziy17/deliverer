function pay_debt(arg) {
		document.getElementById("pay_debt_button"+arg+"").disabled = true;
			new Notify ({
    				status: 'info',
    				title: "Qarz to'lanmoqda",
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
  					});

		$.post("/pay-delivery",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id:arg,
            qarz:1
        },
        function(data) {
        	new Notify ({
    				status: 'success',
    				title: "Qarz to'landi",
    				text: 'Ma`lumotlarni yangilayabman',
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
        			$("#send_btn").click();
        }
    );
}
function monitoring_month() {
	var value = $("#date").val();
	document.getElementById('send_btn').disabled = true;
	$.post("/monitoring-month",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            date:value
        },
        function(data) {
			document.getElementById('send_btn').disabled = false;
        	$("#sum_cash").empty();
        	$("#sum_cash").append(data.sum_cash);
        	$("#sum_debt").empty();
        	$("#sum_debt").append(data.sum_debt);
        	$("#count_deliveries").empty();
        	$("#count_deliveries").append(data.count_deliveries);
        	$("#count_cash").empty();
        	$("#count_cash").append(data.count_cash);
        	$("#count_debt").empty();
        	$("#count_debt").append(data.count_debt);
        	$("#debt_deliveries_field").empty();
        	if (data.deliveries_debt.length == '') {
        		$("#table").empty();
        		$("#info_debt").remove();
        		$("#table").append(`
        				<h4 class="alert alert-danger">Qarzdor yetkazmalar mavjud emas</h4>
        			`);
        	}
        	else{
        	 for(i = 0; i < data.deliveries_debt.length; i++) {
        		$("#debt_deliveries_field").append(`
        				<tr id="`+data.deliveries_debt[i].id+`">
 							<td>`+data.deliveries_debt[i].market_name+`</td>
 							<td class="text-capitalize">`+data.deliveries_debt[i].product_name+`</td>
		 					<td>`+data.deliveries_debt[i].all_cost+`</td>
 							<td><button class="btn btn-success btn-sm" id="pay_debt_button`+data.deliveries_debt[i].id+`"
 							 type="button" onclick="pay_debt(`+data.deliveries_debt[i].id+`)"><i class="mdi mdi-cash-multiple"></i></button></td>
 						</tr>
        			`);
        	}
        	}
        }
    );
}