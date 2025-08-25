<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M 
# DATE         : 13-Feb-2017
# DESCRIPTION  : FUS CONN IMPL COMMON FUNCTIOS
############################################################################

class FUS_CONN_IMPL_COMMON {

    var $User_Session;
    var $FUS_OT_IMPL;
    var $FUS_CONN_WELCOME_MAIL;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
        $this->FUS_OT_IMPL = new FUS_CONN_IMPL();
        $this->FUS_CONN_WELCOME_MAIL = new FUS_CONN_WELCOME_MAIL();
    }

    /*
     * To get customer details using link id and header id.
     * */

    function get_customer_detail($headerid, $linkid) {
        $customer_det_query = "select CUSTOMER_NAME,ORDER_NO,BOOKED_DATE,PO_DATE,LINK_ID,CUSTOMER_ADDRESS,SITECODE,ACTIVITY,LINK_TYPE,OPG_FORM_CONTEXT,LINK_LAST_MILE from fus_link_connectivity where LINK_ID='" . $linkid . "' and HEADER_ID='" . $headerid . "'";
        $customer_det = DB :: ExecuteQuery($customer_det_query);
        return $customer_det;
    }

    /*
     * To get rsde email details using user name.
     * */

    function get_email_using_username($user_name) {
        $selectquery = "select FUA_EMAIL,FUA_USERID,FUA_ID,FUA_MOBILE_NO from fus_user_appmaster where upper(FUA_LOGINNAME)=upper('" . $user_name . "')  and fua_status='Y'";
        $results = DB :: ExecuteQuery($selectquery);
        return $results;
    }

    /*
     * To get rsde details details using Link id.
     * */

    function get_assigned_details($linkid) {
        $assignee_query = "select FCI_CUSTOMER_EMAIL,FCI_RM_NAME,FCI_RSDE_NAME from fus_conn_impl where fci_linkid='" . $linkid . "' and FCI_ACTIVE_STATUS='Y'";
        $assignee_det = DB :: ExecuteQuery($assignee_query);
//        print_pre($assignee_det);
        return $assignee_det;
    }

    function responsible_person_names($region_name) {
        $person_detail = array();
        switch ($region_name):
            case 'Eastern':
                $person_detail['rsdm_contact_name'] = 'Mr.Mriganka Dey';
                $person_detail['rsdm_contact_no'] = ' +91-9830349121';
                $person_detail['rsdm_contact_email'] = 'Circleleads.east@sifycorp.com';

                $person_detail['reg_heads_name'] = "Mr. Gopal Khandelwal";
                $person_detail['reg_heads_no'] = '+91-9830009933';
                $person_detail['reg_heads_email'] = 'gopal.khandelwal@sifycorp.com';
                break;
            case 'Western':
                $person_detail['rsdm_contact_name'] = 'Mr. Jagdish Bhuva';
                $person_detail['rsdm_contact_no'] = '+91-8000202784';
                $person_detail['rsdm_contact_email'] = 'Circleleads.west@sifycorp.com';

                $person_detail['reg_heads_name'] = "Mr. Riyazuddin Sarkazi";
                $person_detail['reg_heads_no'] = '+91-9223333307';
                $person_detail['reg_heads_email'] = 'riyazuddin.sarkazi@sifycorp.com';
                break;
            case 'Northern':
                $person_detail['rsdm_contact_name'] = 'Mr. Saurabh Srivastava';
                $person_detail['rsdm_contact_no'] = '+91-9540398877';
                $person_detail['rsdm_contact_email'] = 'Circleleads.north@sifycorp.com'; 

                $person_detail['reg_heads_name'] = "Mr. Suman Das";
                $person_detail['reg_heads_no'] = '+91-8130300800';
                $person_detail['reg_heads_email'] = 'Suman.das@sifycorp.com';
                break;
            case 'Southern-TN':

                $person_detail['rsdm_contact_name'] = 'Mr. Ajith Kumar';
                $person_detail['rsdm_contact_no'] = '+91-9884401265';
                $person_detail['rsdm_contact_email'] = 'Circleleads.south@sifycorp.com';

                $person_detail['reg_heads_name'] = "Mr. Abdul Khader";
                $person_detail['reg_heads_no'] = '+91-9884091285';
                $person_detail['reg_heads_email'] = 'abdul.khader@sifycorp.com';
                break;
            case 'Southern-KL':
                $person_detail['rsdm_contact_name'] = 'Mr.Praveen Sathyan';
                $person_detail['rsdm_contact_no'] = ' +91-9895298257';
                $person_detail['rsdm_contact_email'] = 'Circleleads.south@sifycorp.com';

                $person_detail['reg_heads_name'] = "Mr. Abdul Khader";
                $person_detail['reg_heads_no'] = '+91-9884091285';
                $person_detail['reg_heads_email'] = 'abdul.khader@sifycorp.com';
                break;
            case 'Southern-KA':
                $person_detail['rsdm_contact_name'] = 'Mr. Munjunath Lagali';
                $person_detail['rsdm_contact_no'] = '+91-7899223366';
                $person_detail['rsdm_contact_email'] = 'Circleleads.south@sifycorp.com';

                $person_detail['reg_heads_name'] = "Mr. Mr. Atul Tufchi";
                $person_detail['reg_heads_no'] = '+91-9916110047';
                $person_detail['reg_heads_email'] = 'atul.tufchi@sifycorp.com';
                break;
            case 'Southern-AP':
                $person_detail['rsdm_contact_name'] = 'Mr.Anil Kadam';
                $person_detail['rsdm_contact_no'] = '+91-7680078911';
                $person_detail['rsdm_contact_email'] = 'Circleleads.south@sifycorp.com';

                $person_detail['reg_heads_name'] = "Mr. Govardhan K";
                $person_detail['reg_heads_no'] = '+91-9866176799';
                $person_detail['reg_heads_email'] = 'govardhan.kuchukulla@sifycorp.com';
                break;       
        endswitch;
        return $person_detail;
    }

    function get_fus_link_connectivity($linkid) {
        $sqlQry = "select REGION_NAME,SALE_ID from FUS_LINK_CONNECTIVITY where LINK_ID = '$linkid'";
        $qryRes = DB::ExecuteQuery($sqlQry);
        return $qryRes;
    }

    function check_mail_sent($linkid) {
        $sqlQry = "select FCWM_ID from FUS_CONN_WELCOME_MAIL where FCWM_LINK_ID = '$linkid' and FCWM_WELCOME_SENT='Y'";
        $qryRes = DB::ExecuteQuery($sqlQry);
        return $qryRes;
    }

    /*
     * Using customer code get mobile no from fus_user_master
     */

    function get_resource_name($customer_code) {
        $query_am = "SELECT s.fcpm_id,s.fpm_id,m.fpm_pm_name,u.fua_email,u.fua_mobile_no
                    FROM fus_cus_pm_mapping s 
                    JOIN (SELECT MAX(FCPM_ID) AS id FROM fus_cus_pm_mapping where fcpm_cus_code='" . $customer_code . "') max
                    ON s.FCPM_ID = max.id
                    join fus_pm_master m
                    on s.fpm_id=m.fpm_id
                    join fus_user_appmaster u
                    on upper(u.fua_loginname)=m.fpm_pm_name where u.FUA_STATUS='Y' and m.fpm_active_status='Y'";
        $res_am = DB::ExecuteQuery($query_am);
        return $res_am;
    }
    function second_level_person_names($region_name) {
        $second_level_detail = array();
        switch ($region_name):
            case 'Eastern':
            case 'Southern-TN':
            case 'Southern-KA':
            case 'Southern-KL':
            case 'Southern-Ap':
                $second_level_detail['ho_name'] = 'Mr. Atul Tufchi';
                $second_level_detail['ho_mobile_no'] = '+91-9910110047';
                $second_level_detail['ho_email_id'] = 'atul.tufchi@sifycorp.com';
                break;
            case 'Western':
            case 'Northern':
                $second_level_detail['ho_name'] = 'Mr. Pinakin Desai';
                $second_level_detail['ho_mobile_no'] = '+91-9320226782';
                $second_level_detail['ho_email_id'] = 'pinakin.desai@sifycorp.com';
                break;
        endswitch;
        return $second_level_detail;
    }
    function get_customer_mail_id($order_no) {
         $sqlQry = "select * from apps.sify_quote_cust_contact_v@fusion2sfa where order_number='" . $order_no . "'";
        $qryRes = DB::ExecuteQuery($sqlQry);
        return $qryRes;
    }
    function get_mail_id_sfa($order_no) {
        $exclued_mailid = array('Chander.Bhandari@avivaindia.com');
        $mail_sfa_qry= "select * from apps.sify_cust_email_address_v@fusion2sfa where account_number in (select customer_no from fus_link_connectivity where order_no ='" . $order_no . "')";
        $sfa_results = DB::ExecuteQuery($mail_sfa_qry);
        $sfa_array=array();
        foreach ($sfa_results as $sfa_result) {
            if (!in_array($sfa_result['EMAIL_ADDRESS'], $exclued_mailid)) {
            $sfa_array[] = $sfa_result['EMAIL_ADDRESS'];
            }
        }
        $email_ids = implode(',', $sfa_array);
        return $email_ids;
    }

    function get_mail_id_cpq($order_no) {
        $exclued_mailid = array('Chander.Bhandari@avivaindia.com');
        $cpq_query = "select * from sify_customer_contact_v where order_no ='" . $order_no . "' and upper(email_id) not in ('NA')";
        $result = DB::ExecuteQuery($cpq_query);
        if (!in_array($result[0]['EMAIL_ID'], $exclued_mailid)) {
            return $result[0]['EMAIL_ID'];
        }
    }
    function get_account_manager_details($salesid) {
        $query_am = "select jrs.salesrep_id,jrre.resource_id,jrre.source_name, jrre.source_email, jrre.source_phone
			  from apps.jtf_rs_salesreps@fusion2sfa jrs, apps.jtf_rs_resource_extns@fusion2sfa jrre
			 where jrs.resource_id = jrre.resource_id
			   and jrs.salesrep_id = '" . $salesid . "'";
        $res_am = DB::ExecuteQuery($query_am);
        return $res_am;
    }
    function check_exists_managed_wifi($fci_id) {
        $query = "select mw_id from MANAGED_WIFI where MW_FCI_ID='" . $fci_id . "'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
    function get_managed_wifi_det($mwifi_id){
        $query = "select * from MANAGED_WIFI where MW_ID='" . $mwifi_id . "'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return $res;
        } else {
            return FALSE;
        }
        
    }
    function check_link_id_exists($link_id){
        $query = "select FCI_DEMO_ID,FCI_ID from fus_conn_impl where fci_linkid='" . $link_id . "' and FCI_ACTIVE_STATUS='Y'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return $res;
        } else {
            return FALSE;
        }
    }
    function update_demo_id($fci_id,$demo_id){
         $query = "update fus_conn_impl set fci_demo_id='".$demo_id."' where fci_id='".$fci_id."'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return $res;
        } else {
            return FALSE;
        }
    }
    function show_details($ref_id)
    {
        $query = "select batch_id,ref_id,status,party_id,oppo_id,created_on from fus_cpq_feas_batch where ref_id = '".$ref_id."'";
        $res = DB::ExecuteQuery($query);
        if ($res[0]) {
            return $res;
        } else {
            return FALSE;
        }
    }
    function check_ref_id_exists($ref_id){
        $query = "select ref_id,status from FUS_CPQ_FEAS_BATCH where REF_ID = '".$ref_id."' and STATUS = 'L'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return $res;
        } else {
            return FALSE;
        }
    }
    function update_ref_id($ref_id){
        $query = "update FUS_CPQ_FEAS_BATCH set STATUS='' where REF_ID = '".$ref_id."'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return $res;
        } else {
            return FALSE;
        }
    }
    
    function check_username_exists($user_name){

        $query  = "select count(*) as count from fusion_apex_user where user_name = '".$user_name."'";
        $res = DB::ExecuteQuery($query);
        foreach($res as $resVal){
            $count = $resVal["COUNT"];
        }
            if ($count == 0) {
                return $res;
            } else {
                return FALSE;
            }
    }

    
    function get_rrdate($fci_id){
        $query = "select FRL_RR_DATE from fus_rrdate_log where fci_id='" . $fci_id . "'";
        $res = DB::ExecuteQuery($query);
        if ($res) {
            return $res;
        } else {
            return FALSE;
        }
    }

    function get_bucket2dashboard($condition,$fields,$join_table="") {
        $query = "SELECT T.FCT_BDM_REMARKS,T.FCT_ID,LINK_ID,ORDER_NO,
       HEADER_ID,LINE_ID,LINE_TYPE_ID,FCT_LINK_TYPE,
       CUSTOMER_NAME,
       CITY,
       LINK_TYPE,
       ACTIVITY,
       LINK_LAST_MILE,
       CUSTOMER_NO,
       BOOKED_DATE,SERVICE_MODEL,
       CUSTOMER_JOB,case when ((select count(1) from fus_conn_feasibility fcf where fcf.fcf_link_id = a.LINK_ID and fcf.fcf_status = 'Y') > 0 )
         then 'Y'
           else 'N'
             end as feas_exist $fields
  FROM fus_link_connectivity A, fus_conn_impl b, fus_conn_telecom T$join_table
 WHERE A.LINK_ID = b.fci_linkid
   AND A.HEADER_ID = b.fci_header_id
   and b.fci_id = t.fct_fci_id
   and b.fci_active_status = 'NML'
   and T.Fct_Status = 'Y'
    $condition ";
	//echo  $query;
        $res = DB::ExecuteQuery($query);
        return $res;
    }

    function get_stale_assigned_details($condition){

              $query = "SELECT *  FROM (SELECT DISTINCT B.FCI_ID,
                        HEADER_ID,
                        FCI_RSDE_NAME,
                        CUSTOMER_NO,
                        CUSTOMER_JOB,
                        ORDER_NO,
                        A.LINK_ID,
                        A.LINE_ID,
                        CUSTOMER_NAME,
                        CITY,
                        REGION_NAME,
                        ACTIVITY,
                        BOOKED_DATE,
                        SITECODE,
                        LINK_LAST_MILE,
                        LINK_SPEED || '-' || initcap(LINK_SPEED_UNIT) AS BANDWIDTH,
                        LINK_TYPE,
                        t.fct_am_remarks am_remarks,
                        t.FCT_LINK_TYPE,
                        t.fct_id,
                        t.fct_pmo_remarks PMO_REMARKS,
                        A.BOOKED_DATE BOOKED_DATE1,
                        /*JRS.PERSON_ID,*/
                        CM_HO_REGION_MINOR || ' (' || CM_HO_REGION || ')' as HO_LOCATION,
                        SALE_ID
          FROM FUS_LINK_CONNECTIVITY A
          LEFT JOIN FUS_CBC_CUST_MASTER_MV HO
            ON A.CUSTOMER_NO = HO.CM_CUSTNO
          join FUS_CONN_IMPL B
            ON A.LINK_ID = B.FCI_LINKID
           AND A.HEADER_ID = B.FCI_HEADER_ID
          join fus_conn_telecom t
            ON t.fct_fci_id = b.fci_id
         WHERE 1 = 1  $condition)";
        $res = DB::ExecuteQuery($query);
        return $res;
    }

    function get_stale_assigned_details_old($condition){
		$query = "SELECT *
				  FROM (SELECT DISTINCT B.FCI_ID,
										HEADER_ID,
										FCI_RSDE_NAME,CUSTOMER_NO,CUSTOMER_JOB,
										ORDER_NO,
										A.LINK_ID,
										A.LINE_ID,
										CUSTOMER_NAME,
										CITY,
										REGION_NAME,
										ACTIVITY,
										BOOKED_DATE,
										SITECODE,
										LINK_LAST_MILE,
										LINK_SPEED || '-' || initcap(LINK_SPEED_UNIT) AS BANDWIDTH,
										LINK_TYPE,
										t.fct_am_remarks am_remarks,t.FCT_LINK_TYPE,t.fct_id,
										t.fct_pmo_remarks PMO_REMARKS,
										A.BOOKED_DATE BOOKED_DATE1,
										JRS.PERSON_ID,
										CM_HO_REGION_MINOR || ' (' || CM_HO_REGION || ')' as HO_LOCATION,
										SALE_ID,
										DC.DB_STATUS AS DOMAIN,
										(SELECT LISTAGG(FPM.FPM_PM_NAME, ', ') WITHIN GROUP(ORDER BY FPM.FPM_PM_NAME) FPM_PM_NAME
										   FROM FUS_CUS_PM_MAPPING FCPM, FUS_PM_MASTER FPM
										  WHERE FCPM.FPM_ID = FPM.FPM_ID
											AND A.CUSTOMER_NO = FCPM.FCPM_CUS_CODE) AS PM_NAME
						  FROM FUS_LINK_CONNECTIVITY A
						  LEFT JOIN FUS_CBC_CUST_MASTER_MV HO
							ON A.CUSTOMER_NO = HO.CM_CUSTNO
						  /*JOIN FUS_CONN_STALE_HO_REG FCSH
							ON FCSH.FCSHR_HO_REG =
							   HO.CM_HO_REGION_MINOR || ' (' || HO.CM_HO_REGION || ')'
						   AND FCSH.FCSHR_USER_ID = '9660'*/
						  LEFT JOIN APPS.JTF_RS_SALESREPS@FUSION2SFA JRS
							ON A.SALE_ID = JRS.SALESREP_ID
						  join FUS_CONN_IMPL B
							ON A.LINK_ID = B.FCI_LINKID
						   AND A.HEADER_ID = B.FCI_HEADER_ID
						  join fus_conn_telecom t
							ON A.LINK_ID = t.FCT_LINK_ID
						   AND A.HEADER_ID = t.FCT_HEADER_ID
						  JOIN FUS_CONN_DOMAIN_CLASI DC
							ON DC.FCDC_DOMAIN_RESPONSIBLE = B.FCI_DOMAIN_RESPONISBLE
						   AND DC.FCDC_DOMAIN_CLASIFICATION = B.FCI_DOMAIN_CLASIFICATION
						   AND DC.FCDC_PROJECT_STATUS = B.FCI_PROJECT_STATUS
						 WHERE 1 = 1
						   AND (B.FCI_ACTIVE_STATUS = 'H' OR B.FCI_ACTIVE_STATUS = 'Y')
						   AND ((TRUNC(SYSDATE) - trunc(A.BOOKED_DATE)) > 60)
						   AND ((FCI_FLOW_STATUS BETWEEN 24 AND 30 AND
							   B.FCI_PORTIR_UPDATEDON IS NULL) OR
							   (FCI_FLOW_STATUS = 31 AND B.FCI_PORTIR_UPDATEDON IS NOT NULL AND
							   B.FCI_OPG_STATUS = 35))
						   AND B.FCI_ID NOT IN
							   (SELECT FCI_ID
								  FROM FUS_CONN_STALE_BIN
								 WHERE (FCSB_ACTIVE_STATUS = 'Y' OR FCSB_ACTIVE_STATUS = 'R')
								   and b.fci_active_status = 'SB')
						   AND B.FCI_LINKID in
							   (select fct_link_id
								  from fus_conn_telecom t
								 where t.fct_status = 'Y'
								   $condition)
						   AND DC.FCDC_ACTIVE_STATUS = 'Y') SBD
				 WHERE 1 = 1";
		$res = DB::ExecuteQuery($query);
        return $res;
	}
        function get_non_impl_stale() {
        $session = HttpRequest::GetSessionParm('USER_SESSION');
        $query = "SELECT * FROM (SELECT DISTINCT A.Bucket_Type,
                        T.FCT_ID,
                        HEADER_ID,
                        FCT_RSDE_NAME,
                        ORDER_NO,
                        A.LINK_ID,
                        CUSTOMER_NAME,
                        CITY,
                        REGION_NAME,
                        ACTIVITY,
                        BOOKED_DATE,
                        SITECODE,
                        LINK_LAST_MILE,
                        LINK_SPEED || '-' || initcap(LINK_SPEED_UNIT) AS BANDWIDTH,
                        LINK_TYPE,
                        A.BOOKED_DATE BOOKED_DATE1,
                        --JRS.PERSON_ID,
                       -- CM_HO_REGION_MINOR || ' (' || CM_HO_REGION || ')' as HO_LOCATION,
                        SALE_ID,
                        (SELECT LISTAGG(FPM.FPM_PM_NAME, ', ') WITHIN GROUP(ORDER BY FPM.FPM_PM_NAME) FPM_PM_NAME
                           FROM FUS_CUS_PM_MAPPING FCPM, FUS_PM_MASTER FPM
                          WHERE FCPM.FPM_ID = FPM.FPM_ID
                            AND A.CUSTOMER_NO = FCPM.FCPM_CUS_CODE) AS PM_NAME
          FROM FUS_LINK_BUCKET2 A
          LEFT JOIN FUS_CBC_CUST_MASTER_MV HO
            ON A.CUSTOMER_NO = HO.CM_CUSTNO
          JOIN FUS_CONN_STALE_HO_REG FCSH
            ON FCSH.FCSHR_HO_REG =
               HO.CM_HO_REGION_MINOR || ' (' || HO.CM_HO_REGION || ')'
          LEFT JOIN APPS.JTF_RS_SALESREPS@FUSION2SFA JRS
            ON A.SALE_ID = JRS.SALESREP_ID
            join fus_conn_telecom t 
            on t.fct_link_id=A.LINK_ID and
            t.fct_header_id=A.HEADER_ID
            WHERE 1 = 1
           AND ((TRUNC(SYSDATE) - trunc(A.BOOKED_DATE)) > 60)  
           AND t.fct_flow_status in (1,2)
           /*AND B.FCI_ID NOT IN
               (SELECT FCI_ID
                  FROM FUS_CONN_STALE_BIN
                 WHERE (FCSB_ACTIVE_STATUS = 'Y' OR FCSB_ACTIVE_STATUS = 'R')
                   and b.fci_active_status = 'SB')
           AND DC.FCDC_ACTIVE_STATUS = 'Y') SBD
           WHERE 1 = 1*/)";
        $res = DB::ExecuteQuery($query);
        return $res;
    }

    function get_rf_issue_stale() {
        $session = HttpRequest::GetSessionParm('USER_SESSION');
        $query = "SELECT *
  FROM (SELECT DISTINCT A.Bucket_Type,
                        T.FCT_ID,
                        HEADER_ID,
                        FCT_RSDE_NAME,
                        ORDER_NO,
                        A.LINK_ID,
                        CUSTOMER_NAME,
                        CITY,
                        REGION_NAME,
                        ACTIVITY,
                        BOOKED_DATE,
                        SITECODE,
                        LINK_LAST_MILE,
                        LINK_SPEED || '-' || initcap(LINK_SPEED_UNIT) AS BANDWIDTH,
                        LINK_TYPE,
                        A.BOOKED_DATE BOOKED_DATE1,
                        JRS.PERSON_ID,
                         CM_HO_REGION_MINOR || ' (' || CM_HO_REGION || ')' as HO_LOCATION,
                        SALE_ID,
                        (SELECT LISTAGG(FPM.FPM_PM_NAME, ', ') WITHIN GROUP(ORDER BY FPM.FPM_PM_NAME) FPM_PM_NAME
                           FROM FUS_CUS_PM_MAPPING FCPM, FUS_PM_MASTER FPM
                          WHERE FCPM.FPM_ID = FPM.FPM_ID
                            AND A.CUSTOMER_NO = FCPM.FCPM_CUS_CODE) AS PM_NAME
          FROM FUS_LINK_BUCKET2 A
          LEFT JOIN FUS_CBC_CUST_MASTER_MV HO
            ON A.CUSTOMER_NO = HO.CM_CUSTNO
          JOIN FUS_CONN_STALE_HO_REG FCSH
            ON FCSH.FCSHR_HO_REG =
               HO.CM_HO_REGION_MINOR || ' (' || HO.CM_HO_REGION || ')'
          LEFT JOIN APPS.JTF_RS_SALESREPS@FUSION2SFA JRS
            ON A.SALE_ID = JRS.SALESREP_ID
          join fus_conn_telecom t
            on t.fct_link_id = A.LINK_ID
           and t.fct_header_id = A.HEADER_ID
          join fus_non_impl_stale_bin fsb
            on fsb.fct_id = t.fct_id
         WHERE 1 = 1
           AND ((TRUNC(SYSDATE) - trunc(A.BOOKED_DATE)) > 60)
           AND t.fct_flow_status = 6
           and fsb.fni_roof_issue in (1, 2))";
        $res = DB::ExecuteQuery($query);
        return $res;
    }
function am_pend_details_nml($condition,$user_name){

        $query = "SELECT *  FROM (SELECT DISTINCT B.FCI_ID,HEADER_ID,FCI_RSDE_NAME,CUSTOMER_NO,CUSTOMER_JOB,ORDER_NO,A.LINK_ID,A.LINE_ID,CUSTOMER_NAME,
                        CITY,REGION_NAME,ACTIVITY,BOOKED_DATE,SITECODE,LINK_LAST_MILE,LINK_SPEED || '-' || initcap(LINK_SPEED_UNIT) AS BANDWIDTH,
                        LINK_TYPE,t.fct_am_remarks am_remarks,t.FCT_LINK_TYPE,t.fct_id,t.fct_pmo_remarks PMO_REMARKS,A.BOOKED_DATE BOOKED_DATE1,
                        CM_HO_REGION_MINOR || ' (' || CM_HO_REGION || ')' as HO_LOCATION,T.Fct_current_Status,T.fct_link_status,FCT_CANCEL_ON,
                        SALE_ID
          FROM FUS_LINK_CONNECTIVITY A
          LEFT JOIN FUS_CBC_CUST_MASTER_MV HO
            ON A.CUSTOMER_NO = HO.CM_CUSTNO
          join FUS_CONN_IMPL B
            ON A.LINK_ID = B.FCI_LINKID
           AND A.HEADER_ID = B.FCI_HEADER_ID
          join fus_conn_telecom t
            ON t.fct_fci_id = b.fci_id
         WHERE 1 = 1/* and T.Fct_current_Status = 4 and t.fct_link_type = 'SB'*/ /*and T.fct_link_status = 'LMC'*/) t join (select distinct user_name,account_number from (with amd as
(SELECT papf.full_name as AM, hca.account_number, jrgt.group_name, jrgb.attribute1 acc_role, jrgb.attribute2 region,papf.CREATION_DATE,
NVL(SUBSTR(papf.email_address, 0, INSTR(papf.email_address, '@')-1), papf.email_address) AS user_name,papf.email_address
        FROM apps.as_accesses_all_all@fusion2sfa acc,
        apps.fnd_user@fusion2sfa            fu,
        apps.jtf_rs_groups_tl@fusion2sfa    jrgt,
        apps.jtf_rs_groups_b@fusion2sfa     jrgb,
        apps.hz_cust_accounts@fusion2sfa hca,
        apps.per_all_people_f@fusion2sfa papf
        WHERE fu.employee_id = acc.person_id
        and papf.PERSON_ID = acc.person_id
        and sysdate between papf.EFFECTIVE_START_DATE and papf.EFFECTIVE_END_DATE
        AND acc.SALES_LEAD_ID IS NULL AND acc.lead_id IS NULL and jrgt.GROUP_ID = jrgb.group_id
        AND jrgt.GROUP_ID = acc.sales_group_id AND hca.party_id = acc.customer_id and jrgt.GROUP_NAME not like '%OPG%' 
        and jrgb.attribute1 = 'Account Manager' order by papf.CREATION_DATE desc) 
        select lower(user_name ) user_name,account_number from (select user_name,account_number, creation_date,max(creation_date) over 
        (partition by account_number) last_creation_date from amd ) where creation_date = last_creation_date)) am 
        on am.account_number = t.CUSTOMER_NO where user_name = '".$user_name."' $condition";
        $res = DB::ExecuteQuery($query);
        return $res;
    }
 
}
