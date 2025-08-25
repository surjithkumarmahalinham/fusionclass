<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M 
# DATE         : 03-JUL-2018
# DESCRIPTION  : FUS CONN IMPL COMMON FUNCTIOS
# MODIFIED DATE :18-07-207
# MODIFIED BY  : KALAI ARASI M
# REASON       : Common function for crack team work flow
############################################################################
include_once("../../common.php");
$usersession = HttpRequest::GetSessionParm('USER_SESSION');

class FUS_CRACK_TEAM_COMMON {

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
        $this->FUS_OT_IMPL = new FUS_CONN_IMPL();
        $this->FUS_CONN_WELCOME_MAIL = new FUS_CONN_WELCOME_MAIL();
    }

    function get_region_master() {
        $query = "select distinct  upper(CM_HO_REGION) as HO_REGION
  from FUS_CBC_CUST_MASTER_MV m
 where cm_ho_region_minor is not null order by HO_REGION asc";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

    function get_pm_lists() {
        $query = "select distinct p.fpm_id,p.fpm_pm_name
						  from fus_pm_master p
						  join fus_cus_pm_mapping m
							on m.fpm_id = p.fpm_id";
        return DB::ExecuteQuery($query);
    }

    function get_edit_pm($ho_region) {
        $query = "select distinct t.program_manager,fpm_id from fusion_pms_report_mv t  left join fus_pm_master p
  on p.fpm_pm_name =t.Program_manager"
                . " where upper(t.ho_location)='" . $ho_region . "' and program_manager is not null and fpm_id is not null and p.fpm_active_status='Y'";

        return DB::ExecuteQuery($query);
    }

    function get_ho_based_pm($ho_region, $fpluid = '') {
        $subquery = "select u.fplu_pm_users from fus_pm_lead_users u where u.fplu_status = 'Y'";
        $sub_results = DB::ExecuteQuery($subquery);
        $sub_qry_array = array();
        if ($sub_results) {
            foreach ($sub_results as $sub_result) {
                $sub_qry_array[] = $sub_result['FPLU_PM_USERS'];
            }
        }
        $fpm_id = implode(',', $sub_qry_array);
        if ($fpluid) {
            $condition .= " ";
        } else {
            if ($fpm_id) {
                $sub_condition = " and pm.fpm_id not in (" . $fpm_id . ")";
            } else {
                $sub_condition = "";
            }

            $condition .= " and pm.fpm_pm_name not in
       (select u.fplu_pm_lead_name
          from fus_pm_lead_users u
         where u.fplu_status = 'Y') $sub_condition ";
        }


        $query = "select distinct pm.fpm_pm_name
  from FUS_CBC_CUST_MASTER_MV m
  left join fus_cus_pm_mapping p
    on p.fcpm_cus_code = m.cm_custno
  join fus_pm_master pm
    on pm.fpm_id = p.fpm_id
     join fus_user_appmaster u
    on upper(u.fua_loginname)=pm.fpm_pm_name
 where p.fcpm_active_status = 'Y'
  and u.fua_status='Y' 
  and lower(pm.fpm_pm_name) in ('atul_tufchi', 'pinakin_desai','saurabh.srivastava','jagdishh.bhuva','mriganka.dey','ajithkumar.purushothaman','praveen_sathyan','manjunath.lagali','anil.kadam','kartick.jayaram') 
   $condition
   /*and upper(m.cm_ho_region) = '" . $ho_region . "'*/ order by pm.fpm_pm_name asc";

        return DB::ExecuteQuery($query);
    }

    function get_edit_except_pm_lists($lead_name, $region_name) {
        if ($region_name) { //uncomment on live
            //$condition = " and upper(t.ho_location)='" . $region_name . "'";
           $condition = '';
        } else {
            $condition = '';
        }


        $query = "select distinct t.program_manager,fpm_id from fusion_pms_report_mv t  left join fus_pm_master p
  on p.fpm_pm_name =t.Program_manager"
                . " where  program_manager is not null and fpm_id is not null and program_manager <>'" . $lead_name . "'  and p.fpm_pm_name  not in (select u.fplu_pm_lead_name
                          from fus_pm_lead_users u
                         where u.fplu_status = 'Y') and p.fpm_active_status='Y'$condition";
        return DB::ExecuteQuery($query);
    }

    function get_ho_based_pm_except($lead_name = '', $region_name = '', $fpluid = '') {
        $subquery = "select u.fplu_pm_users from fus_pm_lead_users u where u.fplu_status = 'Y'";
        $sub_results = DB::ExecuteQuery($subquery);
        $sub_qry_array = array();
        if ($sub_results) {
            foreach ($sub_results as $sub_result) {
                $sub_qry_array[] = $sub_result['FPLU_PM_USERS'];
            }
        }
        $fpm_id = implode(',', $sub_qry_array);
        $condition = '';
        if ($region_name) { //uncomment on live
            $condition .= " and upper(cm.cm_ho_region) = '" . $region_name . "'";
        }
        if ($fpluid == '' && $fpm_id) {

            $condition .= " and p.fpm_id not in (" . $fpm_id . ")";
        }
        $query = "select distinct t.program_manager,fpm_id from fusion_pms_report_mv t  left join fus_pm_master p
  on p.fpm_pm_name =t.Program_manager left join FUS_CBC_CUST_MASTER_MV cm
    on cm.cm_custno = t.customer_no  join fus_user_appmaster u
    on upper(u.fua_loginname)=t.program_manager"
                . " where  u.fua_status='Y' and program_manager is not null and fpm_id is not null and program_manager <>'" . $lead_name . "'  and p.fpm_pm_name  not in (select u.fplu_pm_lead_name
                          from fus_pm_lead_users u
                         where u.fplu_status = 'Y') and p.fpm_active_status='Y'" . $condition . " order by program_manager asc";
//        echo $query;exit;

        return DB::ExecuteQuery($query);
    }

    /* ######### Get only PM users list (donot show users who is a PM Lead) ########## */

    function get_pm_users() {

        $query = "SELECT DISTINCT 
    p.fpm_id,
    p.fpm_pm_name
FROM
    fus_pm_master p
    JOIN fus_cus_pm_mapping m ON m.fpm_id = p.fpm_id
                                 AND p.fpm_pm_name NOT IN (
        SELECT
            fplu.fplu_pm_lead_name
        FROM
            fus_pm_lead_users fplu
        WHERE
            p.fpm_pm_name = fplu.fplu_pm_lead_name
    )";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

    /* ################################################################### */

    function get_pm_leads($fpluid) {
        if ($fpluid) {
            $condition = " and fplu_id='" . $fpluid . "'";
        } else {
            $condition = "";
        }

        $query = "SELECT distinct fplu_id,
                fplu_region,
                fplu_pm_lead_name,
               -- m.fpm_pm_name,
                fplu_pm_users
  FROM fus_pm_lead_users u
  /*LEFT JOIN fus_pm_master m
    ON m.fpm_id = u.fplu_pm_users*/
 WHERE u.fplu_status = 'Y'$condition";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

    function get_pm_lead_users($pid = '') {
        if ($pid) {
            $condition = " and FPLU_ID='" . $pid . "'";
        } else {
            $condition = "";
        }

        $query = "select * from fus_pm_lead_users where fplu_status='Y' $condition";
        return DB::ExecuteQuery($query);
    }

    function get_all_pending_links($linkid = '', $cust_name = '', $id = '') {
       $user_session = HttpRequest::GetSessionParm('USER_SESSION');
        //uncomment while move to live
        $condition = '';
        if ($linkid) {
            $condition .= " and c.LINK_ID = '" . $linkid . "'";
        }
        if ($cust_name) {

            $condition .= " and c.CUSTOMER_NAME like '" . $cust_name . "%'";
        }
        if ($id == 1 || $id == 3) {
            $exists = " NOT";
//            $status_cond = '';
        } else if ($id == 2) {
            $exists = '';
//            $status_cond = ' FCCT_FLOW_STATUS';
        }
                                if($id == 11 || $id == 12){
			$pm_cond = " ";
                                                  $exists = " NOT";
			if( $id == 12){
				$flow_cond = " and i.fci_flow_status > 24";
			}else{
				$flow_cond = " and i.fci_flow_status = 24";
			}
		}
		else{
			$pm_cond = " and pm.fpm_pm_name = upper('" . $user_session->UserLogin . "')";
			$flow_cond = " and i.fci_flow_status = 24";
		}

        //uncomment while move to live
       
        $condition = '';
        if ($linkid) {
            $condition .= " and c.LINK_ID = '" . $linkid . "'";
        }
        if ($cust_name) {

            $condition .= " and c.CUSTOMER_NAME like '" . $cust_name . "%'";
        }
        $query = "select c.ORDER_NO as ORDER_NUMBER,FPM_PM_NAME,
       c.LINK_TYPE,
       i.fci_project_status,
       i.FCI_ID,
       c.link_id,
       c.REGION_NAME,
       c.CUSTOMER_NO,
       c.CUSTOMER_NAME,
       c.LINK_ID,
       c.CITY,
       c.SITECODE,
       c.ACTIVITY,
       c.CUSTOMER_JOB,
       c.BOOKED_DATE,i.FCI_DOMAIN_CLASIFICATION,c.LINK_LAST_MILE,
       C.LINK_SPEED || '-' || C.LINK_SPEED_UNIT as Bandwidth,i.Fci_Domain_Clasification
  from fus_link_connectivity c
  join fus_conn_impl i
    on c.LINK_ID = i.fci_linkid
   and c.HEADER_ID = i.fci_header_id
   and i.fci_active_status = 'Y'$flow_cond
    and trunc(sysdate) - TRUNC(c.BOOKED_DATE) > 60
   and i.fci_project_status in
       ('CUSTOMER DOMAIN', 'CUSTOMER-DOMAIN', 'CUSTOMER_DOMAIN',upper('Customer domain'))
   and " . $exists . " EXISTS (SELECT 'X'
          FROM fus_conn_crack_track t
         WHERE t.FCI_ID = i.FCI_ID
           and t.fcct_status = 'Y')
  join (select fpm_pm_name, p.fcpm_cus_code
          from fus_pm_master m
          join fus_cus_pm_mapping p
            on p.fpm_id = m.fpm_id) pm
    on pm.fcpm_cus_code = c.CUSTOMER_NO
 where i.fci_opg_status is null $pm_cond$condition
union
select c.ORDER_NO as ORDER_NUMBER,FPM_PM_NAME,
       c.LINK_TYPE,
       i.fci_project_status,
       i.FCI_ID,
       c.link_id,
       c.REGION_NAME,
       c.CUSTOMER_NO,
       c.CUSTOMER_NAME,
       c.LINK_ID,
       c.CITY,
       c.SITECODE,
       c.ACTIVITY,
       c.CUSTOMER_JOB,
       c.BOOKED_DATE,i.FCI_DOMAIN_CLASIFICATION,c.LINK_LAST_MILE,
       C.LINK_SPEED || '-' || C.LINK_SPEED_UNIT as Bandwidth,i.Fci_Domain_Clasification
  from fus_link_connectivity c
  join fus_conn_impl i
    on c.LINK_ID = i.fci_linkid
   and c.HEADER_ID = i.fci_header_id
   and i.fci_active_status = 'Y'$flow_cond
   and i.fci_project_status in ('SIFY DOMAIN', 'SIFY-DOMAIN')
   and " . $exists . " EXISTS (SELECT 'X'
          FROM fus_conn_crack_track t
         WHERE t.FCI_ID = i.FCI_ID
           and t.fcct_status = 'Y')
  join (select fpm_pm_name, p.fcpm_cus_code
          from fus_pm_master m
          join fus_cus_pm_mapping p
            on p.fpm_id = m.fpm_id) pm
    on pm.fcpm_cus_code = c.CUSTOMER_NO
 where i.fci_opg_status is null $pm_cond$condition";

        return DB::ExecuteQuery($query);
    }

    function get_crackteam_users() {
        $query = "SELECT
						a.fcu_id,
						a.FCU_USERID,
						b.FUA_LOGINNAME,
						a.FCU_REGION
					FROM
						fus_crack_users a,
						fus_user_appmaster b,
						CPM.CPM_REGION_MASTER c
					WHERE
						a.fcu_userid = b.fua_userid and a.FCU_REGION = c.REGION_NAME
						AND   a.fcu_status = 'Y'
						AND   b.fua_status = 'Y'
						order by b.fua_loginname asc";
        return DB::ExecuteQuery($query);
    }

    function edit_crackteam_users($userId) {
        $query = "select FCU_ID,FCU_USERID,FCU_REGION from fus_crack_users where FCU_ID = '$userId'";
        return DB::ExecuteQuery($query);
    }

    function get_crack_track_details($region_name) {
        if ($region_name) {
            $condition = " and u.fcu_regionname='" . $region_name . "'";
        }
        $query = "select fci_id
  from fus_conn_crack_track t 
  left join fus_crack_users u
    on fcu_userid = t.fcct_user_id
 where t.fcct_status = 'Y'
 and u.fcu_status='Y' $condition";
        return DB::ExecuteQuery($query);
    }

    function get_crack_user_id($region_name) {
        $query = "select fcu_userid
  from fus_crack_users u
 where fcu_region = '" . $region_name . "'
   and fcu_status = 'Y'
   and fcu_userid not in (select NVL(fcct_user_id,'NULL')
                            from fus_conn_crack_track
                           where fcct_flow_status = 1 and FCCT_REGION_NAME='" . $region_name . "')";
//        echo $query;
//        exit;
        return DB::ExecuteQuery($query);
    }

    function get_already_exists($region_name) {
//        $query="select count(1),fcct_user_id from fus_conn_crack_track where fcct_region_name='".$region_name."' and fcct_user_id not in
//       (select fcct_user_id
//          from fus_conn_crack_track
//         where fcct_status <> 'Y'
//           and fcct_region_name = '".$region_name."') group by fcct_user_id,fcct_region_name";
        // echo $query;exit;
        $query = "select fci_id
  from fus_conn_crack_track
 where fcct_region_name = '" . $region_name . "'
   and fcct_user_id not in
       (select fcct_user_id
          from fus_conn_crack_track
         where fcct_flow_status = 1
           and fcct_region_name = '" . $region_name . "')";
//echo $query;exit;

        return DB::ExecuteQuery($query);
    }

    function get_crack_track_user($region_name) {
        $query = "select count(1), fcct_user_id
  from fus_conn_crack_track
 where fcct_region_name = '" . $region_name . "'
   and fcct_user_id not in
       (select fcct_user_id
          from fus_conn_crack_track
         where fcct_status <> 'Y'
           and fcct_region_name = '" . $region_name . "')
 group by fcct_user_id, fcct_region_name";
        return DB::ExecuteQuery($query);
    }

    function get_user_count($region_name) {
        $query = "select count(1) as user_cnt from FUS_CRACK_USERS t where fcu_region='" . $region_name . "' and fcu_status='Y'";
        return DB::ExecuteQuery($query);
    }

    function get_track_count($region_name) {
        $query = "select count(1) as track_cnt
  from fus_conn_crack_track
 where fcct_region_name = '" . $region_name . "'
   and fcct_user_id not in
       (select fcct_user_id
          from fus_conn_crack_track
         where fcct_flow_status = 1
           and fcct_region_name = '" . $region_name . "') and fcct_flow_status = 1";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

    function used_crack_user($region_name) {
        $query = "select count(distinct fcct_user_id) used_cnt from fus_conn_crack_track t where fcct_status='Y' and fcct_region_name='" . $region_name . "' and fcct_flow_status=1";
        return DB::ExecuteQuery($query);
    }

    function get_one_random_user($region_name) {
        $query = "with used_user as(
select fcct_user_id, count(1) as tot_cnt
  from fus_conn_crack_track t
 where fcct_status = 'Y'
   and fcct_region_name = '" . $region_name . "'
   and fcct_flow_status = 1
 group by fcct_user_id)
  select min(tot_cnt) as min_count,fcct_user_id from used_user  group by fcct_user_id order by min_count asc";
//       echo $query;exit; 
        return DB::ExecuteQuery($query);
    }

    function get_pending_links_pm_lead($linkid = '', $cust_name = '', $user_name = '', $list_of_pms = '') {

        $user_session = HttpRequest::GetSessionParm('USER_SESSION');
        $condition = '';
        if ($linkid) {
            if (strstr($linkid, ',')) {
                $link_arr = explode(',', trim($linkid));
                if (count($link_arr) > 0) {
                    $link_val = '';
                    foreach ($link_arr as $link) {
                        $link_val .= "'" . $link . "',";
                    }
                    $condition .= " AND c.LINK_ID IN (" . rtrim(trim($link_val), ',') . ")";
                }
            } else {
                $condition .= "AND c.LINK_ID ='" . $linkid . "'";
            }
        }
        if ($cust_name) {

            $condition .= " and c.CUSTOMER_NAME like '" . $cust_name . "%'";
        }
        $query = "select c.ORDER_NO as ORDER_NUMBER,FPM_PM_NAME,
       c.LINK_TYPE,
       i.fci_project_status,
       i.FCI_ID,
       c.link_id,
       c.REGION_NAME,
       c.CUSTOMER_NO,
       c.CUSTOMER_NAME,
       c.LINK_ID,
       c.CITY,
       c.SITECODE,
       c.ACTIVITY,
       c.CUSTOMER_JOB,
       c.BOOKED_DATE,i.FCI_DOMAIN_CLASIFICATION,c.LINK_LAST_MILE,
       C.LINK_SPEED || '-' || C.LINK_SPEED_UNIT as Bandwidth,i.Fci_Domain_Clasification
  from fus_link_connectivity c
  join fus_conn_impl i
    on c.LINK_ID = i.fci_linkid
   and c.HEADER_ID = i.fci_header_id
   and i.fci_active_status = 'Y'
   and i.fci_flow_status = 24  and trunc(sysdate) - TRUNC(c.BOOKED_DATE) > 60
   and i.fci_project_status in
       ('CUSTOMER DOMAIN', 'CUSTOMER-DOMAIN', 'CUSTOMER_DOMAIN',upper('Customer domain'))
   and NOT EXISTS (SELECT 'X'
          FROM fus_conn_crack_track t
         WHERE t.FCI_ID = i.FCI_ID
           and t.fcct_status = 'Y')
  join (select fpm_pm_name, p.fcpm_cus_code
          from fus_pm_master m
          join fus_cus_pm_mapping p
            on p.fpm_id = m.fpm_id) pm
    on pm.fcpm_cus_code = c.CUSTOMER_NO
 where i.fci_opg_status is null and  pm.fpm_pm_name in (" . $list_of_pms . ")$condition
union
select c.ORDER_NO as ORDER_NUMBER,FPM_PM_NAME,
       c.LINK_TYPE,
       i.fci_project_status,
       i.FCI_ID,
       c.link_id,
       c.REGION_NAME,
       c.CUSTOMER_NO,
       c.CUSTOMER_NAME,
       c.LINK_ID,
       c.CITY,
       c.SITECODE,
       c.ACTIVITY,
       c.CUSTOMER_JOB,
       c.BOOKED_DATE,i.FCI_DOMAIN_CLASIFICATION,c.LINK_LAST_MILE,
       C.LINK_SPEED || '-' || C.LINK_SPEED_UNIT as Bandwidth,i.Fci_Domain_Clasification
  from fus_link_connectivity c
  join fus_conn_impl i
    on c.LINK_ID = i.fci_linkid
   and c.HEADER_ID = i.fci_header_id
   and i.fci_active_status = 'Y'
   and i.fci_flow_status = 24
   and i.fci_project_status in ('SIFY DOMAIN', 'SIFY-DOMAIN')
   and NOT EXISTS (SELECT 'X'
          FROM fus_conn_crack_track t
         WHERE t.FCI_ID = i.FCI_ID
           and t.fcct_status = 'Y')
  join (select fpm_pm_name, p.fcpm_cus_code
          from fus_pm_master m
          join fus_cus_pm_mapping p
            on p.fpm_id = m.fpm_id) pm
    on pm.fcpm_cus_code = c.CUSTOMER_NO
 where i.fci_opg_status is null and pm.fpm_pm_name in (" . $list_of_pms . ")$condition";
//        echo $query;
//        exit;

        return DB::ExecuteQuery($query);
    }

    function check_pm_lead_user($username) {

        $query = "select fplu_id,fplu_pm_users from fus_pm_lead_users where fplu_pm_lead_name='" . strtoupper($username) . "' and fplu_status='Y'";
        return DB::ExecuteQuery($query);
    }

    function get_pm_names($pm_list = '', $lead_name = '') {
        if ($pm_list) {
            $condtion = " and fpm_id in (" . $pm_list . ")";
        } else if ($lead_name) {
            $condtion = " and FPM_PM_NAME <>'" . $lead_name . "'";
        } else {
            $condtion = "";
        }
        $query = "select fpm_pm_name,fpm_id from fus_pm_master where fpm_active_status='Y' $condtion";
        return DB::ExecuteQuery($query);
    }

    function get_verified_links($link_id = '', $cust_name = '', $get_id = '') {
        $condition = '';
        if ($link_id) {
            if (strstr($link_id, ',')) {
                $link_arr = explode(',', trim($link_id));
                if (count($link_arr) > 0) {
                    $link_val = '';
                    foreach ($link_arr as $link) {
                        $link_val .= "'" . $link . "',";
                    }
                    $condition .= " AND c.LINK_ID IN (" . rtrim(trim($link_val), ',') . ")";
                }
            } else {
                $condition .= "AND c.LINK_ID ='" . $link_id . "'";
            }
        }
        if ($cust_name) {

            $condition .= " and c.CUSTOMER_NAME like '" . $cust_name . "%'";
        }
        $user_session = HttpRequest::GetSessionParm('USER_SESSION');
        $query = "select c.ORDER_NO as ORDER_NUMBER,fcct_created_by,fua_loginname,fpm_pm_name,
       c.LINK_TYPE,
       i.fci_project_status,
       i.FCI_ID,
       c.link_id,
       c.REGION_NAME,
       c.CUSTOMER_NO,
       c.CUSTOMER_NAME,
       c.LINK_ID,
       c.CITY,
       c.SITECODE,
       c.ACTIVITY,
       c.CUSTOMER_JOB,
       c.BOOKED_DATE,i.FCI_DOMAIN_CLASIFICATION,c.LINK_LAST_MILE,
       C.LINK_SPEED || '-' || C.LINK_SPEED_UNIT as Bandwidth,i.Fci_Domain_Clasification
  from fus_link_connectivity c
  join fus_conn_impl i
    on c.LINK_ID = i.fci_linkid
   and c.HEADER_ID = i.fci_header_id
   and i.fci_active_status = 'Y'
   join fus_conn_crack_track t
   on t.fci_id=i.fci_id
   join (select distinct fpm_pm_name, p.fcpm_cus_code
          from fus_pm_master m
          join fus_cus_pm_mapping p
            on p.fpm_id = m.fpm_id where fpm_active_status='Y') pm
             on pm.fcpm_cus_code = c.CUSTOMER_NO
    join fus_user_appmaster u
      on u.fua_userid=t.fcct_user_id
   and u.fua_status='Y'
   and t.fcct_created_by='" . $user_session->UserLogin . "' $condition";
        return DB::ExecuteQuery($query);
    }

    function check_pm_mapping_exists($pm, $reg, $pm_lead) {

        $query = "SELECT
						COUNT(*) AS count
					FROM
						fus_pm_lead_users
					WHERE
						fplu_pm_lead_name = '$pm_lead'
						AND   fplu_pm_users = '$pm'
						AND   fplu_region = '$reg'";
        $res = DB::ExecuteQuery($query);
        foreach ($res as $resVal) {
            $count = $resVal["COUNT"];
        }
        if ($count == 0) {
            return $res;
        } else {
            return FALSE;
        }
    }

    function get_fua_username($user_id) {
        $query = "select fua_loginname from fus_user_appmaster where fua_userid='" . $user_id . "' and fua_status='Y'";
        return DB::ExecuteQuery($query);
    }

    function get_lead_userid($pm_lead) {

        $query = "SELECT
							c.fua_userid AS leadid
						FROM
							fus_pm_master a,
							fus_user_appmaster c
						WHERE
							a.fpm_pm_name = upper(c.fua_loginname)
							AND   a.fpm_pm_name = '" . $pm_lead . "'";

        return DB::ExecuteQuery($query);
    }

    function get_pm_userid($pm) {

        $query = "SELECT
							c.fua_userid AS pmid
						FROM
							fus_pm_master a,
							fus_user_appmaster c
						WHERE
						   a.fpm_pm_name = upper(c.fua_loginname)
							AND   A.FPM_ID = '" . $pm . "'";

        return DB::ExecuteQuery($query);
    }

    function check_in_crack($fci_id) {
        $query = "select fci_id
  from fus_conn_crack_track t
 where fci_id = '" . $fci_id . "'
   and fcct_status = 'Y'";
        return DB::ExecuteQuery($query);
    }

    function get_user_id($lead_name) {
        $query = "select fua_userid from fus_user_appmaster where fua_status='Y' and upper(fua_loginname)='" . $lead_name . "'";
        return DB::ExecuteQuery($query);
    }
    function get_user_id_using_pm($pm_ids) {
        $query = "select u.fua_userid
  from fus_pm_master m
  join fus_user_appmaster u
    on upper(u.fua_loginname) = upper(m.fpm_pm_name)
 where m.fpm_id in (".$pm_ids.")";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

}
