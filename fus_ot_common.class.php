<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N 
# DATE          : MARY - 13 - 2016
# UPDATED DATE :
# DESCRIPTION  : DB OPERATION - OT ORDER
# MODULE NAME  : CONN OT IMPL.
############################################################################
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
class FUS_OT_COMMON {

    var $User_Session;
    var $FUS_OT_IMPL;
    var $FUS_OT_ACTIVITY;
    var $FUS_OT_HISTORY;
    var $FUS_OT_USER_MAP;
    var $Ajax = false;
	
    var $rsdm_flow = 25;
    var $rsde_flow = 26;
    var $rsde_resub = 27;
    var $role_name = 'ADMIN';

    public function __construct() {
        $this->User_Session 	= HttpRequest::GetSessionParm('USER_SESSION');
        $this->FUS_OT_IMPL	= new FUS_OT_IMPL();
        $this->FUS_OT_ACTIVITY	= new FUS_OT_ACTIVITY();
        $this->FUS_OT_HISTORY	= new FUS_OT_HISTORY();
        $this->FUS_OT_USER_MAP = new FUS_OT_USER_MAP();
    }

    /* Get Vendor List */

    function getvendorlist($value = "", $VENDOR_ID = "") {
        $Result = array();
        if ($value != "") {
            $query = "select vendor_id, vendor_code, upper(vendor_name) as vendor_name from apps.SIFY_LM_VENDORS_V@link2custom where (lower(vendor_name) like '" . strtolower($value) . "%' OR vendor_code like '" . $value . "%') and rownum <= 15 order by vendor_name asc ";
            $Result = $this->execute($query);
        } else if ($VENDOR_ID != "") {
            $query = "select vendor_id, vendor_code, upper(vendor_name) as vendor_name from apps.SIFY_LM_VENDORS_V@link2custom where vendor_id ='" . $VENDOR_ID . "'  order by vendor_name asc ";
            $Result = $this->execute($query);
        }
        return $Result;
    }

    private function execute($Query = "") {
        $Results = array();
        if ($Query != "") {
            $Results = DB::ExecuteQuery($Query);
        }
        return $Results;
    }
	
    function create_activity($mode,$code)
    {
            $activity	= GetRequest('FOA_ACTIVITY');
            $foa_id		= GetRequest('FOA_ID');
            if ($mode == "E" && $foa_id != "") {

                $fields = array("FOA_ACTIVITY"		=> $activity,
                                "FOA_MODIFIED_BY"	=> $this->User_Session->UserLogin,
                                "FOA_MODIFIED_ON"	=> $this->FUS_OT_ACTIVITY->sysDate()
                                );
                $isUpdated = $this->FUS_OT_ACTIVITY->UpdateRecord($fields,$fields,"FOA_ID='".$foa_id."'");
                return $err = 3;

            }if ($mode == "D" && $foa_id != "") {

                $fields = array("FOA_ACTIVE_STATUS"		=> 'D',
                                "FOA_MODIFIED_BY"		=> $this->User_Session->UserLogin,
                                "FOA_MODIFIED_ON"		=> $this->FUS_OT_ACTIVITY->sysDate()
                                );
                $isUpdated = $this->FUS_OT_ACTIVITY->UpdateRecord($fields,$fields,"FOA_ID='".$foa_id."'");
                return $err = 3;

            }else{
                    if($activity != ""){
                        $this->FUS_OT_ACTIVITY->FOA_ACTIVITY = $activity;
                        $this->FUS_OT_ACTIVITY->FOA_CODE     = $code;
                        $this->FUS_OT_ACTIVITY->FOA_ACTIVE_STATUS = 'Y';
                        $this->FUS_OT_ACTIVITY->FOA_CREATED_BY = $this->User_Session->UserLogin;
                        $this->FUS_OT_ACTIVITY->FOA_CREATED_ON = $this->FUS_OT_ACTIVITY->sysDate();
                        $this->FUS_OT_ACTIVITY->FOA_MODIFIED_BY = $this->User_Session->UserLogin;
                        $this->FUS_OT_ACTIVITY->FOA_MODIFIED_ON = $this->FUS_OT_ACTIVITY->sysDate();			
                        $isSaved = $this->FUS_OT_ACTIVITY->Insert();
                        return $err = 2;
                    }
            }            
    }
        
        function assign_rsde($id)
	{ 
		$order_no       = GetRequest('ORDER_NO');
                $link_id        = GetRequest('LINK_ID');
                $header_id      = GetRequest('HEADER_ID');
                $rsde           = GetRequest('FOI_RSDE_NAME');
                $remarks        = GetRequest('FOI_RM_REMARKS');
		
		if ($id == 1) {
                    
                        if($rsde != ""){
                            $this->FUS_OT_IMPL->FOI_ORDER_NO           = $order_no;
                            $this->FUS_OT_IMPL->FOI_LINK_ID            = $link_id;
                            $this->FUS_OT_IMPL->FOI_HEADER_ID          = $header_id;
                            $this->FUS_OT_IMPL->FOI_RSDE_NAME          = $rsde;
                            $this->FUS_OT_IMPL->FOI_RM_REMARKS         = $remarks;
                            $this->FUS_OT_IMPL->FOI_ACTIVE_STATUS      = 'Y';
                            $this->FUS_OT_IMPL->FOI_RSDM_STATUS        = $this->rsdm_flow;
                $this->FUS_OT_IMPL->FOI_FLOW_STATUS = $this->rsdm_flow;
                            $this->FUS_OT_IMPL->FOI_RM_NAME            = $this->User_Session->UserLogin;
                            $this->FUS_OT_IMPL->FOI_RM_ASSIGNED_DATE   = $this->FUS_OT_IMPL->sysDate();
                            $this->FUS_OT_IMPL->FOI_MODIFIED_BY        = $this->User_Session->UserLogin;
                            $this->FUS_OT_IMPL->FOI_MODIFIED_ON        = $this->FUS_OT_IMPL->sysDate();

                            $isSaved = $this->FUS_OT_IMPL->Insert();
                        }
			
		}
                $this->ot_history($isSaved,$this->rsdm_flow,'Assigned to RSDE');
	}
         function reassign_rsde($id)
	{ 
				
				$rsde           = GetRequest('FOI_RSDE_NAME');
                $reassign_rsde  = GetRequest('man_list_rsde');
		
            foreach ($reassign_rsde as $value) {
				$foi_id = $value ;
		
                    
                        if($rsde != ""){
							
							echo "RSDE Successfully Reassainged";
							
                         
						$fields = array("FOI_RSDE_NAME"		=> $rsde,
                                    "FOI_REASSIGNED_BY"   	=> $this->User_Session->UserLogin,
                                    "FOI_REASSIGNED_ON"   	=> $this->FUS_OT_IMPL->sysDate()
                                );						 
                 
                           $isUpdated = $this->FUS_OT_IMPL->UpdateRecord($fields,$fields,"FOI_ID='".$foi_id."'");

                        }
			}	
						//$this->ot_history($isSaved,$this->rsdm_flow,'RSDE ReAssigned is sucessful');
	}  
        
        function rsde_op($id,$foi_id)
	{ 
		$act_type     = GetRequest('FOI_ACTIVITY_TYPE');
                $act_comp     = GetRequest('FOI_ACTIVITY_COMP');
                $ir_file      = GetRequest('FOI_IR_FILE');
                $remarks      = GetRequest('FOI_RM_REMARKS');
                $pen_rea      = GetRequest('FOI_RSDE_REASON');
                $ir_date      = GetRequest('FOI_IR_DATE');
                if($id == 1){
                    $rsde_flow = $this->rsde_flow;
                    $flow_status = '26';
                }else{
                    $rsde_flow = $this->rsde_resub;
                    $flow_status = '27';
                }
		
		if ($foi_id) {
                        
                    $fields = array("FOI_ACTIVITY_TYPE"		=> $act_type,
                                    "FOI_ACTIVITY_COMP"		=> $act_comp,
                                    "FOI_RSDE_REASON"           => $pen_rea,
                                    "FOI_IR_FILE"		=> $ir_file,
                                    "FOI_RSDE_REMARKS"		=> $remarks,
                                    "FOI_RSDE_STATUS"		=> $rsde_flow,
                                    "FOI_FLOW_STATUS"		=> $flow_status,
                                    "FOI_IR_DATE"               => $ir_date,
                                    "FOI_IR_UPLOADED_DATE"      => $this->FUS_OT_IMPL->sysDate(),
                                    "FOI_RSDE_UPDATED_BY"	=> $this->User_Session->UserLogin,
                                    "FOI_RSDE_UPDATED_ON"	=> $this->FUS_OT_IMPL->sysDate(),
                                    "FOI_MODIFIED_BY"   	=> $this->User_Session->UserLogin,
                                    "FOI_MODIFIED_ON"   	=> $this->FUS_OT_IMPL->sysDate()
                                );
                    
                    $isUpdated = $this->FUS_OT_IMPL->UpdateRecord($fields,$fields,"FOI_ID='".$foi_id."'");
                    $this->ot_history($foi_id,$rsde_flow,'RSDE Submitted');
		}               
	}
        
    function admin_rsde_op($id, $foi_id) {

        $act_type = GetRequest('FOI_ACTIVITY_TYPE');
        $act_comp = GetRequest('FOI_ACTIVITY_COMP');
        $ir_file = GetRequest('FOI_IR_FILE');
        $remarks = GetRequest('FOI_RM_REMARKS');
        $pen_rea = GetRequest('FOI_RSDE_REASON');
        $ir_date = GetRequest('FOI_IR_DATE');

        $order_no = GetRequest('ORDER_NO');
        $link_id = GetRequest('LINK_ID');
        $header_id = GetRequest('HEADER_ID');
        $rsde = GetRequest('FOI_RSDE_NAME');

        if ($id == 1) {
            $rsde_flow = $this->rsde_flow;
        } else {
            $rsde_flow = $this->rsde_resub;
        }

        if ($foi_id) {

            $this->FUS_OT_IMPL->FOI_ORDER_NO = $order_no;
            $this->FUS_OT_IMPL->FOI_LINK_ID = $link_id;
            $this->FUS_OT_IMPL->FOI_HEADER_ID = $header_id;
            $this->FUS_OT_IMPL->FOI_RSDE_NAME = $this->User_Session->UserLogin;
            //$this->FUS_OT_IMPL->FOI_RM_REMARKS         = $remarks;
            $this->FUS_OT_IMPL->FOI_ACTIVE_STATUS = 'Y';
            $this->FUS_OT_IMPL->FOI_RSDM_STATUS = $this->rsdm_flow;
            $this->FUS_OT_IMPL->FOI_RM_NAME = $this->User_Session->UserLogin;
            //$this->FUS_OT_IMPL->FOI_RM_ASSIGNED_DATE   = $this->FUS_OT_IMPL->sysDate();
            $this->FUS_OT_IMPL->FOI_MODIFIED_BY = $this->User_Session->UserLogin;
            $this->FUS_OT_IMPL->FOI_MODIFIED_ON = $this->FUS_OT_IMPL->sysDate();

            $this->FUS_OT_IMPL->FOI_ACTIVITY_TYPE = $act_type;
            $this->FUS_OT_IMPL->FOI_ACTIVITY_COMP = $act_comp;
            $this->FUS_OT_IMPL->FOI_RSDE_REASON = $pen_rea;
            $this->FUS_OT_IMPL->FOI_IR_FILE = $ir_file;
            $this->FUS_OT_IMPL->FOI_RSDE_REMARKS = $remarks;
            $this->FUS_OT_IMPL->FOI_RSDE_STATUS = $rsde_flow;

            $this->FUS_OT_IMPL->FOI_IR_DATE = $ir_date;
            $this->FUS_OT_IMPL->FOI_IR_UPLOADED_DATE = $this->FUS_OT_IMPL->sysDate();
            $this->FUS_OT_IMPL->FOI_RSDE_UPDATED_BY = $this->User_Session->UserLogin;
            $this->FUS_OT_IMPL->FOI_RSDE_UPDATED_ON = $this->FUS_OT_IMPL->sysDate();

            //$isUpdated = $this->FUS_OT_IMPL->UpdateRecord($fields,$fields,"FOI_ID='".$foi_id."'");
            $isSaved = $this->FUS_OT_IMPL->Insert();
            $this->ot_history($foi_id, $rsde_flow, 'RSDE Submitted');
        }
    }

    function opg_op($id, $foi_id, $remarks, $status) {
		//$opg_status   = GetRequest('FOI_OPG_STATUS');
                //$remarks      = GetRequest('FOI_OPG_REMARKS');
		
		if ($foi_id) {
                        
                    $fields = array("FOI_OPG_STATUS"		=> $status,
                                    "FOI_OPG_REMARKS"		=> $remarks,
                                    "FOI_MODIFIED_BY"		=> $this->User_Session->UserLogin,
                                    "FOI_MODIFIED_ON"		=> $this->FUS_OT_IMPL->sysDate(),
                                    "FOI_OPG_UPDATED_DATE"    => $this->FUS_OT_IMPL->sysDate(),
                                    "FOI_FLOW_STATUS"		=> $status
                                   );
                    
                    $isUpdated = $this->FUS_OT_IMPL->UpdateRecord($fields,$fields,"FOI_ID='".$foi_id."'");
                    $this->ot_history($foi_id,$opg_status,'OPG Submitted');
		}
	}

    function GetActivity() {
        $query = "select FOA_ID,FOA_ACTIVITY from FUS_OT_ACTIVITY  where FOA_ACTIVE_STATUS = 'Y' and foa_activity is not null AND FOA_CODE='ACT'";
        $Result = $this->execute($query); 
        return $Result;
    }
    function GetActivityAlone($act_name) {
        $query = "select FOA_ID,FOA_ACTIVITY from FUS_OT_ACTIVITY  where FOA_ACTIVE_STATUS = 'Y' AND FOA_ID = '".$act_name."'";
        $Result = $this->execute($query); 
        return $Result;
    }
    function GetPenReas()
    {
        $query = "select FOA_ID,FOA_ACTIVITY from FUS_OT_ACTIVITY  where FOA_ACTIVE_STATUS = 'Y' and foa_activity is not null AND FOA_CODE='REA'";
        $Result = $this->execute($query); 
        return $Result;
    }
    function GetImplDetails($foi_id){
        $query = "select FOI_ID,FOI_ORDER_NO,FOI_LINK_ID,FOI_HEADER_ID,FOI_REGION,FOI_RM_NAME,FOI_RM_ASSIGNED_DATE,FOI_RM_REMARKS,FOI_RSDE_REMARKS,FOI_RSDE_NAME,FOI_ACTIVITY_TYPE,FOI_ACTIVITY_COMP,FOI_IR_FILE,FOI_IR_UPLOADED_DATE,FOI_OPG_STATUS,FOI_OPG_REMARKS,FOI_RSDE_STATUS,FOI_RSDM_STATUS,FOI_ACTIVE_STATUS,FOI_MODIFIED_BY,FOI_MODIFIED_ON,FOI_OPG_UPDATED_DATE FROM FUS_OT_IMPL WHERE FOI_ACTIVE_STATUS = 'Y' AND FOI_ID = '".$foi_id."'";
        $Result = $this->execute($query);
        return $Result;
    }

    function SelRow($query,$cond){
        $rsde_det_res = $this->FUS_OT_IMPL->SelectRows($query,$cond);
        return $rsde_det_res;
    }
    
    function FileDownload($file,$linkId){
        
        $fileName = '../../upload/ot/ir_files/'.$linkId.'/'.$file;

        header('Content-type: application/octet-stream');
        header('Content-Disposition: attachment;filename='.basename($fileName));
        header('Pragma: no-cache');
        header('Expires: 0');
        header('Content-Transfer-Encoding: binary');
        header('Content-length: '.filesize($fileName));
        ob_clean();
        flush();
        readfile($fileName);        
    }
    function ot_history($foi_id,$status,$remarks){
       
            $this->FUS_OT_HISTORY->FOI_ID               = $foi_id;
            $this->FUS_OT_HISTORY->FOI_CREATED_BY       = $this->User_Session->UserLogin;
            $this->FUS_OT_HISTORY->FOI_CREATED_ON       = $this->FUS_OT_HISTORY->sysDate();
            $this->FUS_OT_HISTORY->FOI_REMARKS          = $remarks;
            $this->FUS_OT_HISTORY->FOI_ACTIVE_STATUS    = 'Y';
            $this->FUS_OT_HISTORY->FOI_STATUS           = $status;

            $isSaved = $this->FUS_OT_HISTORY->Insert();
    }
    function order_details($link_id,$header_id,$order_no){
       /*$query = "SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CUSTOMER_NO,CUSTOMER_ADDRESS,SITECODE,CITY,REGION_NAME,ORDER_NO,ACTIVITY,LINK_TYPE,LINK_LAST_MILE,LINK_SPEED,LINK_SPEED_UNIT,CUSTOMER_JOB,ORDERED_ITEM,ORDER_TYPE FROM LINK_NON_OT WHERE LINK_ID = '".$link_id."' AND HEADER_ID = '".$header_id."'";*/
/*$query = "SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CUSTOMER_NO,CUSTOMER_ADDRESS,SITECODE,CITY,REGION_NAME,ORDER_NO,ACTIVITY,LINK_TYPE,LINK_LAST_MILE,LINK_SPEED,LINK_SPEED_UNIT,CUSTOMER_JOB,ORDERED_ITEM,ORDER_TYPE FROM OT_ORDERS_MV1 WHERE ORDER_NO = '".$order_no."'
union all
SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CUSTOMER_NO,CUSTOMER_ADDRESS,SITECODE,CITY,REGION_NAME,ORDER_NO,ACTIVITY,LINK_TYPE,LINK_LAST_MILE,LINK_SPEED,LINK_SPEED_UNIT,CUSTOMER_JOB,ORDERED_ITEM,ORDER_TYPE 
FROM FUS_LINK_OTHER_SERV WHERE ORDER_NO = '".$order_no."'";*/
$query = "SELECT distinct LINK_ID,HEADER_ID,CUSTOMER_NAME,CUSTOMER_NO,CUSTOMER_ADDRESS,SITECODE,CITY,REGION_NAME,ORDER_NO,ACTIVITY,LINK_TYPE,CUSTOMER_JOB,ORDERED_ITEM,ORDER_TYPE FROM FUS_LINK_NON_OT_MV WHERE ORDER_NO = '".$order_no."'
union all
SELECT distinct LINK_ID,HEADER_ID,CUSTOMER_NAME,CUSTOMER_NO,CUSTOMER_ADDRESS,SITECODE,CITY,REGION_NAME,ORDER_NO,ACTIVITY,LINK_TYPE,CUSTOMER_JOB,ORDERED_ITEM,ORDER_TYPE 
FROM /*FUS_LINK_OTHER_SERV_MV*/ FUS_LINK_OTHER_SERV WHERE ORDER_NO = '".$order_no."'";
        $res = DB::ExecuteQuery($query);
        return $res;
    }
    
	
    var $flow_config = array(
        'flow_status' => array(
            3 => 'PO Raised by RSDE',
            4 => 'PO Accepted by commerical',
            5 => 'PO Rejected by commercial',
            6 => 'PO Accept/Reject by level-1',
            7 => 'PO Accept/Reject by level-2',
            8 => 'PO Commercial invoice request submission',
            9 => 'PO Cancel request submission',
            10 => 'PO IR and Commission date entered',
            11 => 'PO IR and Commission date Re submitted',
            12 => 'PO IR and Commission date Rejected Commercial',
        )
    );

    function insert_ot_impl($id) {
        if ($id == 20) {
            $this->FUS_OT_IMPL->FOI_RM_REMARKS = "AUTO APPROVAL BY ADMIN";
        } else if ($id == 30) {
            $this->FUS_OT_IMPL->FOI_RM_REMARKS = "AUTO APPROVAL BY USER";
        }
        $act_type = GetRequest('FOI_ACTIVITY_TYPE');
        $act_comp = GetRequest('FOI_ACTIVITY_COMP');
        $ir_file = GetRequest('FOI_IR_FILE');
        $remarks = GetRequest('FOI_RM_REMARKS');
        $pen_rea = GetRequest('FOI_RSDE_REASON');
        $ir_date = GetRequest('FOI_IR_DATE');

        $order_no = GetRequest('ORDER_NO');
        $link_id = GetRequest('LINK_ID');
        $header_id = GetRequest('HEADER_ID');
        $rsde = GetRequest('FOI_RSDE_NAME');

        $this->FUS_OT_IMPL->FOI_ORDER_NO = $order_no;
        $this->FUS_OT_IMPL->FOI_LINK_ID = $link_id;
        $this->FUS_OT_IMPL->FOI_HEADER_ID = $header_id;

        $this->FUS_OT_IMPL->FOI_RSDE_NAME = $this->User_Session->UserLogin;
        //$this->FUS_OT_IMPL->FOI_RM_REMARKS         = $remarks;
        $this->FUS_OT_IMPL->FOI_ACTIVE_STATUS = 'Y';
        $this->FUS_OT_IMPL->FOI_RSDM_STATUS = $this->rsdm_flow;
        $this->FUS_OT_IMPL->FOI_FLOW_STATUS = 26;

        $this->FUS_OT_IMPL->FOI_RM_NAME = $this->User_Session->UserLogin;
        //$this->FUS_OT_IMPL->FOI_RM_ASSIGNED_DATE   = $this->FUS_OT_IMPL->sysDate();
        $this->FUS_OT_IMPL->FOI_MODIFIED_BY = $this->User_Session->UserLogin;
        $this->FUS_OT_IMPL->FOI_MODIFIED_ON = $this->FUS_OT_IMPL->sysDate();

        $this->FUS_OT_IMPL->FOI_ACTIVITY_TYPE = $act_type;
        $this->FUS_OT_IMPL->FOI_ACTIVITY_COMP = $act_comp;
        $this->FUS_OT_IMPL->FOI_RSDE_REASON = $pen_rea;
        $this->FUS_OT_IMPL->FOI_IR_FILE = $ir_file;
        $this->FUS_OT_IMPL->FOI_RSDE_REMARKS = $remarks;
        $this->FUS_OT_IMPL->FOI_RSDE_STATUS = $this->rsde_flow;

        $this->FUS_OT_IMPL->FOI_IR_DATE = $ir_date;
        $this->FUS_OT_IMPL->FOI_IR_UPLOADED_DATE = $this->FUS_OT_IMPL->sysDate();
        $this->FUS_OT_IMPL->FOI_RSDE_UPDATED_BY = $this->User_Session->UserLogin;
        $this->FUS_OT_IMPL->FOI_RSDE_UPDATED_ON = $this->FUS_OT_IMPL->sysDate();

        $isSaved = $this->FUS_OT_IMPL->Insert();
        if ($isSaved) {
            //            $this->ot_history($foi_id, $this->rsde_flow, 'Request submitted by pmg');

            return TRUE;
        } else {
            return false;
        }
    }

    function update_ot_impl($id, $foi_id) {
        $act_type = GetRequest('FOI_ACTIVITY_TYPE');
        $act_comp = GetRequest('FOI_ACTIVITY_COMP');
        $ir_file = GetRequest('FOI_IR_FILE');
        $remarks = GetRequest('FOI_RM_REMARKS');
        $pen_rea = GetRequest('FOI_RSDE_REASON');
        $ir_date = GetRequest('FOI_IR_DATE');
//        if ($id == 1 || $id == "ADRE") {
//            $rsde_flow = $this->rsde_flow;
//        } else {
//            $rsde_flow = $this->rsde_resub;
//        }

        if ($foi_id) {
            $fields = array("FOI_ACTIVITY_TYPE" => $act_type,
                "FOI_ACTIVITY_COMP" => $act_comp,
                "FOI_RSDE_REASON" => $pen_rea,
                "FOI_IR_FILE" => $ir_file,
                "FOI_RSDE_REMARKS" => $remarks,
                "FOI_RSDE_STATUS" => $this->rsde_flow,
                "FOI_FLOW_STATUS" => 26,
                "FOI_IR_DATE" => $ir_date,
                "FOI_IR_UPLOADED_DATE" => $this->FUS_OT_IMPL->sysDate(),
                "FOI_RSDE_UPDATED_BY" => $this->User_Session->UserLogin,
                "FOI_RSDE_UPDATED_ON" => $this->FUS_OT_IMPL->sysDate(),
                "FOI_MODIFIED_BY" => $this->User_Session->UserLogin,
                "FOI_MODIFIED_ON" => $this->FUS_OT_IMPL->sysDate()
            );

            $isUpdated = $this->FUS_OT_IMPL->UpdateRecord($fields, $fields, "FOI_ID='" . $foi_id . "'");
            $this->ot_history($foi_id, $this->rsde_flow, 'Pmg Submitted');
        }
    }

    function insert_ot_user($role, $user_id, $cust_no = '') {
        $this->FUS_OT_USER_MAP->FOUM_USER_ID = $user_id;
        $this->FUS_OT_USER_MAP->FOUM_ROLE = $role;
        $this->FUS_OT_USER_MAP->FOUM_CREATED_BY = $this->User_Session->UserLogin;
        $this->FUS_OT_USER_MAP->FOUM_CREATED_ON = $this->FUS_OT_IMPL->sysDate();
        $this->FUS_OT_USER_MAP->FOUM_STATUS = 'Y';
        if ($cust_no) {
            $this->FUS_OT_USER_MAP->FOUM_CUSTOMER_NO = $cust_no;
        }
        $isSaved = $this->FUS_OT_USER_MAP->Insert();
        if ($isSaved) {
            return TRUE;
        } else {
            return false;
        }
    }

    function check_combination($role, $userid, $custno) {
        $Result = array();
        $query = "select * from FUS_OT_USER_MAP where foum_role='USER' and FOUM_USER_ID='" . $userid . "' and FOUM_CUSTOMER_NO='" . $custno . "' and FOUM_STATUS='Y'";
        $Result = $this->execute($query);
        return $Result;
    }

}