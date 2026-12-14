<?php defined('SYSPATH') OR die("No direct access allowed.");
$old_number = isset($old_number) ? $old_number : '';
$new_number = isset($new_number) ? $new_number : '';
$step = isset($step) ? $step : '';
$info_message = isset($info_message) ? $info_message : '';
$new_passenger_id = isset($new_passenger_id) ? $new_passenger_id : '';
?>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery-1.6.3.min.js"></script>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery.validate.js"></script>
<div class="container_content fl clr">
    <div class="cont_container mt15 mt10">
       <div class="content_middle">
         <form name="update_number_form" id="update_number_form" class="form" action="<?php echo URL_BASE;?>manage/update_new_number" method="post">
	<table border="0" cellpadding="5" cellspacing="0" width="100%">
	<tr>
		<td valign="top" width="20%"><label><?php echo __('old_number'); ?></label><span class="star">*</span></td>
		<td>
			<div class="new_input_field">
				<input type="text" class="required onlynumbers" maxlength="15" name="old_number" id="old_number" value="<?php echo htmlspecialchars($old_number); ?>" />
			</div>
		</td>
	</tr>
	<tr>
		<td valign="top" width="20%"><label><?php echo __('new_number'); ?></label><span class="star">*</span></td>
		<td>
			<div class="new_input_field">
				<input type="text" class="required onlynumbers" maxlength="15" name="new_number" id="new_number" value="<?php echo htmlspecialchars($new_number); ?>" />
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
	<div class="new_input_field" style="margin-top:20px;padding:15px;border:1px solid #c00;background:#fff3f3;">
		<p style="color:#c00;font-weight:bold;"><?php echo $info_message; ?></p>
		<p><?php echo str_replace('##NUMBER##', htmlspecialchars($new_number), __('delete_this_account_info')); ?></p>
		<form method="post" action="<?php echo URL_BASE;?>manage/update_new_number" onsubmit="return confirm('<?php echo str_replace('##NUMBER##', htmlspecialchars($new_number), __('delete_this_account_info')); ?>');">
			<input type="hidden" name="old_number" value="<?php echo htmlspecialchars($old_number); ?>" />
			<input type="hidden" name="new_number" value="<?php echo htmlspecialchars($new_number); ?>" />
			<input type="hidden" name="new_passenger_id" value="<?php echo (int)$new_passenger_id; ?>" />
			<div class="button dredB">
				<input type="submit" name="confirm_delete_new_account" value="<?php echo __('delete'); ?>" />
			</div>
		</form>
	</div>
<?php } ?>

<?php if($step == 'has_trips') { ?>
	<div class="new_input_field" style="margin-top:20px;padding:15px;border:1px solid #c00;background:#fff8e5;">
		<p style="color:#c00;font-weight:bold;"><?php echo $info_message; ?></p>
		<form method="post" action="<?php echo URL_BASE;?>manage/update_new_number" onsubmit="return confirm('<?php echo __('confirm_block_and_replace'); ?>');">
			<input type="hidden" name="old_number" value="<?php echo htmlspecialchars($old_number); ?>" />
			<input type="hidden" name="new_number" value="<?php echo htmlspecialchars($new_number); ?>" />
			<input type="hidden" name="new_passenger_id" value="<?php echo (int)$new_passenger_id; ?>" />
			<div class="button greenB">
				<input type="submit" name="confirm_block_and_replace" value="<?php echo __('yes'); ?>" />
			</div>
		</form>
	</div>
<?php } ?>

       </div>
       <div class="content_bottom"><div class="bot_left"></div><div class="bot_center"></div><div class="bot_rgt"></div></div>
    </div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	jQuery("#update_number_form").validate();
});
</script>
