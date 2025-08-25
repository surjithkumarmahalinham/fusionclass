<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Sridhar Panneerselvam
# DATE	       : 24/10/2009
# DESCRIPTION  : FUS_CONNECTIVITY_MAIL_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_TEMP_DISC extends DBObject
{

	var $FCTD_ID;
	var $FCTD_CUST_NAME;
	var $FCTD_CUST_CODE;
	var $FCTD_DISCONNECT_TYPE;
	var $FCTD_LINK_ID;
	var $FCTD_SRVCNAME;
	var $FCTD_DISCONNECT_REASON;
	var $FCTD_START_DATE;
	var $FCTD_END_DATE;
	var $FCTD_DISCONNECT_DATE;
	var $FCTD_SALES_REMARKS;
	var $FCTD_OPG_REMARKS;
	var $FCTD_CPE_REMARKS;
	var $FCTD_SALES_USER;
	var $FCTD_OPG_USER;
	var $FCTD_CPE_USER;
	var $FCTD_SALES_ENTERED_ON;
	var $FCTD_OPG_ENTERED_ON;
	var $FCTD_CPE_MODIFIED_ON;
	var $FCTD_STATUS;
	var $FCTD_CPE_RES_USER;
	var $FCTD_CPE_RES_REMARKS;
	var $FCTD_CPE_RES_MODIFIED_ON;
	var $FCTD_CPE_SPL_REMARKS;
	var $FCTD_REQUESTOR_NAME;
	var $FCTD_RM_SALES_USER;
	var $FCTD_RM_SALES_ENTERED_ON;
	var $FCTD_RM_SALES_REMARKS;
	var $FCTD_SALES_REACT_REMARKS;
	var $FCTD_REGION;
	var $FCTD_MOVE_TO_PERM_DISC;
	var $FCTD_RA_PERM_REM;
	var $FCTD_PERM_DISC_MOVED_ON;
	var $FCTD_PERM_DISC_MOVED_BY;
	var $FCTD_SNOW_STATUS;
	

	function FUS_CONN_TEMP_DISC($FCTD_ID=null)
	{
		parent::DBObject("FUS_CONN_TEMP_DISC", array("FCTD_ID"));
		$result = null;
		if (null != $FCTD_ID)
		{
			$this->FCTD_ID = $FCTD_ID;
			$result = $this->Load($this->FCTD_ID);
		}

		return $result;
	}

	function Load($FCTD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCTD_ID)))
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
		echo $this->GetValuesFromFields();	
		$insertedId = 0;
		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		//		if (!$success)	return false;
		//
		//		$this->FCTD_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCTD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCTD_ID);

		return $result;
	}


	function Delete($FCTD_ID=null)
	{
		if (null != $FCTD_ID)
		{
			$result = $this->DeleteByPK(array($FCTD_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCTD_ID",
			"FCTD_CUST_NAME",
			"FCTD_CUST_CODE",
			"FCTD_DISCONNECT_TYPE",
			"FCTD_LINK_ID",
			"FCTD_SRVCNAME",
			"FCTD_DISCONNECT_REASON",
			"FCTD_START_DATE",
			"FCTD_END_DATE",
			"FCTD_DISCONNECT_DATE",
			"FCTD_SALES_REMARKS",
			"FCTD_OPG_REMARKS",
			"FCTD_CPE_REMARKS",
			"FCTD_SALES_USER",
			"FCTD_OPG_USER",
			"FCTD_CPE_USER",
			"FCTD_SALES_ENTERED_ON",
			"FCTD_OPG_ENTERED_ON",
			"FCTD_CPE_MODIFIED_ON",
			"FCTD_STATUS",
			"FCTD_CPE_RES_USER",
			"FCTD_CPE_RES_REMARKS",
			"FCTD_CPE_RES_MODIFIED_ON",
			"FCTD_CPE_SPL_REMARKS",
			"FCTD_REQUESTOR_NAME",
			"FCTD_RM_SALES_USER",
			"FCTD_RM_SALES_ENTERED_ON",
			"FCTD_SALES_REACT_REMARKS",
			"FCTD_REGION",
			"FCTD_RM_SALES_REMARKS",
			"FCTD_MOVE_TO_PERM_DISC",
			"FCTD_RA_PERM_REM",
			"FCTD_PERM_DISC_MOVED_ON",
			"FCTD_PERM_DISC_MOVED_BY",
			"FCTD_SNOW_STATUS"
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


	function getList($fields,$tables,$contion=null)
	{
		if(null==$contion)
			$query="select $fields from  $tables   ";
		else 
			$query="select $fields from  $tables where $contion  ";
		
			
		
		return DB::ExecuteQuery($query);
	}

	function updateInstance($instance_id,$link_id)
	{
		$query="update SIFY_ITEM_DISCONNECTION set ATTRIBUTE15='Y' where instance_id='$instance_id' and external_reference='$link_id'";
		return DB::ExecuteQuery($query);
	}
	public function VIEW_RESULT($fctd_id){

		$query 		= "SELECT * FROM FUS_CONN_TEMP_DISC WHERE  FCTD_ID='".$fctd_id."'";
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval) {
			$this->ConnlinkResult->{$akey} = $aval;
		}

		return 	$this->ConnlinkResult;
	}
	function getFCIID($link_id)
	{
		$query="select FCI_ID from FUS_CONN_IMPL where FCI_LINKID='".$link_id."'";
		return DB::ExecuteQuery($query);

	}
	function getFID($fci_id)
	{
		$query="select FCIC_ID from FUS_CONN_IMPL_CPE where FCI_ID='".$fci_id."'";
		return DB::ExecuteQuery($query);

	}
	
	function getLinkID($srvcname,$cmpyname)
	{
		$query="select a.LINK_ID from FUS_LINK_CONNECTIVITY a,FUS_CONN_TEMP_DISC b where CUSTOMER_NAME='$cmpyname' and ORDERED_ITEM='$srvcname' and a.link_id!= b.FCTD_LINK_ID";
		echo $query;
		return DB::ExecuteQuery($query);
	}
	function getSer($linkid)
	{
		$query="select ORDERED_ITEM from FUS_LINK_CONNECTIVITY where link_id='$linkid'";
		return DB::ExecuteQuery($query);
	}
	
	

}
?>