<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : FRIDAY, AUGUST 17 2012
# DESCRIPTION  : FUS_VIDEO_IMPL CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_VIDEO_IMPL extends DBObject
{
	var $FVI_ID;
	var $FVI_HEADER_ID;
	var $FVI_ORDER_NO;
	var $FVI_LINK_ID;
	var $FVI_LINE_ID;
	var $FVI_ENG_NAME;
	var $FVI_RM_CMTS;
	var $FVI_RM_CREATED_BY;
	var $FVI_RM_CREATED_ON;
	var $FVI_RM_MODIFIED_BY;
	var $FVI_RM_MODIFIED_ON;
	var $FVI_RE_CMTS;
	var $FVI_RE_CREATED_BY;
	var $FVI_RE_CREATED_ON;
	var $FVI_RE_MODIFIED_BY;
	var $FVI_RE_MODIFIED_ON;
	var $FVI_CONF_URL;
	var $FVI_CONF_ADMIN_ID;
	var $FVI_CONF_PASS;
	var $FVI_BILL_URL;
	var $FVI_BILL_ADMIN_ID;
	var $FVI_BILL_PASS;
	var $FVI_CPE_CMTS;
	var $FVI_CPE_CREATED_BY;
	var $FVI_CPE_CREATED_ON;
	var $FVI_CPE_MODIFIED_BY;
	var $FVI_CPE_MODIFIED_ON;
	var $FVI_EFF_DATE;
	var $FVI_IR_DOC;
	var $FVI_IR_CMTS;
	var $FVI_LEGACY_END;
	var $FVI_IR_CREATED_BY;
	var $FVI_IR_CREATED_ON;
	var $FVI_IR_MODIFIED_BY;
	var $FVI_IR_MODIFIED_ON;
	var $FVI_FCS_ENG_NAME;
	var $FVI_FCS_RM_CMTS;
	var $FVI_FCS_RM_CREATED_BY;
	var $FVI_FCS_RM_CREATED_ON;
	var $FVI_FCS_RM_MODIFIED_BY;
	var $FVI_FCS_RM_MODIFIED_ON;
	var $FVI_FCS_RE_AR;
	var $FVI_FCS_RE_AR_DATE;
	var $FVI_FCS_RE_CMTS;
	var $FVI_FCS_RE_CREATED_BY;
	var $FVI_FCS_RE_CREATED_ON;
	var $FVI_FCS_RE_MODIFIED_BY;
	var $FVI_FCS_RE_MODIFIED_ON;
	var $FVI_FLOW_STATUS;
	var $FVI_OPG_STATUS;
	var $FVI_TARGET_DATE;
	var $FVI_OPG_CMTS;
	var $FVI_OPG_CREATED_BY;
	var $FVI_OPG_CREATED_ON;
	var $FVI_OPG_MODIFIED_BY;
	var $FVI_OPG_MODIFIED_ON;
	var $FVI_OPG_AR_DATE;
	var $FVI_SITECODE;
	var $FVI_VOICE_CMTS;
	var $FVI_VOICE_CREATED_BY;
	var $FVI_VOICE_CREATED_ON;
	var $FVI_VOICE_MODIFIED_BY;
	var $FVI_VOICE_MODIFIED_ON;
	var $FVI_NAT_IP;

	function FUS_VIDEO_IMPL($FVI_ID=null)
	{
		parent::DBObject("FUS_VIDEO_IMPL", array("FVI_ID"));

		if (null != $FVI_ID)
		{
			$this->FVI_ID = $FVI_ID;
			$result = $this->Load($this->FVI_ID);
		}

		return $result;
	}

	function Load($FVI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FVI_ID)))
		{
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
		//		if (!$success)	return false;		
		//		$this->FCIW_ID = $insertedId;
		return $success;
	}

	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FVI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FVI_ID);

		return $result;
	}


	function Delete($FVI_ID=null)
	{
		if (null != $FVI_ID)
		{
			$result = $this->DeleteByPK(array($FVI_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FVI_ID",			
				"FVI_HEADER_ID",
				"FVI_ORDER_NO",
				"FVI_LINK_ID",
				"FVI_LINE_ID",
				"FVI_ENG_NAME",
				"FVI_RM_CMTS",
				"FVI_RM_CREATED_BY",
				"FVI_RM_CREATED_ON",
				"FVI_RM_MODIFIED_BY",
				"FVI_RM_MODIFIED_ON",
				"FVI_RE_CMTS",
				"FVI_RE_CREATED_BY",
				"FVI_RE_CREATED_ON",
				"FVI_RE_MODIFIED_BY",
				"FVI_RE_MODIFIED_ON",
				"FVI_CONF_URL",
				"FVI_CONF_ADMIN_ID",
				"FVI_CONF_PASS",
				"FVI_BILL_URL",
				"FVI_BILL_ADMIN_ID",
				"FVI_BILL_PASS",
				"FVI_CPE_CMTS",
				"FVI_CPE_CREATED_BY",
				"FVI_CPE_CREATED_ON",
				"FVI_CPE_MODIFIED_BY",
				"FVI_CPE_MODIFIED_ON",
				"FVI_EFF_DATE",
				"FVI_IR_DOC",
				"FVI_IR_CMTS",
				"FVI_LEGACY_END",
				"FVI_IR_CREATED_BY",
				"FVI_IR_CREATED_ON",
				"FVI_IR_MODIFIED_BY",
				"FVI_IR_MODIFIED_ON",
				"FVI_FCS_ENG_NAME",
				"FVI_FCS_RM_CMTS",
				"FVI_FCS_RM_CREATED_BY",
				"FVI_FCS_RM_CREATED_ON",
				"FVI_FCS_RM_MODIFIED_BY",
				"FVI_FCS_RM_MODIFIED_ON",
				"FVI_FCS_RE_AR",
				"FVI_FCS_RE_AR_DATE",
				"FVI_FCS_RE_CMTS",
				"FVI_FCS_RE_CREATED_BY",
				"FVI_FCS_RE_CREATED_ON",
				"FVI_FCS_RE_MODIFIED_BY",
				"FVI_FCS_RE_MODIFIED_ON",
				"FVI_FLOW_STATUS",
				"FVI_OPG_STATUS",
				"FVI_TARGET_DATE",
				"FVI_OPG_CMTS",
				"FVI_OPG_CREATED_BY",
				"FVI_OPG_CREATED_ON",
				"FVI_OPG_MODIFIED_BY",
				"FVI_OPG_MODIFIED_ON",
				"FVI_OPG_AR_DATE",
				"FVI_SITECODE",
				"FVI_VOICE_CMTS",
				"FVI_VOICE_CREATED_BY",
				"FVI_VOICE_CREATED_ON",
				"FVI_VOICE_MODIFIED_BY",
				"FVI_VOICE_MODIFIED_ON",
				"FVI_NAT_IP"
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
	
	public function LoadByRSDE($regi_id)
	{
		$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FREM_MANAGER_NAME = '".$regi_id."'";
		return DB::ExecuteQuery($query);
	}	
	
	function RMView($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, nvl(I.FVI_ID,0) AS FVI_ID , V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE,replace(V.SITECODE, ' ', '|') as SITECODE1, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V LEFT JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE FVI_FLOW_STATUS IS NULL AND V.REGION_NAME = '".$usersession->UserRegion."' AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		}
		else if($ID	== 2) {
			$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, replace(V.SITECODE, ' ', '|') as SITECODE1, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE I.FVI_FLOW_STATUS = 142 AND V.REGION_NAME = '".$usersession->UserRegion."' AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		}
		return DB::ExecuteQuery($query);
	}
	
	function REView($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON=" AND I.FVI_FLOW_STATUS = 142";
		}
		else if($ID	== 2) {
			$CON=" AND I.FVI_FLOW_STATUS = 153";
		}
		else if($ID	== 3) {
			$CON=" AND I.FVI_FLOW_STATUS = 156"; // FCS RE Rejected
		}
		else if($ID	== 4) {
			$CON=" AND I.FVI_FLOW_STATUS = 157 AND FVI_OPG_STATUS = 'R'"; // OPG Rejected
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID  AND V.SITECODE = I.FVI_SITECODE WHERE I.FVI_ENG_NAME = '".$usersession->UserLogin."' ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}

	
	function HW_View($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_FLOW_STATUS = 145";
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					AND I.FVI_RE_CREATED_BY='".strtolower($usersession->UserLogin)."'
					WHERE ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}

	function VoiceView($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_FLOW_STATUS = 163";
		}
		else if($ID	== 2) {
			$CON="I.FVI_FLOW_STATUS = 149";
		}
		else if($ID	== 3) {
			$CON="I.FVI_FLOW_STATUS = 151";
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
		FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
		WHERE ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}
	
	function CPEView($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_FLOW_STATUS = 150";
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}
	
	function OPG_View($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_OPG_STATUS = 'N'";
		}
		else if($ID	== 2) {
			$CON="I.FVI_OPG_STATUS = 'A'";
		}
		else if($ID	== 3) {
			$CON="I.FVI_OPG_STATUS = 'R'";
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}
	
	function FCS_RM_View($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_FLOW_STATUS = 157";
		}
		else if($ID	== 2) {
			$CON="I.FVI_FLOW_STATUS = 161";
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE FVI_OPG_STATUS IN ('A','N') AND V.REGION_NAME = '".$usersession->UserRegion."' AND ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}
	
	function FCS_RE_View($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_FLOW_STATUS = 161";
		}
		else if($ID	== 2) {
			$CON="I.FVI_FLOW_STATUS = 163";
		}
		
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE FVI_OPG_STATUS IN ('A','N') AND ".$CON." AND I.FVI_ENG_NAME = '".$usersession->UserLogin."' AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}
	
	function support($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION'); 
		if($ID	== 1) {
			$CON="I.FVI_FLOW_STATUS = 163";
		}	
	
		$query="SELECT DISTINCT V.ORDER_NO, V.HEADER_ID, I.FVI_ID, V.CUSTOMER_NO, V.CUSTOMER_NAME, V.SITECODE, V.CITY, V.REGION_NAME, to_char(V.BOOKED_DATE, 'DD-MON-YY') AS BOOKED_DATE 
					FROM FUS_LINK_VIDEO V JOIN FUS_VIDEO_IMPL I ON V.HEADER_ID = I.FVI_HEADER_ID AND V.SITECODE = I.FVI_SITECODE
					WHERE FVI_OPG_STATUS = 'A' AND ".$CON." AND V.CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND V.ORDER_NO LIKE '$orderNO%'";
		return DB::ExecuteQuery($query);
	}	
	
	function getCustomerInfo($headerID) {
		$query="SELECT * FROM FUS_LINK_VIDEO WHERE HEADER_ID='".$headerID."' AND INV_ORGANIZATION = 'SEV'";
		return DB::ExecuteQuery($query);
	}
}
?>