<?php defined('SYSPATH') OR die("No direct access allowed.");
$old_number = isset($old_number) ? $old_number : '';
$new_number = isset($new_number) ? $new_number : '';
$old_country_code = (isset($old_country_code) && $old_country_code !== '') ? $old_country_code : '+965';
$new_country_code = (isset($new_country_code) && $new_country_code !== '') ? $new_country_code : '+965';
$step = isset($step) ? $step : '';
$info_message = isset($info_message) ? $info_message : '';
$new_passenger_id = isset($new_passenger_id) ? $new_passenger_id : '';
?>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery-1.6.3.min.js"></script>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery.validate.js"></script>
<style type="text/css">
.update-number-phone-wrap {
	overflow: hidden;
	width: 360px;
}
.update-number-phone-wrap input {
	float: left !important;
	display: block !important;
	box-sizing: border-box;
	margin: 0 !important;
}
.update-number-phone-wrap .cc-input {
	width: 90px !important;
	margin-right: 10px !important;
	text-align: center;
}
.update-number-phone-wrap .phone-input {
	width: 240px !important;
}
.update-number-alert {
	margin-top: 22px;
	max-width: 640px;
	padding: 18px 20px;
	border-radius: 4px;
	background: #fff6f6;
	border: 1px solid #e0b4b4;
	border-left: 6px solid #c0392b;
	box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}
.update-number-alert p {
	margin: 0 0 10px;
	color: #6d1a1a;
	font-size: 14px;
	line-height: 1.55;
}
.update-number-alert .alert-title {
	font-weight: bold;
	font-size: 15px;
	color: #a32020;
}
.update-number-alert .btn-black-white {
	background: #111 !important;
	color: #fff !important;
	border: 0 !important;
	padding: 8px 18px;
	font-weight: bold;
	cursor: pointer;
	min-width: 110px;
}
.update-number-alert.warning {
	background: #fff8e8;
	border-color: #e0c48a;
	border-left-color: #d68910;
}
.update-number-alert.warning p,
.update-number-alert.warning .alert-title {
	color: #7a4b00;
}
</style>
<div class="container_content fl clr">
    <div class="cont_container mt15 mt10">
       <div class="content_middle">
         <form name="update_number_form" id="update_number_form" class="form" action="<?php echo URL_BASE;?>manage/update_new_number" method="post">
	<input type="hidden" name="admin_access_password" id="admin_access_password" value="" />
	<table border="0" cellpadding="5" cellspacing="0" width="100%">
	<tr>
		<td valign="top" width="20%"><label><?php echo __('old_number'); ?></label><span class="star">*</span></td>
		<td>
			<div class="update-number-phone-wrap">
				<input type="text" class="cc-input required" maxlength="6" name="old_country_code" id="old_country_code" value="<?php echo htmlspecialchars($old_country_code); ?>" />
				<input type="text" class="phone-input required onlynumbers" maxlength="15" name="old_number" id="old_number" value="<?php echo htmlspecialchars($old_number); ?>" />
			</div>
		</td>
	</tr>
	<tr>
		<td valign="top" width="20%"><label><?php echo __('new_number'); ?></label><span class="star">*</span></td>
		<td>
			<div class="update-number-phone-wrap">
				<input type="text" class="cc-input required" maxlength="6" name="new_country_code" id="new_country_code" value="<?php echo htmlspecialchars($new_country_code); ?>" />
				<input type="text" class="phone-input required onlynumbers" maxlength="15" name="new_number" id="new_number" value="<?php echo htmlspecialchars($new_number); ?>" />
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
			<div class="button blackB"><input type="button" value="<?php echo __('button_back'); ?>" onclick="window.history.go(-1)" /></div>
			<div class="button dredB"><input type="reset" value="<?php echo __('button_reset'); ?>" title="<?php echo __('button_reset'); ?>" /></div>
			<div class="button greenB"><input type="submit" value="<?php echo __('submit'); ?>" name="submit_update_number" id="submit_update_number" title="<?php echo __('submit'); ?>" /></div>
			<div class="clr">&nbsp;</div>
		</td>
	</tr>
	</table>
         </form>

<?php if($step == 'exists') { ?>
	<div class="update-number-alert">
		<p class="alert-title"><?php echo $info_message; ?></p>
		<p><?php echo str_replace('##NUMBER##', htmlspecialchars($new_number), __('delete_account_and_update_number_info')); ?></p>
		<form method="post" action="<?php echo URL_BASE;?>manage/update_new_number" class="admin-access-form" data-confirm="<?php echo htmlspecialchars(str_replace('##NUMBER##', $new_number, __('delete_account_and_update_number_info'))); ?>">
			<input type="hidden" name="old_number" value="<?php echo htmlspecialchars($old_number); ?>" />
			<input type="hidden" name="new_number" value="<?php echo htmlspecialchars($new_number); ?>" />
			<input type="hidden" name="old_country_code" value="<?php echo htmlspecialchars($old_country_code); ?>" />
			<input type="hidden" name="new_country_code" value="<?php echo htmlspecialchars($new_country_code); ?>" />
			<input type="hidden" name="new_passenger_id" value="<?php echo (int)$new_passenger_id; ?>" />
			<input type="hidden" name="admin_access_password" value="" />
			<input class="btn-black-white" type="submit" name="confirm_delete_new_account" value="<?php echo __('delete'); ?>" />
		</form>
	</div>
<?php } ?>

<?php if($step == 'has_trips') { ?>
	<div class="update-number-alert warning">
		<p class="alert-title"><?php echo $info_message; ?></p>
		<form method="post" action="<?php echo URL_BASE;?>manage/update_new_number" class="admin-access-form" data-confirm="<?php echo htmlspecialchars(__('confirm_block_and_replace')); ?>">
			<input type="hidden" name="old_number" value="<?php echo htmlspecialchars($old_number); ?>" />
			<input type="hidden" name="new_number" value="<?php echo htmlspecialchars($new_number); ?>" />
			<input type="hidden" name="old_country_code" value="<?php echo htmlspecialchars($old_country_code); ?>" />
			<input type="hidden" name="new_country_code" value="<?php echo htmlspecialchars($new_country_code); ?>" />
			<input type="hidden" name="new_passenger_id" value="<?php echo (int)$new_passenger_id; ?>" />
			<input type="hidden" name="admin_access_password" value="" />
			<input class="btn-black-white" type="submit" name="confirm_block_and_replace" value="<?php echo __('yes'); ?>" />
		</form>
	</div>
<?php } ?>

       </div>
       <div class="content_bottom"><div class="bot_left"></div><div class="bot_center"></div><div class="bot_rgt"></div></div>
    </div>
</div>
<script type="text/javascript">
function askAdminAccessPassword(form) {
	var pwd = window.prompt("<?php echo __('enter_admin_access_password'); ?>");
	if (pwd === null || String(pwd).replace(/^\s+|\s+$/g, '') === "") {
		return false;
	}
	$(form).find("input[name='admin_access_password']").val(pwd);
	return true;
}
$(document).ready(function(){
	jQuery("#update_number_form").validate({
		submitHandler: function(form) {
			if (!askAdminAccessPassword(form)) {
				return false;
			}
			form.submit();
		}
	});
	$(".admin-access-form").submit(function(){
		var msg = $(this).attr("data-confirm");
		if (msg && !window.confirm(msg)) {
			return false;
		}
		return askAdminAccessPassword(this);
	});
});
</script>
