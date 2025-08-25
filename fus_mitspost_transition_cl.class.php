<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SATHISH KUMAR K
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_TRANSITION_CL extends DBObject
{
		var $FMTC_ID;
		var $FMTC_PSS;
		var $FMTC_ESTIMATED_DATE;
		var $FMTC_TEAM;
		var $FMTC_DATA_SHEET;
		var $FMTC_REMARKS;
		var $FMTC_CREATED_ON;
		var $FMTC_CREATED_BY;
		var $FMTC_MODIFIED_ON;
		var $FMTC_MODIFIED_BY;
		var $FMTC_ACTIVE_STATUS;
		var $FMS_ID;

	function FUS_MITSPOST_TRANSITION_CL($FMTC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_TRANSITION_CL", array("FMTC_ID"));

		if (null != $FMTC_ID)
		{
			$this->FMTC_ID = $FMTC_ID;
			$result = $this->Load($this->FMTC_ID);
		}

		return $result;
	}

	function Load($FMTC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMTC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMTC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMTC_ID);

		return $result;
	}


	function Delete($FMTC_ID=null)
	{
		if (null != $FMTC_ID)
		{
			$result = $this->DeleteByPK(array($FMTC_ID),$rowsDeleted);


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
			"FMTC_ID",
			"FMTC_PSS",
			"FMTC_ESTIMATED_DATE",
			"FMTC_TEAM",
			"FMTC_DATA_SHEET",
			"FMTC_REMARKS",
			"FMTC_CREATED_ON",
			"FMTC_CREATED_BY",
			"FMTC_MODIFIED_ON",
			"FMTC_MODIFIED_BY",
			"FMTC_ACTIVE_STATUS",
			"FMS_ID"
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