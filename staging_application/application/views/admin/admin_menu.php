<?php defined('SYSPATH') OR die('No direct access allowed.'); 
$home = '';
$manage_company = '';
$manage_setting = '';
$manage_manager = '';
$manage_taxi = '';
$manage_driver = '';
$manage_field = '';
$manage_country = '';
$manage_city = '';
$manage_motor = '';
$manage_model = '';
$manage_driver_ratings = '';
$manage_state = '';
$manage_payment = '';
$manage_contactus = '';
$manage_free_quotes = '';
$manage_assigntaxi = '';
$manage_package = '';
$manage_coupon_package = '';
$manage_users = '';
$manage_content = '';
$manage_transaction = '';
$tdispatch = '';
$banner = '';
$fare = '';
$manage_mile = '';
$manage_fundrequest = '';
$live_users = '';
$today_unassigned_taxi = '';
$unassign_driver = '';
$manage_admin = '';
$account_report = '';
$manage_tdispatch = '';
$manage_faq = '';
$moderator='';
$company_setting = '';
$car_setting = '';
$create_login = '';
$admin_pnotification = '';
$sent_pnotification = '';
$manage_account_type = '';
$manage_promo_account = '';
$manage_corporate = '';
$manage_corporate_group = '';
$manage_ratings = '';
$admin_carrer = '';
$manage_testimonial='';
$manage_zone = '';
$manage_admin_dispatcher = '';
//03 Feb 2020
$manage_surge_pricing = '';
//03 Feb 2020

if($action == 'company' || $action == 'companysearch' || $action =='companydetails' || $action == 'manager' || $action == 'managersearch' || $action =='managerdetails')
{
        if($action == 'manager' || $action == 'managersearch' || $action =='managerdetails')
		{
				$manage_manager = 'active';
		}
		else if($action == 'company' || $action == 'companysearch' || $action =='companydetails')
		{
				$manage_company = 'active';
		}
	   $company_setting = 'active';
}
else if($action == 'account_report' || $action == 'account_reports' || $action == 'account_report_list' || $action == 'active_driver_report' || $action == 'calendarwise_report' || $action == 'active_driver_search' || $action=="saas_report" )
{
	$account_report = 'active';
}
else if($action=="moderator" )
{
	$moderator = 'active';
}
else if($action =='companydetails')
{
   	if($_SESSION['user_type'] == 'A')
   	{
        	$manage_company = 'active';
        }
        else if($_SESSION['user_type'] == 'C')
        {
        	$manage_manager = 'active';
        	
        }
        else if($_SESSION['user_type'] == 'M')
        {
        	$manage_taxi = 'active';
        }
}
else if($action == 'taxi' || $action =='today_unassigned_taxi' || $action == 'taxisearch' || $action == 'availabilitytaxi' ||  $action == 'availabilitytaxisearch' || $action =="taxiinfo" || $action =="taxilogs" || $action == 'driver' || $action == 'unassign_driver' || $action == 'driversearch' || $action == 'availabilitydriver' || $action == 'availabilitydriversearch' || $action =='driverinfo' || $action =='driverlogs' ||$action == 'motor' || $action == 'motorsearch'|| $action == 'model' || $action == 'modelsearch' || $action == 'modelinfo' || $action == 'assigntaxi' || $action == 'assigntaxisearch' || $action == 'mile' || $action == 'contacts' || $action =="taxi_service"|| $action =='driver_shift_logs' || $action =='driver_shift_logs_list' || $action == 'surge_pricing') //03 Feb 2020
{
        $car_setting = 'active';
        if($action == 'taxi' || $action =='today_unassigned_taxi' || $action == 'taxisearch' || $action == 'availabilitytaxi' ||  $action == 'availabilitytaxisearch' || $action =="taxiinfo" || $action =="taxilogs" || $action =="taxi_service")
        {
			$manage_taxi = 'active';
		}
		else if($action == 'driver' || $action == 'unassign_driver' || $action == 'driversearch' || $action == 'availabilitydriver' || $action == 'availabilitydriversearch' || $action =='driverinfo' || $action =='driverlogs'|| $action =='driver_shift_logs' || $action == 'assigntaxi' || $action =='driver_shift_logs_list')
		{
			$manage_driver = 'active';
		}
		else if($action == 'motor' || $action == 'motorsearch')
		{
			$manage_motor = 'active';
		}
		else if($action == 'model' || $action == 'modelsearch' || $action == 'modelinfo')
		{
			$manage_model = 'active';
		}
		else if($action == 'assigntaxi' || $action == 'assigntaxisearch' )
		{
			$manage_assigntaxi = 'active';
		}
		else if($action == 'mile')
		{
		$manage_mile = 'active';
		}
		else if($action == 'contacts')
		{
		$manage_driver = 'active';
		}
		else if($action == 'surge_pricing')  //03 Feb 2020
		{
		$manage_surge_pricing = 'active';	
		}
}

else if($action == 'manage_site' || $action == 'mail_settings' || $action == 'social_network'|| $action == 'layout_setting'|| $action == 'sms_settings' || $action == 'payment_gateways' || $action == 'paymentgateway' || $action == 'payment_gateway_module'|| $action == 'payment_module_setting' || $action == 'module_settings' || $action == 'menu_settings'|| $action == 'company_setting' || $action == 'sms_template' || $action == 'sms_templates' || $action == 'email_templates' || $action == 'email_template' || $action == 'contacts' || $action == 'contact_view' || $action == 'contacts_search' || $action == 'free_quotes' || $action == 'free_quotes_view' || $action == 'free_quotes_search'  || $action == 'country' || $action == 'countrysearch' || $action == 'city' || $action == 'citysearch' || $action == 'state' || $action == 'statesearch' || $action == 'admin' || $action == 'adminsearch' || $action =='admin_userinfo' || $action == 'field' || $action == 'fieldsearch' || $action == 'faq' || $action == 'faqsearch' || $action == 'contact' || $action == 'contact_view' || $action == 'homescreen_slider' || $action == 'mobile_slider' || $action == 'slider' || $action == 'mobile_slider_new')
{
	if($action == 'country' || $action == 'countrysearch')
	{
         $manage_country = 'active';
	}
	else if($action == 'city' || $action == 'citysearch')
	{
			$manage_city = 'active';
	}
	else if($action == 'state' || $action == 'statesearch')
	{
			$manage_state = 'active';
	}
	else if($action == 'payment_gateways' || $action == 'paymentgateway')
	{
		$manage_payment='active';	
	}	
	else if($action == 'field' || $action == 'fieldsearch')
	{
			$manage_field = 'active';
	}
	else if($action == 'faq' || $action == 'faqsearch')
	{
			$manage_faq = 'active';
	}
	else if($action == 'admin' || $action == 'adminsearch' || $action =='admin_userinfo')
	{
			$manage_admin = 'active';
	}
	else if($action == 'ratings')
	{
			$manage_ratings = 'active';
	}
	$manage_setting = 'active';
}

else if($action == 'coupon_package' || $action == 'coupon_packagesearch' )
{
        $manage_coupon_package = 'active';
}

else if($action == 'package' || $action == 'packagesearch' || $action =='packagereport' || $action =='upgradepackage' || $action == 'packageupgrade')
{
        $manage_package = 'active';
}
else if($action == 'packagereports')
{
        $manage_package = 'active';
}
/* Sasidharan nov 15 2022 added view group in if condition */
else if($action == 'index' || $action == 'history' || $action == 'passengers' || $action == 'live_users' || $action == 'editpassenger' || $action == 'userinfo' || $action == 'passengerinfo' ||  $action == 'editprofile ' || $action == 'search' || $action == 'passenger_search' || $action =='edituserprofile' || $action == 'company_passenger_search' || $action == 'passengers' || $action == 'wallet_logs'|| $action == 'gift_card_logs'|| $action == 'vip_payment_invoice' || $action == 'normal_payment_invoice' || $action == "view_group")
{
        $manage_users = 'active';
}
else if($action == 'ratingcompanies' || $action == 'ratingdrivers' || $action == 'managerating_companyview' || $action == 'managerating_driversview' || $action == 'ratingdriver_search' || $action == 'ratings' || $action == 'managerating_passengersview' || $action == 'ratingpassengers_search' || $action == 'ratingpassengers' || $action == 'trips_ratings_drivers')
{
        $manage_driver_ratings = 'active';
}
else if($action == 'contacts' || $action == 'contact_view' || $action =='contacts_search')
{
         $manage_model = 'active';
}
else if($action == 'free_quotes' || $action == 'free_quotes_view' || $action == 'free_quotes_search')
{
         $manage_free_quotes = 'active';
}
else if($action == 'contents' || $action == 'content_view' || $action == 'content_edit_view' || $action =='menu')
{
        $manage_content = 'active';
}
else if($action =='account_type')
{
        $manage_account_type = 'active';
}
else if( $action == 'promocode' || $action == 'passengerspromo' || $action == 'promocode_report' || $action == "corporate_promocode" )
{
$manage_promo_account = 'active';
}
else if($action == 'corporate')
{
	$manage_corporate = 'active';
	
}
else if($action == 'zone')
{
	$manage_zone = 'active';
	
}
else if($action == 'mile')
{
	$manage_mile = 'active';
}
else if($action == 'admintransaction' || $action == 'admintransaction_list' || $action == 'invoice')
{
	$manage_transaction = 'active';
}
else if($action == 'companytransaction' || $action == 'companytransaction_list')
{
	$manage_transaction = 'active';
}
else if($action == 'settlement_list')
{
	$manage_transaction = 'active';
}
else if($action == 'managertransaction' || $action == 'managertransaction_list')
{
	$manage_transaction = 'active';
}
/* Sasidharan Nov 17 2022 added menu corporate_trips */
else if($action == 'limo_sales_report' || $action == 'daily_sales_report' || $action == 'sales_report' || $action == 'promocode_usage_report' || $action == 'driver_sales_report' || $action == 'consolidated_driver_report' || $action == 'sales_report_daily' || $action == 'sales_report_system' || $action == 'wallet_transactions' || $action == 'customer_wallet_transactions' || $action == 'pending_customer_transactions' || $action == 'pending_customer_trips' || $action == 'dispatcher_performance' || $action == 'view_dispatcher_perform' || $action == 'lost_customer_report' || $action == 'customer_accounts_report' || $action == 'customer_accounts_detail' || $action == 'fleet_sales_report' || $action == 'trips_analytics' || $action == "corporate_trips") // 03 Feb 2020
{
	$manage_transaction = 'active'; 
}
else if($action == 'banner')
{
	$banner = 'active';
}
else if($action == 'fare' || $action == 'fareinfo')
{
	$fare = 'active';
}
else if($action == 'addbooking' || $action == 'managebooking' || $action == 'recurrentbooking' || $action == 'frequent_location' || $action == 'frequent_journey' || $action == 'accounts' || $action == 'tdispatch_settings' || $action == 'edit_recurrent_booking' || $action == 'edit_frequentlocation' || $action == 'add_frequentlocation' || $action == 'add_frequentjourney' || $action == 'edit_frequentjourney' || $action == 'add_accounts' || $action == 'edit_accounts' || $action == 'add_groups' || $action == 'edit_groups' || $action == 'add_users' || $action == 'edit_users')
{
	$tdispatch = 'active';
}
else if($action == 'fund_request_report' || $action == 'fund_request' || $action == "manage_fund_request" || $action == "manage_fund_request_list")
{
	$manage_fundrequest = 'active';
}
else if($action == 'create_login')
{
	$create_login = 'active';
} // 07 Aug 2020
else if($action == 'admin_pnotification' || $action == 'sent_pnotification' || $action == 'admin_notification' || $action == 'send_notification'|| $action == 'promotion_push_notification' )
{ 
	$admin_pnotification = 'active';
}
else if($action == 'careers' || $action == 'add_careers' || $action == 'edit_careers' || $action == 'careers_request')
{
	$admin_carrer = 'active';
}else if($action == 'testimonial' || $action == 'website_content' ||$action == 'website_home_content' || $action == 'website_features_content' || $action == 'website_how_works_content' || $action == 'website_pricing_content' || $action=='website_careers_content' || $action == 'manage_website_cms_content' || $action == 'website_certificate' || $action == 'edit_website_certificates')
{
	$manage_testimonial = 'active';
}
else if(($action == 'manage' || $action == 'add' || $action == 'edit')  && $controller == 'corporategroup')
{
	$manage_corporate_group = 'active';
}
else if($action == 'activate_promocode' || $action == 'update_new_number' || $action == 'delete_user_card')
{
	$manage_admin_dispatcher = 'active';
}
else
{
	$home = 'active';
}
$url = $_SERVER['REQUEST_URI'];
$split_url = explode('?',$_SERVER['REQUEST_URI']);
$search_url = isset($split_url[0])?$split_url[0]:'';
//echo $action;
//echo '<br>';
//echo $url;
?>

<style type="text/css">	
	.dispatch_sidebar{width:250px !important;}	
	.dispatch_sidebar .navigation > li a{padding:10px 17px 10px 30px;}
	.dispatch_sidebar .widget{box-shadow:none; border:none;}
</style>

<!-- Sidebar -->

<?php if(($_SESSION['user_type'] != 'S'  && $_SESSION['user_type'] != 'O' )) { ?>
<div class="tabs_menu_outer">
		<ul class="tabs-nav two-items">
				<li id=""><a href="<?php echo URL_BASE; ?>company/dashboard" id="dashboard" title=""><i class="icon-th-list"></i></a></li>

		<?php if(TDISPATCH_VIEW==1){?>
				<li id=""><a href="<?php echo URL_BASE; ?>taxidispatch/dashboard" id="dispatch" title=""><span style="color: #656565;padding: 5px 5px;float: left;"><?php echo __('tdispatch');?></span><i></i><!--<i class="icon-taxi"></i>--></a></li>
				<li id=""><a href="<?php echo URL_BASE; ?>taxidispatchnode/dashboard" id="dispatch" title=""><span style="color: #656565;padding: 5px 5px;float: left;"><?php echo __('Limousine Dispatch Node');?></span><i></i><!--<i class="icon-taxi"></i>--></a></li>
		<?php }else{?>
				<li id=""><a href="<?php echo URL_BASE; ?>tdispatch/managebooking" id="dispatch" title=""><span style="color: #656565;padding: 5px 28px;float: left;"><?php echo __('tdispatch');?></span><i></i><!--<i class="icon-taxi"></i>--></a></li>
		<?php } ?>
                       <?php /*
                        <li class="tab_dashboard_li" id="dashboard_li">
                                            <button style="textalign:center;width:100px;" id="dashboard"><i class="icon-th-list"></i></button>
                                            <!--a href="#general" id="dashboard" title=""><i class="icon-th-list"></i></a-->
                                    </li>
                       <li class="tab_dashboard_li" id="dispatch_li">
                                       <button id="dispatch"><span style="color: #656565;padding: 5px 28px;float: left;"><?php echo __('tdispatch');?></span></button>
                                       <?php /*
                                            <a href="#stuff" id="dispatch" title=""><span style="color: #656565;padding: 5px 28px;float: left;"><?php echo __('tdispatch');?></span><i></i><!--<i class="icon-taxi"></i>--></a>

                                    </li>
                        * */ ?>
                    </ul>
                </div>
<?php } ?>

		<div id="sidebar" <?php if($controller != "tdispatch"){ ?>class="test"<?php } else { ?>class="dispatch_sidebar"<?php } ?> >
			<div class="sidebar-tabs">		        		        			
				<?php if($controller != "tdispatch"){ ?>
						<div id="general">
							<!-- Main navigation -->
							<ul class="navigation widget">                                 
								<?php if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='A') )/*|| $_SESSION['user_type'] =='S'*/ { ?>
								<li class="<?php if($home) { echo $home; } ?>"><a href="<?php echo URL_BASE;?>admin/dashboard" title=""><i class="icon-dashboard"></i><span><?php echo __('button_home');?></span></a></li>
								<?php } else if($_SESSION['user_type'] == 'C') { ?>
								<li class="<?php if($home) { echo $home; } ?>"><a href="<?php echo URL_BASE;?>company/dashboard" title=""><i class="icon-home"></i><span><?php echo __('button_home');?></span></a></li>
								<?php } else if($_SESSION['user_type'] == 'M') { ?>
								<li class="<?php if($home) { echo $home; } ?>"><a href="<?php echo URL_BASE;?>manager/dashboard" title=""><i class="icon-home"></i><span><?php echo __('button_home');?></span></a></li>
								<?php } else { ?>
								<li class="<?php if($home) { echo $home; } ?>"><a href="<?php echo URL_BASE;?>corporate/dashboard" title=""><i class="icon-home"></i><span><?php echo __('button_home');?></span></a></li>
								<?php } ?>	
                                                                <?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='C'  ) { ?>
								<li class="<?php if($manage_setting) { echo $manage_setting; } ?>">
									<a href="#" title="" class="expand <?php if($manage_setting == 'active') { echo 'subOpened';} ?>" <?php if($manage_setting == 'active') { echo "id='current'"; } ?>>
									<i class="icon-wrench"></i>
									<?php echo __('general_settings');?>
								</a>
									<ul>
                                 <?php  if($_SESSION['user_type'] =='A') {  ?>			
                                        <li><a href="<?php echo URL_BASE;?>admin/manage_site" class="lastmenu <?php if($url == '/admin/manage_site') { echo 'current'; } ?>"  title="<?php echo __('site_settings');?>"><span><?php echo __('site_settings');?></span></a></li>
                                        <li><a href="<?php echo URL_BASE;?>admin/mail_settings" class="lastmenu <?php if($url == '/admin/mail_settings') { echo 'current'; } ?>" title="<?php echo __('menu_mail_settings'); ?>"><span><?php echo __('menu_mail_settings'); ?></span></a></li>
                                        <li><a href="<?php echo URL_BASE;?>admin/sms_template" class="lastmenu <?php if($url == '/admin/sms_template' || $action == 'sms_templates') { echo 'current'; } ?>" title="<?php echo __('sms_template'); ?>"><span><?php echo __('sms_template'); ?></span></a></li>
										<li><a href="<?php echo URL_BASE;?>admin/email_template" class="lastmenu <?php if($url == '/admin/email_template' || $action == 'email_templates') { echo 'current'; } ?>" title="<?php echo __('email_template'); ?>"><span><?php echo __('email_template'); ?></span></a></li>
										<li><a href="<?php echo URL_BASE;?>admin/social_network" class="lastmenu <?php if($url == '/admin/social_network') { echo 'current'; } ?>" title="<?php echo __('social_network_setting'); ?>"><span><?php echo __('social_network_setting'); ?></span></a></li>
										<li><a href="<?php echo URL_BASE;?>admin/payment_gateway_module" class="lastmenu <?php if($url == '/admin/payment_gateway_module' || $action == 'paymentgateway') { echo 'current'; } ?>" title="<?php echo __('payment_gateway_setting'); ?>"</a><span><?php echo __('payment_gateway_setting'); ?></span></a></li>
										<li><a href="<?php echo URL_BASE;?>admin/payment_gateways" class="lastmenu <?php if($url == '/admin/payment_gateways') { echo 'current'; } ?>" title="<?php echo __('payment_gateway_module'); ?>"><span><?php echo __('payment_gateway_module'); ?></span></a></li>
										
											<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='S'|| $_SESSION['user_type'] =='C'){ ?>
										<li><a href="<?php echo URL_BASE;?>manage/contact" class="lastmenu <?php if($url == '/manage/contact' || $action == 'contact_view') { echo 'current'; }?>"   title=""><span><?php echo __('manage_contact');?></span></a></li>

										<?php /* ?><li class="<?php if($manage_ratings) { echo $manage_ratings; } ?>" >
                                            <a href="#" title="" class="expand <?php if($manage_ratings == 'active') { echo 'subOpened';} ?>" <?php if($manage_ratings == 'active') { echo "id='current'"; } ?>><?php /* <i class="icon-suitcase"></i> */?> <?php /* ?><?php echo __('ratings');?> </a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/ratings" class="lastmenu <?php if($url == '/add/ratings') { echo 'current'; } ?>"  title=""><?php echo __('add_ratings');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/ratings" class="lastmenu <?php if($url == '/manage/ratings') { echo 'current'; } ?>" title="<?php echo __('manage_ratings'); ?>"><?php echo __('manage_ratings'); ?></a></li>
											</ul>
										</li> <?php */ ?>

									
										<?php } ?>
										
										<!---- Slider Settings -------->
										<li><a href="<?php echo URL_BASE;?>admin/homescreen_slider" class="lastmenu <?php if($url == '/admin/homescreen_slider' || $action == 'homescreen_slider') { echo 'current'; } ?>" title="<?php echo __('homescreen_slider'); ?>"><span><?php echo __('homescreen_slider'); ?></span></a></li>
										<li><a href="<?php echo URL_BASE;?>admin/mobile_slider" class="lastmenu <?php if($url == '/admin/mobile_slider' || $action == 'mobile_slider') { echo 'current'; } ?>" title="<?php echo __('mobile_slider'); ?>"><span><?php echo __('mobile_slider'); ?></span></a></li>

										<li><a href="<?php echo URL_BASE;?>admin/slider" class="lastmenu <?php if($url == '/admin/slider' || $action == 'slider') { echo 'current'; } ?>" title="<?php echo __('slider'); ?>"><span><?php echo __('slider'); ?></span></a></li>


										<!---- Slider Settings -------->
										
										
                                     <?php /*   <li><a href="<?php echo URL_BASE;?>admin/module_settings" class="lastmenu <?php if($url == '/admin/module_settings') { echo 'current'; } ?> title="<?php echo __('module_setting'); ?>"><span><?php echo __('module_setting'); ?></span></a></li>
                                        */ ?>
                                
                                <?php /*if($_SESSION['user_type'] =='A' ){ ?>
                                        <li class="<?php if($manage_free_quotes) { ?>current<?php } ?>" id="<?php if($manage_free_quotes) { ?>active<?php } ?>"><a href="<?php echo URL_BASE;?>manage/free_quotes" <?php if($url == '/manage/free_quotes') { echo 'class="current"'; }?>   title=""><?php echo __('manage_free_quotes');?></a></li>
                                <?php } */?>

									<?php }?>
									
								<!--       General Settings -->
								 <?php if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='A') || $_SESSION['user_type'] =='S') { ?>
										<?php /* <li class="<?php if($manage_country) { echo $manage_country; } ?>"><a href="#" title="" class="expand <?php if($manage_country == 'active') { echo 'subOpened';} ?>" <?php if($manage_country == 'active') { echo "id='current'"; } ?>><!-- <i class="icon-globe"> --></i><?php echo __('country_management');?></a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/country" class="lastmenu <?php if($url == '/add/country') { echo 'current'; } ?>"  title=""><span><?php echo __('add_country');?></span></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/country" class="lastmenu <?php if($url == '/manage/country') { echo 'current'; } ?>" title="<?php echo __('manage_country'); ?>"><?php echo __('manage_country'); ?></a></li>
											</ul>
									
										</li>
										<li class="<?php if($manage_state) { echo $manage_state; } ?>"><a href="#" title="" class="expand <?php if($manage_state == 'active') { echo 'subOpened';} ?>" <?php if($manage_state == 'active') { echo "id='current'"; } ?>><!-- <i class="icon-bar-chart"></i>--> <?php echo __('state_management');?> </a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/state" class="lastmenu <?php if($url == '/add/state') { echo 'current'; } ?>"  title=""><?php echo __('add_state');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/state" class="lastmenu <?php if($url == '/manage/state') { echo 'current'; } ?>" title="<?php echo __('manage_state'); ?>"> <?php echo __('manage_state'); ?> </a></li>
											</ul>
										</li> ?>
										<li class="<?php if($manage_city) { echo $manage_city; } ?>">
                                                                                    <a href="#" title="" class="expand <?php if($manage_city == 'active') { echo 'subOpened';} ?>" <?php if($manage_city == 'active') { echo "id='current'"; } ?>><!-- <i class="icon-building"></i> --> <?php echo __('city_management');?> </a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/city" class="lastmenu <?php if($url == '/add/city') { echo 'current'; } ?>"  title=""><?php echo __('add_city');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/city" class="lastmenu <?php if($url == '/manage/city') { echo 'current'; } ?>" title="<?php echo __('manage_city'); ?>"> <?php echo __('manage_city'); ?> </a></li>
											</ul>
										</li> */?>
								<?php /*if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='S') { ?>
								<li class="<?php if($manage_field) { echo $manage_field; } ?>"><a href="#" title="" class="expand <?php if($manage_field == 'active') { echo 'subOpened';} ?>" <?php if($manage_field == 'active') { echo "id='current'"; } ?>>
								<!-- <i class="icon-field"></i> --><?php echo __('field_management');?></a>
									<ul>
										<li><a href="<?php echo URL_BASE;?>add/field" <?php if($url == '/add/field') { echo 'class="current"'; } ?>  title=""><?php echo __('add_field');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/field" <?php if($url == '/manage/field') { echo 'class="current"'; } ?> title="<?php echo __('manage_field'); ?>"><?php echo __('manage_field'); ?></a></li>
									</ul>
								</li>
								<?php } 									
									<li class="<?php if($manage_faq) { echo $manage_faq; } ?>"><a href="#" title="" class="expand <?php if($manage_faq == 'active') { echo 'subOpened';} ?>" <?php if($manage_faq == 'active') { echo "id='current'"; } ?>>
									<!-- <i class="icon-field"></i>--> <?php echo __('faq_management');?> </a>
										<ul class="inner_list">
                                                                                    <li><a href="<?php echo URL_BASE;?>add/faq" class="lastmenu <?php if($url == '/add/faq') { echo 'current'; } ?>"  title="<?php echo __('add_faq');?>"><?php echo __('add_faq');?></a></li>
                                                                                    <li><a href="<?php echo URL_BASE;?>manage/faq" class="lastmenu <?php if($url == '/manage/faq') { echo 'current'; } ?>" title="<?php echo __('manage_faq'); ?>"><?php echo __('manage_faq'); ?></a></li>
										</ul>
									</li> */ ?>
									<?php /* if($_SESSION['user_type'] != 'S')  { ?>
										<li class="<?php if($manage_admin) { echo $manage_admin; } ?>"><a href="#" title="" class="expand <?php if($manage_admin == 'active') { echo 'subOpened';} ?>" <?php if($manage_admin == 'active') { echo "id='current'"; } ?>>
											<!-- <i class="icon-user"></i>--> <?php echo __('superadmin_management');?> </a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/admin" class="lastmenu <?php if($url == '/add/admin') { echo 'current'; } ?>"  title=""><?php echo __('add_superadmin');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/admin" class="lastmenu <?php if($url == '/manage/admin') { echo 'current'; } ?>" title="<?php echo __('manage_superadmin'); ?>"><?php echo __('manage_superadmin'); ?></a></li>
											</ul>
										</li>
										<?php } */ ?>
										<?php } else { ?>
												<li><a href="<?php echo URL_BASE;?>company/company_setting" class="lastmenu <?php if($url == '/company/company_setting') { echo 'current'; } ?>" title="<?php echo __('company_setting'); ?>"><span><?php echo __('company_setting'); ?></span></a></li>
												<?php /*<li><a href="<?php echo URL_BASE;?>company/layout_setting" class="lastmenu <?php if($url == '/company/layout_setting') { echo 'current'; } ?>" title="<?php echo __('layout_setting'); ?>"><span><?php echo __('layout_setting'); ?></span></a></li>
												<li><a href="<?php echo URL_BASE;?>company/social_network" class="lastmenu <?php if($url == '/company/social_network') { echo 'current'; } ?>" title="<?php echo __('social_network_setting'); ?>"><span><?php echo __('social_network_setting'); ?></span></a></li>	*/ ?>		
                                                                                                <?php /*if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='C') ) { ?>
                                                                                                <li><a href="<?php echo URL_BASE;?>company/payment_gateway_module" class="lastmenu <?php if($url == '/company/payment_gateway_module' || $manage_payment=='active') { echo 'current'; } ?>" title="<?php echo __('payment_gateway_setting'); ?>"><span><?php echo __('payment_gateway_setting'); ?></span></a></li>			
                                                                                                <li><a href="<?php echo URL_BASE;?>company/payment_module_setting" class="lastmenu <?php if($url == '/company/payment_module_setting') { echo 'current'; } ?>" title="<?php echo __('payment_gateway_module'); ?>"><span><?php echo __('payment_gateway_module'); ?></span></a></li>		
                                                                                                <?php } */ ?>
												<!--<li><a href="<?php echo URL_BASE;?>company/sms_settings" <?php //if($url == '/company/sms_settings') { echo 'class="current"'; } ?> title="<?php //echo __('sms_settings'); ?>"><?php //echo __('sms_settings'); ?></a></li>-->
											<?php } ?>
											 <!-- Company Banner Settings --->
											<?php /*if($_SESSION['user_type'] =='C') {  ?>
													<li class="<?php if($banner) { echo $banner; } ?>"><a href="#" title="" class="expand <?php if($banner == 'active') { echo 'subOpened';} ?>" <?php if($banner == 'active') { echo "id='current'"; } ?>><i class="icon-picture"></i><span><?php echo __('banner_mgmt');?></span></a>
														<ul class="inner_list">
															<!--<li><a href="<?php echo URL_BASE;?>add/banner" <?php if($url == '/add/banner') { echo 'class="current"'; } ?>  title=""><?php echo __('add_banner');?></a></li>-->
															<li><a href="<?php echo URL_BASE;?>manage/banner" class="lastmenu <?php if($url == '/manage/banner') { echo 'current'; } ?>" title="<?php echo __('manage_banner'); ?>"><?php echo __('manage_banner'); ?></a></li>
														</ul>
													</li>
													<?php } */ ?>		
											<!-- End -->				 
									</ul>
								</li>			
								<!-- General End --->	
								<?php } ?>		
								
								 <!-- Company Fare -->
								 <?php if($_SESSION['user_type'] =='C') {  ?>
								  <li class="<?php if($fare) { echo $fare; } ?>"><a href="#" title="" class="expand <?php if($fare == 'active') { echo 'subOpened';} ?>" <?php if($fare == 'active') { echo "id='current'"; } ?>><i class="icon-file-alt"></i> <?php echo __('fare_management');?></a>
									<ul>
										<li><a href="<?php echo URL_BASE;?>add/fare" class="lastmenu <?php if($url == '/add/fare') { echo 'current'; } ?>"  title=""> <?php echo __('add_fare');?> </a></li>
                                                                                <li><a href="<?php echo URL_BASE;?>manage/fare" class="lastmenu <?php if($url == '/manage/fare' || $action == 'fareinfo' ) { echo 'current'; } ?>" title="<?php echo __('manage_fare'); ?>"> <?php echo __('manage_fare'); ?> </a></li>
										
									</ul>
								</li>
								<!-- End -->		
								<?php } ?>		            
								<!-- Company Settinf Start --->
								 <?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='C') { ?>
								 <li class="<?php if($company_setting) { echo $company_setting; } ?>"><a href="#" title="" class="expand <?php if($company_setting == 'active') { echo 'subOpened';} ?>" <?php if($company_setting == 'active') { echo "id='current'"; } ?>><i class="icon-suitcase"></i><?php echo __('company_settings');?></a>
									<ul>
										<?php /* <?php if($_SESSION['user_type'] =='A') { ?>
										<li class="<?php if($manage_company) { echo $manage_company; } ?>"><a href="#" title="" class="expand <?php if($manage_company == 'active') { echo 'subOpened';} ?>" <?php if($manage_company == 'active') { echo "id='current'"; } ?>> <?php echo __('taxicompany');?> </a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/company" class="lastmenu <?php if($url == '/add/company') { echo 'current'; } ?>"  title=""><?php echo __('add_company');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/company" class="lastmenu <?php if($url == '/manage/company') { echo 'current'; } ?>" title="<?php echo __('manage_company'); ?>"><?php echo __('manage_company'); ?></a></li>
											</ul>
										</li>
										<?php } */?>
								
										<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='C' ) { ?>
										<li class="<?php if($manage_manager) { echo $manage_manager; } ?>">
                                                                                    <a href="#" title="" class="expand <?php if($manage_manager == 'active') { echo 'subOpened';} ?>" <?php if($manage_manager == 'active') { echo "id='current'"; } ?>><?php /* <i class="icon-suitcase"></i> */?> <?php echo __('manager_management');?> </a>
											<ul class="inner_list">
												<li><a href="<?php echo URL_BASE;?>add/manager" class="lastmenu <?php if($url == '/add/manager') { echo 'current'; } ?>"  title=""><?php echo __('add_manager');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/manager" class="lastmenu <?php if($url == '/manage/manager') { echo 'current'; } ?>" title="<?php echo __('manage_manager'); ?>"><?php echo __('manage_manager'); ?></a></li>
											</ul>
										</li>
										<?php } ?>
										<?php /* if($_SESSION['user_type'] =='C') { ?>
										<li class="<?php if($manage_package) { echo $manage_package; } ?>"><a href="#" title="" class="expand <?php if($manage_package == 'active') { echo 'subOpened';} ?>" <?php if($manage_package == 'active') { echo "id='current'"; } ?>><i class="icon-briefcase"></i><?php echo __('packages');?></a>
											<ul>
												<li><a href="<?php echo URL_BASE;?>add/upgradepackage" <?php if($action == 'upgradepackage') { echo 'class="current"'; } ?>  title=""><?php echo __('package_upgrade');?></a></li>
												<li><a href="<?php echo URL_BASE;?>manage/packagereports" <?php if($action == 'packagereports') { echo 'class="current"'; } ?> title="<?php echo __('upgrade_reports'); ?>"><?php echo __('upgrade_reports'); ?></a></li>
											</ul>
										</li>
										<?php } */ ?>								
									</ul>
								 </li>
								 <?php } ?>
								<!-- Company Setting end ----->
								<!-- Car Settings Start --->
						 <?php if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='A') || ($_SESSION['user_type'] =='C' || $_SESSION['user_type'] =='M')) { ?>			           
							<li class="<?php if($car_setting) { echo $car_setting; } ?>"><a href="#" title="" class="expand <?php if($car_setting == 'active') { echo 'subOpened';} ?>" <?php if($car_setting == 'active') { echo "id='current'"; } ?>><i class="icon-taxi"></i></i><?php echo __('car_settings');?></a>
									<ul>
							 <?php if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='A')) { ?>			           
							<!--   <li class="<?php if($manage_motor) { echo $manage_motor; } ?>"><a href="#" title="" class="expand <?php if($manage_motor == 'active') { echo 'subOpened';} ?>" <?php if($manage_motor == 'active') { echo "id='current'"; } ?>><?php /* <i class="icon-circle"></i> */?><?php //echo __('motor_management');?></a>
									<ul class="inner_list">
										<?php /*<li><a href="<?php echo URL_BASE;?>add/motor" <?php if($url == '/add/motor') { echo 'class="current"'; } ?>  title=""><?php echo __('add_motor_company');?></a></li> */ ?>
										<li><a href="<?php //echo URL_BASE;?>manage/motor" class="lastmenu <?php //if($url == '/manage/motor') { echo 'current'; } ?>" title="<?php //echo __('manage_motor_company'); ?>"><?php //echo __('manage_motor_company'); ?></a></li>
									</ul>
								</li> !-->
								<li class="<?php if($manage_model) { echo $manage_model; } ?>"><a href="#" title="" class="expand <?php if($manage_model == 'active') { echo 'subOpened';} ?>" <?php if($manage_model == 'active') { echo "id='current'"; } ?>><?php /*<i class="icon-reorder"></i> */?><?php echo __('model_management');?></a>
									<ul class="inner_list">
										<!-- <li><a href="<?php //echo URL_BASE;?>add/model" <?php //if($url == '/add/model') { echo 'class="current"'; } ?>  title=""><?php //echo __('add_model');?></a></li> -->
										<li><a href="<?php echo URL_BASE;?>manage/model" class="lastmenu <?php if($url == '/manage/model') { echo 'current'; } ?>" title="<?php echo __('manage_model'); ?>"><?php echo __('manage_model'); ?></a></li>
									</ul>
								</li>
								
								<?php //03 Feb 2020 ?>
								<?php if(SURGE_PRICING == 1) { ?>
									<li class="<?php if($manage_surge_pricing) { echo $manage_surge_pricing; } ?>"><a href="#" title="" class="expand <?php if($manage_surge_pricing == 'active') { echo 'subOpened';} ?>" <?php if($manage_surge_pricing == 'active') { echo "id='current'"; } ?>><?php /*<i class="icon-reorder"></i> */?><?php echo __('mgmt_surge_pricing');?></a>
										<ul class="inner_list">
											<li><a href="<?php echo URL_BASE;?>manage/surge_pricing" class="lastmenu <?php if($url == '/manage/surge_pricing') { echo 'current'; } ?>" title="<?php echo __('manage_surge_pricing'); ?>"><?php echo __('manage_surge_pricing'); ?></a></li>
										</ul>
									</li>
								<?php } ?>
								<?php //03 Feb 2020 ?>
								
								<?php /*
								 <li class="<?php if($manage_mile) { echo $manage_mile; } ?>"><a href="#" title="" class="expand <?php if($manage_mile == 'active') { echo 'subOpened';} ?>" <?php if($manage_mile == 'active') { echo "id='current'"; } ?>><i class="icon-reorder"></i><?php echo __('manage_mile');?></a>
									<ul>
										<li><a href="<?php echo URL_BASE;?>add/mile" <?php if($url == '/add/mile') { echo 'class="current"'; } ?>  title=""><?php echo __('add_mile');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/mile" <?php if($url == '/manage/mile') { echo 'class="current"'; } ?> title="<?php echo __('manage_mile'); ?>"><?php echo __('manage_mile'); ?></a></li>
									</ul>
								</li>		*/?>	            
								<?php } ?>
								<?php if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='A') || $_SESSION['user_type'] =='C'|| $_SESSION['user_type'] =='M') { ?>
								<li class="<?php if($manage_taxi) { echo $manage_taxi; } ?>"><a href="#" title="" class="expand <?php if($manage_taxi == 'active') { echo 'subOpened';} ?>" <?php if($manage_taxi == 'active') { echo "id='current'"; } ?>><?php /* <i class="icon-taxi"></i>*/?><?php echo __('taximanagement');?> </a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>add/taxi" class="lastmenu <?php if($url == '/add/taxi') { echo 'current'; } ?>"  title="<?php echo __('add_taxi');?>"><?php echo __('add_taxi');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/taxi" class="lastmenu <?php if($url == '/manage/taxi') { echo 'current'; } ?>" title="<?php echo __('manage_taxi'); ?>"><?php echo __('manage_taxi'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/availabilitytaxi" class="lastmenu <?php if($action == 'availabilitytaxi') { echo 'current'; } ?>" title="<?php echo __('manage_availability_taxi'); ?>"><?php echo __('manage_availability_taxi'); ?></a></li>
										<!---- Service history ------->
										<li><a href="<?php echo URL_BASE;?>manage/taxi_service" class="lastmenu <?php if($url == '/manage/taxi_service') { echo 'current'; } ?>" title="<?php echo __('manage_taxi_service'); ?>"><?php echo __('manage_taxi_service'); ?></a></li>
										<!---- Service history ------->
									</ul>
								</li>
								<li class="<?php if($manage_driver) { echo $manage_driver; } ?>"><a href="#" title="" class="expand <?php if($manage_driver == 'active') { echo 'subOpened';} ?>" <?php if($manage_driver == 'active') { echo "id='current'"; } ?>><?php /* <i class="icon-user"></i>*/?><?php echo __('drivermanagement');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>add/driver" class="lastmenu <?php if($url == '/add/driver') { echo 'current'; } ?>"  title=""><?php echo __('add_driver');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/driver" class="lastmenu <?php if($url == '/manage/driver') { echo 'current'; } ?>" title="<?php echo __('manage_driver'); ?>"><?php echo __('manage_driver'); ?></a></li>

										<li><a href="<?php echo URL_BASE;?>manage/driver_shift_logs" class="lastmenu <?php if($url == '/manage/driver_shift_logs' || $search_url == '/manage/driver_shift_logs') { echo 'current'; } ?>" title="<?php echo __('driver_shift_logs'); ?>"><?php echo __('driver_shift_logs'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/driver_shift_logs_list" class="lastmenu <?php if($url == '/manage/driver_shift_logs_list' || $search_url == '/manage/driver_shift_logs_list') { echo 'current'; } ?>" title="<?php echo __('driver_shift_logs_list'); ?>"><?php echo __('driver_shift_logs_list'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/assigntaxi" class="lastmenu <?php if($url == '/manage/assigntaxi') { echo 'current'; } ?>" title="<?php echo __('manage_assigned_taxi'); ?>"><?php echo __('manage_assigned_taxi'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/availabilitydriver" class="lastmenu <?php if($action == 'availabilitydriver') { echo 'current'; } ?>" title="<?php echo __('manage_availability_driver'); ?>"><?php echo __('manage_availability_driver'); ?></a></li>
									<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='S'|| $_SESSION['user_type'] =='C'){ ?>
                                      <li><a href="<?php echo URL_BASE;?>manage/contacts" class="lastmenu <?php if($url == '/manage/contacts') { echo 'current'; }?>"   title=""><span><?php echo __('manage_contactus');?></span></a></li> 
                                <?php } ?>
									 <?php if(isset($_SESSION['user_type']) &&  ($_SESSION['user_type'] =='A') || ($_SESSION['user_type'] =='C')) { ?>
									
										<?php /*<li><a href="<?php echo URL_BASE;?>add/sendmessage" class="lastmenu <?php if($action == 'sendmessage') { echo 'current'; } ?>" title="<?php echo __('send_message'); ?>"><?php echo __('send_message'); ?></a></li><li><a href="<?php echo URL_BASE;?>manage/drivermessageslist" class="lastmenu <?php if($action == 'drivermessageslist') { echo 'current'; } ?>" title="<?php echo __('manage_messages'); ?>"><?php echo __('manage_messages'); ?></a></li>
										<?php } ?> */ }?>
									</ul>
								</li>
							   <!-- As Per Project, no need taxi assignment module -->
								<?php /* <li class="<?php if($manage_assigntaxi) { echo $manage_assigntaxi; } ?>"><a href="#" title="" class="expand <?php if($manage_assigntaxi == 'active') { echo 'subOpened';} ?>" <?php if($manage_assigntaxi == 'active') { echo "id='current'"; } ?>><?php ?><?php echo __('assign_taxi');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>add/assigntaxi" class="lastmenu <?php if($url == '/add/assigntaxi') { echo 'current'; } ?>"  title="<?php echo __('assign_taxi');?>"><?php echo __('assign_taxi');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/assigntaxi" class="lastmenu <?php if($url == '/manage/assigntaxi') { echo 'current'; } ?>" title="<?php echo __('manage_assigned_taxi'); ?>"><?php echo __('manage_assigned_taxi'); ?></a></li>
									</ul>
								</li>	 */ ?>
								 <?php }// }?>	            
									</ul>
								 </li>	<?php } ?>					 
								 <!-- CAr Setings End --->
							<?php /*  if($_SESSION['user_type'] =='A') { ?>
								<li class="<?php if($manage_package) { echo $manage_package; } ?>"><a href="#" title="" class="expand <?php if($manage_package == 'active') { echo 'subOpened';} ?>" <?php if($manage_package == 'active') { echo "id='current'"; } ?>><i class="icon-briefcase"></i><?php echo __('packages');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>add/package" class="lastmenu <?php if($url == '/add/package') { echo 'current'; } ?>"  title="<?php echo __('add_package');?>"><?php echo __('add_package');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/package" class="lastmenu <?php if($url == '/manage/package') { echo 'current'; } ?>" title="<?php echo __('manage_package'); ?>"><?php echo __('manage_package'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/packagereport" class="lastmenu <?php if($action == 'packagereport') { echo 'current'; } ?>" title="<?php echo __('upgrade_reports'); ?>"><?php echo __('upgrade_reports'); ?></a></li>
									</ul>
								</li>
								 <?php } */?> 
								 <!-- End -->						
								 <!-- Manage CMS --->
								  <?php if($_SESSION['user_type'] =='A') { // || $_SESSION['user_type'] =='C'?>
								<li class="<?php if($manage_content) { echo $manage_content; } ?>" style="display:none;"><a href="#" title="" class="expand <?php if($manage_content == 'active') { echo 'subOpened';} ?>" <?php if($manage_content == 'active') { echo "id='current'"; } ?>><i class="icon-book"></i><?php echo __('manage_cms');?></a>
									<ul class="inner_list">
										<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='S') { ?> 
										<li><a href="<?php echo URL_BASE;?>add/menu" class="lastmenu <?php if($url == '/add/menu') { echo 'current'; } ?>"  title="<?php echo __('add_menu');?>"><?php echo __('add_menu');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/menu" class="lastmenu <?php if($url == '/manage/menu') { echo 'current'; } ?>" title="<?php echo __('manage_menu'); ?>"> <?php echo __('manage_menu'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>add/contents" class="lastmenu <?php if($url == '/add/contents') { echo 'current'; } ?>" title="<?php echo __('add_content'); ?>"><?php echo __('add_content'); ?></a></li>
                                        <li><a href="<?php echo URL_BASE;?>manage/contents" class="lastmenu <?php if($url == '/manage/contents') { echo 'current'; } ?>" title="<?php echo __('manage_content'); ?>"><?php echo __('manage_content'); ?></a></li>
										<?php } else if($_SESSION['user_type'] =='C') { ?>
										<li><a href="<?php echo URL_BASE;?>manage/company_contents" class="lastmenu <?php if($action == 'company_contents') { echo 'current'; } ?>" title="<?php echo __('manage_content'); ?>"><?php echo __('manage_content'); ?></a></li>
										 <?php } ?>
									</ul>
								</li>
								<?php } ?>
								
								<?php /* if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='C') { ?>
								<li class="<?php if($manage_account_type) { echo $manage_account_type; } ?>"><a href="#" title="" class="expand <?php if($manage_account_type == 'active') { echo 'subOpened';} ?>" <?php if($manage_account_type == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('manage_account_type');?></a>
									<ul class="inner_list">
										<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='C') { ?> 
										<?php /* <li><a href="<?php echo URL_BASE;?>add/account_type" class="lastmenu <?php if($url == '/add/account_type') { echo 'current'; } ?>"  title="<?php echo __('add_account_type');?>"><?php echo __('add_account_type');?></a></li> * /?>
										<li><a href="<?php echo URL_BASE;?>manage/account_type" class="lastmenu <?php if($url == '/manage/account_type') { echo 'current'; } ?>" title="<?php echo __('manage_account_type'); ?>"> <?php echo __('manage_account_type'); ?></a></li>
										
										<?php } ?>										
									</ul>
								</li>
								<?php } */?>
								
								<!-- Manage CMS --->
								<!--- MANAGE  COUPON PACKAGE -->
								<?php  if($_SESSION['user_type'] =='A'  || $_SESSION['user_type'] =='O'  ) { ?>
									
									<li class="<?php if($manage_coupon_package) { echo $manage_coupon_package; } ?>"><a href="#" title="" class="expand <?php if($manage_coupon_package == 'active') { echo 'subOpened';} ?>" <?php if($manage_coupon_package == 'active') { echo "id='current'"; } ?>><i class="icon-briefcase"></i><?php echo __('coupon_packages');?></a>
									<ul class="inner_list">
										<?php if($_SESSION['user_type'] !='O' ) { ?>
										<li><a href="<?php echo URL_BASE;?>add/coupon_package" class="lastmenu <?php if($url == '/add/coupon_package') { echo 'current'; } ?>"  title="<?php echo __('add_coupon_package');?>"><?php echo __('add_coupon_package');?></a></li>
										<?php } ?>
										<li><a href="<?php echo URL_BASE;?>manage/coupon_package" class="lastmenu <?php if($url == '/manage/coupon_package') { echo 'current'; } ?>" title="<?php echo __('manage_coupon_package'); ?>"><?php echo __('manage_coupon_package'); ?></a></li>
									
									</ul>
									
								</li>
								<?php } ?>
								<!--- MANAGE  COUPON PACKAGE -->
								<!-- CORPORATE ACCOUNT -->
								
								<?php if($_SESSION['user_type'] =='A' ) { ?>
								<li class="<?php if($manage_corporate) { echo $manage_corporate; } ?>"><a href="#" title="" class="expand <?php if($manage_corporate == 'active') { echo 'subOpened';} ?>" <?php if($manage_corporate == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('manage_corporate');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>add/corporate" class="lastmenu <?php if($url == '/add/corporate') { echo 'current'; } ?>"  title=""><?php echo __('add_corporate');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/corporate" class="lastmenu <?php if($url == '/manage/corporate') { echo 'current'; } ?>" title="<?php echo __('manage_corporate'); ?>"><?php echo __('manage_corporate'); ?></a></li>
										
									</ul>
								</li>
								<?php } ?>

								<?php if($_SESSION['user_type'] =='A' ) { ?>
								<!-- <li class="<?php if($manage_corporate_group) { echo $manage_corporate_group; } ?>"><a href="#" title="" class="expand <?php if($manage_corporate_group == 'active') { echo 'subOpened';} ?>" <?php if($manage_corporate_group == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('manage_corporate_group');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>corporategroup/add" class="lastmenu <?php if($url == '/corporategroup/add') { echo 'current'; } ?>"  title=""><?php echo __('add_corporate_group');?></a></li>
										<li><a href="<?php echo URL_BASE;?>corporategroup/manage" class="lastmenu <?php if($url == '/corporategroup/manage') { echo 'current'; } ?>" title="<?php echo __('manage_corporate_group'); ?>"><?php echo __('manage_corporate_group'); ?></a></li>
										
									</ul>
								</li> -->
								<?php } ?>
								<!-- CORPORATE ACCOUNT -->
								
								<!-- ZONE -->
								<?php if($_SESSION['user_type'] =='A' ) { ?>
								<li class="<?php if($manage_zone) { echo $manage_zone; } ?>"><a href="#" title="" class="expand <?php if($manage_zone == 'active') { echo 'subOpened';} ?>" <?php if($manage_zone == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('manage_zone');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>add/zone" class="lastmenu <?php if($url == '/add/zone') { echo 'current'; } ?>"  title=""><?php echo __('add_zone');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/zone" class="lastmenu <?php if($url == '/manage/zone') { echo 'current'; } ?>" title="<?php echo __('manage_zone'); ?>"><?php echo __('manage_zone'); ?></a></li>
										<li>
  <a href="<?php echo URL_BASE; ?>airportzonefare/add"
     class="lastmenu <?php if ($url == '/airportzonefare/add') echo 'current'; ?>">
     <?php echo __('add_airport_zone_fare'); ?>
  </a>
</li>

<li>
  <a href="<?php echo URL_BASE; ?>airportzonefare/manage"
     class="lastmenu <?php if ($url == '/airportzonefare/manage') echo 'current'; ?>">
     <?php echo __('manage_airport_zone_fare'); ?>
  </a>
</li>
<li>
<a href="<?php echo URL_BASE; ?>zonefare/add"
     class="lastmenu <?php if ($url == '/zonefare/add') echo 'current'; ?>">
     <?php echo __('add_zone_fare'); ?>
  </a>
</li>

<li>
  <a href="<?php echo URL_BASE; ?>zonefare/manage"
     class="lastmenu <?php if ($url == '/zonefare/manage') echo 'current'; ?>">
     <?php echo __('manage_zone_fare'); ?>
  </a>
</li>

 

										
									</ul>
								</li>
								<?php } ?>
								<!-- ZONE -->
								
								<!-- Promo Code Management -->
								<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='O'  ) { ?>
								<li class="<?php if($manage_promo_account) { echo $manage_promo_account; } ?>"><a href="#" title="" class="expand <?php if($manage_promo_account == 'active') { echo 'subOpened';} ?>" <?php if($manage_promo_account == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('manage_promo_account');?></a>
									<ul class="inner_list">
										<?php if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] =='C' || $_SESSION['user_type'] =='O') { ?> 
								   <li><a href="<?php echo URL_BASE;?>manageusers/passengerspromo" class="lastmenu <?php if($url == '/manageusers/passengerspromo') { echo 'current'; } ?>" title="<?php echo __('passengerspromo'); ?>"><?php echo __('passengerspromo'); ?></a></li>

								   <!-- Sasi -->
								   <li><a href="<?php echo URL_BASE;?>manageusers/corporate_promocode" class="lastmenu <?php if($url == '/manageusers/corporate_promocode') { echo 'current'; } ?>" title="<?php echo __('add_corporate_promocode'); ?>"><?php echo __('add_corporate_promocode'); ?></a></li>

								   <li><a href="<?php echo URL_BASE;?>manage/corporate_promocode" class="lastmenu <?php if($url == '/manage/corporate_promocode') { echo 'current'; } ?>" title="<?php echo __('manage_corporate_promocode'); ?>"><?php echo __('manage_corporate_promocode'); ?></a></li>
								   
										<li><a href="<?php echo URL_BASE;?>manage/promocode" class="lastmenu <?php if($url == '/manage/promocode') { echo 'current'; } ?> " title="<?php echo __('promocode_list'); ?>"><?php echo __('promocode_list'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/promocode_report" class="lastmenu <?php if($url == '/manage/promocode_report') { echo 'current'; } ?> " title="<?php echo __('promocode_list'); ?>"><?php echo __('promocode_report'); ?></a></li>
											<?php } ?>										
									</ul>
								</li>
								<?php }  ?>
								<!-- Promo Code Management -->
								
								<!-- Admin dispatcher access -->
								<?php if($_SESSION['user_type'] =='A' ) { ?>
								<li class="<?php if($manage_admin_dispatcher) { echo $manage_admin_dispatcher; } ?>"><a href="#" title="" class="expand <?php if($manage_admin_dispatcher == 'active') { echo 'subOpened';} ?>" <?php if($manage_admin_dispatcher == 'active') { echo "id='current'"; } ?>><i class="icon-lock"></i><?php echo __('admin_dispatcher_access');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>manage/activate_promocode" class="lastmenu <?php if($url == '/manage/activate_promocode' || $action == 'activate_promocode') { echo 'current'; } ?>" title="<?php echo __('activate_promocode'); ?>"><?php echo __('activate_promocode'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/update_new_number" class="lastmenu <?php if($url == '/manage/update_new_number' || $action == 'update_new_number') { echo 'current'; } ?>" title="<?php echo __('update_new_number'); ?>"><?php echo __('update_new_number'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/delete_user_card" class="lastmenu <?php if($url == '/manage/delete_user_card' || $action == 'delete_user_card') { echo 'current'; } ?>" title="<?php echo __('delete_user_card'); ?>"><?php echo __('delete_user_card'); ?></a></li>
									</ul>
								</li>
								<?php } ?>
								<!-- Admin dispatcher access -->
								
								<!-- User management -->
								<?php if($_SESSION['user_type'] =='A' )/*|| $_SESSION['user_type'] =='S' */ { ?>
                                                        
                                                               <li class="<?php if($manage_users) { echo $manage_users; } ?>"><a href="#" title="" class="expand <?php if($manage_users == 'active') { echo 'subOpened';} ?>" <?php if($manage_users == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('manage_passengers');?></a>
									<ul class="inner_list">
									<li><a href="<?php echo URL_BASE;?>corporate/view_group" class="lastmenu <?php if($url == '/corporate/view_group') { echo 'current'; } ?>" title="<?php echo __('corporate_group'); ?>"> <?php echo __('corporate_group'); ?> </a></li>
										<li><a href="<?php echo URL_BASE;?>manageusers/passengers" class="lastmenu <?php if($url == '/manageusers/passengers') { echo 'current'; } ?>" title="<?php echo __('menu_manage_passengers'); ?>"> <?php echo __('menu_manage_passengers'); ?> </a></li>
										<li><a href="<?php echo URL_BASE;?>manage/wallet_logs" class="lastmenu <?php if($url == '/manage/wallet_logs' || $search_url == '/manage/wallet_logs') { echo 'current'; } ?>" title="<?php echo __('passenger_wallet_logs'); ?>"> <?php echo __('passenger_wallet_logs'); ?> </a></li>
										
	<!-- Sasi  -->
                                        
 <li><a href="<?php echo URL_BASE;?>manage/update_with_excel" class="lastmenu <?php if($url == '/manage/update_with_excel') { echo 'current'; } ?>" title="<?php echo __('update_with_excel'); ?>"> <?php echo __('update_with_excel'); ?> </a></li>

       <!-- End  -->
										
										
										<?php if(GIFT_CARD_ENABLE == 1) { ?>
										<li><a href="<?php echo URL_BASE;?>manage/gift_card_logs" class="lastmenu <?php if($url == '/manage/gift_card_logs' || $search_url == '/manage/gift_card_logs') { echo 'current'; } ?>" title="<?php echo __('gift_card_logs'); ?>"> <?php echo __('gift_card_logs'); ?> </a></li>
										<?php } ?>
										<li><a href="<?php echo URL_BASE;?>manage/vip_payment_invoice" class="lastmenu <?php if($url == '/manage/vip_payment_invoice') { echo 'current'; } ?>" title="<?php echo __('vip_payment_invoice'); ?>"> <?php echo __('vip_payment_invoice'); ?> </a></li>
										<li><a href="<?php echo URL_BASE;?>manage/normal_payment_invoice" class="lastmenu <?php if($url == '/manage/normal_payment_invoice') { echo 'current'; } ?>" title="<?php echo __('normal_payment_invoice'); ?>"> <?php echo __('normal_payment_invoice'); ?> </a></li>
                                                                         <?php /*    <li><a href="<?php echo URL_BASE;?>manageusers/index" class="lastmenu <?php if($url == '/manageusers/index') { echo 'current'; } ?>"  title="<?php echo __('Users List');?>"><?php echo __('Users List');?></a></li> 
                                                                            <li><a href="<?php echo URL_BASE;?>manageusers/passengers" class="lastmenu <?php if($url == '/manageusers/passengers') { echo 'current'; } ?>" title="<?php echo __('menu_manage_passengers'); ?>"><?php echo __('menu_manage_passengers'); ?></a></li>
										<?php /* if(($_SESSION['company_id'] !='37') && ($_SESSION['company_id'] != '194') && ($_SESSION['company_id'] != '162') && ($_SESSION['company_id'] != '122')){?> */?>
                                     
										

									</ul>
								</li>
								<?php } ?> 
                                <?php if($_SESSION['user_type'] =='C' )/*|| $_SESSION['user_type'] =='S' */ { ?>
                                <li class="<?php if($manage_users) { echo $manage_users; } ?>"><a href="#" title="" class="expand <?php if($manage_users == 'active') { echo 'subOpened';} ?>" <?php if($manage_users == 'active') { echo "id='current'"; } ?>><i class="icon-users"></i><?php echo __('user_management');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>company/passengers" class="lastmenu <?php if($action == 'passengers') { echo 'current'; } ?>"  title=""><?php echo __('menu_manage_passengers');?></a></li>
										<?php if($_SESSION['company_id'] != 37 && $_SESSION['company_id'] != 194 && $_SESSION['company_id'] != 162) { ?>
                                        <li><a href="<?php echo URL_BASE;?>manageusers/passengerspromo" class="lastmenu" <?php if($url == '/manageusers/passengerspromo') { echo 'class="current"'; } ?> title="<?php echo __('passengerspromo'); ?>"> <?php echo __('passengerspromo'); ?> </a></li>
										<li><a href="<?php echo URL_BASE;?>manage/promocode" class="lastmenu" <?php if($url == '/manage/promocode') { echo 'class="current"'; } ?> title="<?php echo __('promocode_list'); ?>"> <?php echo __('promocode_list'); ?> </a></li>
										<?php } ?>
									</ul>
								</li>
								<?php } ?> 
								<!---- End --->
								<!-- Rating management -->
								<?php if($_SESSION['user_type']!='S' && $_SESSION['user_type']!='O'){ ?>	
                                                                <li class="<?php if($manage_driver_ratings) { echo $manage_driver_ratings; } ?>">
                                                                <a href="#" title="" class="expand <?php if($manage_driver_ratings == 'active') { echo 'subOpened';} ?>" <?php if($manage_driver_ratings == 'active') { echo "id='current'"; } ?>><i class="icon-heart"></i><?php echo __('ratings');?></a>
							
																<ul class="inner_list">
																	<!-- Start integrated rating management -->
																	<li><a href="<?php echo URL_BASE;?>add/ratings" class="lastmenu <?php if($url == '/add/ratings') { echo 'current'; } ?>"  title=""> <?php echo __('add_ratings');?></a></li>
																	<li><a href="<?php echo URL_BASE;?>manage/ratings" class="lastmenu <?php if($url == '/manage/ratings') { echo 'current'; } ?>"  title=""> <?php echo __('manage_ratings');?></a></li>
																	<!-- End integrated rating management -->

																	<li><a href="<?php echo URL_BASE;?>manage/ratingdrivers" class="lastmenu <?php if($action == 'ratingdrivers') { echo 'current'; } ?>"  title=""> <?php echo __('manage_rating_taxi');?></a></li>
																	<li><a href="<?php echo URL_BASE;?>manage/ratingpassengers" class="lastmenu <?php if($action == 'ratingpassengers') { echo 'current'; } ?>"  title=""> <?php echo __('ratingpassengers');?></a></li>
																	<li><a href="<?php echo URL_BASE;?>manage/trips_ratings_drivers" class="lastmenu <?php if($action == 'trips_ratings_drivers') { echo 'current'; } ?>"  title=""> <?php echo __('trip_rating');?></a></li>
																</ul>								</li>	  <?php  }?>
								 <!-- End -->
								 
								 <!-- Tramactions -->
								<?php if($_SESSION['user_type'] =='A'){ ?>
								<li class="<?php if($manage_transaction) { echo $manage_transaction; } ?>"><a href="#" title="" class="expand <?php if($manage_transaction == 'active') { echo 'subOpened';} ?>" <?php if($manage_transaction == 'active') { echo "id='current'"; } ?>><i class="icon-money"></i><?php echo __('reports');?></a>
									<ul class="inner_list">
										<?php /*<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/all/" class="lastmenu <?php if($url == '/transaction/admintransaction/all/' || $search_url == '/transaction/admintransaction_list/all/' ) { echo 'current'; } ?>"  title=""><?php echo __('all_transaction_log');?></a></li>*/ ?>
										<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/success/" class="lastmenu <?php if($url == '/transaction/admintransaction/success/' || $search_url == '/transaction/admintransaction_list/success/' ) { echo 'current'; } ?>" title="<?php echo __('success_transaction_log'); ?>"><?php echo __('success_transaction_log'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/cancelled/" class="lastmenu <?php if($url == '/transaction/admintransaction/cancelled/' || $search_url == '/transaction/admintransaction_list/cancelled/') { echo 'current'; } ?>" title="<?php echo __('cancelled_transaction_log'); ?>"><?php echo __('cancelled_transaction_log'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/upcoming/" class="lastmenu <?php if($url == '/transaction/admintransaction/upcoming/' || $search_url == '/transaction/admintransaction_list/upcoming/') { echo 'current'; } ?>" title="<?php echo __('upcoming_transaction_log'); ?>"><?php echo __('upcoming_transaction_log'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/inprogress/" class="lastmenu <?php if($url == '/transaction/admintransaction/inprogress/' || $search_url == '/transaction/admintransaction_list/inprogress/') { echo 'current'; } ?>" title="<?php echo __('inprogress_transaction_log'); ?>"><?php echo __('inprogress_transaction_log'); ?></a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/missed/" class="lastmenu <?php if($url == '/transaction/admintransaction/missed/' || $search_url == '/transaction/admintransaction_list/missed/') { echo 'current'; } ?>" title="<?php echo __('missed_trip_log'); ?>"><?php echo __('missed_trip_log'); ?></a></li>										
										<li><a href="<?php echo URL_BASE;?>transaction/invoice/" class="lastmenu <?php if($url == '/transaction/invoice/' || $search_url == '/transaction/invoice/') { echo 'current'; } ?>" title="<?php echo __('schedule_inv'); ?>"><?php echo __('schedule_inv'); ?></a></li>

										<li><a href="<?php echo URL_BASE;?>transaction/driver_sales_report/" class="lastmenu <?php if($url == '/transaction/driver_sales_report/' || $search_url == '/transaction/driver_sales_report/') { echo 'current'; } ?>" title="<?php echo __('driver_sales_report'); ?>"><?php echo __('driver_sales_report'); ?></a></li>

										<li><a href="<?php echo URL_BASE;?>transaction/limo_sales_report/" class="lastmenu <?php if($url == '/transaction/limo_sales_report/' || $search_url == '/transaction/limo_sales_report/') { echo 'current'; } ?>" title="<?php echo __('limo_sales_report'); ?>"><?php echo __('limo_sales_report'); ?></a></li>


										<li><a href="<?php echo URL_BASE;?>transaction/daily_sales_report/" class="lastmenu <?php if($url == '/transaction/daily_sales_report/' || $search_url == '/transaction/daily_sales_report/') { echo 'current'; } ?>" title="<?php echo __('daily_sales_report'); ?>"><?php echo __('daily_sales_report'); ?></a></li>

										<!-- Sasidharan Nov 17 2022 -->
										<li><a href="<?php echo URL_BASE;?>manage/corporate_trips/" class="lastmenu <?php if($url == '/manage/corporate_trips' || $search_url == '/manage/corporate_trips/' || $action == "corporate_trips") { echo 'current'; } ?>" title="<?php echo __('corporate_trips'); ?>"><?php echo __('corporate_trips'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>transaction/consolidated_driver_report/" class="lastmenu <?php if($url == '/transaction/consolidated_driver_report/' || $search_url == '/transaction/consolidated_driver_report/') { echo 'current'; } ?>" title="<?php echo __('consolidated_driver_report'); ?>"><?php echo __('consolidated_driver_report'); ?></a></li>
										<?php /*<li><a href="<?php echo URL_BASE;?>transaction/daily_sales_report/" class="lastmenu <?php if($url == '/transaction/daily_sales_report/' || $search_url == '/transaction/daily_sales_report/') { echo 'current'; } ?>" title="<?php echo __('daily_sales_report'); ?>"><?php echo __('daily_sales_report'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>transaction/consolidated_driver_report/" class="lastmenu <?php if($url == '/transaction/consolidated_driver_report/' || $search_url == '/transaction/consolidated_driver_report/') { echo 'current'; } ?>" title="<?php echo __('consolidated_driver_report'); ?>"><?php echo __('consolidated_driver_report'); ?></a></li> */?>

										<li><a href="<?php echo URL_BASE;?>manage/wallet_transactions" class="lastmenu <?php if($url == '/manage/wallet_transactions' || $search_url == '/manage/wallet_transactions/') { echo 'current'; } ?>" title="<?php echo __('wallet_transactions'); ?>"><?php echo __('wallet_sales'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>manage/customer_wallet_transactions" class="lastmenu <?php if($url == '/manage/customer_wallet_transactions/' || $search_url == '/manage/customer_wallet_transactions') { echo 'current'; } ?>" title="<?php echo __('customer_transactions_list'); ?>"><?php echo __('customer_transactions_list'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>manage/pending_customer_transactions" class="lastmenu <?php if($url == '/manage/pending_customer_transactions/' || $search_url == '/manage/pending_customer_transactions') { echo 'current'; } ?>" title="<?php echo __('pending_customers_report'); ?>"><?php echo __('pending_customers_report'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>manage/lost_customer_report" class="lastmenu <?php if($url == '/manage/lost_customer_report/' || $search_url == '/manage/lost_customer_report') { echo 'current'; } ?>" title="<?php echo __('lost_customer_report'); ?>"><?php echo __('lost_customer_report'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>manage/customer_accounts_report" class="lastmenu <?php if($url == '/manage/customer_accounts_report/' || $search_url == '/manage/customer_accounts_report' || $url == '/manage/customer_accounts_detail/' || $search_url == '/manage/customer_accounts_detail') { echo 'current'; } ?>" title="<?php echo __('customer_accounts_report'); ?>"><?php echo __('customer_accounts_report'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>manage/fleet_sales_report" class="lastmenu <?php if($url == '/manage/fleet_sales_report/' || $search_url == '/manage/fleet_sales_report') { echo 'current'; } ?>" title="<?php echo __('fleet_sales_report'); ?>"><?php echo __('fleet_sales_report'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>manage/pending_customer_trips" class="lastmenu <?php if($url == '/manage/pending_customer_trips/' || $search_url == '/manage/pending_customer_trips') { echo 'current'; } ?>" title="<?php echo __('pending_customer_trips'); ?>"><?php echo __('pending_customer_trips'); ?></a></li>
										
										<li><a href="<?php echo URL_BASE;?>transaction/sales_report/" class="lastmenu <?php if($url == '/transaction/sales_report/' || $search_url == '/transaction/sales_report/') { echo 'current'; } ?>" title="<?php echo __('sales_report'); ?>"><?php echo __('sales_report'); ?></a></li>

										<!-- Sasidharan June 15 2023 -->
										<li><a href="<?php echo URL_BASE;?>manage/promocode_usage_report/" class="lastmenu <?php if($url == '/manage/promocode_usage_report/' || $search_url == '/manage/promocode_usage_report/') { echo 'current'; } ?>" title="<?php echo __('promocode_usage_report'); ?>"><?php echo __('promocode_usage_report'); ?></a></li>

										<li><a href="<?php echo URL_BASE;?>transaction/sales_report_daily/" class="lastmenu <?php if($url == '/transaction/sales_report_daily/' || $search_url == '/transaction/sales_report_daily/') { echo 'current'; } ?>" title="<?php echo __('sales_report_daily'); ?>"><?php echo __('sales_report_daily'); ?></a></li>
										
										<?php if($_SESSION['userid'] == 1){ ?>
										<li><a href="<?php echo URL_BASE;?>transaction/trips_analytics" class="lastmenu <?php if($url == '/transaction/trips_analytics/' || $search_url == '/transaction/trips_analytics' ||  $search_url == '/transaction/trips_analytics') { echo 'current'; } ?>" title="<?php echo __('trip_analytics'); ?>"><?php echo __('trip_analytics'); ?></a></li>


										<li><a href="<?php echo URL_BASE;?>manage/dispatcher_performance" class="lastmenu <?php if($url == '/manage/dispatcher_performance/' || $search_url == '/manage/dispatcher_performance' ||  $search_url == '/manage/view_dispatcher_perform') { echo 'current'; } ?>" title="<?php echo __('dispatcher_performance'); ?>"><?php echo __('dispatcher_performance'); ?></a></li>

										<?php } ?>


										<?php /*
										<li><a href="<?php echo URL_BASE;?>transaction/admintransaction/rejected/" class="lastmenu <?php if($url == '/transaction/admintransaction/rejected/' || $search_url == '/transaction/admintransaction_list/rejected/' ) { echo 'current'; } ?>" title="<?php echo __('rejected_trip_log'); ?>"><?php echo __('rejected_trip_log'); ?></a></li>*/ ?>
										<?php /* <li><a href="<?php echo URL_BASE;?>transaction/settlement_list" class="lastmenu <?php if($url == '/transaction/settlement_list') { echo 'current'; } ?>" title="<?php echo __('braintree_settlemant'); ?>"><?php echo __('braintree_settlemant'); ?></a></li> */ ?>

									</ul>
								</li>
								<?php } ?>						 
								<?php if($_SESSION['user_type'] =='C'){ ?>
								
								<li class="<?php if($manage_transaction) { echo $manage_transaction; } ?>"><a href="#" title="" class="expand <?php if($manage_transaction == 'active') { echo 'subOpened';} ?>" <?php if($manage_transaction == 'active') { echo "id='current'"; } ?>><i class="icon-money"></i><?php echo __('reports');?></a>
								   <ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>transaction/companytransaction/all/" class="lastmenu <?php if($url == '/transaction/companytransaction/all/'  || $search_url == '/transaction/companytransaction_list/all/') { echo 'current'; } ?>"  title=""> <?php echo __('all_transaction_log');?> </a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/companytransaction/success/" class="lastmenu <?php if($url == '/transaction/companytransaction/success/'  || $search_url == '/transaction/companytransaction_list/success/') { echo 'current'; } ?>" title="<?php echo __('success_transaction_log'); ?>"> <?php echo __('success_transaction_log'); ?> </a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/companytransaction/cancelled/" class="lastmenu <?php if($url == '/transaction/companytransaction/cancelled/'  || $search_url == '/transaction/companytransaction_list/cancelled/') { echo 'current'; } ?>" title="<?php echo __('cancelled_transaction_log'); ?>"> <?php echo __('cancelled_transaction_log'); ?> </a></li>
										<?php /*<li><a href="<?php echo URL_BASE;?>transaction/companytransaction/rejected/" class="lastmenu <?php if($url == '/transaction/companytransaction/rejected/'  || $search_url == '/transaction/companytransaction_list/rejected/') { echo 'current'; } ?>" title="<?php echo __('rejected_trip_log'); ?>"> <?php echo __('rejected_trip_log'); ?> </a></li>
										<?php /* <li><a href="<?php echo URL_BASE;?>transaction/settlement_list" class="lastmenu <?php if($url == '/transaction/settlement_list') { echo 'current'; } ?>" title="<?php echo __('braintree_settlemant'); ?>"><?php echo __('braintree_settlemant'); ?></a></li> */ ?>
									</ul>
								</li>
								<?php } ?>	
								
											 
								<?php if($_SESSION['user_type'] =='M'){ ?>
								<li class="<?php if($manage_users) { echo $manage_users; } ?>"><a href="<?php echo URL_BASE;?>company/passengers" title="" class=" <?php if($manage_users == 'active') { echo 'subOpened';} ?>" <?php if($manage_users == 'active') { echo "id='current'"; } ?>><i class="icon-reorder"></i><span><?php echo __('menu_manage_passengers');?></span></a>
								  <?php /* ?>
								   <ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>company/passengers" class="lastmenu <?php if($url == '/company/passengers') { echo 'current'; } ?>"  title=""> <?php echo __('menu_manage_passengers');?> </a></li>
									</ul>
									<?php */ ?>
								</li>
								<li class="<?php if($manage_transaction) { echo $manage_transaction; } ?>">
								<a href="#" title="" class="expand <?php if($manage_transaction == 'active') { echo 'subOpened';} ?>" <?php if($manage_transaction == 'active') { echo "id='current'"; } ?>><i class="icon-money"></i><span><?php echo __('reports');?></span></a>
								   <ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>transaction/managertransaction/all/" class="lastmenu <?php if($url == '/transaction/managertransaction/all/' || $search_url == '/transaction/managertransaction_list/all/') { echo 'current'; } ?>"  title=""><?php echo __('all_transaction_log');?> </a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/managertransaction/success/" class="lastmenu <?php if($url == '/transaction/managertransaction/success/' || $search_url == '/transaction/managertransaction_list/success/') { echo 'current'; } ?>" title="<?php echo __('success_transaction_log'); ?>"> <?php echo __('success_transaction_log'); ?> </a></li>
										<li><a href="<?php echo URL_BASE;?>transaction/managertransaction/cancelled/" class="lastmenu <?php if($url == '/transaction/managertransaction/cancelled/' || $search_url == '/transaction/managertransaction_list/cancelled/') { echo 'current'; } ?>" title="<?php echo __('cancelled_transaction_log'); ?>"> <?php echo __('cancelled_transaction_log'); ?> </a></li>
										<?php /*<li><a href="<?php echo URL_BASE;?>transaction/managertransaction/rejected/" class="lastmenu <?php if($url == '/transaction/managertransaction/rejected/' || $search_url == '/transaction/managertransaction_list/rejected/') { echo 'current'; } ?>" title="<?php echo __('rejected_trip_log'); ?>"> <?php echo __('rejected_trip_log'); ?> </a></li>
										<?php /*<li><a href="<?php echo URL_BASE;?>transaction/settlement_list" class="lastmenu <?php if($url == '/transaction/settlement_list') { echo 'current'; } ?>" title="<?php echo __('braintree_settlemant'); ?>"><?php echo __('braintree_settlemant'); ?></a></li> */ ?>
									</ul>
								</li>
								<?php } ?>
								<!--- End ----------->
								<!-- Account Report -->
								<?php  if($_SESSION['user_type'] =='A' )/*|| $_SESSION['user_type'] == 'S'*/{ ?>
								<li style="display:none;" class="<?php if($account_report) { echo $account_report; } ?>"><a href="#" title="" class="expand <?php if($account_report == 'active') { echo 'subOpened';} ?>" <?php if($account_report == 'active') { echo "id='current'"; } ?>><i class="icon-bar-chart"></i><?php echo __('account_report');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>admin/account_report/" class="lastmenu <?php if($action == 'account_report') { echo 'current'; } ?>"  title="<?php echo __('account_report');?>"> <?php echo __('account_report');?> </a></li>
										<?php /* <li><a href="<?php echo URL_BASE;?>admin/saas_report/" class="lastmenu <?php if($action == 'saas_report') { echo 'current'; } ?>"  title="<?php echo __('saas_report');?>"> <?php echo __('saas_report');?> </a></li> */ ?>
										<!-- <li><a href="<?php echo URL_BASE;?>admin/active_driver_report/" <?php //if($action == 'active_driver_report') { echo 'class="current"'; } ?>  title=""><?php //echo __('active_driver_report');?></a></li>
										<li><a href="<?php echo URL_BASE;?>admin/calendarwise_report/" <?php //if($action == 'calendarwise_report') { echo 'class="current"'; } ?>  title=""><?php //echo __('calendarwise_report');?></a></li> -->
										
									</ul>
									<?php /* if(($_SESSION['user_type'] =='M')) { ?>
											<li class="recent_activity" >
												<a href="javascript:;" title="Recent Activity"><i class="icon-reorder"></i>Recent Activity</a>
												<ul id="log_content">
												</ul>
											</li>
										<?php } */?>
								</li>
								<?php }  ?>
								<!-- End -->

						<!-- Account Report -->
								<?php  /* if($_SESSION['user_type'] =='A' || $_SESSION['user_type'] == 'S'){ ?>
								<li class="<?php if($moderator) { echo $moderator; } ?>"><a href="#" title="" class="expand <?php if($moderator == 'active') { echo 'subOpened';} ?>" <?php if($moderator == 'active') { echo "id='current'"; } ?>><i class="icon-tasks"></i><?php echo __('moderator_login');?></a>
									<ul class="inner_list">
                                                                            <li><a href="<?php echo URL_BASE;?>add/moderator/" class="lastmenu <?php if($action == 'moderator') { echo 'current'; } ?>"  title="<?php echo __('moderator_login');?>"> <?php echo __('moderator_login');?> </a></li>																				
									</ul>
									
									
								</li>
								<li class="<?php if($create_login) { echo $create_login; } ?>"><a href="#" title="" class="expand <?php if($create_login == 'active') { echo 'subOpened';} ?>" <?php if($create_login == 'active') { echo "id='current'"; } ?>><i class="icon-desktop"></i><?php echo __('Create a Login');?></a>
								   <ul>
										<li><a href="<?php echo URL_BASE;?>add/create_login/" class="lastmenu <?php if($url == '/add/create_login/'  || $search_url == '/add/create_login/') { echo 'current'; } ?>"  title=""><?php echo __('create_login');?></a></li>
										
									</ul>
								</li>	
								<?php } */  ?>
<li class="<?php if($admin_pnotification) { echo $admin_pnotification; } ?>"><a href="#" title="" class="expand <?php if($admin_pnotification == 'active') { echo 'subOpened';} ?>" <?php if($admin_pnotification == 'active') { echo "id='current'"; } ?>><i class="icon-desktop"></i><?php echo __('manage_PN');?></a>
								   <ul>
										<?php /*<li><a href="<?php echo URL_BASE;?>manageusers/admin_pnotification/" class="lastmenu <?php if($url == '/manageusers/admin_pnotification/'  || $search_url == '/manageusers/admin_pnotification/') { echo 'current'; } ?>"  title=""><?php echo __('send_PN');?></a></li>*/ ?>
										<li><a href="<?php echo URL_BASE;?>manage/admin_pnotification/" class="lastmenu <?php if($url == '/manage/admin_pnotification/'  || $search_url == '/manage/admin_pnotification/') { echo 'current'; } ?>"  title=""><?php echo __('PN_list');?></a></li>
									<?php /*<li><a href="<?php echo URL_BASE;?>manageusers/sent_pnotification/" class="lastmenu <?php if($url == '/manageusers/sent_pnotification/'  || $search_url == '/manageusers/sent_pnotification/') { echo 'current'; } ?>"  title=""><?php echo __('sent_push');?></a></li> */ ?>
										<li><a href="<?php echo URL_BASE;?>manageusers/sent_pnotification/" class="lastmenu <?php if($url == '/manageusers/sent_pnotification/'  || $search_url == '/manageusers/sent_pnotification/') { echo 'current'; } ?>"  title=""><?php echo __('sent_push');?></a></li>

										<!-- // 07 Aug 2020 -->
										<li><a href="<?php echo URL_BASE;?>manage/admin_notification/" class="lastmenu <?php if($url == '/manage/admin_notification/'  || $search_url == '/manage/admin_notification/') { echo 'current'; } ?>"  title=""><?php echo __('Notifications List');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/send_notification/" class="lastmenu <?php if($url == '/manage/send_notification/'  || $search_url == '/manage/send_notification/') { echo 'current'; } ?>"  title=""><?php echo __('Send Notification');?></a></li>
										<!-- // 07 Aug 2020 -->

										<!-- // 29 Apr 2025 -->
										<li><a href="<?php echo URL_BASE;?>manage/promotion_push_notification/" class="lastmenu <?php if($url == '/manage/promotion_push_notification/'  || $search_url == '/manage/promotion_push_notification/') { echo 'current'; } ?>"  title=""><?php echo __('Manage Promotion Push Notification');?></a></li>
										<li><a href="<?php echo URL_BASE;?>add/promotion_push_notification/" class="lastmenu <?php if($url == '/add/promotion_push_notification/'  || $search_url == '/add/promotion_push_notification/') { echo 'current'; } ?>"  title=""><?php echo __('Add Promotion Push Notification');?></a></li>

										
									</ul>
								</li>

								<li class="<?php if($admin_carrer) { echo $admin_carrer; } ?>"><a href="#" title="" class="expand <?php if($admin_carrer == 'active') { echo 'subOpened';} ?>" <?php if($admin_carrer == 'active') { echo "id='current'"; } ?>><i class="icon-briefcase"></i><?php echo __('manage_careers');?></a>
								   <ul>
										<li><a href="<?php echo URL_BASE;?>manage/add_careers/" class="lastmenu <?php if($url == '/manage/add_careers/') { echo 'current'; } ?>"  title=""><?php echo __('add_careers');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/edit_careers/" class="lastmenu <?php if($url == '/manage/edit_careers/'  || $search_url == '/manage/careers/') { echo 'current'; } ?>"  title=""><?php echo __('manage_careers');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/careers_request/" class="lastmenu <?php if($search_url == '/manage/careers_request/') { echo 'current'; } ?>"  title=""><?php echo __('manage_careers_req');?></a></li>
										
									</ul>
								</li>

								<li class="<?php if($manage_testimonial) { echo $manage_testimonial; } ?>"><a href="#" title="" class="expand <?php if($manage_testimonial == 'active') { echo 'subOpened';} ?>" <?php if($manage_testimonial == 'active') { echo "id='current'"; } ?>><i class="icon-cog"></i><?php echo __('manage_web_pages');?></a>
								   <ul>
										<li><a href="<?php echo URL_BASE;?>add/testimonial" class="lastmenu <?php if($url == '/add/testimonial') { echo 'current'; } ?>"  title=""><?php echo __('add_testimonial');?></a></li>										
										<li><a href="<?php echo URL_BASE;?>manage/testimonial" class="lastmenu <?php if($search_url == '/manage/testimonial') { echo 'current'; } ?>"  title=""><?php echo __('manage_testimonial');?></a></li>

										<li><a href="<?php echo URL_BASE;?>manage/website_content" class="lastmenu <?php if($search_url == '/manage/website_content') { echo 'current'; } ?>"  title=""><?php echo __('manage_website_content');?></a></li>
										<li><a href="<?php echo URL_BASE;?>manage/website_certificate" class="lastmenu <?php if($search_url == '/manage/website_certificate' || $search_url == '/manage/edit_website_certificates/') { echo 'current'; } ?>"  title=""><?php echo __('manage_website_certificate');?></a></li>
									</ul>
								</li>

					<!-- Account Report -->
								<?php  if($_SESSION['user_type'] =='C'){ ?>
								<li class="<?php if($account_report) { echo $account_report; } ?>"><a href="#" title="" class="expand <?php if($account_report == 'active') { echo 'subOpened';} ?>" <?php if($account_report == 'active') { echo "id='current'"; } ?>><i class="icon-bar-chart"></i><?php echo __('account_report');?></a>
									<ul class="inner_list">
										<li><a href="<?php echo URL_BASE;?>company/account_reports/" class="lastmenu <?php if($action == 'account_reports') { echo 'current'; } ?>"  title=""> <?php echo __('account_report');?> </a></li>		
									</ul>
									
								</li>
								<?php }  ?>
								
									
								<!-- End -->						
							   </ul>
							   
									   
							
					
							<?php /*if($_SESSION['user_type'] =='A'){ ?>      	
								<li <?php if($manage_fundrequest) { echo $manage_fundrequest; } ?>>   
										<div class="menu_lft"></div>
										 <a href="#" title="" class="expand <?php if($manage_fundrequest == 'active') { echo 'subOpened';} ?>" <?php if($manage_fundrequest == 'active') { echo "id='current'"; } ?>><i class="icon-money"></i><?php echo __('fund_report');?></a>
									   
									   <ul class="toggleul_27">              
										   <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>admin/manage_fund_request/all" class="menu_rgt1" title="<?php echo __('transaction_fr_all');?>">
													<span class="pl15"><?php echo __('transaction_fr_all');?></span>
												</a>
										   </li>
										   
										  <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>admin/manage_fund_request/approved" class="menu_rgt1" title="<?php echo __('transaction_fr_approved');?>">

													<span class="pl15"><?php echo __('transaction_fr_approved');?></span>
												</a>
										   </li>  
								
										  <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>admin/manage_fund_request/rejected" class="menu_rgt1" title="<?php echo __('transaction_fr_rejected');?>">

													<span class="pl15"><?php echo __('transaction_fr_rejected');?></span>
												</a>
										   </li>  

										  <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>admin/manage_fund_request/success" class="menu_rgt1" title="<?php echo __('transaction_fr_success');?>">

													<span class="pl15"><?php echo __('transaction_fr_success');?></span>
												</a>
										   </li>  

										  <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>admin/manage_fund_request/failed" class="menu_rgt1" title="<?php echo __('transaction_fr_failed');?>">

													<span class="pl15"><?php echo __('transaction_fr_failed');?></span>
												</a>
										   </li> 

										  <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>admin/manage_fund_request/pending" class="menu_rgt1" title="<?php echo __('newfundreq');?>">

													<span class="pl15"><?php echo __('newfundreq');?></span>
												</a>
										   </li> 

									   </ul>
									</li>


							<?php } */ ?> 
								
								<?php /*if($_SESSION['user_type'] =='C'){ ?>        
								<li class="<?php if($manage_fundrequest) { echo $manage_fundrequest; } ?>">
									   <div class="menu_lft"></div>
										 <a href="#" title="" class="expand <?php if($manage_fundrequest == 'active') { echo 'subOpened';} ?>" <?php if($manage_fundrequest == 'active') { echo "id='current'"; } ?>><i class="icon-money"></i><?php echo __('transaction_fr');?></a>
																		   
									   <ul>              
										   <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>company/fund_request" class="menu_rgt1" title="<?php echo __('transaction_withdraw');?>">
													<span class="pl15"><?php echo __('transaction_withdraw');?></span>
												</a>
										   </li>
										   
										  <li>
												<div class="menu_lft1"></div>
												<a href="<?php echo URL_BASE;?>company/fund_request_report" class="menu_rgt1" title="<?php echo __('reqlist');?>">

													<span class="pl15"><?php echo __('reqlist');?></span>
												</a>
										   </li>  
								
									   </ul>
									</li>
								

							<?php } */ ?> 				            
						  
						<!-- /main navigation -->

						</div>
				<?php } else { ?>
						<div id="stuff">
							<ul class="navigation widget">
								<?php if(($_SESSION['user_type'] =='A')||($_SESSION['user_type'] =='C')||($_SESSION['user_type'] =='M')) { ?>
								<?php /*
								<li class="<?php if($tdispatch) { echo $tdispatch; } ?>"><a href="#" title="" class="expand subOpened" id='current'"<?php //if($tdispatch == 'active') { echo 'subOpened';} ?>" <?php //if($tdispatch == 'active') { echo "id='current'"; } ?>><i class="icon-reorder"></i><?php echo __('tdispatch');?></a>
								*/ ?>
								<li>
									<!--ul-->
								<!-- <li class="menu_1"><a href="<?php //echo URL_BASE;?>tdispatch/addbooking/#stuff" <?php //if($action == 'addbooking') { echo 'class="current"'; } ?>  title=""><?php //echo __('add_booking');?></a></li>								-->
										<?php if($controller=="tdispatch"){ ?>
											<li class="menu_1" id="add_booking_popup_li"><a href="<?php echo URL_BASE;?>taxidispatch/dashboard" title="<?php echo __('add_booking'); ?>"><?php echo __('add_booking'); ?> </a></li>
										<?php } ?>
										<li class="menu_2"><a href="<?php echo URL_BASE;?>taxidispatch/manage_booking" <?php if($action == 'managebooking') { echo 'class="current"'; } ?> title="<?php echo __('manage_booking'); ?>"><?php echo __('manage_booking'); ?></a></li>
											<?php /*<li class="menu_3"><a href="<?php echo URL_BASE;?>tdispatch/recurrentbooking/#stuff" <?php if($action == 'recurrentbooking') { echo 'class="current"'; } ?> title="<?php echo __('recurrent_booking'); ?>"><?php echo __('recurrent_booking'); ?></a></li>
										<li class="menu_4"><a href="<?php echo URL_BASE;?>tdispatch/frequent_location/#stuff" <?php if($action == 'frequent_location') { echo 'class="current"'; } ?> title="<?php echo __('frequent_location'); ?>"><?php echo __('frequent_location'); ?></a></li>
									<li class="menu_5"><a href="<?php echo URL_BASE;?>tdispatch/frequent_journey/#stuff" <?php if($action == 'frequent_journey') { echo 'class="current"'; } ?> title="<?php echo __('frequent_journey'); ?>"><?php echo __('frequent_journey'); ?></a></li> 
									   <!-- <li><a href="<?php echo URL_BASE;?>tdispatch/accounts/#stuff" <?php if($action == 'accounts') { echo 'class="current"'; } ?> title="<?php echo __('accounts'); ?>"><?php echo __('accounts'); ?></a></li> -->*/ ?>
									   <?php if(($_SESSION['user_type'] =='A')|| ($_SESSION['user_type'] =='C')) { ?>
										<li class="menu_6"><a href="<?php echo URL_BASE;?>tdispatch/tdispatch_settings/#stuff" <?php if($action == 'tdispatch_settings') { echo 'class="current"'; } ?> title="<?php echo __('tdispatch_setting'); ?>"><?php echo __('tdispatch_setting'); ?></a></li>
									   <?php } ?>
									<!--/ul-->
									
										<?php /*if(($_SESSION['user_type'] =='M')) { ?>
											<li class="recent_activity" >
												<a href="javascript:;" title="Recent Activity">Recent Activity</a>
												<ul id="log_content">
												</ul>
											</li>
										<?php } */?>
								</li>
								
					
								<?php  } ?>
							
							</ul>
						</div>

						<?php /* <div style="navigation widget">
							<div class="stuff_inner">
								<?php if(($_SESSION['user_type'] =='M') || ($_SESSION['user_type'] =='C') && ($controller == 'tdispatch')) {
									$r_class="class_fixed";
								?>
									<ul>
										<li class="recent_activity <?php echo $r_class; ?>" >
											<a href="javascript:;" title="<?php echo __('recent_activity'); ?>"><?php echo __('recent_activity'); ?></a>
										</li>
										<li id="description">
											<ul id="log_content"><!--LOG CONTENT APPEND HERE--></ul>
										</li>
									</ul>
								<?php } ?>
						   </div>
						</div> */?>
				<?php } ?>
		    </div>
		</div>
		<!-- /sidebar -->
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/plugins/jquery.easytabs.min.js"></script>
<script type="text/javascript" src="<?php echo URL_BASE;?>public/js/plugins/jquery.collapsible.min.js"></script>
<script src="<?php echo URL_BASE;?>public/js/plugins/jquery.mousewheel.js"></script>
    <script src="<?php echo URL_BASE;?>public/js/plugins/perfect-scrollbar.js"></script>

    <script type="text/javascript">
      $(document).ready(function ($) {
        $('#description').perfectScrollbar({
          wheelSpeed: 20,
          wheelPropagation: false
        }); 
      
        
      });
    </script>

<script type="text/javascript">
//===== Collapsible plugin for main nav =====//
	
	$('.expand').collapsible({
		defaultOpen: 'current,third',
		cookieName: 'navAct',
		cssOpen: 'subOpened',
		cssClose: 'subClosed',
		speed: 200
	}); 
      
</script>

<?php if(($_SESSION['user_type'] == 'C')||($_SESSION['user_type'] == 'M')) { ?>
<script type="text/javascript">
//===== Easy tabs =====//
	
	$('.sidebar-tabs').easytabs({
		animationSpeed: 150,
		collapsible: false,
		tabActiveClass: "active"
	});
	
	$('#dashboard').click(function(){
		var url = '<?php echo URL_BASE; ?>company/dashboard#general';
		//$(location).attr('href',url);
		window.location.assign(url);
	});
	
	$('#dispatch').click(function(){
		var url = '<?php echo URL_BASE; ?>tdispatch/managebooking#stuff';
		//$(location).attr('href',url);
		window.location.assign(url);
	});

	/*function dashboard_li()
	{
		var url = '<?php echo URL_BASE; ?>company/dashboard#general';
		window.location=url;
	}
	function dispatch_li()
	{
		var url = '<?php echo URL_BASE; ?>tdispatch/managebooking#stuff';
		window.location=url;
	}*/
	$('#dashboard_li').click(function(){
		var url = '<?php echo URL_BASE; ?>company/dashboard#general';
		window.location.assign(url);
	});
	
	$('#dispatch_li').click(function(){
		var url = '<?php echo URL_BASE; ?>tdispatch/managebooking#stuff';
		window.location.assign(url);
	});
</script>

<?php } ?>
