$(".add_market_form").hide();
$(".markets").empty();
$(".markets").append('<center><h5>Yuklanmoqda...</h5></center>');
function get_markets() {
	$(".add_market_form").hide();
$(".markets").empty();
$(".markets").append('<center><h5>Yuklanmoqda...</h5></center>');
	$.post('/get-markets',
        {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        function (data) {
          if (data.response.length == 0) {
          	$(".markets").empty();
          	$(".markets").append("<h4 class='text-danger'>Do'konlar mavjud emas!</h4>");
          }
          else{
          	$(".markets").empty();
          	$(".markets").append(`
          		<table class="table-light table table-bordered table-hover">
          			<thead>
          				<tr>
          				<td>Do'kon nomi</td>
          				<td>Telefon raqami</td>
          				</tr>
          			</thead>
          			<tbody id="market_table_body"></tbody>
          		</table>`);
          		for (var i = 0 ; i < data.response.length; i++) {
          			var cycle = i+1;
          			$("#market_table_body").append(`
          					<tr id="market_tr`+data.response[i].id+`">
          						<td>`+data.response[i].name+`</td>
          						<td>`+data.response[i].phone_number+`</td>
          						<td><button class="btn btn-danger btn-sm delete_market_btn" id="delete_market_btn" onclick="delete_market(`+data.response[i].id+`)"><i class="mdi mdi-minus"></i></button></td>
          					</tr>
          			`);
          		}
          }
        }
    );
}
$(document).ready(function() {
	get_markets();
});
$("#close_btn").hide();
function add_market_form() {
	$(".markets").hide(500);
	$(".add_market_form").slideDown(1000);
	$("#add_btn").hide(500);
	$("#close_btn").show(1000);
}
function close_add_market_form() {
	$(".add_market_form").hide(500);
	$(".markets").show(1000);
	$("#close_btn").hide(500);
	$("#add_btn").show(1000);
}
function check_market_name() {
	var value = $("#market_name").val();
	if (value.length < 5) {
		document.getElementById('phone_number').disabled = true;
		$("#phone_number").val(null);
		document.getElementById('save_btn').disabled = true;
	}
	else{
		document.getElementById('phone_number').disabled = false;
	$.post("/check-market-name",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            name:value
        },
        function(data) {
        	if (data == 0) {
        		$("#market_name").addClass(' is-invalid');
        		$("#market_name").removeClass(' is-valid');
        		document.getElementById('save_btn').disabled = true;
        		document.getElementById('phone_number').disabled = true;
        	}
        	else{
        		$("#market_name").addClass(' is-valid');
        		$("#market_name").removeClass(' is-invalid');
        		document.getElementById('phone_number').disabled = false;
        	}
        }
    );
	}
}
function disable_name() {
	document.getElementById('market_name').disabled = true;
}
function undisable_name() {
	document.getElementById('market_name').disabled = false;
}
function check_market_phone_number() {
	var value = $("#phone_number").val();
	if (isNaN(value)) {
		document.getElementById('save_btn').disabled = true;
		$("#phone_number").removeClass('is-valid');
		$("#phone_number").addClass('is-invalid');
	}
	else{
		document.getElementById('save_btn').disabled = false;
		$("#phone_number").removeClass('is-invalid');
		$("#phone_number").addClass('is-valid');
	$.post("/check-market-number",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            number:value
        },
        function(data) {
        	if (data == 0) {
        		$("#phone_number").addClass(' is-invalid');
        		$("#phone_number").removeClass(' is-valid');
        		document.getElementById('save_btn').disabled = true;
        	}
        	else{
        		$("#phone_number").addClass(' is-valid');
        		$("#phone_number").removeClass(' is-invalid');
        		document.getElementById('phone_number').disabled = false;
        	}
        }
    );
	}
}
function save_market() {
	var name = $("#market_name").val();
	var phone_number = $("#phone_number").val();
	document.getElementById('save_btn').disabled = true;
	$.post("/save-market",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            name:name,
            phone_number:phone_number
        },
        function(data) {
        	new Notify ({
    				status: 'success',
    				title: "Do'kon saqlandi",
    				text: 'Sahifani yangilayabman',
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
        		$(".add_market_form").show().delay(2000).queue(function() {
        			location.reload();
        		});
        }
    );
}
function delete_market(arg) {
	$(".delete_market_btn").hide(300);
	new Notify ({
    				status: 'info',
    				title: "Do'kon o'chirilmoqda",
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
	$.post("/delete-market",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id:arg
        },
        function(data) {
        	new Notify ({
    				status: 'warning',
    				title: "Do'kon o'chirildi",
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
        		$("#market_tr"+arg+"").hide(500);
        }
    );
	$(".delete_market_btn").show(300);
}