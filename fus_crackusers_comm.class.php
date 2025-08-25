<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PADMASHREE S 
# DATE         : 06-JUL-2018
# DESCRIPTION  : FUS CRACK USERS COMMON FUNCTIOS
############################################################################
include_once("../../common.php");
$usersession = HttpRequest::GetSessionParm('USER_SESSION');

class FUS_CRACKUSERS_COMM {

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
        //$this->FUS_OT_IMPL = new FUS_CONN_IMPL();
        //$this->FUS_CONN_WELCOME_MAIL = new FUS_CONN_WELCOME_MAIL();
    }

    function get_region_master() {
        $query = "SELECT distinct REGION_NAME FROM cpm.cpm_region_master order by REGION_NAME asc";
        return DB::ExecuteQuery($query);
    }

    function get_crackteam_users() {
        $query = "SELECT distinct
						/*a.fcu_id,*/
						a.FCU_USERID,
						b.FUA_LOGINNAME/*,
						a.FCU_REGION*/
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

    function crack_users() {
        $query = "select fcu_id,fua_loginname,FCU_REGION,fcu_userid
  from fus_crack_users c
  left join fus_user_appmaster u
    on u.fua_userid = c.fcu_userid
  left join CPM.CPM_REGION_MASTER m
    on m.region_name = fcu_region
 where 1 = 1
   and c.fcu_status = 'Y'
   and u.fua_status = 'Y'";
        return $qry = DB::ExecuteQuery($query);
    }

    function get_all_assigned_links() {
        $query = "select fcct_link_id,app.fua_loginname,fcct_region_name,fcct_created_on,fcct_created_by from 
			fus_conn_crack_track ct left join fus_user_appmaster app on ct.fcct_user_id =app.fua_userid
			where fcct_status = 'Y' and app.fua_status='Y' and ct.fcct_flow_status=1";
        return $qry = DB::ExecuteQuery($query);
    }

    function edit_crackteam_users($userId) {
        $query = "select FCU_ID,FCU_USERID,FCU_REGION from fus_crack_users where FCU_ID = '$userId'";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

    function get_user_list($user_id) {
        if ($user_id) {
            $condition = " ";
        } else {
            $condition = " and a.fua_userid not in (select fcu_userid from FUS_CRACK_USERS where fcu_status='Y') ";
        }
        $query = "SELECT a.fua_userid, a.fua_loginname, a.fua_region
  FROM fus_user_appmaster a
 where a.fua_userid not in (select frem_eng_name
                              from fus_regional_eng_map
                             where frem_status = 'Y')
   and a.fua_status = 'Y'
   $condition
 order by fua_loginname asc";
//        echo $query;exit;
        return DB::ExecuteQuery($query);
    }

    function check_crackuser_exists($val, $reg) {
        $query = "select count(*) as count from FUS_CRACK_USERS where FCU_USERID = '$val' and FCU_REGION = '$reg' and fcu_status='Y'";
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

}

?>