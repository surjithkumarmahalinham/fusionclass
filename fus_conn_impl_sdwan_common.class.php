<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PADMASHREE S
# DATE         : 05-Oct-2018
# DESCRIPTION  : SD WAN COMMON FUNCTIONS	
############################################################################

include_once("../../common.php");
$usersession = HttpRequest::GetSessionParm('USER_SESSION');

class FUS_CONN_IMPL_SDWAN_COMMON {

    var $User_Session;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');		
    }

    public function LoadByRSDE($manager_name) {
        $query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FUA_STATUS = 'Y' AND FREM_MANAGER_NAME = '" . $manager_name . "' order by FREM_ENG_NAME desc ";
		//echo $query;exit;  
        return DB::ExecuteQuery($query);
    }
	
	function getAssignedRsde($fcsiID){
		$query = "SELECT FCSI_RSDE_NAME,FCSI_RSDM_NAME,FCSI_RSDM_REMARKS,FCSI_RSDM_CREATED_ON FROM FUS_CONN_SDWAN_IMPL WHERE FCSI_ID = '".$fcsiID."' AND FCSI_STATUS = 'Y' order by FCSI_RSDE_NAME desc ";		
        return DB::ExecuteQuery($query);	
	}
	
	function getSdwanDetails($linkID,$OrderNO,$HeaderID){ 	
		$query = "SELECT A.OPG_FORM_CONTEXT,
						   A.OPG_ATTRIBUTE40,
						   A.OPG_ATTRIBUTE1,
						   A.OPG_ATTRIBUTE8,
						   A.OPG_ATTRIBUTE49,
						   A.OPG_ATTRIBUTE48,
						   A.OPG_ATTRIBUTE2,A.OPG_ATTRIBUTE3,
						   B.ORDERED_ITEM,
						   B.ORDER_NO,B.BOOKED_DATE
						FROM SIFY_ORDER_LINES_ALL A,FUS_LINK_SDWAN B
						WHERE A.HEADER_ID = B.HEADER_ID
						/*AND A.OPG_FORM_CONTEXT = 'SDWAN'*/
						AND (upper(a.opg_form_context) in ('SDWAN','SDWAN IMPL') and upper(b.ordered_item) in ('SDWAN','SDWAN-IMPLEMENTATION') or upper(b.ordered_item) like'%MSDWAN%')
						AND B.LINK_ID = '".$linkID."'	
						AND B.ORDER_NUMBER = '".$OrderNO."' 
						AND B.HEADER_ID = '".$HeaderID."' and ordered_item not like '%OT%'";      
        return DB::ExecuteQuery($query);	 				
	}
	
	
}
