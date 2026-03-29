$(document).ready(function(){
  			$("#myInput").on("keyup", function() {
    		var value = $(this).val().toLowerCase();
    		$("#myTable tr").filter(function() {
      		$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    	});
  		});
});
$(document).ready(function(){
  			$("#myInput2").on("keyup", function() {
    		var value = $(this).val().toLowerCase();
    		$("#myTable2 tr").filter(function() {
      		$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    	});
  		});
});
function add_product(id) {
	if ($("#market_name").val() == '') {
		document.getElementById('save_btn').disabled = true;
	}
	else{
		document.getElementById('save_btn').disabled = false;
	}
	$("#product_name").val($("#product_name"+id+"").val());
	$("#product_type").val($("#product_type"+id+"").val());
	$("#product_cost").val($("#product_cost"+id+"").val());
	document.getElementById('miqdor').disabled = false;
	document.getElementById('plus_btn').disabled = false;
	document.getElementById('minus_btn').disabled = false;
	var product_cost = $("#product_cost").val();
	var all_cost = $("#miqdor").val()*product_cost;
	$("#all_cost").val(all_cost);
}
var cycle = 1;
function add_form_deliveries() {
	cycle++
	console.log('ewrf'+cycle);
	$(".add_deliveries_form").append($(".form").html());
}
function add_market(id) {
	$("#market_name").val($("#market_name"+id+"").val());
	$("#phone_number").val($("#phone_number"+id+"").val());
}
function minus_value() {
	var value = $("#miqdor").val();
	if (value <= 0) {
		$("#miqdor").val(0);
		$("#plus_btn").focus();
	}
	else{
			var value2 = value-1;
			$("#miqdor").val(value2);
	}
	var product_cost = $("#product_cost").val();
	var all_cost = $("#miqdor").val()*product_cost;
	$("#all_cost").val(all_cost);
}
function check_value() {
	var value = $("#miqdor").val();
	if (value <= 0) {
		$("#miqdor").val(0);
		$("#all_cost").val(0);
	}
}
function plus_value() {
	var value = $("#miqdor").val();
	var value2 = value*2/2+1;
	$("#miqdor").val(value2);
	var product_cost = $("#product_cost").val();
	var all_cost = $("#miqdor").val()*product_cost;
	$("#all_cost").val(all_cost);
}
function check_cost_value() {
	var product_cost = $("#product_cost").val();
	var all_cost = $("#miqdor").val()*product_cost;
	$("#all_cost").val(all_cost);
}