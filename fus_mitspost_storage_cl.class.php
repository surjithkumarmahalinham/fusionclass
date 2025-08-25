<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_STORAGE_CL extends DBObject
{
		var $FMSC_ID;
		var $FMI_ORDER_NO;
		var $FMSC_REMARKS;
		var $FMSC_LUNID;
		var $FMSC_CAPACITY;
		var $FMSC_ACTIVE_STATUS;
		var $FMSC_CREATED_BY;
		var $FMSC_CREATED_ON;
		var $FMSC_MODIFIED_BY;
		var $FMSC_MODIFIED_ON;
		var $FMSC_ITERATION;
		var $FMI_LINK_ID;

	function FUS_MITSPOST_STORAGE_CL($FMSC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_STORAGE_CL", array("FMSC_ID"));

		if (null != $FMSC_ID)
		{
			$this->FMSC_ID = $FMSC_ID;
			$result = $this->Load($this->FMSC_ID);
		}

		return $result;
	}

	function Load($FMSC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMSC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMSC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMSC_ID);

		return $result;
	}


	function Delete($FMSC_ID=null)
	{
		if (null != $FMSC_ID)
		{
			$result = $this->DeleteByPK(array($FMSC_ID),$rowsDeleted);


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

			"FMSC_ID",
			"FMI_ORDER_NO",
			"FMSC_REMARKS",
			"FMSC_LUNID",
			"FMSC_ITERATION",
			"FMSC_CAPACITY",
			"FMI_LINK_ID",
			"FMSC_ACTIVE_STATUS",
			"FMSC_CREATED_BY",
			"FMSC_CREATED_ON",
			"FMSC_MODIFIED_BY",
			"FMSC_MODIFIED_ON"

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
