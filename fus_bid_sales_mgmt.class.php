<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_WIRELESS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_BID_SALES_MGMT extends DBObject
{
	var $FBSM_ID;
	var $FBSM_FILE_NAME ;
	var $FBSM_NO_OF_FILES;
	var $FBSM_CREATED_BY;
	var $FBSM_CREATED_ON;
	var $FBSM_FLAG;
	var $FBSM_STATUS;
	var $FBSM_MODIFIED_BY;
	var $FBSM_MODIFIED_ON;


	function FUS_BID_SALES_MGMT($FBSM_ID=null)
	{
		parent::DBObject("FUS_BID_SALES_MGMT", array("FBSM_ID"));

		if (null != $FBSM_ID)
		{
			$this->FBSM_ID = $FBSM_ID;
			$result = $this->Load($this->FBSM_ID);
		}

		return $result;
	}

	function Load($FBSM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FBSM_ID)))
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
		//		$this->FCIW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FBSM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FBSM_ID);

		return $result;
	}


	function Delete($FBSM_ID=null)
	{
		if (null != $FBSM_ID)
		{
			$result = $this->DeleteByPK(array($FBSM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FBSM_ID",
			"FBSM_FILE_NAME",			
			"FBSM_NO_OF_FILES",
			"FBSM_CREATED_BY",
			"FBSM_CREATED_ON",		
			"FBSM_FLAG",
			"FBSM_STATUS",
			"FBSM_MODIFIED_BY",
			"FBSM_MODIFIED_ON"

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

	function viewBidSalesMgmt($fileid=null){
		$query = "select FBSM_FILE_NAME from FUS_BID_SALES_MGMT where FBSM_ID = '".$fileid."'";		
		$viewfiles =  DB::ExecuteQuery($query);
		//print_pre($viewfiles);exit;
		return $viewfiles;
	}

}
?>