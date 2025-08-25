<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, SEPTEMBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

if (!defined("CONN_CUR_MODULE")) define("CONN_CUR_MODULE",'CONNECTIVITY-IMPL');

class FUS_DEMO_IMPL extends DBObject
{
	# START ERP ORDER RELATED ID
	public $FCI_ID;
	public $FCI_DEMO_ID;
	public $FCI_RM_NAME;
	public $FCI_RM_ASSIGNEDON;
	public $FCI_RSDE_NAME;
	public $FCI_REGION_ID;
	public $FCI_ACTIVE_STATUS;
	public $FCI_FLOW_STATUS;
	public $FCI_RM_REMARKS;
	public $FCI_PROJECTED_DATE;
	public $MOVE_CPE_STATUS;
	public $FCI_CREATED_BY;
	public $FCI_MODIFIED_BY;
	public $FCI_CREATED_ON;
	public $FCI_MODIFIED_ON;
	public $FCI_TRK_STATUS;
	public $FCI_WEL_MAIL_STAT;
	public $FCI_FLAG;
	public $FCI_CONT_PERSON_NAME;
	public $FCI_CONT_PERSON_EMAIL;
	public $FCI_CONT_PERSON_PHONE;
	public $FCI_LASTMILE_ENCAP;
	public $FCI_OWN_WANIPALLOC;
	public $FCI_OWN_LANIPALLOC;
	public $FCI_WANIP_DETAILS;
	public $FCI_LANIP_DETAILS;
	public $FCI_WAN_SUBNET;
	public $FCI_LAN_SUBNET;
	public $FCI_CPE_DNAME;
	public $FCI_FALLBACK;
	public $FCI_CPE_DMODEL;
	public $FCI_MAIL_SERVIP;
	public $FCI_SAP_IP;
	public $FCI_WEBSERV_IP;
	public $FCI_VOIPSERV_IP;
	public $FCI_FTPSERV_IP1;
	public $FCI_ROUTING_PRO;
	public $FCI_OSPF_PROCID;
	public $FCI_SLA_TYPE;
	public $FCI_SUB_SLA_TYPE;
	public $FCI_ISDN_NUMBER;
	public $FCI_BSO_DETAILS;
	public $FCI_L2_PATH;
	public $FCI_PROJECTED_REMARKS;
	public $FCI_MPLS_NET;
	public $FCI_DUAL_HOME;
	public $FCI_HUBLOC_NAME;
	public $FCI_NUM_SPOKE;
	public $FCI_DC_SETUP_REQ;
	public $FCI_DC_SITENAME;
	public $FCI_DR_SETUP_REQ;
	public $FCI_DR_SITENAME;
	public $FCI_COS_REQ;
	public $FCI_COS_SELECTION;
	public $FCI_RSDE_CREATED_ON;
	public $FCI_RSDE_UPDATED_ON;
	public $FCI_IP_JUST_FILE;
	public $FCI_SOL_DOC;
	public $FCI_POLLING;
	public $FCI_CNSE_STATUS;
	public $FCI_PORTIR_DATE;
	public $FCI_IR_FILE_UPLOAD;
	public $FCI_IS_TURNUP_SUCCESS;
	public $FCI_PORTIR_REMARKS;
	public $FCI_CCS_STATUS;
	public $FCI_FTE_CREATED_ON;
	public $FCI_FTE_MODIFIED_ON;
	public $FCI_IR_CREATED_ON;
	public $FCI_IR_MODIFIED_ON;
	public $FCI_WIFI_GRP_NAME;
	public $FCI_TERMINATION_PE_IP;

	public $FCI_FTE_REJECTED_DATE;
	public $FCI_CPE_IP_REJECTED_DATE;
	public $FCI_CPE_LINK_REJECTED_DATE;
	public $FCI_CNSE_REJECTED_DATE;
	public $FCI_CCS_REJECTED_DATE;
	public $FCI_FTE_STATUS;

	public $FCI_FTE_REJECTED_REMARKS;
	public $FCI_CPE_IP_REJECTED_REMARKS;
	public $FCI_CPE_LINK_REJECTED_REMARKS;
	public $FCI_CNSE_REJECTED_REMARKS;
	public $FCI_CCS_REJECTED_REMARKS;

	public $FCI_VLAN;
	public $FCI_NNI;
	public $FCI_REG_DOMAIN;
	public $FCI_DOMAIN_NAME;

	public $FCI_AUTH_METHOD;
	public $FCI_DIF_HEL_GRP;
	public $FCI_ENCRYPT_ALG;
	public $FCI_SA_LIFE;
	public $FCI_SA_CUST_VAL;
	public $FCI_HASH_ALG;
	public $FCI_ENCAPS;
	public $FCI_ENCRYPT_ALG2;
	public $FCI_AUTH_ALG;
	public $FCI_PFS;
	public $FCI_GATE_IP;
	public $FCI_GATE_LOC_IP;
	public $FCI_GATE_LOC_IP_SUBNET;
	public $FCI_GATE_HO_IP;
	public $FCI_GATE_HO_IP_SUBNET;
        public $FCI_CPE_LINK_REGREV_DATE;
        public $FCI_DEMO_LINK_ID;



	
	//FIELDS ADDED BY SRIDHAR FOR PMO FLOW
	public $ConnlinkResult;// THIS VARIABLE USE FOR VIEW OBJECT CREATION

	
	public function __construct($FCI_ID = null)
	{
		parent::DBObject("FUS_DEMO_IMPL", ["FCI_ID"]);

		$this->FCI_WEL_MAIL_STAT = 'N';

		if ($FCI_ID !== null) {
			$this->FCI_ID = $FCI_ID;
			$this->Load($this->FCI_ID);
		}
	}


	function FUS_DEMO_IMPL($FCI_ID=null)
	{
	
		parent::DBObject("FUS_DEMO_IMPL", array("FCI_ID"));

		$this->FCI_WEL_MAIL_STAT = 'N';

		if (null != $FCI_ID)
		{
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
			
			$this->SetValuesToMembers($loadedcbcusers[0]);
						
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
		if (null != $FCI_ID)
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
			"FCI_DEMO_ID",
			"FCI_RM_NAME",
			"FCI_RM_ASSIGNEDON",
			"FCI_RSDE_NAME",
			"FCI_REGION_ID",
			"FCI_ACTIVE_STATUS",
			"FCI_FLOW_STATUS",
			"FCI_RM_REMARKS",
			"FCI_PROJECTED_DATE",
			"MOVE_CPE_STATUS",
			"FCI_CREATED_BY",
			"FCI_MODIFIED_BY",
			"FCI_CREATED_ON",
			"FCI_MODIFIED_ON",
			"FCI_TRK_STATUS",
			"FCI_WEL_MAIL_STAT",
			"FCI_FLAG",
			"FCI_CONT_PERSON_NAME",
			"FCI_CONT_PERSON_EMAIL",
			"FCI_CONT_PERSON_PHONE",
			"FCI_LASTMILE_ENCAP",
			"FCI_OWN_WANIPALLOC",
			"FCI_OWN_LANIPALLOC",
			"FCI_WANIP_DETAILS",
			"FCI_LANIP_DETAILS",
			"FCI_WAN_SUBNET",
			"FCI_LAN_SUBNET",
			"FCI_CPE_DNAME",
			"FCI_FALLBACK",
			"FCI_CPE_DMODEL",
			"FCI_MAIL_SERVIP",
			"FCI_SAP_IP",
			"FCI_WEBSERV_IP",
			"FCI_VOIPSERV_IP",
			"FCI_FTPSERV_IP1",
			"FCI_ROUTING_PRO",
			"FCI_OSPF_PROCID",
			"FCI_SLA_TYPE",
			"FCI_SUB_SLA_TYPE",
			"FCI_ISDN_NUMBER",
			"FCI_BSO_DETAILS",
			"FCI_L2_PATH",
			"FCI_PROJECTED_REMARKS",
			"FCI_MPLS_NET",
			"FCI_DUAL_HOME",
			"FCI_HUBLOC_NAME",
			"FCI_NUM_SPOKE",
			"FCI_DC_SETUP_REQ",
			"FCI_DC_SITENAME",
			"FCI_DR_SETUP_REQ",
			"FCI_DR_SITENAME",
			"FCI_COS_REQ",
			"FCI_COS_SELECTION",
			"FCI_RSDE_CREATED_ON",
			"FCI_RSDE_UPDATED_ON",
			"FCI_IP_JUST_FILE",
			"FCI_SOL_DOC",
			"FCI_POLLING",
			"FCI_CNSE_STATUS",
			"FCI_PORTIR_DATE",
			"FCI_IR_FILE_UPLOAD",
			"FCI_IS_TURNUP_SUCCESS",
			"FCI_CCS_STATUS",
			"FCI_PORTIR_REMARKS",		
			"FCI_FTE_CREATED_ON",
			"FCI_FTE_MODIFIED_ON",
			"FCI_IR_CREATED_ON",
			"FCI_WIFI_GRP_NAME",
			"FCI_IR_MODIFIED_ON",
			"FCI_FTE_STATUS",
			"FCI_FTE_REJECTED_DATE",
			"FCI_CPE_IP_REJECTED_DATE",
			"FCI_CPE_LINK_REJECTED_DATE",
			"FCI_CNSE_REJECTED_DATE",
			"FCI_CCS_REJECTED_DATE",
			"FCI_FTE_REJECTED_REMARKS",
			"FCI_CPE_IP_REJECTED_REMARKS",
			"FCI_CPE_LINK_REJECTED_REMARKS",
			"FCI_CNSE_REJECTED_REMARKS",
			"FCI_CCS_REJECTED_REMARKS",
			"FCI_TERMINATION_PE_IP",
			"FCI_VLAN",
			"FCI_NNI",
			"FCI_REG_DOMAIN",
			"FCI_DOMAIN_NAME",
			"FCI_AUTH_METHOD",
			"FCI_DIF_HEL_GRP",
			"FCI_ENCRYPT_ALG",
			"FCI_SA_LIFE",
			"FCI_SA_CUST_VAL",
			"FCI_HASH_ALG",
			"FCI_ENCAPS",
			"FCI_ENCRYPT_ALG2",
			"FCI_AUTH_ALG",
			"FCI_PFS",
			"FCI_GATE_IP",
			"FCI_GATE_LOC_IP",
			"FCI_GATE_LOC_IP_SUBNET",
			"FCI_GATE_HO_IP",
			"FCI_GATE_HO_IP_SUBNET",
			"FCI_DEMO_LINK_ID",
			"FCI_CPE_LINK_REGREV_DATE");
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
		//echo $query;
		//saranya
		//$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y'";  

		return DB::ExecuteQuery($query);
	}	

	public function LoadByRSDE_all($regi_id)
	{

		//		$query = "SELECT c.FUA_LOGINNAME FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CONNECTIVITY-RSDE' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y' AND C.FUA_REGION IN('".$regi_id."')";

		//$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FREM_MANAGER_NAME = '".$regi_id."'";

		//saranya
		$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y'";  

		return DB::ExecuteQuery($query);
	}

	
	//#--	Added by J.Vijayanand for showing sec/ter link --#//
	
	
	// SERVICE PROVIDER LIST FUNCTION
	function getServiceProviderRSDE(){

		$sp_sql = "select FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'";

		return DB::ExecuteQuery($sp_sql);
	}


	// FUS_DEMO_CONNECTIVITY VIEW FUNCTION
	
	
	

	

	

	#############################################################################
	#RSDM DASH BOARD VIEW RELATED SEARCH FUNCTION
	#############################################################################
	
	


}
?>