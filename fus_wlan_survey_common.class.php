<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M 
# DATE         : 13-03-2018
# DESCRIPTION  : FUS CONN AMS IMPL COMMON FUNCTIOS
#
############################################################################
include_once("../../common.php");
$usersession = HttpRequest::GetSessionParm('USER_SESSION');

class FUS_WLAN_SURVEY_COMMON {

    var $User_Session;
    var $FUS_OT_IMPL;
    var $FUS_CONN_WELCOME_MAIL;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
    }

    function get_site_survey_details($primary_id) {
        $query = "select * from FUS_WLAN_SITE_SURVEY where FWSS_ID=" . $primary_id." order by FWSS_ID asc";
        $results = DB :: ExecuteQuery($query);
//        print_r($results);exit;
        return $results;
    }
	function get_survey_details($smaster_id) {
        $query = "select * from fus_wlan_survey_det where fwss_id=" . $smaster_id." order by fwsd_id asc";
        $results = DB :: ExecuteQuery($query);
//        print_r($results);exit;
        return $results;
    }
    function check_already_exists($smaster_id) {
        $query = "select * from fus_wlan_survey_det where fwsd_id=" . $smaster_id." order by fwsd_id asc";
        $results = DB :: ExecuteQuery($query);
        return $results;
    }
     function get_cust_am_details($primary_id) { 
         $query = "select s.fwss_am_created_by,S.FWSS_FTO_CREATED_BY,TO_CHAR(s.FWSS_FTO_CREATED_ON,'DD-MON-YY') as FWSS_FTO_CREATED_ON,  
       TO_CHAR(s.fwss_am_created_on,'DD-MON-YY') as fwss_am_created_on,c.fcrc_cust_name,s.FWSS_CONTACT_PERSON,s.FWSS_CUST_ADDR,s.FWSS_MWIFI_REMARK,s.FWSS_MWIFI_STATUS, 
       s.fwss_survey_type,s.fwss_state,s.fwss_city,s.fwss_wsg_group,  
       s.fwss_no_of_floors,s.fwss_cust_addr,s.fwss_contact_person,s.fwss_contact_person_number ,s.fwss_am_rem,s.fwss_req_cont_number,s.FWSS_MWIFI_APPROVE_FILE,s.FWSS_AM_REM
  from fus_wlan_site_survey s     
  join fus_conn_req_cust c     
    on c.fcrc_id = s.fcrc_id      
 where s.fwss_status = 'Y'
   and c.fcrc_cust_status = 'Y' and s.fwss_id='".$primary_id."'";
//        echo $query;exit;  
        $results = DB :: ExecuteQuery($query);
        return $results;
    }
 function get_cust_all_details($primary_id) {   
         $query = "select s.*,TO_CHAR(s.fwss_am_created_on,'DD-MON-YY') as fwss_am_created_on,c.*
  from fus_wlan_site_survey s       
  join fus_conn_req_cust c     
    on c.fcrc_id = s.fcrc_id      
 where s.fwss_status = 'Y'
   and c.fcrc_cust_status = 'Y' and s.fwss_id='".$primary_id."'"; 
        $results = DB :: ExecuteQuery($query);
        return $results;
    }	

}
