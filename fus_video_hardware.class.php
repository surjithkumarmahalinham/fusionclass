<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : FRIDAY, AUGUST 17 2012
# DESCRIPTION  : FUS_VIDEO_HARDWARE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_VIDEO_HARDWARE extends DBObject
{
	var $FVH_ID;
	var $FVI_ID;
	var $FVH_LINE_ID;
	var $FVH_MAKE;
	var $FVH_MODEL;
	var $FVH_SERIAL;
	var $FVH_CREATED_BY;
	var $FVH_CREATED_ON;
	var $FVH_MODIFIED_BY;
	var $FVH_MODIFIED_ON;
	var $FVH_ACTIVE_STATUS;
	var $FVH_LOCATION;
	var $FVH_HW_STATUS;
	var $FVH_COMMENTS;

	function FUS_VIDEO_HARDWARE($FVH_ID=null)
	{
		parent::DBObject("FUS_VIDEO_HARDWARE", array("FVH_ID"));

		if (null != $FVH_ID)
		{
			$this->FVH_ID = $FVH_ID;
			$result = $this->Load($this->FVH_ID);
		}

		return $result;
	}

	function Load($FVH_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FVH_ID)))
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

		$result = $this->UpdateByPK(array($this->FVH_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FVH_ID);

		return $result;
	}


	function Delete($FVH_ID=null)
	{
		if (null != $FVH_ID)
		{
			$result = $this->DeleteByPK(array($FVH_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FVH_ID",			
			"FVI_ID",
			"FVH_LINE_ID",
			"FVH_MAKE",
			"FVH_MODEL",
			"FVH_SERIAL",
			"FVH_CREATED_BY",
			"FVH_CREATED_ON",
			"FVH_MODIFIED_BY",
			"FVH_MODIFIED_ON",
			"FVH_ACTIVE_STATUS",
			"FVH_LOCATION",
			"FVH_HW_STATUS",
			"FVH_COMMENTS"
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