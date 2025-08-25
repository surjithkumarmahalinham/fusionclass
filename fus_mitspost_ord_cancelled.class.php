<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 18 APR 2013
# DESCRIPTION  : FUS_MITSPOST_ORD_CANCELLED
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_MITSPOST_ORD_CANCELLED extends DBObject
{
	var $FMOC_ID;
	var $FMOC_ORDER_NO;
	var $FMOC_CANCELLED;
	var $FMOC_CANCELLED_DATE;
	var $FMOC_CANCELLED_BY;
	var $FMOC_MODIFIED_ON;
	var $FMOC_MODIFIED_BY;
	var $FMOC_REMARKS;
	var $FMOC_ACTIVE_STATUS;

	function FUS_MITSPOST_ORD_CANCELLED($FMOC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_ORD_CANCELLED", array("FMOC_ID"));

		if (null != $FMOC_ID)
		{
			$this->FMOC_ID = $FMOC_ID;
			$result = $this->Load($this->FMOC_ID);
		}

		return $result;
	}

	function Load($FMOC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMOC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMOC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMOC_ID);

		return $result;
	}


	function Delete($FMOC_ID=null)
	{
		if (null != $FMOC_ID)
		{
			$result = $this->DeleteByPK(array($FMOC_ID),$rowsDeleted);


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
				"FMOC_ID",
				"FMOC_ORDER_NO",
				"FMOC_CANCELLED",
				"FMOC_CANCELLED_DATE",
				"FMOC_CANCELLED_BY",
				"FMOC_MODIFIED_ON",
				"FMOC_MODIFIED_BY",
				"FMOC_REMARKS",
				"FMOC_ACTIVE_STATUS"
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