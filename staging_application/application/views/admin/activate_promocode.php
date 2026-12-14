<?php defined('SYSPATH') OR die("No direct access allowed.");
if (!isset($company_id) || $company_id === '') {
	$company_id = 0;
}
if (!isset($avail_package) || !is_array($avail_package)) {
	$avail_package = [];
}
if (!isset($corporateGroups) || !is_array($corporateGroups)) {
	$corporateGroups = [];
}
?>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery-1.6.3.min.js"></script>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery.validate.js"></script>
<link rel="stylesheet" href="<?php echo URL_BASE;?>public/js/datetimehrspicker/jquery-ui-1.8.11.custom/css/ui-lightness/jquery-ui-1.8.11.custom.css" />
<script src="<?php echo URL_BASE;?>public/js/datetimehrspicker/jquery-ui-1.8.11.custom/js/jquery-1.5.1.min.js"></script>
<script src="<?php echo URL_BASE;?>public/js/datetimehrspicker/jquery-ui-1.8.11.custom/js/jquery-ui-1.8.11.custom.min.js"></script>
<script src="<?php echo URL_BASE;?>public/js/datetimehrspicker/jquery-ui-timepicker-addon.js"></script>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery.validate.js"></script>
<div class="container_content fl clr">
	<div class="cont_container mt15 mt10">
		<div class="content_middle">
		<form method="POST" class="form" name="frmusers" id="frmusers" action="<?php echo URL_BASE;?>manage/activate_promocode">
<table border="0" cellpadding="5" cellspacing="0" width="100%">
           <tr>
           <td valign="top" width="20%"><label><?php echo __('usertype_label'); ?></label><span class="star">*</span></td>
			   <td>
				   <div class="new_input_field">
					 <select name="mail_type_display" id="mail_type" style="width:200px;" class="required" disabled="disabled">
                                             <option selected="selected" value="1"><?php echo __('all_label'); ?></option>
									</select>
					 <input type="hidden" name="mail_type" value="1" />
				   </div>
				</td>
		  </tr>

		  <tr>
			<td valign="top" width="20%"><label><?php echo __('coupon_packages'); ?></label><span class="star">*</span></td>
			   <td>
			   <div class="new_input_field">
		   	  <select name="package" id="package" class="required" style="width:200px;" onchange="show_fixed_fare();"><option value=""><?php echo __('select'); ?></option>
		   	  <?php foreach($avail_package as $package){
		   	  	$fixed_fare_apply = isset($package['fixed_fare_apply'])?$package['fixed_fare_apply']:0;
		   	  	?>
				  <option data-fixed="<?php echo $fixed_fare_apply; ?>" value="<?php echo $package['_id'];?>"><?php echo ucfirst($package['coupon_package_name']);?></option>
				  <?php } ?>
		   	  </select>
		      <br /><span id="unameavilable" class="validerror"> </span>
		   </div>
           </td>

		  </tr>

           <tr>
           <td valign="top" width="20%"><label><?php echo __('promocode'); ?></label><span class="star">*</span></td>
			   <td>
			   <div class="new_input_field">
		   	  <input type="text" class="required" title="<?php echo __('enterthepromocode'); ?>" maxlength="10" name="promo_code" id="promo_code" onblur="checkpromocode(this.value)" value=""   />
		      <br /><span id="unameavilable" class="validerror"> </span>
		   </div>
           </td>
           </tr>

           <tr id="fixed_fare_tr" style="display:none;">
           <td valign="top" width="20%"><label><?php echo __('fixed_fare_amount'); ?><span class="star">*</span></td>
			   <td>
			   <div class="new_input_field">
		   	  <input type="text" class="" title="<?php echo __('Enter the fixed fare'); ?>" maxlength="6" name="fixed_fare_amt" id="fixed_fare_amt" value="" onkeypress="return isNumberOnly(event,this)" />
		      <label>This promo applied any trip then fixed amount (Ex: Trip amt 15 fixed fare amount 3 means its convert to trip fare 3)</label>
		   </div>
           </td>
           </tr>

           <tr>
           <td valign="top" width="20%"><label><?php echo __('start_date'); ?></label><span class="star">*</span></td>
			   <td>
			   <div class="new_input_field">
		   	  <input type="text" class="required end_exp_valid" title="" name="start_date" id="start_date" readonly="readonly" value=""  />
		   </div>
           </td>
           </tr>

           <tr>
           <td valign="top" width="20%"><label><?php echo __('expire_date'); ?></label><span class="star">*</span></td>
			   <td>
			   <div class="new_input_field">
		   	  <input type="text" class="required start_exp_valid" title="" name="expire_date" readonly="readonly" id="expire_date" value="" />
		   </div>
           </td>
           </tr>


           <tr>
           <td valign="top" width="20%"><label><?php echo __('limit'); ?></label><span class="star">*</span></td>
			   <td>
			   <div class="new_input_field">
		   	  <input type="text" class="required onlynumbers" title="" name="limit_display" id="limit" min="1" value="100" maxlength="5" disabled="disabled" />
			  <input type="hidden" name="limit" value="100" />
		   </div>
           </td>
           </tr>

           <tr>
           		<td valign="top" width="20%"><label><?php echo __('total_airport_trips'); ?></label><span class="star">*</span></td>
			   <td>
			   	<div class="new_input_field">
					<input type="text" class="required onlynumbers" title="" name="total_airport_trips" id="total_airport_trips" min="0" value="" maxlength="5"  />
		   		</div>
           		</td>
           </tr>
          	<tr>
				<td></td>
				<td>
	              <label><input value="1" type="checkbox" name="corporate_promocode" id="corporate_promocode"  />
	              	<?php echo __('corporate_promocode'); ?>
	              </label>
	           </td>
           </tr>
           <tr>
				<td></td>
				<td>
	              <label><input value="1" type="checkbox" name="register_promocode" id="register_promocode"  />
	              	<?php echo __('register_promocode'); ?>
	              </label>
	           </td>
           </tr>

		   <tr>
				<td></td>
				<td>
	              <label><input value="1" type="checkbox" name="skipCard" id="skipCard"  />
	              	<?php echo __('Skip Card'); ?>
	              </label>
	           </td>
           </tr>

           <tr>
				<td></td>
				<td>
	              <label><input value="1" type="checkbox" name="apply_user_limit" id="apply_user_limit"  />
	              	<?php echo __('apply_user_limit'); ?>
	              </label>
	           </td>
           </tr>
           <tr>
           		<td valign="top" width="20%">
           			<label><?php echo __('maximum_allowed_limit'); ?></label>
           			<span class="star">*</span></td>
			   	<td>
				   	<div class="new_input_field">
				   		<input disabled="disabled" type="text" class="required onlynumbers" title="" name="maximum_allowed_limit_display" id="maximum_allowed_limit" min="0" value="0" maxlength="5"  />
						<input type="hidden" name="maximum_allowed_limit" value="0" />
				      	<br /><span style="color: red;" id="user_limit_error"></span>
				   	</div>
           		</td>
           </tr>

           <tr>
           		<td valign="top" width="20%">
           			<label><?php echo __('corporate_group'); ?></label>
			   	<td>
				   	<div class="new_select_field">
			           <select disabled="disabled" id="corporate_group" name="corporate_group">
				           	<option value="">Corporate Group</option>
				           	<?php foreach($corporateGroups as $value) { ?>
				           		<option value="<?php echo $value['_id'] ?>"><?php echo $value['group_name'] ?></option>
				           	<?php } ?>
			           </select>
			           	<br />
				   		<span style="color: red;" id="corporate_group_error"></span>
				   	</div>
           		</td>
           </tr>

	<tr>
	<td>&nbsp;</td>
	<td colspan="" class="star">*<?php echo __('required_label'); ?></td>
	</tr>
                    <tr>
			<td>&nbsp;</td>
                        <td colspan="">
                            <br />

                            <div class="button blackB">     <input type="button" value="<?php echo __('button_back'); ?>" onclick="window.history.go(-1)" /></div>
                            <div class="button dredB">   <input type="reset" value="<?php echo __('button_reset'); ?>" title="<?php echo __('button_reset'); ?>" /></div>
                            <div class="button greenB">  <input type="submit" value="<?php echo __('submit' );?>" name="submit_activate_promocode" id="send_promocode" title="<?php echo __('submit' );?>" /></div>
                            <div class="clr">&nbsp;</div>
                        </td>
                    </tr>

                </table>

</form>
</div>
<div class="clr">&nbsp;</div>
  <div class="clr">&nbsp;</div>
</div>
</div>
<style type="text/css">
    #ui-datepicker-div { z-index: 1041 !important}
</style>
<script type="text/javascript" language="javascript">
$('#corporate_promocode').change(function () {
	var applyStatus = $('#corporate_promocode').is(':checked');
	if(applyStatus) {
    	$("#corporate_group").attr('disabled',false);
	} else {
    	$("#corporate_group").attr('disabled',true);
	}
});

$("#send_promocode").click(function (event) {
	$("#user_limit_error").html("");
	$("#corporate_group_error").html("");
	var applyStatus = $('#apply_user_limit').is(':checked');
	var userLimit = $("#maximum_allowed_limit").val();
	var promoLimit = $("#limit").val();
	var submitStatus = true;

	if(applyStatus && userLimit != "" && promoLimit != "") {
		if(Number(promoLimit) < Number(userLimit)) {
			submitStatus = false;
			$("#user_limit_error").html("User limit must be less then or equal to promocode limit");
		}
	}

	var corporatePromocode = $("#corporate_promocode").is(":checked");
	var corporateGroup = $("#corporate_group").val();
	if(corporatePromocode && corporateGroup == "") {
		submitStatus = false;
		$("#corporate_group_error").html("Field must not be empty");
	}

	if(!submitStatus) {
		event.preventDefault();
	}
});

function show_fixed_fare(val){

	var package = $('#package').val();

    if(package!=''){

        var package_type = $('select#package').find(':selected').data('fixed');

        if(package_type==1){

        	$('#fixed_fare_tr').show();
        	$('#fixed_fare_amt').addClass('required');
        }else{
        	$('#fixed_fare_tr').hide();
        	$('#fixed_fare_amt').removeClass('required');
        }
    }
}

function isNumberOnly(evt,e) {

   if(e.value!=''){
       evt = (evt) ? evt : window.event;
       var charCode = (evt.which) ? evt.which : evt.keyCode;
       if (charCode > 31 && (charCode < 48 || charCode > 57)) {
           return false;
       }
       return true;
   }else{
      evt = (evt) ? evt : window.event;
       var charCode = (evt.which) ? evt.which : evt.keyCode;
       if (charCode > 31 && (charCode <= 48 || charCode > 57)) {
           evt.preventDefault();
       }
       return true;
   }
}

 $.validator.setDefaults({ ignore: [] });
 $.validator.addMethod("end_exp_valid", function(value, element) {

	 $( "label" ).remove( ".errorvalid" );

	var expire_date=$('#expire_date').val();
	var startdatevalue = $('#start_date').val();

	if(start_date!=''&&value!='')
	{
		   if(Date.parse(expire_date) <= Date.parse(startdatevalue))
		   {
			   return false;
		   }
		   else
		   {
			   return true;
		   }
	}
	else
	{
		return false;
	}


 },"Expire date should be greater than start date");



 $.validator.addMethod("start_exp_valid", function(value, element) {

	$( "label" ).remove( ".errorvalid" );

	var expire_date=$('#expire_date').val();
	var startdatevalue = $('#start_date').val();

	if(start_date!=''&&value!='')
	{
		   if(Date.parse(expire_date) <= Date.parse(startdatevalue))
		   {
			   return false;
		   }
		   else
		   {
			   return true;
		   }
	}
	else
	{
		return false;
	}

 },"Expire date should be greater than start date");

</script>
<script type="text/javascript">
 $(document).ready(function(){
 jQuery("#frmusers").validate();
	toggle(1);

			$("#start_date").datetimepicker( {
			showTimepicker:true,
			showSecond: true,
			timeFormat: 'hh:mm:ss',
			dateFormat: 'yy-mm-dd',
			stepHour: 1,
			stepMinute: 1,
			minDateTime : new Date(),
			stepSecond: 1
			} );

			$("#expire_date").datetimepicker( {
			showTimepicker:true,
			showSecond: true,
			timeFormat: 'hh:mm:ss',
			dateFormat: 'yy-mm-dd',
			stepHour: 1,
			stepMinute: 1,
			minDateTime : new Date(),
			stepSecond: 1
			} );
	$("#promo_code").bind('keyup', function (e) {
		if (e.which >= 97 && e.which <= 122) {
			var newKey = e.which - 32;
			e.keyCode = newKey;
			e.charCode = newKey;
		}
		this.value = this.value.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, '');
		$("#promo_code").val(($("#promo_code").val()).toUpperCase());
	});

});

function checkpromocode(promocode)
{
	if(promocode == '')
		promocode = $("#promo_code").val();
	var company_id = '<?php echo (int)$company_id; ?>';
	if((company_id == '' || company_id == '0') && $("#company").length) {
		company_id = $("#company").val();
	}
	if(company_id == '' || typeof company_id == 'undefined') {
		company_id = 0;
	}
  if(trim(promocode).length!=0)
  loadurl("<?php echo URL_BASE;?>manageusers/checkpromocode?promo="+promocode+"&company_id="+company_id,"unameavilable");
}
</script>
