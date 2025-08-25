<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M 
# DATE         : 20-Jun-2018
# DESCRIPTION  : FUS CONN IMPL COMMON FUNCTIOS
############################################################################
include_once("../../common.php");
$usersession = HttpRequest::GetSessionParm('USER_SESSION');

class FUS_CONN_IMPL_NMS_COMMON {

    var $User_Session;
    var $FUS_OT_IMPL;
    var $FUS_CONN_WELCOME_MAIL;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
        $this->FUS_OT_IMPL = new FUS_CONN_IMPL();
        $this->FUS_CONN_WELCOME_MAIL = new FUS_CONN_WELCOME_MAIL();
    }

    public function LoadByRSDE($manager_name) {
        $query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FUA_STATUS = 'Y' AND FREM_MANAGER_NAME = '" . $manager_name . "'";
        return DB::ExecuteQuery($query);
    }
	
	public function getSdwanDetails($linkID){	
		$query = "SELECT A.OPG_FORM_CONTEXT,
						   A.OPG_ATTRIBUTE40,
						   A.OPG_ATTRIBUTE1,
						   A.OPG_ATTRIBUTE8,
						   A.OPG_ATTRIBUTE49,
						   A.OPG_ATTRIBUTE48,
						   A.OPG_ATTRIBUTE2,
						   B.ORDERED_ITEM,
						   B.ORDER_NO,
						   B.SITECODE			
						FROM SIFY_ORDER_LINES_ALL A,FUS_LINK_NMS B
						WHERE A.HEADER_ID = B.HEADER_ID
						AND A.OPG_FORM_CONTEXT = 'SDWAN' AND B.LINK_ID = '".$linkID."'";						
        return DB::ExecuteQuery($query);					
	}

}
