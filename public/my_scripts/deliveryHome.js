$(document).ready(function(){
  			$("#search").on("keyup", function() {
    		var value = $(this).val().toLowerCase();
    		$("#deliveries tr").filter(function() {
      		$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    	});
  		});
});
function qarz_tulash(arg) {
	document.getElementById("delete_deliverer"+arg+"").disabled = true;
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
        		$("#delivery_tr"+arg+"").removeClass('table-danger');
        		$("#delete_deliverer"+arg+"").hide(500);
        }
    );
}
function delete_delivery(arg) {
	document.getElementById("delete_delivery_btn"+arg+"").disabled = true;
	new Notify ({
    	status: 'info',
    	title: "Yetkazma o'chirilmoqda",
    	text: false,
		effect: 'slide',
    	speed: 200,
		customClass: '',
		customIcon: '',
		showIcon: true,
		showCloseButton: true,
		autoclose: true,
    	autotimeout: 2000,
    	gap: 20,
		distance: 20,
    	type: 1,
    	position: 'right top'
  	});
  	$.post("/delete-delvery",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id:arg
        },
        function(data) {
        	new Notify ({
    				status: 'warning',
    				title: "Yetkazma o'chirildi",
    				text: false,
				    effect: 'slide',
    				speed: 200,
				    customClass: '',
				    customIcon: '',
				    showIcon: true,
				    showCloseButton: true,
				    autoclose: true,
    				autotimeout: 2000,
    				gap: 20,
				    distance: 20,
    				type: 1,
    				position: 'right top'
  					})
        		$("#delivery_tr"+arg+"").hide(800);
        }
    );
}
