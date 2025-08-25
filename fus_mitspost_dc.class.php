<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_DC extends DBObject
{
		var $FMD_ID;
		var $FMD_FILE_NAME;
		var $FMD_REMARKS;		
		var $FMD_ACTIVE_STATUS;
		var $FMD_CREATED_BY;
		var $FMD_CREATED_ON;
		var $FMD_MODIFIED_BY;
		var $FMD_MODIFIED_ON;
		var $FMI_ORDER_NO;

	function FUS_MITSPOST_DC($FMD_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_DC", array("FMD_ID"));

		if (null != $FMD_ID)
		{
			$this->FMD_ID = $FMD_ID;
			$result = $this->Load($this->FMD_ID);
		}

		return $result;
	}

	function Load($FMD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMD_ID)))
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

		$result = $this->UpdateByPK(array($this->FMD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMD_ID);

		return $result;
	}


	function Delete($FMD_ID=null)
	{
		if (null != $FMD_ID)
		{
			$result = $this->DeleteByPK(array($FMD_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = trim($value);
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
			"FMD_ID",
			"FMD_FILE_NAME",
			"FMD_REMARKS",			
			"FMD_ACTIVE_STATUS",
			"FMD_CREATED_BY",
			"FMD_CREATED_ON",
			"FMD_MODIFIED_BY",
			"FMD_MODIFIED_ON",
			"FMI_ORDER_NO"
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
	
}
?>
