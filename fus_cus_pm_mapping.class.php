<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 18 APR 2013
# DESCRIPTION  : FUS_CUS_PM_MAPPING
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CUS_PM_MAPPING extends DBObject
{
	var $FCPM_ID;
	var $FPM_ID;
	var $FCPM_CUS_NAME;
	var $FCPM_CUS_CODE;
	var $FCPM_CREATED_BY;
	var $FCPM_CREATED_ON;
	var $FCPM_MODIFIED_BY;
	var $FCPM_MODIFIED_ON;
	var $FCPM_ACTIVE_STATUS;

	function FUS_CUS_PM_MAPPING($FCPM_ID=null)
	{
		parent::DBObject("FUS_CUS_PM_MAPPING", array("FCPM_ID"));

		if (null != $FCPM_ID)
		{
			$this->FCPM_ID = $FCPM_ID;
			$result = $this->Load($this->FCPM_ID);
		}

		return $result;
	}

	function Load($FCPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPM_ID)))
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

		$result = $this->UpdateByPK(array($this->FCPM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPM_ID);

		return $result;
	}


	function Delete($FCPM_ID=null)
	{
		if (null != $FCPM_ID)
		{
			$result = $this->DeleteByPK(array($FCPM_ID),$rowsDeleted);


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
				"FCPM_ID",
				"FPM_ID",
				"FCPM_CUS_NAME",
				"FCPM_CUS_CODE",
				"FCPM_CREATED_BY",
				"FCPM_CREATED_ON",
				"FCPM_MODIFIED_BY",
				"FCPM_MODIFIED_ON",
				"FCPM_ACTIVE_STATUS"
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

	function upOtherPM($fcpm_id,$cus_code,$date,$cus_name) 
	{    
		$query    = "update FUS_CUS_PM_MAPPING set fcpm_active_status = 'N',FCPM_MODIFIED_ON = '".$date."' where fcpm_cus_name = '".$cus_name."' and fcpm_id != '".$fcpm_id."'";        
		$res      = DB::ExecuteQuery($query);   	 			  
	}
	
	function getPM($op){			
	
			$query    = "SELECT DISTINCT(FPM_PM_NAME),FCPM_ID FROM FUS_CUS_PM_MAPPING";
			$res      = DB::ExecuteQuery($query);
			FUSIONPAGE::assign("resPM",$res); 			
	}	
}
?>