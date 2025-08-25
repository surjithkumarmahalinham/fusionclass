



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

class FUS_CONN_IMPL extends DBObject
{

	var $FCI_ID;
	# START ERP ORDER RELATED ID
	var $FCI_LINKID;
	var $FCI_HEADER_ID;
	var $FCI_LINE_ID;
	var $FCI_LINE_TYPE_ID;
	var $FCI_MWIFI_STATUS;
	var $FCI_RSDE_MWIFI_REMARKS;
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
	var $FCI_MWIFI_ADDTIONAL_AP_REMARK;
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
	// saranya 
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
	var $FCI_CNSE_ASSIGNED_ON;
	var $FCI_MWIFI_TYPE;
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
	
	var $FCI_HOLD_UPLOAD_FILE;
	var $FCI_DOP_NI_COMPLETED;

	// PMS COUNT FIELDS ADDED BY K.SATHISH KUMAR ON 22-APR-2013
	var $FCI_PROJECTED_DATE_CNT;
	var $FCI_LM_TARGET_DATE_CNT;
	
	//3G Priority details Added by Balaji K 4th June 2013
	var $FCI_3G_PORTAL_PRIORITY;
	var $FCI_3G_PORTAL_PRIOR_DATE;
	var $FCI_AP_REJECT_STATUS;
	var $FCI_IR_UPLOADED_FROM;
	var $FCI_NMS_ENABLE;

        var $FCI_FEASIBILITY_ID;
        var $FCI_DEVICE_NAME;
        var $FCI_DEVICE_MAKE;
        var $FCI_DEVICE_MODEL;
        var $FCI_DEVICE_SL_NO;
        var $FCI_DEVICE_CE_FILE;
	var $FCI_LMT;
        var $FCI_T2WIFI_STATUS;
        var $FCI_T2WIFI_FLOW_STATUS;
        var $FCI_WIFI_SEGMENT;

		
        var $FCI_SU_OWNED_BY;
        var $FCI_SU_MOUNT_TYPE;
        var $FCI_DEPLOYED_TOWER;
        var $FCI_DEPLOYED_TYPE;
        var $FCI_TOWER_DEPLOYED_DATE;
		
        var $FCI_MAST_HEIGHT;
        var $FCI_SU_DEPLOYED_DATE;
	var $FCI_DSN_CUST_EMAIL;
	var $FCI_DSN_CUST_CONT_NO;
	var $FCI_DSN_IS_PDF;
	
	var $FCI_IS_DSN;
	var $FCI_DSN_CUST_STATUS;
	var $FCI_DSN_CUST_REMARKS;
	var $FCI_DSN_ENVELOPE_ID;
	var $FCI_DSN_REQ_ID;
    // Added by tamil t on 17.03.2020
		var $FCI_SWITCH_IP;
		var $FCI_SWITCH_PORT;
		var $FCI_VLAN_IP;
		var $FCI_MULTI_SERVICE;
	// Added by tamil t on 17.03.2020	

		// Added by Ram 7.09.2020
		var $FCI_BSO_PROVIDER_ID;
		var $FCI_VLAN_ID;
		var $FCI_4G_ROUTER_IP_PROVIDER;
		var $FCI_4G_ROUTER_IP_DETAIL;
		var $FCI_TOPOLOGY;
		var $FCI_LASTMILE_PROTOCOL;
		var $FCI_BSO_CIRCUIT_ID; 
		//var $FCI_LAN_IP; 		    
		// Added by Ram 7.09.2020 
 		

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
	function FUS_CONN_IMPL($FCI_LINKID=null,$FCI_HEADER_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL", array("FCI_LINKID","FCI_HEADER_ID"));

		$this->FCI_WEL_MAIL_STAT = 'N';

		if (null != $FCI_LINKID && $FCI_HEADER_ID !=null)
		{
			$this->FCI_LINKID = $FCI_LINKID;
			$this->FCI_HEADER_ID = $FCI_HEADER_ID;
			$this->FCI_ID=$FCI_ID;
			$result = $this->Load($this->FCI_LINKID,$this->FCI_HEADER_ID);
		}

		return $result;
	}

	function Load($FCI_LINKID,$FCI_HEADER_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI_LINKID,$FCI_HEADER_ID)))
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

	function GetOrderItem1 ($linkID,$headerID) {
		$query = "SELECT ordered_item from fus_link_connectivity where link_id = '".$linkID."' and header_id = '".$headerID."' and link_moved_from_erp = 'Y'";
		$res = DB::ExecuteQuery($query);     
		return $res['0']['ORDERED_ITEM'];  	       	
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
		
		if($valuesArray['FCI_TOWER_DEPLOYED_DATE'] == '') {
		unset($valuesArray['FCI_TOWER_DEPLOYED_DATE']); 
		}
		if($valuesArray['FCI_SU_DEPLOYED_DATE'] == '') {
		unset($valuesArray['FCI_SU_DEPLOYED_DATE']); 
		}
		
		$result = $this->UpdateByPK(array($this->FCI_LINKID,$this->FCI_HEADER_ID,$this->FCI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCI_LINKID);

		return $result;
	}


	function Delete($FCI_LINKID=null,$FCI_HEADER_ID=null)
	{
		if (null != $FCI_LINKID)
		{
			$result = $this->DeleteByPK(array($FCI_LINKID,$FCI_HEADER_ID),$rowsDeleted);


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
			"FCI_VSAT_TERM",
			"FCI_HOLD_UPLOAD_FILE",
			"FCI_SFA_CUSTOMER_ADDRESS",
			"FCI_SFA_CITY",
			"FCI_SFA_REGION",
			"FCI_SFA_ACTIVITY",
			"FCI_SFA_BOOKED_DATE",
			"FCI_SFA_SERVICE",
			"FCI_SFA_LINK_TYPE",
			"FCI_PO_INITIATED_DATE",
			"FCI_DOP_NI_COMPLETED",
			"FCI_PROJECTED_DATE_CNT",
			"FCI_LM_TARGET_DATE_CNT",
			"FCI_CNSE_ASSIGNED_ON",
			"FCI_3G_PORTAL_PRIORITY",
			"FCI_3G_PORTAL_PRIOR_DATE",
			"FCI_IR_UPLOADED_FROM",
			"FCI_NMS_ENABLE",
			"FCI_FEASIBILITY_ID",
			"FCI_DEVICE_NAME",
			"FCI_DEVICE_MAKE",
			"FCI_DEVICE_MODEL",
			"FCI_DEVICE_SL_NO",
			"FCI_DEVICE_CE_FILE",
			"FCI_MWIFI_STATUS",
			"FCI_RSDE_MWIFI_REMARKS",
			"FCI_AP_REJECT_STATUS",
			"FCI_MWIFI_ADDTIONAL_AP_REMARK",
			"FCI_MWIFI_TYPE",
			"FCI_LMT",
                        "FCI_T2WIFI_STATUS",
                        "FCI_T2WIFI_FLOW_STATUS",
                        "FCI_WIFI_SEGMENT",
						"FCI_SU_OWNED_BY",
						"FCI_SU_MOUNT_TYPE",
						"FCI_DEPLOYED_TOWER",
						"FCI_DEPLOYED_TYPE",
						"FCI_TOWER_DEPLOYED_DATE",
						"FCI_MAST_HEIGHT",
			"FCI_SU_DEPLOYED_DATE",
			"FCI_DSN_CUST_EMAIL",
			"FCI_DSN_CUST_CONT_NO",
			"FCI_DSN_IS_PDF",
			"FCI_IS_DSN",
			"FCI_DSN_CUST_STATUS",
			"FCI_DSN_CUST_REMARKS",
			"FCI_DSN_ENVELOPE_ID",
			"FCI_DSN_REQ_ID",
			// Added by tamil t
			"FCI_SWITCH_IP",
			"FCI_SWITCH_PORT",
			"FCI_VLAN_IP",
			"FCI_MULTI_SERVICE",
			"FCI_BSO_PROVIDER_ID",      
			"FCI_VLAN_ID",
			"FCI_4G_ROUTER_IP_PROVIDER",
			"FCI_4G_ROUTER_IP_DETAIL",
			"FCI_TOPOLOGY",
			"FCI_LASTMILE_PROTOCOL",
			"FCI_BSO_CIRCUIT_ID"
						
                    );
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

		$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y'  AND  FUA_STATUS = 'Y' AND FREM_MANAGER_NAME = '".$regi_id."'";

		//saranya
		//$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y'";  

		return DB::ExecuteQuery($query);
	}	

	public function LoadByRSDE_all($regi_id= null)
	{

		//		$query = "SELECT c.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CONNECTIVITY-RSDE' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y' AND C.FUA_REGION IN('".$regi_id."')";

		//$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FREM_MANAGER_NAME = '".$regi_id."'";

		//saranya
		$query = "SELECT Distinct (FREM_ENG_NAME) as FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y'";  

		return DB::ExecuteQuery($query);
	}
	public function LoadNseRSDE_all($regi_id= null)
	{
		$query = "SELECT distinct FUA_LOGINNAME FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER,fus_conn_nse_rsde s WHERE FREM_STATUS = 'Y' and FUA_USERID = s.FCNR_RSDE_UID and s.fcnr_status = 'Y'";  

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

	// Added by Ram
	// Get the ordered item by using the linkid and headerid.      
	
	public function GetOrderItem ($linkID,$headerID) {     
		$query = "SELECT ordered_item from fus_link_connectivity where link_id = '".$linkID."' and header_id = '".$headerID."' and link_moved_from_erp = 'Y'";
		$res = DB::ExecuteQuery($query);     
		return $res['0']['ORDERED_ITEM'];  	       	
	}
	// Get the link_id,header_id by using the FCI_ID.         
	
	public function VIEW_BY_FCI($fci_id=null){ 
		$query = "SELECT fci_linkid,fci_header_id FROM fus_conn_impl WHERE  fci_id='".$fci_id."' AND fci_active_status = 'Y'"; 		
		$res = DB::ExecuteQuery($query);	
		return 	$res;      
	}

	// FUS_LINK_CONNECTIVITY VIEW FUNCTION
	public function VIEW_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM /*OLD_LINK_VIEW*/ FUS_SNOW_ORD_VW WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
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
	
	public function commonCusName($cusName)
	{
		//saranya		
		//$query = "select CUSTOMER_NAME,CUSTOMER_NO,LINK_ID,CITY,CUSTOMER_ADDRESS from FUS_LINK_CONNECTIVITY where ACTIVITY='New-Link' AND CUSTOMER_NAME LIKE '".strtoupper($cusName)."%'";  
		$query = "select distinct(CUSTOMER_NAME),CUSTOMER_NO from FUS_LINK_CONNECTIVITY where ACTIVITY='New-Link' AND CUSTOMER_NAME LIKE '".strtoupper($cusName)."%'";  
		//echo $query;
		return DB::ExecuteQuery($query);
	}
	public function commonCusNo($cusNo,$linkId)
	{
		//saranya		
		//$query = "select CUSTOMER_NAME,CUSTOMER_NO,LINK_ID,CITY,CUSTOMER_ADDRESS from FUS_LINK_CONNECTIVITY where ACTIVITY='New-Link' AND CUSTOMER_NO = '".$cusNo."' AND LINK_ID='".$linkId."'";  
		$query = "select distinct(CUSTOMER_NAME),CUSTOMER_NO from FUS_LINK_CONNECTIVITY where ACTIVITY='New-Link' AND CUSTOMER_NO = '".$cusNo."'";  
		//echo $query;
		return DB::ExecuteQuery($query);
	}

	// FUS_LINK_PERMANENT_DISC VIEW FUNCTION

	public function VIEW_PERM_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM FUS_LINK_PERMANENT_DISC WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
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

		return 	$this->ConnlinkResult;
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
	public function unAssignSearchNse($region,$id,$userName){

		if($_REQUEST['custName'] !='' || $_REQUEST['orderNumber'] !='')
		{		        
			 $query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB FROM FUS_LINK_CONNECTIVITY,FUS_CONN_NSE_CUS n WHERE LINK_MOVED_FROM_ERP IS NULL AND CUSTOMER_NO = n.fcnc_cust_id AND CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";
		}
		else
		{
			$query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB FROM FUS_LINK_CONNECTIVITY,FUS_CONN_NSE_CUS n WHERE LINK_MOVED_FROM_ERP IS NULL AND CUSTOMER_NO = n.fcnc_cust_id";//".$region_name."
		}
//echo $query;exit;

		$res = DB::ExecuteQuery($query);
		return $res;

	}
	
	public function unAssignSearch($region,$custName,$activity,$userName){

		//$region_name = ($region == 'Southern-TN') ? " AND REGION_NAME IN ('Southern-TN','Southern-KL') " : " AND UPPER(REGION_NAME) LIKE UPPER('".$region."%')";
		
		if($region == 'Southern-TN'){
			$region_name = " AND REGION_NAME IN ('Southern-TN','Southern-KL')";
		}else if($region == 'Southern'){
			$region_name = " AND REGION_NAME IN ('Southern-TN','Southern-KL','Southern-KA','Southern-AP')";
		}else{
			$region_name = " AND UPPER(REGION_NAME) LIKE UPPER('".$region."%')";			
		}
	
		if($_REQUEST['custName'] !='' || $_REQUEST['orderNumber'] !='')
		{			
		        
			/*$query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB FROM FUS_LINK_CONNECTIVITY left join fus_conn_impl i on fci_order_numner = to_char(order_no) and i.fci_linkid = link_id and fci_header_id= header_id 
			WHERE LINK_MOVED_FROM_ERP IS NULL 
						and line_id not in 
						(
						select line_id 
						from sify_order_line_view where header_id in (select header_id  from  sify_validate where mcpe =1 and dome = 1)
						and item_category = 'Managed CPE'
						) and fci_linkid is null and fci_order_numner is null 
						and CUSTOMER_NO not in (select fcnc_cust_id from fus_conn_nse_cus n)
						AND CUSTOMER_NO != '".CUST_NO."'".$region_name." AND CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND ACTIVITY LIKE '".$activity."%' AND ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";	*/
			if(strtoupper($activity) == 'UPGRADE'){
				$query = "SELECT f.LINK_ID,
					   f.HEADER_ID,
					   f.ORDER_NO,f.region_name,
					   f.SITECODE,
					   f.CUSTOMER_NAME,
					   f.CITY,
					   f.LINK_TYPE,
					   f.ACTIVITY,
					   f.LINK_LAST_MILE,
					   f.CUSTOMER_NO,
					   f.BOOKED_DATE,
					   f.CUSTOMER_JOB/*,
					   sn.link_id snow_link*/
				  FROM FUS_LINK_CONNECTIVITY f
				  left join fus_conn_impl i
					on fci_order_numner = to_char(order_no)
				   and i.fci_linkid = f.link_id
				   and fci_header_id = f.header_id
				  /*left join fus_snow_ord_cond_v sn
				  on sn.link_id = f.link_id*/
				  left join fus_snow_auto_upg_vw u on u.ORDER_NO = f.ORDER_NO
				  left join (select * from (select order_no,link_id,to_char(created_on,'DD-MM-YY HH24:MI:SS') cr,max(to_char(created_on,'DD-MM-YY HH24:MI:SS')) over 
					(partition by order_no) as last_date
					from fus_upgrade_auto_log l where  trim(snow_api_status) = 'failure') where cr = last_date) lg on to_char(lg.order_no) = to_char(f.order_no) and lg.link_id = f.link_id
				 WHERE f.LINK_MOVED_FROM_ERP IS NULL
				   and f.CUSTOMER_NO not in (select fcnc_cust_id from fus_conn_nse_cus n)
				   and f.line_id not in (select line_id
										 from sify_order_line_view
										where header_id in (select header_id
															  from sify_validate
															 where mcpe = 1
															   and dome = 1)
										  and item_category = 'Managed CPE')
				   and fci_linkid is null
				   and fci_order_numner is null
				   and (u.ORDER_NO is null or (u.ORDER_NO is not null and lg.order_no is not null))
				 and f.CUSTOMER_NO != '".CUST_NO."'".$region_name." AND f.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND f.ACTIVITY LIKE '".$activity."%' AND f.ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";
			}else{
			$query = "SELECT f.LINK_ID,
					   f.HEADER_ID,
					   f.ORDER_NO,f.region_name,
					   f.SITECODE,
					   f.CUSTOMER_NAME,
					   f.CITY,
					   f.LINK_TYPE,
					   f.ACTIVITY,
					   f.LINK_LAST_MILE,
					   f.CUSTOMER_NO,
					   f.BOOKED_DATE,
					   f.CUSTOMER_JOB,
					   sn.link_id snow_link
				  FROM FUS_LINK_CONNECTIVITY f
				  left join fus_conn_impl i
					on fci_order_numner = to_char(order_no)
				   and i.fci_linkid = f.link_id
				   and fci_header_id = f.header_id
				  left join fus_snow_ord_cond_v sn
				  on sn.link_id = f.link_id
				 WHERE f.LINK_MOVED_FROM_ERP IS NULL
				   and f.CUSTOMER_NO not in (select fcnc_cust_id from fus_conn_nse_cus n)
				   and f.line_id not in (select line_id
										 from sify_order_line_view
										where header_id in (select header_id
															  from sify_validate
															 where mcpe = 1
															   and dome = 1)
										  and item_category = 'Managed CPE')
				   and fci_linkid is null
				   and fci_order_numner is null
				 and f.CUSTOMER_NO != '".CUST_NO."'".$region_name." AND f.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND f.ACTIVITY LIKE '".$activity."%' AND f.ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";
			}
		}
		else
		{
			/*$query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB FROM FUS_LINK_CONNECTIVITY left join fus_conn_impl i on fci_order_numner = to_char(order_no) and i.fci_linkid = link_id and fci_header_id= header_id
			WHERE LINK_MOVED_FROM_ERP IS NULL 
			and CUSTOMER_NO not in (select fcnc_cust_id from fus_conn_nse_cus n)
						and line_id not in 
						(
						select line_id 
						from sify_order_line_view where header_id in (select header_id  from  sify_validate where mcpe =1 and dome = 1)
						and item_category = 'Managed CPE'
						) and fci_linkid is null and fci_order_numner is null
						and CUSTOMER_NO != '".CUST_NO."'".$region_name." AND ACTIVITY LIKE '".$activity."%'";*/
			if(strtoupper($activity) == 'UPGRADE'){
				$query = "SELECT f.LINK_ID,
					   f.HEADER_ID,
					   f.ORDER_NO,f.region_name,
					   f.SITECODE,
					   f.CUSTOMER_NAME,
					   f.CITY,
					   f.LINK_TYPE,
					   f.ACTIVITY,
					   f.LINK_LAST_MILE,
					   f.CUSTOMER_NO,
					   f.BOOKED_DATE,
					   f.CUSTOMER_JOB/*,
					   sn.link_id snow_link*/
				  FROM FUS_LINK_CONNECTIVITY f
				  left join fus_conn_impl i
					on fci_order_numner = to_char(order_no)
				   and i.fci_linkid = f.link_id
				   and fci_header_id = f.header_id
				  /*left join fus_snow_ord_cond_v sn
				  on sn.link_id = f.link_id*/
				  left join fus_snow_auto_upg_vw u on u.ORDER_NO = f.ORDER_NO
				  left join (select * from (select order_no,link_id,to_char(created_on,'DD-MM-YY HH24:MI:SS') cr,max(to_char(created_on,'DD-MM-YY HH24:MI:SS')) over 
					(partition by order_no) as last_date
					from fus_upgrade_auto_log l where  trim(snow_api_status) = 'failure') where cr = last_date) lg on to_char(lg.order_no) = to_char(f.order_no) and lg.link_id = f.link_id
				 WHERE f.LINK_MOVED_FROM_ERP IS NULL
				   and f.CUSTOMER_NO not in (select fcnc_cust_id from fus_conn_nse_cus n)
				   and f.line_id not in (select line_id
										 from sify_order_line_view
										where header_id in (select header_id
															  from sify_validate
															 where mcpe = 1
															   and dome = 1)
										  and item_category = 'Managed CPE')
				   and fci_linkid is null
				   and fci_order_numner is null 
				   and (u.ORDER_NO is null or (u.ORDER_NO is not null and lg.order_no is not null))
				and f.CUSTOMER_NO != '".CUST_NO."'".$region_name." AND f.ACTIVITY LIKE '".$activity."%'";
			}else{
			$query = "SELECT f.LINK_ID,
					   f.HEADER_ID,
					   f.ORDER_NO,f.region_name,
					   f.SITECODE,
					   f.CUSTOMER_NAME,
					   f.CITY,
					   f.LINK_TYPE,
					   f.ACTIVITY,
					   f.LINK_LAST_MILE,
					   f.CUSTOMER_NO,
					   f.BOOKED_DATE,
					   f.CUSTOMER_JOB,
					   sn.link_id snow_link
				  FROM FUS_LINK_CONNECTIVITY f
				  left join fus_conn_impl i
					on fci_order_numner = to_char(order_no)
				   and i.fci_linkid = f.link_id
				   and fci_header_id = f.header_id
				  left join fus_snow_ord_cond_v sn
				  on sn.link_id = f.link_id
				 WHERE f.LINK_MOVED_FROM_ERP IS NULL
				   and f.CUSTOMER_NO not in (select fcnc_cust_id from fus_conn_nse_cus n)
				   and f.line_id not in (select line_id
										 from sify_order_line_view
										where header_id in (select header_id
															  from sify_validate
															 where mcpe = 1
															   and dome = 1)
										  and item_category = 'Managed CPE')
				   and fci_linkid is null
				   and fci_order_numner is null
				and CUSTOMER_NO != '".CUST_NO."'".$region_name." AND ACTIVITY LIKE '".$activity."%'";
			}
		}
//echo $query;exit;
		// print_r($query);exit;
		$res = DB::ExecuteQuery($query);
		return $res;

	}
	public function AssignSearch($logName,$custName){

		if($_REQUEST['custName'] !='' || $_REQUEST['orderNumber'] !='')
		{
		$query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB,FCI_RSDE_NAME FROM FUS_CONN_IMPL A JOIN FUS_LINK_CONNECTIVITY B ON A.FCI_LINKID = B.LINK_ID AND A.FCI_HEADER_ID = B.HEADER_ID 
		AND B.CUSTOMER_NO != '".CUST_NO."' AND FCI_RM_NAME ='".$logName."' AND  CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND  LINK_MOVED_FROM_ERP ='Y' AND ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";
		}else{
		$query = ''	;
		}
		
		$res = DB::ExecuteQuery($query);

		return $res;

	}

		public function AssignSearchAll($logName,$custName,$engname){

		if(($_REQUEST['custName'] !='' || $_REQUEST['orderNumber'] !='') &&($_REQUEST['option'] == 'single'))
		{
		$query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB,FCI_RSDE_NAME,FCI_ID FROM FUS_CONN_IMPL A JOIN FUS_LINK_CONNECTIVITY B ON A.FCI_LINKID = B.LINK_ID AND A.FCI_HEADER_ID = B.HEADER_ID AND B.CUSTOMER_NO != '".CUST_NO."' AND  CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND  LINK_MOVED_FROM_ERP ='Y' AND ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";
		}
		else if($_REQUEST['option'] == 'multiple' && $engname != '')
			{
		$query = "SELECT a.fci_id,LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB,FCI_RSDE_NAME,FCI_ID FROM FUS_CONN_IMPL A JOIN FUS_LINK_CONNECTIVITY B ON A.FCI_LINKID = B.LINK_ID AND A.FCI_HEADER_ID = B.HEADER_ID AND B.CUSTOMER_NO != '".CUST_NO."' AND LINK_MOVED_FROM_ERP ='Y' AND FCI_RSDE_NAME = '".$engname."'";
			}
		else{
		$query = ''	;
		}
		
		$res = DB::ExecuteQuery($query);

		return $res;

	}

    function DOPLoadByRSDM()
	{
		
		$query = "SELECT DISTINCT
    a.fua_loginname,
    b.frm_regn_manager_name
FROM
    fus_user_appmaster     a,
    fus_regional_manager   b
WHERE
    b.frm_regn_manager_name = a.fua_userid
    AND fua_status = 'Y'"; 

		return DB::ExecuteQuery($query);
		
	}
	/* DOP Function - added by murali on 15-02-2013 */
	
	public function DOPLoadByRSDE($regi_id)
	{
	
		$query = "SELECT DISTINCT FCEM_ENG_ID, FUA_LOGINNAME FROM FUS_CIR_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FCEM_ENG_ID AND FCEM_STATUS = 'Y' AND FCEM_MANAGER_ID = '".$regi_id."' ORDER BY FUA_LOGINNAME";
	
		return DB::ExecuteQuery($query);
	}
	
	public function DOPLoadByRSDE_all($regi_id= null)
	{
	
		$query = "SELECT DISTINCT FCEM_ENG_ID, FUA_LOGINNAME FROM FUS_CIR_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FCEM_ENG_ID AND FCEM_STATUS = 'Y' AND FUA_STATUS='Y' ORDER BY FUA_LOGINNAME";
	
		return DB::ExecuteQuery($query);
	}

	public function LoadByRSDE_dop_all($regi_id= null)
    {
			$query = "SELECT FCEM_ENG_ID, FUA_LOGINNAME FROM FUS_CIR_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FCEM_ENG_ID AND FCEM_MANAGER_ID='".$regi_id."' AND FCEM_STATUS = 'Y'";
			return DB::ExecuteQuery($query);
     }

	
	public function Load_IP_DOP_POOL($site_code=null){
	
		$query = "SELECT * FROM FUS_CONN_IMPL_IP_DOP WHERE FCIID_ACTIVE_STATUS = 'Y' AND FCIID_SITECODE='".$site_code."'";
		return DB::ExecuteQuery($query);
	}

	//#--	Added By J.Vijayanand on 28-01-2010 for reassigning	--#//
	public function caseReassingOrder($logName,$custName){

		$query = "SELECT LINK_ID,HEADER_ID,ORDER_NO,SITECODE,CUSTOMER_NAME,CITY,LINK_TYPE,ACTIVITY,LINK_LAST_MILE,CUSTOMER_NO,BOOKED_DATE,CUSTOMER_JOB,FCI_RSDE_NAME FROM FUS_CONN_IMPL A JOIN FUS_LINK_CONNECTIVITY B ON A.FCI_LINKID = B.LINK_ID AND A.FCI_HEADER_ID = B.HEADER_ID
			  	 AND  CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND  LINK_MOVED_FROM_ERP ='Y' and FCI_FLOW_STATUS='24' AND ORDER_NO LIKE '".$_REQUEST['orderNumber']."%'";

		$res = DB::ExecuteQuery($query);

		return $res;

	}
	//#--	--#//

	function getServiceProviderRSDE(){

		//$sp_sql = "select FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'";
		//$sp_sql = "select vendor_name FSP_SPROVIDER_NAME from apps.sify_lm_vendors_v@link2custom order by vendor_name";
		$sp_sql = "select * from (select FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE  FSP_STATUS = 'Y'
union
select vendor_name FSP_SPROVIDER_NAME
  from apps.sify_lm_vendors_v@link2custom)
 order by FSP_SPROVIDER_NAME";

		return DB::ExecuteQuery($sp_sql);
	}

	function getHeaderid($link_id){

		$query 		= "SELECT HEADER_ID FROM FUS_LINK_CONNECTIVITY WHERE  LINK_ID='".$link_id."' ORDER BY BOOKED_DATE DESC";
		$res =  DB::ExecuteQuery($query);

		return $res[0]['HEADER_ID'];
	}

	 //Checking the SOHO Product against link id. - 26-03-2014  - Parameter ( Link ID and Header ID)  

    function chkSoho($link_id,$header_id){
		  $query = "SELECT
					  COUNT(1) as CNT
					FROM
					  FUS_LINK_CONNECTIVITY
					WHERE  1=1 AND (ordered_item like 'SMBUP%' or ordered_item like 'CAFUP%') AND LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
		  //echo $query;
		  $res = DB::ExecuteQuery($query);
		  return $res[0]['CNT'];
    }

	//Checking the NMS Product against link id. - 4-02-2015  - Parameter (Link ID)  

	function chkManagedService($link_id,$header_id=''){
	  $query = "select distinct ORDERED_ITEM
  from (SELECT ORDERED_ITEM
          FROM FUS_LINK_NMS
         WHERE 1 = 1
           AND ORDERED_ITEM IS NOT NULL
           AND LINK_ID = '$link_id'
           and (ORDERED_ITEM like 'PNMM%' or ORDERED_ITEM like 'PNMR%' or upper(ORDERED_ITEM) = upper('Managed NOC'))
		union          
          SELECT ORDERED_ITEM
          FROM apps.xxsify_order_details_vw@fusion2sfa /*mnoc_order_details_mv*/
         WHERE 1 = 1
           AND ORDERED_ITEM IS NOT NULL
           AND opg_attribute32 = '$link_id'
           and  upper(ORDERED_ITEM) = upper('Managed NOC') and upper(line_status) <> 'CANCELLED' and rownum = 1	   
        union
        SELECT n.ORDERED_ITEM
          FROM FUS_LINK_NMS n
         WHERE n.ORDERED_ITEM IS NOT NULL
           AND (n.LINK_ID = '$link_id' or n.header_id = '$header_id')
           and (n.ORDERED_ITEM like 'PNMMB SDW%')
        union
        SELECT 'PNMMB SDW' ORDERED_ITEM
          FROM FUS_LINK_SDWAN N, fus_sdwan_mapped_links sd
         WHERE to_char(N.link_id) = to_char(sd.fsml_link_id)
           AND sd.fsml_circuit_ID = '$link_id') r" ;


	   $res   = DB :: ExecuteQuery($query);
	   return $res[0]['ORDERED_ITEM']; //SUBSTR(ORDERED_ITEM,1,4) as ORDERED_ITEM
    }

 function chkDdosService($link_id){
           $query = "SELECT 
                         ITEM_CATEGORY,CUSTOMER_JOB,REMARKS,LINK_SPEED
                     FROM 
                         FUS_LINK_NMS
                     WHERE 1=1 AND (upper(CUSTOMER_JOB) like '%DDOS%' or upper(ordered_item) LIKE '%DDOS%') AND LINK_ID='$link_id'";
           $res   = DB :: ExecuteQuery($query);
           return $res; //$res[0]['ITEM_CATEGORY'];
    }

	function getPriceInfo($header_id)
	{
		$sqlPrice="select   PORT_RENTALS, ONETIME_CHARGES, BBOntime as BROADBAND_ONETIME, LASTMILE_ONETIME, LASTMILE_PORT_RENTALS, TOWER_CHARGES,HEADER_ID
  from ( select max(case when a.ORDERED_ITEM LIKE '%RC-PPR' then a.UNIT_SELLING_PRICE else null end) Port_Rentals, max(case when a.ORDERED_ITEM LIKE '%OT-INS' then a.UNIT_SELLING_PRICE else null end)  Onetime_Charges, max(case when a.ORDERED_ITEM LIKE  '%OT-SLM' then a.UNIT_SELLING_PRICE else null end) BBOntime,max(case when a.ORDERED_ITEM LIKE  '%OT-PLB' then a.UNIT_SELLING_PRICE else null end) Lastmile_Onetime,max(case when a.ORDERED_ITEM LIKE  '%RC-PLM' then a.UNIT_SELLING_PRICE else null end) lastmile_Port_Rentals, max(case when a.ORDERED_ITEM LIKE  '%OT-MAS' then a.UNIT_SELLING_PRICE else null end) Tower_Charges,a.HEADER_ID from  SIFY_ORDER_LINE_VIEW a,FUS_CONN_IMPL f where  a.HEADER_ID=f.FCI_HEADER_ID and f.FCI_HEADER_ID='".$header_id."'   group by  a.HEADER_ID)";
		//		echo $sqlPrice."<br>";
		$res =  DB::ExecuteQuery($sqlPrice);

		return $res ;
	}

	function getPMSORDERS($fields,$table,$condtion)
	{
		$sqlPMS = "select $fields from $table where $condtion";
		// 		echo $sqlPMS;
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
	function getHWDetails($link_id,$header_id)
	{	
		/*$sqlPMS = "select CUSTOMER_JOB,ORDERED_ITEM,ORDERED_QUANTITY,OCTROI_CHARGES,LINK_TYPE,WARRANTY, VENDOR_PRICE,SALE_TRANSACTION_TYPE,TRANSACTION_TYPE,BILLING_PATTERN,INVOICE_DEBIT_MEMO,REMARKS,SCHEDULE_SHIP_DATE from FUS_LINK_CONNECTIVITY_PRDT_V where LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."' ";*/
// Modify done by : karupppaiah.ram : 18 OCT , 2011 : removed header ID mapping.
$sqlPMS = "select distinct CUSTOMER_JOB,ORDERED_ITEM,ORDERED_QUANTITY,OCTROI_CHARGES,LINK_TYPE,WARRANTY, VENDOR_PRICE,SALE_TRANSACTION_TYPE,TRANSACTION_TYPE,BILLING_PATTERN,INVOICE_DEBIT_MEMO,REMARKS,SCHEDULE_SHIP_DATE from /*FUS_LINK_CONNECTIVITY_PRDT_MV*/ FUS_LINK_CONNECTIVITY_PRDT_V where (LINK_ID='".$link_id."' or plinkid='".$link_id."') and ORDERED_ITEM IS NOT NULL";
			//	echo $sqlPMS;
		$res =  DB::ExecuteQuery($sqlPMS);
		return $res ;
	}
	
	function getDOPBOMDetails($site_code){

		$sqlBOM= "SELECT 
					DHBR.SITE_CODE,
					DHIM.VENDOR_PART_CODE,
					DHIM.VENDOR_PART_CODE_DESC,
					DHBR.QUANTITY,
			        CASE 
					  WHEN DHBR.ACTIVE_STATUS='F' then 'Faulty'
					  WHEN DHBR.ACTIVE_STATUS='L' then 'Lost' 
					  WHEN DHBR.ACTIVE_STATUS='E' then 'Excess' 
					  WHEN DHBR.ACTIVE_STATUS='R' then 'Site Return' 
					  WHEN DHBR.ACTIVE_STATUS='D' then 'Damaged'
					END HARDWARE_REPLACED_FOR,
					CASE 
					  WHEN DHBR.SUBMISSION_FLAG = 'Y' AND DHBR.REQUEST_ID IS NOT NULL AND DHBR.DELIVERED_FLAG = 'Y' AND NVL(DHBR.QUANTITY,-1) != 0 THEN 'Dispatched'
					  WHEN DHBR.SUBMISSION_FLAG = 'Y' AND DHBR.REQUEST_ID IS NOT NULL AND DHBR.DELIVERED_FLAG IS NULL AND NVL(DHBR.QUANTITY,-1) != 0 THEN 'Kick off Completed'
					ELSE
					 'Yet to Kick off'  
					END AS STATUS
		          FROM 
				     DOP.SIFY_DOP_HARDWARE_BOM_REQUEST DHBR,
			         DOP.SIFY_DOP_HW_ITEM_MASTER       DHIM
		         WHERE 
					DHBR.DOP_HW_ITEM_ID = DHIM.DOP_HW_ITEM_ID
					AND (DHBR.SUBMISSION_FLAG != 'N' OR DHBR.SUBMISSION_FLAG IS NULL) AND DHBR.SITE_CODE='".$site_code."'";
		//echo $sqlBOM;
		$res =  DB::ExecuteQuery($sqlBOM);

		return $res ;
	}
	
	
	function getFlexi($link)
	{
		$query = "select FCIF_ID,fcif_link_id from FUS_CONN_IMPL_FLEXI where fcif_link_id like '%".$link."%'";
    	 $res = DB::ExecuteQuery($query);
        return $res;
	}
	function getHeader($link)
	{
		$query = "select header_id,fci_id from FUSION_PMS_REPORT where link_id like '%".$link."%'";
    		$res = DB::ExecuteQuery($query);
		return $res;
	}

	//Acccount Manager Contacts
	function getAccManContacts($linkid)
	{
		$query_sales_contact = "SELECT A.SALE_ID FROM FUS_LINK_CONNECTIVITY A join FUS_CONN_IMPL B ON A.LINK_ID = B.FCI_LINKID AND A.HEADER_ID = B.FCI_HEADER_ID AND A.LINK_ID = '$linkid'";
		$result_query_sale = DB::ExecuteQuery($query_sales_contact);
		$sales_rep_id	= $result_query_sale[0]['SALE_ID'];

		$query_sale_resource = "SELECT RESOURCE_ID FROM APPS.JTF_RS_SALESREPS@FUSION2SFA JRS WHERE JRS.SALESREP_ID ='$sales_rep_id'";
		$result_query_resource = DB::ExecuteQuery($query_sale_resource);
		$sales_resource_id	= $result_query_resource[0]['RESOURCE_ID'];

		$query_acc_con = "select SOURCE_PHONE,SOURCE_EMAIL from APPS.JTF_RS_DEFRESOURCES_VL@FUSION2SFA where resource_id = '$sales_resource_id'";
		$res_contacts = DB::ExecuteQuery($query_acc_con);
		return $res_contacts;
	}

	function getPMName($cust_no){
            
            $PMMastSQL = "SELECT 
							 DISTINCT A.FPM_PM_NAME 
						  FROM 
							  FUS_PM_MASTER A JOIN FUS_CUS_PM_MAPPING B ON A.FPM_ID=B.FPM_ID
						  WHERE 
							  A.FPM_ACTIVE_STATUS = 'Y' AND B.FCPM_CUS_CODE = '".$cust_no."'";
            
            //echo $PMMastSQL;

            $PMMastRes  =	DB::ExecuteQuery($PMMastSQL);

            if( count($PMMastRes) > 0 ){
				
				foreach($PMMastRes as $pm)
				{
					$pmName[] = $pm['FPM_PM_NAME'];									
				}
				
				$pm_name = implode(',', $pmName);
			}

            return $pm_name;
    }

	/* Permanent Disconnection status displayed -	M.B.JOHN : 20-03-2013 	*/
	public function getActiveStatus($link_id,$headerID){
		$query 		= "SELECT FCI_ACTIVE_STATUS FROM FUS_CONN_IMPL WHERE  FCI_LINKID='".$link_id."' AND FCI_HEADER_ID='".$headerID."'";
		$res = DB::ExecuteQuery($query);
		if(count($res) == 0) {
			return 'N';
		}
		elseif($res[0]['FCI_ACTIVE_STATUS'] == 'D') {
			return 'D';
		}
		else { 
			$query 		= "select * from FUS_LINK_PERMANENT_DISC where HEADER_ID  = '".$headerID."' AND link_id  = '".$link_id."' AND ATTRIBUTE15 = 'Y' ";
			$res = DB::ExecuteQuery($query);
			if(count($res) > 0) {
			 return 'I';
			}
			else {
			  return 'N';
			}
		}	
	}
	public function viewDDOSInfo($link_id,$header_id){

		$query 		= "SELECT * FROM FUS_LINK_NMS WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."' AND CUSTOMER_JOB like '%DDOS%'";
		$res = DB::ExecuteQuery($query);
		return $res;
	}
	public function impl_flow_status($link_id,$header_id){

		$query = "select fci.fci_linkid,fci_order_numner,fci_id,fci_flow_status,fci_trk_status,move_cpe_status,fci_fte_status,fci_nms_enable,fci_nms_flow_status,
		fci_opg_status from fus_link_connectivity fli,fus_conn_impl fci where fli.link_id = fci.fci_linkid and fli.header_id = fci.fci_header_id
		and fci_active_status = 'Y' and fci_linkid = '".$link_id."' fci.fci_header_id = '".$header_id."'";
		$res = DB::ExecuteQuery($query);
		return $res;
	}
public function feasibility_check($link_id,$header_id){
		$query = "select feasibility_id from apps.SIFY_CPQ_OM_FEAS_V@fusion2sfa where feasibility_id not in (null,'0') and link_id = '$link_id' and header_id = '$header_id'";
		$res = DB::ExecuteQuery($query);
		return $res;	
	}
	// added by tamil t on 19.03.2020 
	function getMultiSeriveDetails($fci_id)
	{
		$MultiServiceSql = "select FCI_SWITCH_IP,FCI_SWITCH_PORT,FCI_VLAN_IP,FCI_MULTI_SERVICE from FUS_CONN_IMPL where fci_id='$fci_id' AND FCI_ACTIVE_STATUS='Y'";
		$multiService =  DB::ExecuteQuery($MultiServiceSql);
		return $multiService ;
	}
	
	function getMultiSeriveLinkIds($fci_id)
	{
		//$MultiServiceSql = "select FCIFD_LINK_ID_1,FCIFD_LINK_ID_2,FCIFD_LINK_ID_3,FCIFD_LINK_ID_4,FCIFD_LINK_ID_5,FCIFD_LINK_ID_6 from FUS_CONN_IMPL_FLEXI_DET where FCI_ID='$fci_id' AND FCIFD_ACTIVE_STATUS='Y'";
		$MultiServiceSql = "select * from fus_conn_impl_flinks where fcif_module = 'RSDE' and fcif_active_status = 'Y' and parent_fci_id = '$fci_id'";
		$multiService =  DB::ExecuteQuery($MultiServiceSql);
		return $multiService ;
	}
	
	// added by tamil t on 19.03.2020
	
	// Added by ram 10-9-2020  	     
	
	function getBsoProviders()
	{
		$BSOProviderSql =  "select ID,VENDOR_NAME from FUS_BSO_VENDORS where STATUS='Y'";  
		$BSOProvider =  DB::ExecuteQuery($BSOProviderSql);
		return $BSOProvider; 
	}	 	
	function getBsoProviderName($id=null)
	{
		$BSOProviderSql =  "select ID,VENDOR_NAME from FUS_BSO_VENDORS 
		where ID = $id";  
		$BSOProviderName =  DB::ExecuteQuery($BSOProviderSql); 
		return $BSOProviderName; 
	}
	public function VIEW_OTHER_DETAILS($link_id,$header_id){

		$query 		= "
		select c.* from fus_link_connectivity a 
		join fus_conn_impl b
		on header_id = fci_header_id 
		and line_id = fci_line_id 
		and link_id = fci_linkid 
		/*and line_type_id = fci_line_type_id*/
		join sify_order_lines_all c
		on a.header_id = c.header_id 
		and a.line_id = c.line_id  
		and a.link_id = c.link_id  
		and a.line_type_id = c.line_type_id  
		where a.link_id = '".$link_id."' and a.header_id = '".$header_id."'"; 
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		} 
		 
		########################################################################

		return  $this->ConnlinkResult; 
	}
	
	// Added by ram 10-9-2020           

	 function reassign_rsdm($rm_name,$link_id)
	{ 
				
			$sql = "update FUS_CONN_IMPL set FCI_RM_NAME ='$rm_name' where FCI_LINKID='$link_id' and FCI_ACTIVE_STATUS ='Y'" ;
			DB::ExecuteQuery($sql); 
				
	}  
	
	public function isValidLink($linkId){
		  $sql = "select * from  FUS_CONN_IMPL where FCI_LINKID='$linkId' and FCI_ACTIVE_STATUS ='Y'" ;
		  $result = DB::ExecuteQuery($sql); 
		  
		  if(count($result) == 0){
			  return false; // invalid link id
		  } else {
			  return true; //valid linkid
		  }
	}
	
	//added 30-12-2022
	public function ms_order_det($linkId){
	    $linkId = trim($linkId);
		//$sql = "select count(*) count from apps.xxsify_order_details_vw@fusion2sfa where opg_attribute32 = '".$linkId."'" ; 
		$sql = "select distinct ORDERED_ITEM from apps.xxsify_order_details_vw@fusion2sfa where opg_attribute32 = '".$linkId."'"; 
		$result = DB::ExecuteQuery($sql); 
		  
		return $result; 
	}
	
	public function get_acc_manager_name ($account_number) {
		//echo $account_number;die;
		 $query = "SELECT distinct papf.full_name as AM, hca.account_number
  FROM apps.as_accesses_all_all@fusion2sfa acc,
       apps.fnd_user@fusion2sfa fu,
       apps.jtf_rs_groups_tl@fusion2sfa jrgt,
       apps.jtf_rs_groups_b@fusion2sfa jrgb,
       apps.hz_cust_accounts@fusion2sfa hca,
       apps.per_all_people_f@fusion2sfa papf
 WHERE fu.employee_id = acc.person_id
   and papf.PERSON_ID = acc.person_id
   and sysdate between papf.EFFECTIVE_START_DATE and
       papf.EFFECTIVE_END_DATE
   AND acc.SALES_LEAD_ID IS NULL
   AND acc.lead_id IS NULL
   and jrgt.GROUP_ID = jrgb.group_id
   AND jrgt.GROUP_ID = acc.sales_group_id
   AND hca.party_id = acc.customer_id
   and jrgt.GROUP_NAME not like '%OPG%'
   and jrgb.attribute1 = 'Account Manager'
   AND hca.account_number = $account_number";
					//order by papf.CREATION_DATE desc
		$res = DB::ExecuteQuery($query);     
		return $res['0']['AM'];  	       	
	}
}
?>