<?php
###############################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 20 2009
# DESCRIPTION  : COMMON FILE
################################################################################################
set_time_limit(0);
//echo "test pp";exit;
if (!defined("ROOTPATH")) define("ROOTPATH",$_SERVER['DOCUMENT_ROOT'].'/');
if (!defined("LINK_PATH")) define("LINK_PATH",'http://'.$_SERVER['HTTP_HOST'].'/');
if (!defined("JSPATH")) define("JSPATH",'http://'.$_SERVER['HTTP_HOST'].'/js/');
if (!defined("CSSPATH")) define("CSSPATH",'http://'.$_SERVER['HTTP_HOST'].'/css/');
if (!defined("IMGPATH")) define("IMGPATH",'http://'.$_SERVER['HTTP_HOST'].'/images/');
																											  
######################################################INCLUDE DB CLASSES START ################
/*
db/folter  			= live server changes file. [DB LINK WE HAVE IN ORACLEDBOBJECT.CLASS.PHP][link2CPM]
common.php  		= live server changes file.
registration folder = live server changes file. [DB LINK WE HAVE IN FUS_REGISTRATION.CLASS.PHP][link2APEX]
*/
//error_reporting(E_ALL);
require_once(ROOTPATH."classes/fus_common_function.php");
//$TimerObj = new jTimer();
//$TimerObj->start(); 

#####################################################INCLUDE DB CLASSES START ################
require_once(ROOTPATH."db/oracledbobject.class.php");
######################################################INCLUDE COMMON CLASSES START#############
require_once(ROOTPATH."classes/fusion_page.class.php");
require_once(ROOTPATH."classes/authenticate.class.php");
require_once(ROOTPATH."classes/httpdata.class.php");
require_once(ROOTPATH."classes/JSON.php");
require_once(ROOTPATH."classes/page.class.php");
require_once(ROOTPATH."classes/usersession.class.php");
require_once(ROOTPATH."classes/i18n_classes/i18n.class.php");
require_once(ROOTPATH."classes/email/email.class.php");
#######################################################INCLUDE SMARTY ##########################
require_once(ROOTPATH."classes/smarty/Smarty.class.php");
$smarty = new Smarty();
######################################################INCLUDE TABLE CLASSES START###############
require_once(ROOTPATH."classes/feasibility.class.php");
require_once(ROOTPATH."classes/sow_feasibility.class.php");
require_once(ROOTPATH."classes/location.class.php");
require_once(ROOTPATH."classes/sow_location.class.php");
require_once(ROOTPATH."classes/fus_group_master.class.php");
require_once(ROOTPATH."classes/fusion_page.class.php");
require_once(ROOTPATH."classes/fus_grp_mod_usermapping.class.php");
require_once(ROOTPATH."classes/fus_usr_city_mapping.class.php");
require_once(ROOTPATH."classes/fus_mod_grp_mapping.class.php");
require_once(ROOTPATH."classes/fus_mail_dns_master.class.php");
require_once(ROOTPATH."classes/fus_mail_hosted_basic.class.php");
require_once(ROOTPATH."classes/fus_mail_ordertype_master.class.php");
require_once(ROOTPATH."classes/fus_mail_request.class.php");
require_once(ROOTPATH."classes/fus_module_master.class.php");
require_once(ROOTPATH."classes/fus_submodule.class.php");
require_once(ROOTPATH."classes/fus_usertype_master.class.php");
require_once(ROOTPATH."classes/fus_user_appmaster.class.php");
require_once(ROOTPATH."classes/fus_conn_impl.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_opg.class.php");
require_once(ROOTPATH."classes/fus_conn_req_cust.class.php"); // FEASIBILITY CLASS
require_once(ROOTPATH."classes/fus_conn_feasibility.class.php"); //FEASIBILITY LOCATION CLASS
require_once(ROOTPATH."classes/fus_conn_fto_bb.class.php");
require_once(ROOTPATH."classes/fus_conn_fto_ll.class.php");
require_once(ROOTPATH."classes/fus_conn_fto_fiber.class.php");
require_once(ROOTPATH."classes/fus_conn_custsow_gen.class.php");
require_once(ROOTPATH."classes/fus_conn_feasisow_gen.class.php");
require_once(ROOTPATH."/classes/fus_sify_sfa_party_site.class.php");
require_once(ROOTPATH."/classes/fus_conn_impl_3gdatacard.class.php");
require_once(ROOTPATH."/classes/fus_conn_impl_vsat.class.php");  
require_once(ROOTPATH."/classes/fus_city_state_region.class.php"); 

//KARTHI
require_once(ROOTPATH."classes/MailingPreOrderSales.class.php");
require_once(ROOTPATH."classes/MailingPreOrderHbms.class.php");
require_once(ROOTPATH."classes/MailingPreOrderHpms.class.php");
require_once(ROOTPATH."classes/MailingPreOrderMmsb.class.php");
require_once(ROOTPATH."classes/MailingPreOrderMmsp.class.php");
require_once(ROOTPATH."classes/MailingPreOrderOpmsb.class.php");
require_once(ROOTPATH."classes/MailingPreOrderOpmsp.class.php");
require_once(ROOTPATH."classes/MailingPreOrderLms.class.php");
require_once(ROOTPATH."classes/MailingPreOrderOrs.class.php");
require_once(ROOTPATH."classes/MailingPreOrderIrs.class.php");
require_once(ROOTPATH."classes/MailingPreOrderFbs.class.php");
require_once(ROOTPATH."classes/MailingPreOrderBass.class.php");
require_once(ROOTPATH."classes/MailingPreOrderPass.class.php");
require_once(ROOTPATH."classes/MailingPreOrderBms.class.php");
require_once(ROOTPATH."classes/MailingPreOrderM2m.class.php");
require_once(ROOTPATH."classes/MailingPreOrderDnsDet.class.php");
require_once(ROOTPATH."classes/fus_conn_bgp.class.php");
require_once(ROOTPATH."classes/fus_conn_custapp.class.php");
require_once(ROOTPATH."classes/fus_conn_sla_mas.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_cos.class.php");
//require_once(ROOTPATH."classes/fus_email_notifications.class.php");

//VETRI
require_once(ROOTPATH."classes/fus_dashboard_master.class.php");
require_once(ROOTPATH."classes/MailingImp.class.php");
require_once(ROOTPATH."classes/fus_registration.class.php");
require_once(ROOTPATH."classes/fus_fea_group_master.class.php");
require_once(ROOTPATH."classes/fus_fea_grpusr_map.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_cpe.class.php");
require_once(ROOTPATH."classes/fus_lanip_master.class.php");
require_once(ROOTPATH."classes/fus_conn_polling_mas.class.php");
require_once(ROOTPATH."classes/fus_conn_ccshandover.class.php");
require_once(ROOTPATH."classes/fus_conn_perm_disc.class.php");
require_once(ROOTPATH."classes/fus_conn_perm_hard.class.php");
require_once(ROOTPATH."classes/fus_conn_service_req.class.php");
require_once(ROOTPATH."classes/fus_ccs_grpusr_map.class.php");

//VIJAY
require_once(ROOTPATH."classes/fus_conn_impl_wireless.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_leasedline.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_metro.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_fiber.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_pstn.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_isdn.class.php");
require_once(ROOTPATH."classes/fus_conn_service_cust.class.php");//Service Cust CLASS
require_once(ROOTPATH."classes/fus_conn_service_location.class.php");//Service location CLASS
require_once(ROOTPATH."classes/fus_conn_hardware.class.php");//Service hardware CLASS
require_once(ROOTPATH."classes/fus_conn_spf_cust.class.php");//siteconnect CLASS
require_once(ROOTPATH."classes/fus_conn_spf_location.class.php");//siteconnect CLASS
require_once(ROOTPATH."classes/fus_conn_impl_bb_suir.class.php");//Wireless IR file to Upload
require_once(ROOTPATH."classes/fus_conn_impl_eqip.class.php");//Wireless IR Equipment
require_once(ROOTPATH."classes/fus_regional_eng_map.class.php");//Add PMG Enggineer under Regional Manager(PMG)
require_once(ROOTPATH."classes/fus_regional_manager.class.php");

//SRIDHAR
require_once(ROOTPATH."classes/fus_conn_mail_master.class.php");
require_once(ROOTPATH."classes/sify_item_disconnection.class.php");
require_once(ROOTPATH."classes/fus_conn_temp_disc.class.php");
require_once(ROOTPATH."classes/fus_conn_impl_pmo.class.php");

//require_once(dirname(__FILE__)."/classes/sify_order_header_view.class.php");

//SARANYA

require_once(ROOTPATH."/classes/fus_potential_customer.class.php"); 
######################################################INCLUDE TABLE CLASSES END ################ $
?>
