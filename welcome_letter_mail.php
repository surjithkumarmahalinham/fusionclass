<?php

#########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M
# DATE         : 21-02-2017
#########################################################################################
include_once("../common.php");

function get_assigned_details($linkid) {
    $assignee_query = "select FCI_RM_NAME,FCI_RSDE_NAME from fus_conn_impl where fci_linkid='" . $linkid . "' and FCI_ACTIVE_STATUS='Y'";
    $assignee_det = DB :: ExecuteQuery($assignee_query);
    return $assignee_det;
}

function get_customer_detail($headerid, $linkid) {
    $customer_det_query = "select CUSTOMER_EMAIL_ID,SALE_ID,LINK_SPEED || '-'|| LINK_SPEED_UNIT AS LINK_SPEED,CUSTOMER_NAME,ORDER_NO,BOOKED_DATE,PO_DATE,LINK_ID,CUSTOMER_ADDRESS,SITECODE,ACTIVITY,LINK_TYPE,OPG_FORM_CONTEXT,LINK_LAST_MILE,CUSTOMER_NO from fus_link_connectivity where LINK_ID='" . $linkid . "' and HEADER_ID='" . $headerid . "'";
    $customer_det = DB :: ExecuteQuery($customer_det_query);
    return $customer_det;
}

function get_email_using_username($user_name) {
    $selectquery = "select FUA_EMAIL,FUA_USERID,FUA_ID,FUA_MOBILE_NO from fus_user_appmaster where FUA_LOGINNAME='" . $user_name . "' and fua_status='Y'";
    $results = DB :: ExecuteQuery($selectquery);
    return $results;
}

function welcome_letter($headerid, $linkid, $region_name, $city, $pm_name) {       
	$exclued_mailid = array('Chander.Bhandari@avivaindia.com');
    $FUS_OT_IMPL_COMM = new FUS_CONN_IMPL_COMMON();
    $admin_com_obj = new ADMIN_LEVEL_COMMON();
    $condtion = " and EM_REGION_NAME='" . $region_name . "' and EM_LEVEL=1";
    $first_level_det = $admin_com_obj->get_matrix_details($condtion);
    $sec_condtion = " and EM_REGION_NAME = '" . $region_name . "' and EM_LEVEL=2";
    $sec_level_det = $admin_com_obj->get_matrix_details($sec_condtion);
    $third_condtion = " and EM_LEVEL=3";
    $third_level_det = $admin_com_obj->get_matrix_details($third_condtion);
    $contact_details = $FUS_OT_IMPL_COMM->responsible_person_names($region_name);
    $second_level_details = $FUS_OT_IMPL_COMM->second_level_person_names($region_name);
    $customer_det = get_customer_detail($headerid, $linkid);
    $assignee_dets = get_assigned_details($linkid);
    $inbetween = "Our Project Delivery team will get in touch with you soon to initiate project implementation";
    $rsde_name = $assignee_dets[0]['FCI_RSDE_NAME'];
    $rsdm_name = $contact_details['rsdm_contact_name'];
    $rsdm_email = $contact_details['rsdm_contact_email'];
    $rsdm_mobible_no = $contact_details['rsdm_contact_no'];

    $reg_head_name = $second_level_details['ho_name'];
    $reg_head_mobible_no = $second_level_details['ho_mobile_no'];
    $reg_head_email = $second_level_details['ho_email_id'];

    $date = date('d-M-Y');
    $customer_name = $customer_det[0]['CUSTOMER_NAME'];
    $order_no = $customer_det[0]['ORDER_NO'];
    $order_booked_date = $customer_det[0]['BOOKED_DATE'];
    $podate = date('d-M-Y', strtotime($customer_det[0]['PO_DATE']));
    $link_id = $customer_det[0]['LINK_ID'];
    $implementation_address = $customer_det[0]['CUSTOMER_ADDRESS'];
    $site_code = $customer_det[0]['SITECODE'];
    $service_type = $customer_det[0]['OPG_FORM_CONTEXT'];
    $activity = $customer_det[0]['ACTIVITY'];
    if ($customer_det[0]['LINK_LAST_MILE']) {
        $last_mile_type = $customer_det[0]['LINK_LAST_MILE'];
    } else {
        $last_mile_type = 'N/A';
    }
    $link_type = $customer_det[0]['LINK_TYPE'];
    $band_width = $customer_det[0]['LINK_SPEED'];
    $customer_mailid = $FUS_OT_IMPL_COMM->get_customer_mail_id($order_no);
    $cus_email = $customer_mailid[0]['EMAIL_ADDRESS'];
    // $email = filter_var($cus_email, FILTER_SANITIZE_EMAIL); Older days mail send to customer. 
	$email = filter_var($rsdm_email, FILTER_SANITIZE_EMAIL);      
	
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) === false && !in_array($email, $exclued_mailid)) {
        $msg = "";
        $to_mail = $email;
    } 
	
	/*
	else { 
        $sfa_mail_id = $FUS_OT_IMPL_COMM->get_mail_id_sfa($order_no);
        if (!filter_var($sfa_mail_id, FILTER_VALIDATE_EMAIL) === false && !in_array($sfa_mail_id, $exclued_mailid)) {
            $to_mail = $sfa_mail_id;
        } else {
            $cpq_mail_id = $FUS_OT_IMPL_COMM->get_mail_id_cpq($order_no);
            if (!filter_var($cpq_mail_id, FILTER_VALIDATE_EMAIL) === false && !in_array($cpq_mail_id, $exclued_mailid)) {
                $to_mail = $cpq_mail_id;
            } else {
                $msg = "<b>Note : </b>&nbsp; Customer Email Id is empty.";
                $to_mail = "rajendran.raghavan@sifycorp.com";
            }
        }
    }
	*/ 
    if ($customer_det[0]['LINK_TYPE'] == 'Secondary') {
        $secondary_link = 'Yes';
    } else {
        $secondary_link = 'N/A';
    }
    if (file_exists(ROOTPATH . "Emailtemplate/welcome_letter.html")) {
        $message = file_get_contents(ROOTPATH . "Emailtemplate/welcome_letter.html");
        $message = str_replace('DATE', $date, $message);
        $message = str_replace('CUSTOMERNAME', $customer_name, $message);
        $message = str_replace('ORDERNO', $order_no, $message);
        $message = str_replace('ORDERBOOKE_D', $order_booked_date, $message);
        $message = str_replace('PO_D', $podate, $message);
        $message = str_replace('LINKID', $link_id, $message);
        $message = str_replace('IMPLEMENTATIONADDR', $implementation_address, $message); 
        $message = str_replace('SITECODE', $site_code, $message);
        $message = str_replace('SERVICETYPE', $service_type, $message);
        $message = str_replace('ACTIVITY', $activity, $message);
        $message = str_replace('LASTMILE', $last_mile_type, $message);
        $message = str_replace('LINKTYPE', $link_type, $message);
        $message = str_replace('BANDWIDTH', $band_width, $message);
        $message = str_replace('SECONDARYLINK', $secondary_link, $message);
        $message = str_replace('SECONDCONTENT', '', $message);
        $message = str_replace('THIRDCONTENT', '', $message);
        $message = str_replace('FOURTHCONTENT', '', $message);
        $message = str_replace('FIRST_NAME', 'Mr. ' . ucwords($first_level_det[0]['EM_NAME']), $message);
        $message = str_replace('FIRST_MOBILE', '+91- ' . $first_level_det[0]['EM_MOBILE_NO'], $message);
        $message = str_replace('FIRST_EMAIL', $first_level_det[0]['EM_EMAIL_ID'], $message);
        $message = str_replace('HEADER', 'Order Booked', $message);             
        $message = str_replace('SECOND_NAME', 'Mr. ' . ucwords($sec_level_det[0]['EM_NAME']), $message);
        $message = str_replace('SECOND_MOBILE', '+91- ' . $sec_level_det[0]['EM_MOBILE_NO'], $message);
        $message = str_replace('SECOND_EMAIL', $sec_level_det[0]['EM_EMAIL_ID'], $message);
        $message = str_replace('THIRD_NAME', 'Mr. ' . ucwords($third_level_det[0]['EM_NAME']), $message);
        $message = str_replace('THIRD_MOBILE', '+91- ' . $third_level_det[0]['EM_MOBILE_NO'], $message);
        $message = str_replace('THIRD_EMAIL', $third_level_det[0]['EM_EMAIL_ID'], $message);
        $message = str_replace('INBETWEENCONTENT', $inbetween, $message);
        $message = str_replace('NOTE', $msg, $message);
		$message = str_replace('REGION', $region_name, $message);       		 		
		$message = str_replace('RSDM', $rsdm_email, $message);                 
		$message = str_replace('CITY', $city, $message);  		             

        $subject = "Order Booking Confirmation- Fusion Link ID: " .$link_id.'- '.$activity;        

        $objMail = new Mail();
        $mail_subject = $subject;
        $mail_body = $message;
        $cc_rsde_email = $first_level_det[0]['EM_EMAIL_ID'];
        $cc_rsdm_email = $sec_level_det[0]['EM_EMAIL_ID'];
        $from = "sifyapp.alerts@sifycorp.com";
        if ($pm_name != ""){
           $pm_name = $pm_name."@sifycorp.com";
         }		 
         $cc_mail = 'ramkumar.nagarajan@sifycorp.com,tamilarasan.rajendren@sifycorp.com,daniel.manoharan@sifycorp.com,'.$pm_name; 
        $bc_mail = '';
        /*$mail_result = $objMail->SendWelcomeMail($to_mail, $from, $mail_subject, trim($mail_body), $filename = '', $cc_mail, $bc_mail, '', $dear, $usersession->UserLogin, NULL, 'TT', $message);*/
        return $to_mail; 
    }
}

function delivery_team($headerid, $linkid, $region_name) {
	$exclued_mailid = array('Chander.Bhandari@avivaindia.com');
    $customer_det = get_customer_detail($headerid, $linkid);
    $FUS_OT_IMPL_COMM = new FUS_CONN_IMPL_COMMON();
    $contact_details = $FUS_OT_IMPL_COMM->responsible_person_names($region_name);
    $second_level_details = $FUS_OT_IMPL_COMM->second_level_person_names($region_name);
    $pm_det = $FUS_OT_IMPL_COMM->get_resource_name($customer_det[0]['CUSTOMER_NO']);

    $admin_com_obj = new ADMIN_LEVEL_COMMON();
    $condtion = " and EM_REGION_NAME = '" . $region_name . "' and EM_LEVEL=1";
    $first_level_det = $admin_com_obj->get_matrix_details($condtion);

    $sec_condtion = " and EM_REGION_NAME = '" . $region_name . "' and EM_LEVEL=2";
    $sec_level_det = $admin_com_obj->get_matrix_details($sec_condtion);
    $third_condtion = "  and EM_LEVEL=3";
    $third_level_det = $admin_com_obj->get_matrix_details($third_condtion);

    $assigned_details = get_assigned_details($linkid);
    $rsde_name = $assigned_details[0]['FCI_RSDE_NAME'];
    $get_rsde_mobile_no = get_email_using_username($rsde_name);
    $rsde_mobile_no = '+91- ' . $get_rsde_mobile_no[0]['FUA_MOBILE_NO'];
    $email_ids = get_email_using_username($rsde_name);

    $res_am = $FUS_OT_IMPL_COMM->get_account_manager_details($customer_det[0]['SALE_ID']);
    $am_name = $am_email = $am_cont = '-';
    if (@$res_am[0]['SOURCE_NAME'] != "") {
        $am_name = "<u>Mr " . $res_am[0]['SOURCE_NAME'] . "</u>";
    }
    if (@$res_am[0]['SOURCE_EMAIL'] != "") {
        $am_email = "<u>" . $res_am[0]['SOURCE_EMAIL'] . "</u>";
    }
    if (@$res_am[0]['SOURCE_PHONE'] != "") {
        $am_cont = "<u>+91 " . $res_am[0]['SOURCE_PHONE'] . "</u>";
    }
    $second_content = "<u>Mr. " . ucfirst($assigned_details[0]['FCI_RSDE_NAME']) . "</u> is your Service Delivery Engineer who can be reached on <u>" . $rsde_mobile_no . "</u> and email him on <span style='color:#6698FF;'><u>" . $email_ids[0]['FUA_EMAIL'] . "</u></span>. He will be your primary contact throughout the installation and activation of your services.<br><br>";
    if ($res_am) {
        $fourth_content = "<u>" . $am_name . "</u> is your Business Account Manager. You can reach him for any commercial queries regarding this order. He is reachable on " . $am_cont . " and you can email on <span style='color:#6698FF;'><u>" . $am_email . ".</u></span><br><br>";
    } else {
        $fourth_content = '';
    }
    
    
    if ($pm_det) {
        if ($pm_det[0]['FUA_MOBILE_NO']) {
            $third_content = "<u>" . ucwords($pm_det[0]['FPM_PM_NAME']) . "</u> is your Project Manager who can be reached on <u>+91- " . $pm_det[0]['FUA_MOBILE_NO'] . "</u> and email him on <span style='color:#6698FF;'><u>" . $pm_det[0]['FUA_EMAIL'] . "</u></span>. He will be your secondary contact throughout the installation and activation of your services.<br><br>";
        } else {
            $third_content = "<u>" . ucwords($pm_det[0]['FPM_PM_NAME']) . "</u> is your Project Manager. you can email him on <span style='color:#6698FF;'><u>" . $pm_det[0]['FUA_EMAIL'] . "</u></span>. He will be your secondary contact throughout the installation and activation of your services.<br><br>";
        }
    } else {
        $third_content = '';
    }

    $rsdm_name = $contact_details['rsdm_contact_name'];
    $rsdm_email = $contact_details['rsdm_contact_email'];
    $rsdm_mobible_no = $contact_details['rsdm_contact_no'];

    $reg_head_name = $second_level_details['ho_name'];
    $reg_head_mobible_no = $second_level_details['ho_mobile_no'];
    $reg_head_email = $second_level_details['ho_email_id'];

    $date = date('d-M-Y');
    $customer_name = $customer_det[0]['CUSTOMER_NAME'];
    $order_no = $customer_det[0]['ORDER_NO'];
    $customer_mailid = $FUS_OT_IMPL_COMM->get_customer_mail_id($order_no);
    $cus_email = $customer_mailid[0]['EMAIL_ADDRESS'];

    $email = filter_var($cus_email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) === false && !in_array($email, $exclued_mailid)) {
        $msg = "";
        $to_mail = $email;
    } else {
        $sfa_mail_id = $FUS_OT_IMPL_COMM->get_mail_id_sfa($order_no);
        if (!filter_var($sfa_mail_id, FILTER_VALIDATE_EMAIL) === false && !in_array($sfa_mail_id, $exclued_mailid)) {
            $to_mail = $sfa_mail_id;
        } else {
            $cpq_mail_id = $FUS_OT_IMPL_COMM->get_mail_id_cpq($order_no);
            if (!filter_var($cpq_mail_id, FILTER_VALIDATE_EMAIL) === false && !in_array($cpq_mail_id, $exclued_mailid)) {
                $to_mail = $cpq_mail_id;
            } else {
                $msg = "<b>Note : </b>&nbsp; Customer Email Id is empty.";
                $to_mail = "rajendran.raghavan@sifycorp.com";
            }
        }
    }
    $order_booked_date = $customer_det[0]['BOOKED_DATE'];
    $podate = date('d-M-Y', strtotime($customer_det[0]['PO_DATE']));
    $link_id = $customer_det[0]['LINK_ID'];
    $implementation_address = $customer_det[0]['CUSTOMER_ADDRESS'];
    $site_code = $customer_det[0]['SITECODE'];
    $service_type = $customer_det[0]['OPG_FORM_CONTEXT'];
    $activity = $customer_det[0]['ACTIVITY'];
    if ($customer_det[0]['LINK_LAST_MILE']) {
        $last_mile_type = $customer_det[0]['LINK_LAST_MILE'];
    } else {
        $last_mile_type = 'N/A';
    }
    $link_type = $customer_det[0]['LINK_TYPE'];
    $band_width = $customer_det[0]['LINK_SPEED'];
    if ($customer_det[0]['LINK_TYPE'] == 'Secondary') {
        $secondary_link = 'Yes';
    } else {
        $secondary_link = 'N/A';
    }
    if (file_exists(ROOTPATH . "Emailtemplate/welcome_letter.html")) {
        $message = file_get_contents(ROOTPATH . "Emailtemplate/welcome_letter.html");
        $message = str_replace('DATE', $date, $message);
        $message = str_replace('CUSTOMERNAME', $customer_name, $message);
        $message = str_replace('ORDERNO', $order_no, $message);
        $message = str_replace('ORDERBOOKE_D', $order_booked_date, $message);
        $message = str_replace('PO_D', $podate, $message);
        $message = str_replace('LINKID', $link_id, $message);
        $message = str_replace('IMPLEMENTATIONADDR', $implementation_address, $message);
        $message = str_replace('SITECODE', $site_code, $message);
        $message = str_replace('SERVICETYPE', $service_type, $message);
        $message = str_replace('ACTIVITY', $activity, $message);
        $message = str_replace('LASTMILE', $last_mile_type, $message);
        $message = str_replace('LINKTYPE', $link_type, $message);
        $message = str_replace('BANDWIDTH', $band_width, $message);
        $message = str_replace('SECONDARYLINK', $secondary_link, $message);
        $message = str_replace('SECONDCONTENT', $second_content, $message);
        $message = str_replace('THIRDCONTENT', $third_content, $message);
        $message = str_replace('FOURTHCONTENT', $fourth_content, $message); 
        $message = str_replace('FIRST_NAME', 'Mr. ' . ucwords($first_level_det[0]['EM_NAME']), $message);
        $message = str_replace('FIRST_MOBILE', '+91- ' . $first_level_det[0]['EM_MOBILE_NO'], $message);
        $message = str_replace('FIRST_EMAIL', $first_level_det[0]['EM_EMAIL_ID'], $message);
        $message = str_replace('HEADER', 'Order Booked', $message); 
        $message = str_replace('SECOND_NAME', 'Mr. ' . ucwords($sec_level_det[0]['EM_NAME']), $message);
        $message = str_replace('SECOND_MOBILE', '+91- ' . $sec_level_det[0]['EM_MOBILE_NO'], $message);
        $message = str_replace('SECOND_EMAIL', $sec_level_det[0]['EM_EMAIL_ID'], $message);
        $message = str_replace('THIRD_NAME', 'Mr. ' . ucwords($third_level_det[0]['EM_NAME']), $message);
        $message = str_replace('THIRD_MOBILE', '+91- ' . $third_level_det[0]['EM_MOBILE_NO'], $message);
        $message = str_replace('THIRD_EMAIL', $third_level_det[0]['EM_EMAIL_ID'], $message);
        $message = str_replace('NOTE', $msg, $message);
        $message = str_replace('INBETWEENCONTENT', '', $message);
        // Validate e-mail
        $subject = "Delivery team (RSDE) details";
        
        $objMail = new Mail();
        $mail_subject = $subject;
        $mail_body = $message;
        $cc_rsde_email = $first_level_det[0]['EM_EMAIL_ID'];
        $cc_rsdm_email = $sec_level_det[0]['EM_EMAIL_ID'];
        $from = "sifyapp.alerts@sifycorp.com";
        $cc_mail = "Gio.heads@sifycorp.com,PMO.Telecom@sifycorp.com,";
        $cc_mail .= $cc_rsde_email . ',' . $cc_rsdm_email;
        $bc_mail = '';
        $mail_result = $objMail->SendWelcomeMail($to_mail, $from, $mail_subject, trim($mail_body), $filename = '', $cc_mail, $bc_mail, '', $dear, $usersession->UserLogin, NULL, 'TT', $message);
        return true;
    }
}

function order_completion($headerid, $linkid) {
    $exclued_mailid = array('Chander.Bhandari@avivaindia.com');
    $FUS_OT_IMPL_COMM = new FUS_CONN_IMPL_COMMON();
    $customer_det = get_customer_detail($headerid, $linkid);
    $date = date('d-M-Y');
    $customer_name = $customer_det[0]['CUSTOMER_NAME'];
    $order_no = $customer_det[0]['ORDER_NO'];
    $order_booked_date = $customer_det[0]['BOOKED_DATE'];
    $podate = date('d-M-Y', strtotime($customer_det[0]['PO_DATE']));
    $link_id = $customer_det[0]['LINK_ID'];
    $implementation_address = $customer_det[0]['CUSTOMER_ADDRESS'];
    $site_code = $customer_det[0]['SITECODE'];
    $service_type = $customer_det[0]['OPG_FORM_CONTEXT'];
    $activity = $customer_det[0]['ACTIVITY'];
    if ($customer_det[0]['LINK_LAST_MILE']) {
        $last_mile_type = $customer_det[0]['LINK_LAST_MILE'];
    } else {
        $last_mile_type = 'N/A';
    }
    $link_type = $customer_det[0]['LINK_TYPE'];
    $custid = $customer_det[0]['CUSTOMER_NO'];
    if ($customer_det[0]['LINK_TYPE'] == 'Secondary') {
        $secondary_link = 'Yes';
    } else {
        $secondary_link = 'N/A';
    }
    $customer_mailid = $FUS_OT_IMPL_COMM->get_customer_mail_id($order_no);
    $cus_email = $customer_mailid[0]['EMAIL_ADDRESS'];
    $email = filter_var($cus_email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) === false && !in_array($email, $exclued_mailid)) {
        $msg = "";
        $to_mail = $email;
    } else {
        $sfa_mail_id = $FUS_OT_IMPL_COMM->get_mail_id_sfa($order_no);
        if (!filter_var($sfa_mail_id, FILTER_VALIDATE_EMAIL) === false && !in_array($sfa_mail_id, $exclued_mailid)) {
            $to_mail = $sfa_mail_id;
        } else {
            $cpq_mail_id = $FUS_OT_IMPL_COMM->get_mail_id_cpq($order_no);
            if (!filter_var($cpq_mail_id, FILTER_VALIDATE_EMAIL) === false && !in_array($cpq_mail_id, $exclued_mailid)) {
                $to_mail = $cpq_mail_id;
            } else {
                $msg = "<b>Note : </b>&nbsp; Customer Email Id is empty.";
                $to_mail = "rajendran.raghavan@sifycorp.com";
            }
        }
    }
    if (file_exists(ROOTPATH . "Emailtemplate/order_completion_notice.html")) {
		
        $message = file_get_contents(ROOTPATH . "Emailtemplate/order_completion_notice.html");
        $message = str_replace('DATE', $date, $message);
        $message = str_replace('ORDERNO', $order_no, $message);
        $message = str_replace('ORDER_D', $order_booked_date, $message);
        $message = str_replace('PO_D', $podate, $message);
        $message = str_replace('CUSTID', $custid, $message);
        $message = str_replace('LINKID', $link_id, $message);
        $message = str_replace('IMPLEMENTATIONADDR', $implementation_address, $message);
        $message = str_replace('SITECODE', $site_code, $message);
        $message = str_replace('SERVICETYPE', $service_type, $message);
        $message = str_replace('ACTIVITY', $activity, $message);
        $message = str_replace('LASTMILE', $last_mile_type, $message);
        $message = str_replace('LINKTYPE', $link_type, $message);
        $message = str_replace('ACTIVATIOND', $date, $message);
        $message = str_replace('CUSTOMERNAME', $customer_name, $message);
        $message = str_replace('NOTE', $msg, $message);

        $subject = "Sify-Order Completion Notice - Link Id: " . $linkid;

        $objMail = new Mail();
        $mail_subject = $subject;
        $mail_body = $message;
        $from = "sifyapp.alerts@sifycorp.com";
        $cc_mail = 'Gio.heads@sifycorp.com,PMO.Telecom@sifycorp.com';
        $bc_mail = '';
        $mail_result = $objMail->SendWelcomeMail($to_mail, $from, $mail_subject, trim($mail_body), $filename = '', $cc_mail, $bc_mail, '', $dear, $usersession->UserLogin, NULL, 'TT', $message);
        return true;
    }
}
?>