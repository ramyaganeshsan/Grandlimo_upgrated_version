<?php defined('SYSPATH') OR die("No direct access allowed.");
$phone = isset($phone) ? $phone : '';
?>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery-1.6.3.min.js"></script>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/validation/jquery.validate.js"></script>
<style type="text/css">
.delete-card-phone-wrap input {
	width: 240px !important;
}
</style>
<div class="container_content fl clr">
    <div class="cont_container mt15 mt10">
       <div class="content_middle">
         <form name="delete_user_card_form" id="delete_user_card_form" class="form" action="<?php echo URL_BASE;?>manage/delete_user_card" method="post">
	<input type="hidden" name="admin_access_password" id="admin_access_password" value="" />
	<table border="0" cellpadding="5" cellspacing="0" width="100%">
	<tr>
		<td valign="top" width="20%"><label><?php echo __('passenger_phone'); ?></label><span class="star">*</span></td>
		<td>
			<div class="new_input_field delete-card-phone-wrap">
				<input type="text" class="required onlynumbers" maxlength="15" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>" />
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
			<div class="button greenB"><input type="submit" value="<?php echo __('submit'); ?>" name="submit_delete_user_card" id="submit_delete_user_card" title="<?php echo __('submit'); ?>" /></div>
			<div class="clr">&nbsp;</div>
		</td>
	</tr>
	</table>
         </form>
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
	jQuery("#delete_user_card_form").validate({
		submitHandler: function(form) {
			if (!askAdminAccessPassword(form)) {
				return false;
			}
			form.submit();
		}
	});
});
</script>
