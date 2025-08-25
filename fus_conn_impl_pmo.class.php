<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, SEPTEMBER 23 2009
# UPDATED BY   : SATHISH KUMAR.K
# UPDATED DATE : 28TH DECEMBER 2012
# DESCRIPTION  : FUS_CONN_IMPL CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
if (!defined("CONN_CUR_MODULE")) define("CONN_CUR_MODULE",'CONNECTIVITY-IMPL');

class FUS_CONN_IMPL_PMO extends DBObject
{

	var $FCI_ID;
	# START ERP ORDER RELATED ID
	var $FCI_LINKID;
	var $FCI_HEADER_ID;
	var $FCI_LINE_ID;
	var $FCI_LINE_TYPE_ID;
	# END ERP ORDER RELATED ID
	#START RM ASSIGN TO ENGINEER
	var $FCI_RM_NAME;
	var $FCI_RM_ASSIGNEDON;
	var $FCI_RSDE_NAME;
	var $FCI_REGION_ID;
	var $FCI_ACTIVE_STATUS;
	var $FCI_FLOW_STATUS;
	var $FCI_RM_REMARKS;
	var $FCI_RM_CASE_REMARKS;
	var $FCI_PRIMARY_ID;
	var $FCI_REG_DOMAIN;
	#END RM ASSIGN TO ENGINEER

	var $FCI_DOMAIN_NAME;
	var $FCI_OWN_WANIPALLOC;
	var $FCI_WANIP_SUBNET;
	var $FCI_WANIP_DETAILS;
	var $FCI_OWN_LANIPALLOC;
	var $FCI_LANIP_SUBNET;
	var $FCI_LANIP_DETAILS;
	var $FCI_LASTMILE_ENCAP;
	var $FCI_CPE_DNAME;
	var $FCI_CPE_DMODEL;
	var $FCI_SNMS_STRING;
	var $FCI_MAIL_SERVIP;
	var $FCI_SAP_IP;
	var $FCI_WEBSERV_IP;
	var $FCI_VOIPSERV_IP;
	var $FCI_FTPSERV_IP1;
	var $FCI_ROUTING_PRO;
	var $FCI_OSPF_PROCID;
	var $FCI_STATIC_PROCID;
	var $FCI_COS_REQ;
	var $FCI_HUBLOC_NAME;
	var $FCI_NUM_SPOKE;
	var $FCI_DC_SETUP_REQ;
	var $FCI_DC_SITENAME;
	var $FCI_DR_SETUP_REQ;
	var $FCI_DR_SITENAME;
	var $FCI_REG_HUBMAN;
	var $FCI_DUAL_HOME;
	var $FCI_PARTNER_NETW;
	var $FCI_PARTNER_ORD;
	var $FCI_NNI;
	var $FCI_NNIIP;
	var $FCI_DLCI;
	var $FCI_VCID;
	var $FCI_REMOTE_PEIP;

	var $FCI_CREATED_BY;
	var $FCI_CREATED_ON;
	var $FCI_MODIFIED_BY;
	var $FCI_MODIFIED_ON;
	var $FCI_MANAGED_SERVICE;
	var $FCI_SLA_TYPE;

	var $FCI_PROJECTED_DATE;
	var $FCI_PROJECTED_REMARKS;
	var $FCI_LINK_ACTIVE_DATE;
	var $FCI_LINK_ACTIVE_REMARKS;
	var $FCI_PORTIR_DATE;
	var $FCI_PORTIR_REMARKS;

	var $FCI_PROJ_UPDATEDON;
	var $FCI_LINKACT_UPDATEDON;
	var $FCI_PORTIR_UPDATEDON;
	var $MOVE_CPE_STATUS;
	var $FCI_FTE_STATUS;
	var $FCI_CNSE_CCS_STATUS;
	var $FCI_IP_JUST_FILE;
	var $FCI_IR_FILE_UPLOAD;
	var $FCI_WEL_MAIL_STAT;
	var $FCI_OPG_STATUS;
	var $FCI_TRK_STATUS;
	var $FCI_WAN_SUBNET;
	var $FCI_LAN_SUBNET;
	Var $FCI_LINK_UAT_FILE;
	var $FCI_MPLS_NET;
	var $FCI_TERMINATION_PE_IP;
	var $FCI_SOL_DOC;
	var $FCI_SU_POLLING;
	var $FCI_INTER_POLLING;
	var $FCI_CAR_POLLING;
	var $FCI_QOS_POLLING;
	var $FCI_ICMP_MONITORING;
	var $FCI_L2_PATH;
	var $FCI_LNK_ACT_TIME;
	var $FCI_IS_TURNUP_SUCCESS;
	var $FCI_DIR_TO_CPEIP;
	// NEW CCOSS/ INFODESK FIELD
	var $CCOSS_SOFNO;
	var $CCOSS_OPG_ATTRIBUTE37;
	var $CCOSS_FCM_ID;
	var $CCOSS_FCMC_ID;
	var $FCI_FALLBACK;
	var $INFO_BELONGS_TO;
	var $INFO_CUSTOMER_TYPE;
	var $INFO_LAST_MILE_PROVIDER;
	var $INFO_LINK_ID;
	var $FCI_COS_SELECTION;
	var $FCI_WIFI_GRP_NAME;
	//var $FCI_CITY;

	var $FCI_ACTIVITY;
	var $FCI_LINK_LAST_MILE;
	var $FCI_ORDER_NUMNER;
	var $FCI_SERVICE_TYPE;
	var $FCI_CUSTOMER_NAME;
	var $FCI_SU_IR_FILE;
	var $FCI_SUIR_UPLOAD_DATE;

	//FIELDS ADDED BY SRIDHAR FOR PMO FLOW
	var $FCI_HOLD_MOVED_BY;
	var $FCI_HOLD_MOVED_ON;
	var $FCI_HOLD_REMARKS;
	var $FCI_LM_TARGET_DATE;
	var $FCI_DOMAIN_RESPONISBLE;
	var $FCI_DOMAIN_CLASIFICATION;
	var $FCI_PROJECT_STATUS;
	var $FCI_PROJECTED_REMARKS_LATEST;
	var $FCI_OPG_SUIR_STATUS;
	var $FCI_SUIR_DATE;
	var $FCI_SUIR_REMARKS;

	//FIELDS FOR OPG CANCELLATION
	var $FCI_OPG_CANCEL_REMARKS;
	var $FCI_OPG_CANCELDATE;
	var $FCI_OPG_USER;
	
	// FIELD ADDED OCT 22 2010
	var $FCI_CONT_PERSON_NAME;
	var $FCI_CONT_PERSON_EMAIL;
	var $FCI_CONT_PERSON_PHONE;
	var $FCI_VLAN;	 
	var $FCI_CNSE_SUBMIT_REMARKS;
	var $FCI_CNSE_MOVE_FLAG;   
	var $FCI_UPLOAD_FILE;

	// FIELD ADDED MAY 03 2011
	var $FCI_VSAT_ENDIP;   
	var $FCI_VSAT_TERM;

	//Added by saranya on 7.6.2012

	var $FCI_RR_CLEARED_DATE;
	var $FCI_FRO_NUMBER;

	var $FCI_BSO_DETAILS;   
	var $FCI_ISDN_NUMBER;
	var $FCI_DEMO_ID;   
	var $FCI_DEMO_IMPL_ID;
	// RSDE PO TRACK STATUS ADDED ON 24/11/2011 BY K.SATHISH KUMAR
	var $FCI_PO_STATUS;
	var $FCI_SWAP_LM_TYPE;
	var $FCI_SWAP_ACTIVITY;

	  // Reassigned Status Added on 08/02/2012 BY Murali.RAVINDRAN
	var $FCI_FTE_REJECTED_DATE;
	var $FCI_FTE_REJECTED_REMARKS;
	var $FCI_FTE_REJECTED_BY;
	var $FCI_FTE_REJECTED_STATUS;
	var $FCI_CPE_IP_REJECTED_DATE;
	var $FCI_CPE_IP_REJECTED_REMARKS;
	var $FCI_CPE_IP_REJECTED_BY;
	var $FCI_CPE_LINK_REJECTED_DATE;
	var $FCI_CPE_LINK_REJECTED_REMARKS;
	var $FCI_CPE_LINK_REJECTED_BY;
	var $FCI_CPE_IP_REJECTED_STATUS;
	var $FCI_CPE_LINK_REJECTED_STATUS;
	var $FCI_CNSE_REJECTED_DATE;
	var $FCI_CNSE_REJECTED_REMARKS;
	var $FCI_CNSE_REJECTED_BY;
    var $FCI_CNSE_REJECTED_STATUS;
	var $FCI_CCS_REJECTED_DATE;
    var $FCI_CCS_REJECTED_REMARKS;
    var $FCI_CCS_REJECTED_BY; 
    var $FCI_CCS_REJECTED_STATUS;
	// Link Turn Up Acknowledge Status Added on 25/05/2012 BY Murali.RAVINDRAN
	var $FCI_LINK_TURN_UP_ACK_DATE;
	var $FCI_LINK_TURN_UP_ACK_BY;
	var $FCI_LINK_TURN_UP_ACK_STATUS;
	var $FCI_HOLD_UPLOAD_FILE;

	// SFA ORDER DETAILS ADDED BY K.SATHISH KUMAR ON 06-DEC-2012
	var $FCI_SFA_CUSTOMER_ADDRESS;
	var $FCI_SFA_CITY;
	var $FCI_SFA_REGION;
	var $FCI_SFA_ACTIVITY;
	var $FCI_SFA_BOOKED_DATE;
	var $FCI_SFA_SERVICE;
	var $FCI_SFA_LINK_TYPE;
	var $FCI_PO_INITIATED_DATE;	
	
	//FIELDS ADDED BY SRIDHAR FOR PMO FLOW
	var $ConnlinkResult;// THIS VARIABLE USE FOR VIEW OBJECT CREATION
	var $FCI_OVERALL_MOD_BY;
    var $FCI_OVERALL_MOD_ON;
	var $FCI_DEVICE_NAME;
    var $FCI_DEVICE_MAKE;
    var $FCI_DEVICE_MODEL;
    var $FCI_DEVICE_SL_NO;
    var $FCI_DEVICE_CE_FILE;
	// PMS COUNT FIELDS ADDED BY K.SATHISH KUMAR ON 22-APR-2013
	var $FCI_PROJECTED_DATE_CNT;
	var $FCI_LM_TARGET_DATE_CNT;
                 var $FCI_TGT_REM_ATTR1;


/*	function FUS_CONN_IMPL($FCI_LINKID=null,$FCI_HEADER_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL", array("FCI_LINKID","FCI_HEADER_ID"));

		$this->FCI_WEL_MAIL_STAT = 'N';

		if (null != $FCI_LINKID && $FCI_HEADER_ID !=null)
		{
			$this->FCI_LINKID = $FCI_LINKID;
			$this->FCI_HEADER_ID = $FCI_HEADER_ID;
			$result = $this->Load($this->FCI_LINKID,$this->FCI_HEADER_ID);
		}

		return $result;
	}
*/
function FUS_CONN_IMPL_PMO($FCI_ID=null)
	{
		
		$this->FCI_WEL_MAIL_STAT = 'N';

		if($FCI_ID !=null)
		{
			
			parent::DBObject("FUS_CONN_IMPL", array("FCI_ID"));
			$this->FCI_ID=$FCI_ID;
			$result = $this->Load($this->FCI_ID);
		}
		
		return $result;
	}

	function Load($FCI_ID)
	{
		
		if ($loadedcbcusers = $this->LoadByPK(array($FCI_ID)))
		{
			rsort($loadedcbcusers);
//			print_pre($loadedcbcusers);
			
//			if(count($loadedcbcusers) > 1){
//				
//			$this->SetValuesToMembers($loadedcbcusers[1]);
//			
//			}else{
				$this->SetValuesToMembers($loadedcbcusers[0]);
//			}
			return true;
		}
		else
		{
			return false;
		}
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FCI_LINKID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
		
		$result = $this->UpdateByPK(array($this->FCI_ID), $valuesArray, $rowsUpdated);
			if (!$result) return false;

			$this->Load($this->FCI_ID);
			return $result;
			
		
	}


	function Delete($FCI_ID=null)
	{
		if(null!=$FCI_ID)
		{
			$result = $this->DeleteByPK(array($FCI_ID),$rowsDeleted);
			if (!$result) return false;
			return $result;
			
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array("FCI_ID",
			"FCI_LINKID",
			"FCI_HEADER_ID",
			"FCI_LINE_ID",
			"FCI_LINE_TYPE_ID",
			"FCI_RM_NAME",
			"FCI_RM_ASSIGNEDON",
			"FCI_RSDE_NAME",
			"FCI_REGION_ID",
			"FCI_ACTIVE_STATUS",
			"FCI_FLOW_STATUS",
			"FCI_RM_REMARKS",
			"FCI_RM_CASE_REMARKS",
			"FCI_PRIMARY_ID",
			"FCI_REG_DOMAIN",
			"FCI_DOMAIN_NAME",
			"FCI_OWN_WANIPALLOC",
			"FCI_WANIP_SUBNET",
			"FCI_WANIP_DETAILS",
			"FCI_OWN_LANIPALLOC",
			"FCI_LANIP_SUBNET",
			"FCI_LANIP_DETAILS",
			"FCI_LASTMILE_ENCAP",
			"FCI_CPE_DNAME",
			"FCI_CPE_DMODEL",
			"FCI_SNMS_STRING",
			"FCI_MAIL_SERVIP",
			"FCI_SAP_IP",
			"FCI_WEBSERV_IP",
			"FCI_VOIPSERV_IP",
			"FCI_FTPSERV_IP1",
			"FCI_ROUTING_PRO",
			"FCI_OSPF_PROCID",
			"FCI_STATIC_PROCID",
			"FCI_COS_REQ",
			"FCI_HUBLOC_NAME",
			"FCI_NUM_SPOKE",
			"FCI_DC_SETUP_REQ",
			"FCI_DC_SITENAME",
			"FCI_DR_SETUP_REQ",
			"FCI_DR_SITENAME",
			"FCI_REG_HUBMAN",
			"FCI_DUAL_HOME",
			"FCI_PARTNER_NETW",
			"FCI_PARTNER_ORD",
			"FCI_NNI",
			"FCI_NNIIP",
			"FCI_DLCI",
			"FCI_VCID",
			"FCI_REMOTE_PEIP",
			"FCI_CREATED_BY",
			"FCI_CREATED_ON",
			"FCI_MODIFIED_BY",
			"FCI_MODIFIED_ON",
			"FCI_MANAGED_SERVICE",
			"FCI_SLA_TYPE",
			"FCI_PROJECTED_DATE",
			"FCI_PROJECTED_REMARKS",
			"FCI_LINK_ACTIVE_DATE",
			"FCI_LINK_ACTIVE_REMARKS",
			"FCI_PORTIR_DATE",
			"FCI_PORTIR_REMARKS",
			"FCI_PROJ_UPDATEDON",
			"FCI_LINKACT_UPDATEDON",
			"FCI_PORTIR_UPDATEDON",
			"MOVE_CPE_STATUS",
			"FCI_CNSE_CCS_STATUS",
			"FCI_FTE_STATUS",
			"FCI_IP_JUST_FILE",
			"FCI_IR_FILE_UPLOAD",
			"FCI_WEL_MAIL_STAT",
			"FCI_TRK_STATUS",
			"FCI_OPG_STATUS",
			"FCI_WAN_SUBNET",
			"FCI_LAN_SUBNET",
			"FCI_LINK_UAT_FILE",
			"FCI_MPLS_NET",
			"FCI_TERMINATION_PE_IP",
			"FCI_SOL_DOC",
			"FCI_SU_POLLING",
			"FCI_INTER_POLLING",
			"FCI_CAR_POLLING",
			"FCI_QOS_POLLING",
			"FCI_ICMP_MONITORING",
			"FCI_L2_PATH",
			"FCI_LNK_ACT_TIME",
			"FCI_IS_TURNUP_SUCCESS",
			"FCI_DIR_TO_CPEIP",
			"CCOSS_SOFNO",
			"CCOSS_OPG_ATTRIBUTE37",
			"CCOSS_FCM_ID",
			"CCOSS_FCMC_ID",
			"FCI_FALLBACK",
			"INFO_BELONGS_TO",
			"INFO_CUSTOMER_TYPE",
			"INFO_LAST_MILE_PROVIDER",
			"FCI_ACTIVITY",
			"FCI_LINK_LAST_MILE",
			"FCI_ORDER_NUMNER",
			"FCI_SERVICE_TYPE",
			"FCI_CUSTOMER_NAME",
			"INFO_LINK_ID",
			"FCI_COS_SELECTION",
			"FCI_WIFI_GRP_NAME",
//			"FCI_CITY",
			"FCI_HOLD_MOVED_BY",
			"FCI_HOLD_MOVED_ON",
			"FCI_HOLD_REMARKS",
			"FCI_LM_TARGET_DATE",
			"FCI_DOMAIN_RESPONISBLE",
			"FCI_DOMAIN_CLASIFICATION",
			"FCI_PROJECT_STATUS",
			"FCI_PROJECTED_REMARKS_LATEST",
			"FCI_SU_IR_FILE",
			"FCI_OPG_SUIR_STATUS",
			"FCI_SUIR_UPLOAD_DATE",
			"FCI_SUIR_DATE",
			"FCI_SUIR_REMARKS",
			"FCI_OPG_CANCEL_REMARKS",
			"FCI_OPG_CANCELDATE",
			"FCI_OPG_USER",
			"FCI_CONT_PERSON_NAME",
			"FCI_CONT_PERSON_EMAIL",
			"FCI_CONT_PERSON_PHONE",
			"FCI_VLAN",			 
			"FCI_CNSE_SUBMIT_REMARKS", 
			"FCI_UPLOAD_FILE",
			"FCI_CNSE_MOVE_FLAG",
			"FCI_VSAT_ENDIP",
			"FCI_ISDN_NUMBER",
			"FCI_BSO_DETAILS",
			"FCI_DEMO_ID",   
			"FCI_DEMO_IMPL_ID",
			"FCI_PO_STATUS",
			"FCI_SWAP_LM_TYPE",
			"FCI_SWAP_ACTIVITY",
			"FCI_FTE_REJECTED_DATE",
			"FCI_FTE_REJECTED_REMARKS",
			"FCI_FTE_REJECTED_BY",
			"FCI_FTE_REJECTED_STATUS",
			"FCI_CPE_IP_REJECTED_DATE",
			"FCI_CPE_IP_REJECTED_REMARKS",
			"FCI_CPE_IP_REJECTED_BY",
			"FCI_CPE_LINK_REJECTED_DATE",
			"FCI_CPE_LINK_REJECTED_REMARKS",
			"FCI_CPE_LINK_REJECTED_BY",
			"FCI_CPE_IP_REJECTED_STATUS",
			"FCI_CPE_LINK_REJECTED_STATUS",
			"FCI_CNSE_REJECTED_DATE",
			"FCI_CNSE_REJECTED_REMARKS",
			"FCI_CNSE_REJECTED_BY",
			"FCI_CNSE_REJECTED_STATUS",
		    "FCI_CCS_REJECTED_DATE",
			"FCI_CCS_REJECTED_REMARKS",
			"FCI_CCS_REJECTED_BY", 
			"FCI_CCS_REJECTED_STATUS", 
			"FCI_LINK_TURN_UP_ACK_DATE",
			"FCI_LINK_TURN_UP_ACK_BY",
			"FCI_LINK_TURN_UP_ACK_STATUS",
			"FCI_RR_CLEARED_DATE",
			"FCI_FRO_NUMBER",
			"FCI_HOLD_UPLOAD_FILE",
			"FCI_SFA_CUSTOMER_ADDRESS",
			"FCI_SFA_CITY",
			"FCI_SFA_REGION",
			"FCI_SFA_ACTIVITY",
			"FCI_SFA_BOOKED_DATE",
			"FCI_SFA_SERVICE",
			"FCI_SFA_LINK_TYPE",
			"FCI_PO_INITIATED_DATE",
			"FCI_PROJECTED_DATE_CNT",
			"FCI_LM_TARGET_DATE_CNT",
			"FCI_VSAT_TERM",
			"FCI_OVERALL_MOD_BY",
			"FCI_OVERALL_MOD_ON",
                        "FCI_DEVICE_NAME",
                        "FCI_DEVICE_MAKE",
                        "FCI_DEVICE_MODEL",
                        "FCI_DEVICE_SL_NO",
                        "FCI_DEVICE_CE_FILE",
                        "FCI_TGT_REM_ATTR1");			 
		}
	}


	function SetMemberValues($fieldValuesArray)
	{
		if (!empty($fieldValuesArray) > 0)
		{
			foreach ($fieldValuesArray as $field => $value)
			{
				$this->$field = $value;
			}
		}
	}


	# Getting the RSDE Engineer Details #
	public function LoadByRSDE($regi_id)
	{

		//		$query = "SELECT c.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CONNECTIVITY-RSDE' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y' AND C.FUA_REGION IN('".$regi_id."')";

		$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FREM_MANAGER_NAME = '".$regi_id."'";
		
		return DB::ExecuteQuery($query);
	}

	public function LoadLinkID($type,$link_id){

		if($type == 'Primary'){
			//SELECT LINK_ID
			$query 		= "SELECT LINK_ID,HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE LINK_TYPE='".$type."' AND  LINK_ID='".$link_id."' AND LINK_MOVED_FROM_ERP IS NULL";
		}else if($type == 'Secondary' ||  $type == 'Tertiary') {
			//SELECT LINK_ID
			$query 		= "SELECT LINK_ID,HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE LINK_TYPE='".$type."' AND PRIMARY_LINK_ID='".$link_id."' AND LINK_MOVED_FROM_ERP IS NULL";
		}else{
			//SELECT USER ID
			$query 		= "SELECT LINK_ID,HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE  PRIMARY_LINK_ID='".$link_id."' AND LINK_MOVED_FROM_ERP ='Y'";
		}
		$res = DB::ExecuteQuery($query);
		return   $res;
	}
	
	//#--	Added by J.Vijayanand for showing sec/ter link --#//
	public function LoadLinkIDShow($type,$link_id){

		if($type == 'Primary'){
			//SELECT LINK_ID
			$query 		= "SELECT LINK_ID,HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE LINK_TYPE='".$type."' AND  LINK_ID='".$link_id."'";
		}else if($type == 'Secondary' ||  $type == 'Tertiary') {
			//SELECT LINK_ID
			$query 		= "SELECT LINK_ID,HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE LINK_TYPE='".$type."' AND PRIMARY_LINK_ID='".$link_id."'";
		}else{
			//SELECT USER ID
			$query 		= "SELECT LINK_ID,HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE  PRIMARY_LINK_ID='".$link_id."'";
		}
		$res = DB::ExecuteQuery($query);
		return   $res;
		
	}
	//#--	--#//
	
	public function LoadUser($link_id){

		$query 		= "SELECT FCI_RSDE_NAME FROM FUS_CONN_IMPL WHERE  FCI_LINKID='".$link_id."' AND FCI_ACTIVE_STATUS ='Y'";

		$res = DB::ExecuteQuery($query);
		return   $res[0]['FCI_RSDE_NAME'];
	}

	####################################################################################
	// Customer Service view details written by K.Sathish Kumar on 09 DECEMBER 2011 
	public function VIEW_CUSTOMER_SERVICE($cust_code=null){

		if(trim($cust_code)!=null){
			//$query 	= "SELECT SIFY_SERVICE_NAME FROM CRMREPORTS.CRM_ACC_GRP_SER_V WHERE ACCOUNT_NUMBER='".$cust_code."'";
			//return DB::ExecuteQuery($query);
		}

	}
	####################################################################################

	// FUS_LINK_CONNECTIVITY VIEW FUNCTION
	public function VIEW_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM OLD_LINK_VIEW WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
		$res = DB::ExecuteQuery($query);

		########################################################################
		//ADD SEPECIAL COMMENTS
		$querySpecial 	 ="SELECT DISTINCT(OL.LINE_ID),OL.ORDERED_ITEM,OL.CUSTOMER_JOB FROM ";
		$querySpecial 	.="SIFY_ORDER_HEADER_VIEW OH,SIFY_ORDER_LINE_VIEW OL,SIFY_ORDER_LINES_ALL AL ";
		$querySpecial 	.="WHERE OH.HEADER_ID=OL.HEADER_ID AND OL.LINE_ID=AL.LINE_ID ";
		$querySpecial 	.="AND OL.LINE_TYPE_ID=AL.LINE_TYPE_ID AND AL.LINK_ID='".$link_id."' AND OH.HEADER_ID='".$header_id."' AND OL.ORDERED_ITEM LIKE '%RC-BWC'";

		$resSpecial = DB::ExecuteQuery($querySpecial);

		$cnt = count($resSpecial);
		$arrS = array();

		for($i=0;$i<$cnt;$i++){

			$arrS[] = substr($resSpecial[$i]['CUSTOMER_JOB'],18,13);

		}
		########################################################################

		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}

		$this->ConnlinkResult->{'SPL_CMD'} =  ($cnt > 0)  ? implode(",",$arrS) : "N/A";
		
		$this->ConnlinkResult->{'PO_HISTORY'} = "As per Sales Order - ".$this->ConnlinkResult->LINK_LAST_MILE.$this->poHistory($link_id); // PO HISTORY

		return 	$this->ConnlinkResult;
	}
	
	public function poHistory($link_id=null){
		
		if($link_id != null){
			
			$res = $resPo = array();
			
			$query = "SELECT B.FCI_ID FROM FUS_LINK_CONNECTIVITY A, FUS_CONN_IMPL B WHERE A.LINK_ID=B.FCI_LINKID AND A.HEADER_ID=B.FCI_HEADER_ID AND B.FCI_ACTIVE_STATUS='Y' AND B.FCI_LINKID='".trim($link_id)."'";
			$res = DB::ExecuteQuery($query);
			//print_pre($res);
			
			if(count($res)>0 && trim($res[0]['FCI_ID'])!=''){
			
				$poQuery = "SELECT CUR_LINK_ID,CUR_REF_ID,CUR_SWAP_LM_TYPE,CUR_PO_RAND,NVL(CUR_COMM_DATE,SYSDATE) FROM FUS_COMMON_RSDE_PO_VIEW WHERE CUR_FCI_ID='".trim($res[0]['FCI_ID'])."' AND CUR_PO_FLOW_STATUS='10' AND NVL(CUR_PO_FILE,'1') NOT IN ('1') ORDER BY NVL(CUR_COMM_DATE,SYSDATE) ASC";
				$resPo = DB::ExecuteQuery($poQuery);
				//print_pre($resPo);
				
				$poText = '';
				$j=1;
				foreach ($resPo as $i => $val){
					//echo trim($val['CUR_SWAP_LM_TYPE']);
					if(trim($val['CUR_SWAP_LM_TYPE'])!=''){ //echo trim($val['CUR_SWAP_LM_TYPE']); 
						$poText .= ",<br>\nPo No: ".$val['CUR_PO_RAND']." - ".$val['CUR_SWAP_LM_TYPE']." [Ref No: ".$val['CUR_REF_ID']."]";
						$j++;
					}
				}
				//echo "txt=>".$poText;
				return $poText;
			
			}
		}		
	}
	
	public function VIEW_MIG_RESULT($linkID){

//		$query 		= "SELECT * FROM FUS_CCOSS_MIG WHERE  LINK_ID='".$link_id."' ORDER BY BOOKED_DATE DESC";

		$query = "SELECT * FROM FUS_CCOSS_MIG WHERE LINK_ID='".$linkID."' AND BOOKED_DATE < '01-JUN-2010' ORDER BY BOOKED_DATE DESC";

		$res = DB::ExecuteQuery($query);
		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}

		return 	$this->ConnlinkResult;
	}
	
	public function VIEW_RSDM_RESULT($link_id){

		$query 		= "SELECT * FROM ".$this->tableName." WHERE  FCI_LINKID='".$link_id."' ORDER BY FCI_PORTIR_DATE DESC";

		$res = DB::ExecuteQuery($query);
		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}

		return 	$this->ConnlinkResult;
	}

	#############################################################################
	#RSDM DASH BOARD VIEW RELATED SEARCH FUNCTION
	#############################################################################
	public function unAssignSearch($region,$custName,$activity,$userName){

		if('Southern-TN' == $region) {

			$query = "SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB FROM FUS_LINK_CONNECTIVITY WHERE
			  	  LINK_MOVED_FROM_ERP IS NULL AND (REGION_NAME = '$region' OR REGION_NAME = 'Southern-KL')  
			      AND CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND ACTIVITY LIKE '".$activity."%'";
			
		}else{

			$query = "SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB FROM FUS_LINK_CONNECTIVITY WHERE
			  	  LINK_MOVED_FROM_ERP IS NULL AND UPPER(REGION_NAME) LIKE UPPER('".$region."%') 
			      AND CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND ACTIVITY LIKE '".$activity."%'";	

		}

		$res = DB::ExecuteQuery($query);
		return $res;

	}
	public function AssignSearch($logName,$custName){

		$query = "SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB,FCI_RSDE_NAME FROM FUS_CONN_IMPL A JOIN FUS_LINK_CONNECTIVITY B ON A.FCI_LINKID = B.LINK_ID AND A.FCI_HEADER_ID = B.HEADER_ID
			  	AND FCI_RM_NAME ='".$logName."' AND  CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND  LINK_MOVED_FROM_ERP ='Y' AND  A.FCI_RM_ASSIGNEDON > '17-AUG-2010'";

		$res = DB::ExecuteQuery($query);

		return $res;

	}
	//#--	Added By J.Vijayanand on 28-01-2010 for reassigning	--#//
	public function caseReassingOrder($logName,$custName){

		$query = "SELECT LINK_ID,HEADER_ID,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB,FCI_RSDE_NAME FROM FUS_CONN_IMPL A JOIN FUS_LINK_CONNECTIVITY B ON A.FCI_LINKID = B.LINK_ID AND A.FCI_HEADER_ID = B.HEADER_ID
			  	AND FCI_RM_NAME ='".$logName."' AND  CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND  LINK_MOVED_FROM_ERP ='Y' and FCI_FLOW_STATUS='24' AND  A.FCI_RM_ASSIGNEDON > '17-AUG-2010'";

		$res = DB::ExecuteQuery($query);

		return $res;

	}
	//#--	--#//

	function getServiceProviderRSDE(){
		
		$sp_sql = "select FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'";
		
		return DB::ExecuteQuery($sp_sql);  
	}
	
	function getHeaderid($link_id){
		
		$query 		= "SELECT HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE  LINK_ID='".$link_id."' ORDER BY BOOKED_DATE DESC";
		$res =  DB::ExecuteQuery($query);		 
		
		return $res[0]['HEADER_ID'];
	}
	
	function getPriceInfo($header_id)
	{
		$sqlPrice=" select   PORT_RENTALS, ONETIME_CHARGES, BBOntime as BROADBAND_ONETIME, LASTMILE_ONETIME, LASTMILE_PORT_RENTALS, TOWER_CHARGES,HEADER_ID
  from ( select max(case when a.ORDERED_ITEM LIKE '%RC-PPR' then a.UNIT_SELLING_PRICE else null end) Port_Rentals, max(case when a.ORDERED_ITEM LIKE '%OT-INS' then a.UNIT_SELLING_PRICE else null end)  Onetime_Charges, max(case when a.ORDERED_ITEM LIKE  '%OT-SLM' then a.UNIT_SELLING_PRICE else null end) BBOntime,max(case when a.ORDERED_ITEM LIKE  '%OT-PLB' then a.UNIT_SELLING_PRICE else null end) Lastmile_Onetime,max(case when a.ORDERED_ITEM LIKE  '%RC-PLM' then a.UNIT_SELLING_PRICE else null end) lastmile_Port_Rentals, max(case when a.ORDERED_ITEM LIKE  '%OT-MAS' then a.UNIT_SELLING_PRICE else null end) Tower_Charges,a.HEADER_ID from  SIFY_ORDER_LINE_VIEW a,FUS_CONN_IMPL f where  a.HEADER_ID=f.FCI_HEADER_ID and a.header_id='".$header_id."'   group by  a.HEADER_ID)";
//		echo $sqlPrice."<br>";
		$res =  DB::ExecuteQuery($sqlPrice);		 
		
		return $res ;
	}
		
	function getPMSORDERS($fields,$table,$condtion)
	{
		$sqlPMS = "select $fields from $table where $condtion";
 		//echo $sqlPMS;
		$res =  DB::ExecuteQuery($sqlPMS);		 
		return $res ;
		
	}

	function getDomDetails()
	{
		$sqlDom = "SELECT DISTINCT FCDC_DOMAIN_RESPONSIBLE FROM FUS_CONN_DOMAIN_CLASI WHERE FCDC_ACTIVE_STATUS='Y' ORDER BY FCDC_DOMAIN_RESPONSIBLE";
		$res =  DB::ExecuteQuery($sqlDom);		 
		return $res ;
		
	}

	function getDomClasDetails($DomRes)
	{
		$sqlDom = "SELECT FCDC_DOMAIN_CLASIFICATION FROM FUS_CONN_DOMAIN_CLASI WHERE FCDC_DOMAIN_RESPONSIBLE='".$DomRes."' AND FCDC_DOMAIN_CLASIFICATION is not null and  FCDC_ACTIVE_STATUS='Y' ORDER BY FCDC_DOMAIN_CLASIFICATION";
		
		$res =  DB::ExecuteQuery($sqlDom);		 
		return $res ;
		
	}
	//saranya
	function getDomPjtDetails($DomRes,$DomClas)
	{
		$sqlPjt = "SELECT FCDC_PROJECT_STATUS FROM FUS_CONN_DOMAIN_CLASI WHERE FCDC_DOMAIN_RESPONSIBLE='".$DomRes."' AND FCDC_DOMAIN_CLASIFICATION = '".$DomClas."' and  FCDC_ACTIVE_STATUS='Y'";		
		$res =  DB::ExecuteQuery($sqlPjt);		 
		return $res ;		
	}
	function getUserID($username)
	{
		$sqlPMS = "select FUA_USERID from FUS_USER_APPMASTER where FUA_LOGINNAME='$username'";
//		echo $sqlPMS;
		$res =  DB::ExecuteQuery($sqlPMS);		 
		return $res ;
	}
	
	function viewPMOholdFiles($FCI_ID=null){
		$query = "select FCI_HOLD_UPLOAD_FILE from fus_conn_impl where FCI_ID = '".$FCI_ID."' AND FCI_ACTIVE_STATUS='H'";		
		//  AND FCI_ACTIVE_STATUS='H'
		$viewfiles =  DB::ExecuteQuery($query);	
		return $viewfiles;
	}
	
}
?>