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

class FUS_CONN_AMS_IMPL_COMMON_T { 

    var $User_Session;
    var $FUS_OT_IMPL;
    var $FUS_CONN_WELCOME_MAIL;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
    }

    function ams_view($link_id, $header_id) {
        $query = "select * from FUS_LINK_AMS_CONNECTIVITY where link_id='" . $link_id . "' and header_id='" . $header_id . "'";
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function ams_impl_view($link_id) {
        $query = "select *
  from FUS_LINK_AMS_CONNECTIVITY vc
   join fus_conn_ams_impl vi
    on vc.LINK_ID = vi.fcai_linkid
   and vc.HEADER_ID = vi.fcai_header_id
   and vi.fcai_active_status = 'Y'
 and vi.fcai_linkid='" . $link_id . "'";
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_rsdm_links($link_id = '', $cust_name = '',$reg) {
        $condition = '';
        if ($link_id) {
            $condition .= " and link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and customer_name like '" . $cust_name . "%'";
        }

        $query = "select case
         when c.OPG_FORM_CONTEXT = 'AMS IX Transport' then
          'Yes'
         else
          'No'
       end trans_type,
       case
         when c.HUB_SPOKE_POINT='Point A'  then 'Point A'
          else
         'Point B'
       end point_type,
       case
         when (substr(sitecode,1,6) ='RABALE' and NVL(c.HUB_SPOKE_POINT,'Point B') <> 'Point A') then 'Sify Dc'
           when (substr(sitecode,1,6) <>'RABALE' and substr(sitecode,1,4) <>'LVSB') then 'Customer End'
          else
         'Other Dc'
       end dc_type,
       c.SITECODE,
       
       c.*
                from FUS_LINK_AMS_CONNECTIVITY c
                where not exists (select *
          from fus_conn_ams_impl a
         where a.fcai_linkid = c.LINK_ID
           and a.fcai_header_id = c.HEADER_ID and a.fcai_active_status='Y') AND REGION_NAME = '".$reg."'$condition";
        //echo $query;exit;
        
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    public function get_rsde_by_userid($user_id) {
        $query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FREM_MANAGER_NAME = '" . $user_id . "'";
        return DB::ExecuteQuery($query);
    }

    function get_dc_network_links($link_id = '', $cust_name = '', $getId = '') {
         $session = HttpRequest::GetSessionParm('USER_SESSION');
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
        $join = '';
        if ($getId == 2) {

            $status_condition = " and  c.SITECODE = 'RABALE-MUMBAI' and  i.fcai_dc_status is null";
        } else if ($getId == 3) {
//            $join = " join fus_conn_ams_impl i
//    on c.HEADER_ID = i.fcai_header_id
//   and c.LINK_ID = i.fcai_linkid ";
            $status_condition = " and c.SITECODE = 'RABALE-MUMBAI' and  i.fcai_dc_status =1";
        } else if ($getId == 4) {
            $status_condition = " and (i.FCAI_NOC_TRANS_STATUS =1 or FCAI_DC_STATUS =1  or fcai_west_netops_status =1) and i.fcai_rm_status=1 and FCAI_RM_CROSS_STATUS is null";
        } else if ($getId == 5) {
            $status_condition = " and (i.FCAI_NOC_TRANS_STATUS =1 or FCAI_DC_STATUS =1  or fcai_west_netops_status =1) and i.fcai_rm_status=1 and FCAI_RM_CROSS_STATUS =1";
        } else if ($getId == 6) {
            $status_condition = " and i.fcai_rm_status=1 and i.fcai_rsde_name='".$session->UserLogin."' and i.fcai_rsde_status is null";
        } else if ($getId == 11) {
            $status_condition = " and i.fcai_rm_status=1";
        }else if ($getId == 12) {
            $status_condition = " and i.fcai_rm_status=1 and i.fcai_rsde_status =1 and i.fcai_rsde_name='".$session->UserLogin."'";
        } else if ($getId == 50) {
            $status_condition = " and i.fcai_ams_status=1 and i.fcai_opg_status is null";
        } else if ($getId == 51) {
            $status_condition = " and i.fcai_ams_status=1 and i.fcai_opg_status=1";
        } else {
            $status_condition = '';
        }
        $query = "select case
         when c.OPG_FORM_CONTEXT = 'AMS IX Transport' then
          'Yes'
         else
          'No'
       end trans_type,
       case
         when c.HUB_SPOKE_POINT='Point A'  then 'Point A'
          else
         'Point B'
       end point_type,
       case
         when (substr(sitecode,1,6) ='RABALE' and NVL(c.HUB_SPOKE_POINT,'Point B') <> 'Point A') then 'Sify Dc'
           when (substr(sitecode,1,6) <>'RABALE' and substr(sitecode,1,4) <>'LVSB') then 'Customer End'
          else
         'Other Dc'
       end dc_type,
       c.SITECODE,   c.*,i.*
  from fus_link_ams_connectivity c
  join fus_conn_ams_impl i
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid
 where  i.fcai_active_status = 'Y'
   $status_condition $condition";
//        echo $query;exit;
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_rsde_links($link_id = '', $cust_name = '', $getId = '') {
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
        $query = "select *
  from fus_conn_ams_impl i
  join fus_link_ams_connectivity c
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid
   where i.fcai_active_status = 'Y' and i.fcai_rm_status=1
    $condition";
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_ams_dashboard_links($link_id = '', $cust_name = '', $getId = '') {
        $session = HttpRequest::GetSessionParm('USER_SESSION');
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
        if ($getId == 1) { //Ams portal pending
            $status_condition = " and (c.HUB_SPOKE_POINT is null or c.HUB_SPOKE_POINT = 'Point B')
   and ((i.fcai_noc_trans_status = 1 and c.OPG_FORM_CONTEXT='AMS IX Transport') or   i.FCAI_NOC_STATUS = 1 )
   and i.fcai_rm_cross_status = 1
   and i.FCAI_AMS_STATUS is null";
        } else if ($getId == 2) {//pending with noc provisioning
            $status_condition = "   and (i.fcai_dc_status = 1 or i.fcai_west_netops_status = 1 or FCAI_NOC_TRANS_STATUS =1) and i.FCAI_NOC_STATUS is null";
        } else if ($getId == 3) {//pending for RSDE IR upload
            $status_condition = " and i.FCAI_NOC_STATUS=1 and (C.HUB_SPOKE_POINT = 'Point A' or (i.fcai_ams_status = 1 and (C.HUB_SPOKE_POINT='Point B' or C.HUB_SPOKE_POINT is null))) and i.FCAI_IR_STATUS is null and i.fcai_rsde_name='" . $session->UserLogin . "'";
        } else if ($getId == 4) {// RSDE IR upload Completed
            $status_condition = "  and i.FCAI_NOC_STATUS=1 and (C.HUB_SPOKE_POINT = 'Point A' or (i.fcai_ams_status = 1 and (C.HUB_SPOKE_POINT='Point B' or C.HUB_SPOKE_POINT is null))) and i.FCAI_IR_STATUS =1 and i.fcai_rsde_name='" . $session->UserLogin . "'";
        } else if ($getId == 5) {// NOC Provision completed
            $status_condition = "   and (i.fcai_dc_status=1 or i.fcai_west_netops_status=1 ) and i.FCAI_NOC_STATUS=1 ";
        } else if ($getId == 9) {// AMS completed
            $status_condition = " and i.FCAI_NOC_STATUS=1  and i.FCAI_AMS_STATUS =1";
        } else {
            $status_condition = "";
        }

        $query = "select case
         when c.OPG_FORM_CONTEXT = 'AMS IX Transport' then
          'Yes'
         else
          'No'
       end trans_type,
       case
         when c.HUB_SPOKE_POINT='Point A'  then 'Point A'
          else
         'Point B'
       end point_type,
       case
         when (substr(sitecode,1,6) ='RABALE' and NVL(c.HUB_SPOKE_POINT,'Point B') <> 'Point A') then 'Sify Dc'
           when (substr(sitecode,1,6) <>'RABALE' and substr(sitecode,1,4) <>'LVSB') then 'Customer End'
          else
         'Other Dc'
       end dc_type,
       c.SITECODE,i.*,c.*
  from fus_conn_ams_impl i
  join fus_link_ams_connectivity c
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid 
   where i.fcai_active_status = 'Y'  and i.fcai_rm_cross_status=1$status_condition$condition";

//        echo $query;exit;
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_ams_lvsb_links($link_id = '', $cust_name = '', $getId = '') {
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
        if ($getId == '6') {
            $join = '';
            $status_condition = " and  FCAI_WEST_NETOPS_STATUS  is null";
        } else if ($getId == '8') {
//            $join = "  join fus_conn_ams_impl i
//    on c.HEADER_ID = i.fcai_header_id
//   and c.LINK_ID = i.fcai_linkid";
            $status_condition = " and  FCAI_WEST_NETOPS_STATUS =1";
        } else {
            $join = '';
            $status_condition = " ";
        }
        $query = "select *
  from fus_link_ams_connectivity c
  join fus_conn_ams_impl i
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid
 where i.fcai_active_status = 'Y'
   and i.fcai_rm_status = 1
   and c.SITECODE like 'LVSB%'
   and (c.HUB_SPOKE_POINT = 'Point B' or c.HUB_SPOKE_POINT is null) $status_condition$condition";
//        echo $query;
//        exit;
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_ams_transport_links($link_id = '', $cust_name = '', $getId = '') {
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
        if ($getId == '7') {
            $status_condition = " and i.fcai_rsde_status=1 and i.FCAI_NOC_TRANS_STATUS is null";
        } else if ($getId == '10') {
            $status_condition = " and i.FCAI_NOC_TRANS_STATUS =1";
        } else {
            $status_condition = '';
        }
        $query = "select case
         when c.OPG_FORM_CONTEXT = 'AMS IX Transport' then
          'Yes'
         else
          'No'
       end trans_type,
       case
         when c.HUB_SPOKE_POINT='Point A'  then 'Point A'
          else
         'Point B'
       end point_type,
       case
         when (substr(sitecode,1,6) ='RABALE' and NVL(c.HUB_SPOKE_POINT,'Point B') <> 'Point A') then 'Sify Dc'
           when (substr(sitecode,1,6) <>'RABALE' and substr(sitecode,1,4) <>'LVSB') then 'Customer End'
          else
         'Other Dc'
       end dc_type,
       c.SITECODE,c.*,i.*
  from fus_conn_ams_impl i
  join fus_link_ams_connectivity c
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid
 where i.fcai_active_status = 'Y'
   and c.OPG_FORM_CONTEXT = 'AMS IX Transport'
   and i.fcai_rm_status = 1 and c.HUB_SPOKE_POINT ='Point A'$status_condition$condition";
//        echo $query;
//        exit;
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_opg_rejected($link_id = '', $cust_name = '', $getId = '') {
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
//        if ($getId == '7') {
//            $status_condition = " and i.FCAI_NOC_TRANS_STATUS is null";
//        } else if ($getId == '10') {
//            $status_condition = " and i.FCAI_NOC_TRANS_STATUS =1";
//        } else {
//            $status_condition = '';
//        }
        $query = "select case
         when c.OPG_FORM_CONTEXT = 'AMS IX Transport' then
          'Yes'
         else
          'No'
       end trans_type,
       case
         when c.HUB_SPOKE_POINT='Point A'  then 'Point A'
          else
         'Point B'
       end point_type,
       case
         when (substr(sitecode,1,6) ='RABALE' and NVL(c.HUB_SPOKE_POINT,'Point B') <> 'Point A') then 'Sify Dc'
           when (substr(sitecode,1,6) <>'RABALE' and substr(sitecode,1,4) <>'LVSB') then 'Customer End'
          else
         'Other Dc'
       end dc_type,
       c.SITECODE,
       
       c.*,i.*
  from fus_conn_ams_impl i
  join fus_link_ams_connectivity c
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid
 where i.fcai_active_status = 'Y'
   and i.fcai_rm_status = 1  and i.fcai_opg_status=1
   and i.fcai_opg_ir_status=41 and i.FCAI_IR_STATUS = 1 $condition";
//      echo $query;exit;
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_ams_rm_dash($link_id = '', $cust_name = '', $getId = '') {
        $condition = '';
        if ($link_id) {
            $condition .= " and c.link_id='" . $link_id . "'";
        } else if ($cust_name) {
            $condition .= " and c.customer_name like '" . $cust_name . "%'";
        }
//        if ($getId == 2) {
//            $status_condition = " and c.SITECODE = 'RABALE-MUMBAI'  and (c.HUB_SPOKE_POINT='Point B' or c.HUB_SPOKE_POINT is null) and i.fcai_dc_status is null";
//        } else if ($getId == 3) {
//            $status_condition = " and c.SITECODE = 'RABALE-MUMBAI' and  i.fcai_dc_status =1";
//        } else 
        if ($getId == 4) {
            $status_condition = " and (i.FCAI_NOC_TRANS_STATUS =1 or FCAI_DC_STATUS =1  or fcai_west_netops_status =1)  and FCAI_RM_CROSS_STATUS is null";
        }
        else if ($getId == 5) {
            $status_condition = " and FCAI_RM_CROSS_STATUS =1";
        } 
        else if ($getId == 6) {
            $status_condition = " and i.fcai_rm_status=1";
        } else if ($getId == 11) {
            $status_condition = " and i.fcai_rm_status=1";
        } else if ($getId == 50) {
            $status_condition = " and i.fcai_opg_status is null";
        } else if ($getId == 51) {
            $status_condition = " and i.fcai_opg_status=1";
        } else {
            $status_condition = '';
        }
        $query = "select *
  from fus_conn_ams_impl i
  join fus_link_ams_connectivity c
    on c.HEADER_ID = i.fcai_header_id
   and c.LINK_ID = i.fcai_linkid
   where i.fcai_active_status = 'Y' $status_condition $condition";
//        echo $query;
//        exit;

        $results = DB :: ExecuteQuery($query);
        return $results;
    }

    function get_for_pan_india($status, $link_id, $city_name, $order_no, $customer_name, $region_name) {
//        echo $order_no;exit;
        $condition = '';
        if (trim($link_id) != "") {
            if (strstr($link_id, ',')) {
                $link_arr = explode(',', trim($link_id));
                if (count($link_arr) > 0) {
                    $link_val = '';
                    foreach ($link_arr as $link) {
                        $link_val .= "'" . $link . "',";
                    }
                    $condition .= " AND A.LINK_ID IN (" . rtrim(trim($link_val), ',') . ")";
                }
            } else {
                $condition .= " AND A.LINK_ID ='" . $link_id . "'";
            }
        } if ($city_name) {
            $condition .= " AND UPPER(A.CITY) = '" . trim(strtoupper($city_name)) . "'";
        } if ($order_no) {
            $condition .= " AND A.ORDER_NO IN(" . trim($order_no) . ",0)";
        } if ($customer_name) {
            $condition .= " AND A.CUSTOMER_NAME  LIKE '" . trim(str_replace(array("'", "\""), "''", htmlspecialchars($customer_name))) . "%'";
        }
        if ($region_name) {
            if ($region_name == 'ALL') {
                $condition .= '';
            } else {
                $condition .= " AND A.REGION_NAME = '" . trim($region_name) . "'";
            }
        }
        if ($status == 'ERP' && ($link_id || $city_name || $order_no || $customer_name || $region_name)) {
            $query = "select 0 as FCI_ID,
       A.HEADER_ID,
       A.ORDER_NO,
       A.LINK_ID,
       A.CITY,
       A.CUSTOMER_NAME,
       A.CUSTOMER_NO,
       A.ACTIVITY,
       A.LINK_LAST_MILE,
       A.LINK_TYPE,
       A.SITECODE,
       A.opg_form_context ORDERED_ITEM,
       A.LINK_SPEED || '-' || initcap(A.LINK_SPEED_UNIT) AS LINK_SPEED,
       '' AS FCI_RM_NAME,
       '' AS FCI_RSDE_NAME,
       'Booked in ERP' AS PO_STATUS,
       A.REGION_NAME,
       'Pending With RM' AS FSM_PENDING_STATUS,
       TO_CHAR(A.BOOKED_DATE, 'YYYY-MM-DD') AS BOOKED_DATE
  from FUS_LINK_AMS_CONNECTIVITY A
 where not exists (select *
          from fus_conn_ams_impl B
         where B.fcai_linkid = A.LINK_ID
           and B.fcai_header_id = A.HEADER_ID
           and B.fcai_active_status = 'Y')$condition";
        } else if ($status != 'ERP') {
            if ($status == 'Y') {
                $close_cond = " and (FCAI_OPG_STATUS is null or (FCAI_OPG_STATUS =1 and FCAI_IR_STATUS = 2))";
            } else if ($status == 'N') {
                $close_cond = " and (FCAI_OPG_STATUS =1 or FCAI_IR_STATUS=1 or fcai_opg_ir_status=40)";
            } else {
                $close_cond = '';
            }

            $query = "select B.FCAI_ID as FCI_ID,
       '' as FCI_DEMO_ID,
       '' as FCI_DEMO_IMPL_ID,
       A.HEADER_ID,
       A.ORDER_NO,
       A.CITY,
       A.LINK_ID,
       A.CUSTOMER_NAME,
       A.CUSTOMER_NO,
       A.ACTIVITY,
       A.LINK_LAST_MILE,
       A.LINK_TYPE,
       A.SITECODE,
       A.opg_form_context ORDERED_ITEM,
       A.LINK_SPEED || '-' || initcap(A.LINK_SPEED_UNIT) AS LINK_SPEED,
       B.FCAI_RM_NAME,
       B.fcai_rsde_name,
       
       case
        when B.Fcai_Rsde_Status = 1  and (
              ((A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              A.SITECODE = 'RABALE-MUMBAI' and FCAI_DC_STATUS is null ) or (A.HUB_SPOKE_POINT = 'Point A' and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 and
              B.FCAI_NOC_TRANS_STATUS is null) or  (A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              A.SITECODE = 'LVSB-MUMBAI' and FCAI_RM_STATUS = 1 and
              B.Fcai_West_Netops_Status is null and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 ) then
          'RSDE Completed'
        /*when B.Fcai_Rsde_Status =1 and (FCAI_DC_STATUS is not null or Fcai_West_Netops_Status is not null  or (A.HUB_SPOKE_POINT = 'Point B' and Fcai_West_Netops_Status is null)) then 'RSDE Completed'*/
         when (A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              A.SITECODE = 'RABALE-MUMBAI' and FCAI_DC_STATUS = 1 and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 and
              b.fcai_noc_status is null then
          'Cross Connected By Dc Network'
       
         when (A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              A.SITECODE = 'LVSB-MUMBAI' and B.Fcai_West_Netops_Status = 1 and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 and
              b.fcai_ams_status is null then
          'West Netops'
         when B.FCAI_RM_CROSS_STATUS = 1 and
              (((NVL(B.FCAI_DC_STATUS, 0) <> 1 and
              (A.HUB_SPOKE_POINT = 'Point B' or A.HUB_SPOKE_POINT is null)) or
              (NVL(B.FCAI_NOC_TRANS_STATUS, 0) <> 1 and
              (A.HUB_SPOKE_POINT = 'Point A' or A.HUB_SPOKE_POINT is null)) or
              (NVL(B.FCAI_WEST_NETOPS_STATUS, 0) <> 1) and
              (A.HUB_SPOKE_POINT = 'Point B' or A.HUB_SPOKE_POINT is null))) and
              B.Fcai_Noc_Status is null then
          'RM Assigned to RSDE'
         when B.FCAI_AMS_STATUS = 1 and FCAI_NOC_STATUS = 1 and
              FCAI_IR_STATUS is null then
          'AMS Completed'
         when B.FCAI_NOC_STATUS = 1 and ((B.FCAI_AMS_STATUS is null and NVL(A.HUB_SPOKE_POINT,'Point B') = 'Point B') or B.Fcai_Ir_Status is null) then
          'NOC Provision'
         when FCAI_NOC_STATUS = 1 and
              B.FCAI_IR_STATUS = 1 and B.FCAI_OPG_STATUS is null then
          'IR Uploaded BY RSDE'
              
         when A.HUB_SPOKE_POINT = 'Point A' and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 and
              B.FCAI_NOC_TRANS_STATUS = 1 and b.fcai_ir_status is null then
          'Transport Activated'
         when NVL(B.FCAI_RM_CROSS_STATUS, 0) <> 1 and B.Fcai_Rm_Status = 1 then
          'RM Assigned'
          when NVL(B.FCAI_OPG_STATUS, 0) IN (1) and B.FCAI_OPG_IR_STATUS = 41 and b.fcai_ir_status =1 then
          'Ir Rejected By OPG'
          when NVL(B.FCAI_OPG_STATUS, 0) IN (1) and B.FCAI_OPG_IR_STATUS = 41 and b.fcai_ir_status =2 then
          'Ir Reuploaded by RSDE'
         when NVL(B.FCAI_OPG_STATUS, 0) IN (1) and B.FCAI_OPG_IR_STATUS = 40 then
          'Closed'
       
       End as PO_STATUS,
       A.REGION_NAME,
       case
        when B.Fcai_Rsde_Status is null then 'Pending With RSDE'
         when (A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              A.SITECODE = 'RABALE-MUMBAI' and FCAI_RM_STATUS = 1 and
              FCAI_DC_STATUS is null and NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 then
          ' Pending with Dc Network'
         when (A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              A.SITECODE = 'LVSB-MUMBAI' and FCAI_RM_STATUS = 1 and
              B.Fcai_West_Netops_Status is null and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 then
          'Pending With West Netops'
         when (FCAI_DC_STATUS = 1 or B.Fcai_West_Netops_Status = 1 or
              FCAI_NOC_TRANS_STATUS = 1) and B.FCAI_RM_CROSS_STATUS is null then
          'Pending for RM Transport And Cross Connect Ready'
         when ((A.HUB_SPOKE_POINT = 'Point A' and
              B.Fcai_Noc_Trans_Status = 1) or
              ((A.HUB_SPOKE_POINT is null or A.HUB_SPOKE_POINT = 'Point B') and
              B.FCAI_DC_STATUS = 1) or
              ((A.HUB_SPOKE_POINT = 'Point B' or A.HUB_SPOKE_POINT is null) and
              A.SITECODE = 'LVSB-MUMBAI' and B.Fcai_West_Netops_Status = 1)) and
              b.fcai_noc_status is null then
          'Pending with NOC Provision'
         when B.FCAI_NOC_STATUS = 1 and
              (A.HUB_SPOKE_POINT = 'Point B' or A.HUB_SPOKE_POINT is null) and
              FCAI_AMS_STATUS is null then
          'Pending With AMS'
         when B.FCAI_AMS_STATUS = 1 and FCAI_NOC_STATUS = 1 and
              B.FCAI_IR_STATUS is null then
          'Pending With IR Upload'
         when FCAI_NOC_STATUS = 1 and A.HUB_SPOKE_POINT = 'Point A' and
              B.FCAI_IR_STATUS is null then
          'Pending With IR Upload'
         when  FCAI_NOC_STATUS = 1 and 
              B.Fcai_Opg_Ir_Status in (40, 41, '') and
              B.FCAI_IR_STATUS in (1, 2) and (b.fcai_opg_status is null or b.fcai_opg_status=1) then
          'Pending With OPG'
         when B.FCAI_AMS_STATUS = 1 and FCAI_NOC_STATUS = 1 and
              B.FCAI_IR_STATUS = 1 and b.fcai_opg_status is null then
          'Pending With OPG'
         when A.HUB_SPOKE_POINT = 'Point A' and
              NVL(B.FCAI_RM_CROSS_STATUS, 0) = 1 and
              B.FCAI_NOC_TRANS_STATUS is null then
          'Pending for Transport Activation'
         when NVL(B.FCAI_OPG_STATUS, 0) IN (1) and B.FCAI_OPG_IR_STATUS = 40 then
          'Closed'
       End as FSM_PENDING_STATUS,
       '' as COMMERCIAL_STATUS,
       TO_CHAR(A.BOOKED_DATE, 'YYYY-MM-DD') AS BOOKED_DATE,
       B.FCAI_ACTIVE_STATUS,
       '' AS DIS_LINK_ID,
       0 AS DIS_HEADER_ID
  from fus_conn_ams_impl B
  join fus_link_ams_connectivity A
    on A.HEADER_ID = B.fcai_header_id
   and A.LINK_ID = B.fcai_linkid
 where B.fcai_active_status = 'Y'
   and B.fcai_rm_status = 1$close_cond$condition";
        } else {
            $query = "";
        }
        echo $query;
        exit; 
        $results = DB :: ExecuteQuery($query);
        return $results;
    }

}
