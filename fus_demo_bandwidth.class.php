<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : WEDNESDAY, December 01 2010
# DESCRIPTION  : FUS_DEMO_BANDWIDTH CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_BANDWIDTH extends DBObject
{
	public $FDB_ID;
	public $FDB_LINK_ID;
	public $FDB_HEADER_ID;
	public $FDB_ORDER_NO;	
	public $FDB_LINE_ID;	
	public $FDB_LINK_SPEED;
	public $FDB_LINK_SPEED_UNIT;
	public $FDB_START_DATE_DEMO;
	public $FDB_END_DATE_DEMO;
	public $FDB_ACTIVE_STATUS;
    public $FDB_FLOW_STATUS;
	public $FDB_REGION_ID;
	public $FDB_REMARKS;
	public $FDB_JUSTIFICATION;
	public $FDB_EXT_END_DATE_DEMO;
	public $FDB_EXT_END_DATE_STATUS;
	public $FDB_CREATED_BY;
	public $FDB_CREATED_ON;
	public $FDB_MODIFIED_BY;
	public $FDB_MODIFIED_ON;		

	function __construct($FDB_ID=null)
	{
		parent::DBObject("FUS_DEMO_BANDWIDTH", array("FDB_ID"));

		if (null != $FDB_ID)
		{
			$this->FDB_ID = $FDB_ID;
			$result = $this->Load($this->FDB_ID);
		}

		return $result;
	}

	function Load($FDB_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FDB_ID)))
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
		//
		//		$this->FDB_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FDB_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FDB_ID);

		return $result;
	}


	function Delete($FDB_ID=null)
	{
		if (null != $FDB_ID)
		{
			$result = $this->DeleteByPK(array($FDB_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FDB_ID",
				"FDB_LINK_ID",
				"FDB_HEADER_ID",
				"FDB_ORDER_NO",
				"FDB_LINE_ID",				
				"FDB_REGION_ID",				
				"FDB_LINK_SPEED",
				"FDB_LINK_SPEED_UNIT",				
				"FDB_START_DATE_DEMO",
				"FDB_END_DATE_DEMO",
				"FDB_ACTIVE_STATUS",
				"FDB_FLOW_STATUS",
				"FDB_REMARKS",
				"FDB_JUSTIFICATION",
				"FDB_EXT_END_DATE_DEMO",
				"FDB_EXT_END_DATE_STATUS",
				"FDB_CREATED_BY",
				"FDB_CREATED_ON",
				"FDB_MODIFIED_BY",
				"FDB_MODIFIED_ON");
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
	
	function VIEW_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM OLD_LINK_VIEW WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
		$res = DB::ExecuteQuery($query);
	
		$arrS = array();		

		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}
		
		return 	$this->ConnlinkResult;
	}
	
	function getBandwidthRecords($email,$flowStatus='',$custName='',$regionId='', $linkID='')
	{		
		($custName != '') ? $cust_name = "AND A.CUSTOMER_NAME  LIKE '".trim($custName)."%'" : $cust_name = '';
		($regionId != '') ? $regionID = "AND B.FDB_REGION_ID ='".trim($regionId)."'" : $regionID = '';

		if($flowStatus == 'Y')
			$flowStatus = "AND B.FDB_FLOW_STATUS =155 AND B.FDB_EXT_END_DATE_STATUS ='Y'";
		else
			($flowStatus != '') ? $flowStatus = "AND B.FDB_FLOW_STATUS =".$flowStatus : $flowStatus = '';

		($linkID != '') ? $link_id = "AND B.FDB_LINK_ID ='".trim($linkID)."'" : $link_id = '';

		$query="SELECT B.FDB_ID, B.FDB_LINK_ID, B.FDB_LINK_SPEED, B.FDB_REMARKS, B.FDB_LINK_SPEED_UNIT, A.CUSTOMER_ADDRESS, A.CITY, A.HEADER_ID, A.LINE_ID,A.ORDER_NO,A.LINK_ID, A.CUSTOMER_NAME,A.CUSTOMER_NO,A.ACTIVITY, A.LINK_LAST_MILE,".
		" A.LINK_TYPE,A.SITECODE,A.ORDERED_ITEM, A.LINK_SPEED, A.LINK_SPEED_UNIT,".
		" TO_CHAR(B.FDB_START_DATE_DEMO,'DD/MM/YYYY') AS FDB_START_DATE_DEMO, TO_CHAR(B.FDB_END_DATE_DEMO,'DD/MM/YYYY') AS FDB_END_DATE_DEMO ,  TO_CHAR(B.FDB_EXT_END_DATE_DEMO,'DD/MM/YYYY') AS FDB_EXT_END_DATE_DEMO, B.FDB_JUSTIFICATION, B.FDB_EXT_END_DATE_STATUS, B.FDB_CREATED_BY, TO_CHAR( B.FDB_CREATED_ON,'DD/MM/YYYY')  AS FDB_CREATED_ON".
		" FROM OLD_LINK_VIEW A, FUS_DEMO_BANDWIDTH B".
		" WHERE A.LINK_ID = B.FDB_LINK_ID".
		" AND A.HEADER_ID = B.FDB_HEADER_ID".
		" AND B.FDB_ACTIVE_STATUS = 'Y'".
		"$cust_name".
		"$link_id".
		"$flowStatus".
		"$regionID";	
		//echo $query; exit;
		return DB::ExecuteQuery($query);
	}
}
?>