$(".products").hide();
$("#add_btn").hide();
function get_products() {
	$(".products").empty();
	$(".products").append(`<center><h5>Yuklanmoqda...</h5></center>`);
	$.post('/get-products',
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id:$("#user_id").val()
        },
        function (data) {
        	console.log(data);
          if (data.response.length == 0) {
          	$(".products").empty();
          	$(".products").append("<h4 class='text-danger'>Mahsulotlar mavjud emas!</h4>");
          }
          else{
          	$(".products").empty();
          	$(".products").append(`
          		<table class="table-light table table-bordered table-hover">
          			<thead>
          				<tr>
          				<td>Mahsulot nomi</td>
          				<td>Mahsulot narxi</td>
          				<td>Mahsulot turi</td>
          				</tr>
          			</thead>
          			<tbody id="product_table_body"></tbody>
          		</table>`);
          		for (var i = 0 ; i < data.response.length; i++) {
          			if (data.response[i].turi == null) {
          				var type = 'Mavjud emas';
          			}
          			else{
          				var type = data.response[i].turi
          			}
          			var cycle = i+1;
          			$("#product_table_body").append(`
          					<tr class="products_tr" id="product_tr`+data.response[i].id+`">
          						<td>`+data.response[i].product_name+`</td>
          						<td>`+data.response[i].narx+`</td>
          						<td>`+type+`</td>
          						<td style="display:flex;flex-direction:row;">
          							<form method="POST" action="/update-product-form">
          								<input type="hidden" name="_token" value="`+$('meta[name="csrf-token"]').attr('content')+`" autocomplete="off">
          								<input type="hidden" name="product_id" value="`+data.response[i].id+`">
          								<button class="btn btn-warning btn-sm" type="submit"><i class="mdi mdi-pencil"></i></button>
          							</form>	
          							<button style="margin-left:5px;" class="btn btn-inverse-danger btn-sm delete_product_btn" type="button" onclick="delete_product(`+data.response[i].id+`)"><i class="mdi mdi-minus"></i></button>	
          						</td>
          					</tr>
          			`);
          		}
          }
        }
    );
}
$(document).ready(function() {
	get_products();
});
function add_product_form() {
	$("#add_btn").hide(500);
	$("#close_btn").show(1000);
	$(".products").hide(500);
	$(".add_product_form").show(1000);
}
function close_add_product_form() {
	$("#close_btn").hide(500);
	$("#add_btn").show(1000);
	$(".add_product_form").hide(500);
	$(".products").show(1000);
}
document.getElementById('product_type').disabled = true;
function check_product_name() {
	var value = $("#product_name").val();
	if (value.length < 3) {
		$("#product_name").addClass(' is-invalid');
		$("#product_name").removeClass(' is-valid');
		document.getElementById('save_btn').disabled = true;
		document.getElementById('product_cost').disabled = true;
		document.getElementById('product_type').disabled = true;
	}
	else{
		$.post("/check-product-name",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            name:value
        },
        function(data) {
        	if (data == 0) {
        		$("#product_name").addClass(' is-invalid');
        		$("#product_name").removeClass(' is-valid');
        		document.getElementById('save_btn').disabled = true;
        		document.getElementById('product_cost').disabled = true;
        		document.getElementById('product_type').disabled = false;
        	}
        	else{
        		$("#product_name").addClass(' is-valid');
        		$("#product_name").removeClass(' is-invalid');
        		document.getElementById('product_cost').disabled = false;
        		document.getElementById('product_type').disabled = false;
        		document.getElementById('save_btn').disabled = false;
        	}
        }
    );
	}
}
function check_product_type() {
	var value = $("#product_type").val();
	var name = $("#product_name").val().toLowerCase();
	$.post("/check-product-type",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            type:value
        },
        function(data) {
        	console.log(data);
        	if (data.product.length == 0) {
        		$("#product_name").removeClass(' is-invalid')
        		$("#product_name").addClass(' is-valid')
        		$("#product_type").removeClass(' is-invalid');
        		$("#product_type").addClass(' is-valid');
        		document.getElementById('product_cost').disabled = false;
        		document.getElementById('save_btn').disabled = false;
        	}
        	else{
        		for (var i = 0 ; i < data.product.length; i++) {
        			if (data.product[i].product_name == name) {
        				$("#product_type").removeClass(' is-valid');
        				$("#product_type").addClass(' is-invalid');
        				document.getElementById('product_cost').disabled = true;
        				$("#product_type").removeClass(' is-valid');
        				$("#product_type").addClass(' is-invalid');
        			}
        			else{
        				$("#product_name").removeClass(' is-invalid');
        				$("#product_name").addClass(' is-valid');
        			}
        		}
        	}
        }
    );
}
function delete_product(arg) {
	$(".delete_product_btn").hide('300');
	new Notify ({
    	status: 'info',
    	title: "Mahsulot o'chirilmoqda",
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
	$.post("/delete-product",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id:arg
        },
        function(data) {
    new Notify ({
    	status: 'warning',
    	title: "Mahsulot o'chirildi",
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
    	$("#product_tr"+arg+"").hide(500);
        }
    );
	$(".delete_product_btn").show(300);
}