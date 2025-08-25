<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : BALAJI K
# DATE		   : 15TH FEB 2013
# DESCRIPTION  : FUS_ZONAL_MANAGER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_ZONAL_MANAGER extends DBObject
{
	var $FZM_ID;
	var $FZM_USER_ID;
	var $FZM_NAME;
	var $FZM_REGION;
	var $FZM_STATUS;	
	var $FZM_CREATED_BY;
	var $FZM_CREATED_ON;
	var $FZM_MODIFIED_BY;
	var $FZM_MODIFIED_ON;

	function FUS_ZONAL_MANAGER($FZM_ID=null)
	{
		parent::DBObject("FUS_ZONAL_MANAGER", array("FZM_ID"));

		if (null != $FZM_ID)
		{
			$this->FZM_ID = $FZM_ID;
			$result = $this->Load($this->FZM_ID);
		}

		return $result;
	}

	function Load($FZM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FZM_ID)))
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
		//		$this->FZM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FZM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FZM_ID);

		return $result;
	}


	function Delete($FZM_ID=null)
	{
		if (null != $FZM_ID)
		{
			$result = $this->DeleteByPK(array($FZM_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}
	
	function loadZonalManagerDetails ($fzmID = '', $fzmName = '') {
	
		$condition = "WHERE FZM.FZM_STATUS='Y'";
		if($fzmID != '')
			$condition .= " AND FZM.FZM_USER_ID = '".$fzmID."'";
		if($fzmName != '')
			$condition .= " AND FZM.FZM_NAME = '".$fzmName."'";
	
		$query = "SELECT * FROM FUS_ZONAL_MANAGER FZM ".$condition;
		return DB::ExecuteQuery($query);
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
		
			$this->fieldsArray = array(
										"FZM_ID",
										"FZM_USER_ID",
										"FZM_NAME",
										"FZM_REGION",
										"FZM_STATUS",
										"FZM_CREATED_BY",
										"FZM_CREATED_ON",
										"FZM_MODIFIED_BY",
										"FZM_MODIFIED_ON"
			);

			//$this->fieldsArray = array("FZM_ID","FBE_INV_NO");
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
	
}
?>