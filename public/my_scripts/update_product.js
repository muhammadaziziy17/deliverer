function check_product_name() {
	var value = $("#product_name").val();
	if (value.length < 3) {
		$("#product_name").addClass(' is-invalid');
		$("#product_name").removeClass(' is-valid');
		document.getElementById('save_btn').disabled = true;
		document.getElementById('narx').disabled = true;
		document.getElementById('turi').disabled = true;
	}
	else{
		$.get("/check-product-name",
        {
            _token: $('meta[name="csrf-token"]').attr('content'),
            name:value
        },
        function(data) {
        	if (data == 0) {
        		$("#product_name").addClass(' is-invalid');
        		$("#product_name").removeClass(' is-valid');
        		document.getElementById('save_btn').disabled = true;
        		document.getElementById('narx').disabled = true;
        		document.getElementById('turi').disabled = false;
        	}
        	else{
        		$("#product_name").addClass(' is-valid');
        		$("#product_name").removeClass(' is-invalid');
        		document.getElementById('narx').disabled = false;
        		document.getElementById('turi').disabled = false;
        		document.getElementById('save_btn').disabled = false;
        	}
        }
    );
	}
}
function check_product_type() {
	var value = $("#turi").val();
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
        		$("#turi").removeClass(' is-invalid');
        		$("#turi").addClass(' is-valid');
        		document.getElementById('narx').disabled = false;
        		document.getElementById('save_btn').disabled = false;
        	}
        	else{
        		for (var i = 0 ; i < data.product.length; i++) {
        			if (data.product[i].product_name == name) {
        				$("#turi").removeClass(' is-valid');
        				$("#turi").addClass(' is-invalid');
        				document.getElementById('narx').disabled = true;
        				$("#turi").removeClass(' is-valid');
        				$("#turi").addClass(' is-invalid');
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