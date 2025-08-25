<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 28.08.2012
# DESCRIPTION  : FUS_PM_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_PM_MASTER extends DBObject
{
	var $FPM_ID;
	var $FPM_PM_NAME;
	var $FPM_START_DATE;
	var $FPM_END_DATE;
	var $FPM_CREATED_BY;
	var $FPM_CREATED_ON;
	var $FPM_MODIFIED_BY;
	var $FPM_MODIFIED_ON;
	var $FPM_ACTIVE_STATUS;

	function FUS_PM_MASTER($FPM_ID=null)
	{
		parent::DBObject("FUS_PM_MASTER", array("FPM_ID"));

		if (null != $FPM_ID)
		{
			$this->FPM_ID = $FPM_ID;
			$result = $this->Load($this->FPM_ID);
		}

		return $result;
	}

	function Load($FPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPM_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FPM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FPM_ID);

		return $result;
	}


	function Delete($FPM_ID=null)
	{
		if (null != $FPM_ID)
		{
			$result = $this->DeleteByPK(array($FPM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
				"FPM_ID",
				"FPM_PM_NAME",
				"FPM_START_DATE",
				"FPM_END_DATE",
				"FPM_CREATED_BY",
				"FPM_CREATED_ON",
				"FPM_MODIFIED_BY",
				"FPM_MODIFIED_ON",
				"FPM_ACTIVE_STATUS"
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

	function getPM($op){			
	
		if($op == 1){
			$query    = "SELECT DISTINCT(FPM_PM_NAME),FPM_ID FROM FUS_PM_MASTER  WHERE FPM_ACTIVE_STATUS = 'Y'";//AND (FPM_END_DATE IS NULL OR FPM_END_DATE >= SYSDATE)
			$res      = DB::ExecuteQuery($query);
			FUSIONPAGE::assign("resPM",$res); 	
		}else{
			$query    = "SELECT DISTINCT(FPM_PM_NAME),FPM_ID FROM FUS_PM_MASTER WHERE FPM_ACTIVE_STATUS = 'Y'";
			$res      = DB::ExecuteQuery($query);
			return $res;
		}		
	}	
}
?>