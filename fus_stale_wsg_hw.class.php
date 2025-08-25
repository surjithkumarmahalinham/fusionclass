<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 14-JUN-2014
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_STALE_WSG_HW extends DBObject
{
	var $FSWH_ID;
	var $FSWH_UNIT;
	var $FSWH_MAKE;
	var $FSWH_MODEL;
	var $FCSB_ID;

	function FUS_STALE_WSG_HW($FSWH_ID=null)
	{
		parent::DBObject("FUS_STALE_WSG_HW", array("FSWH_ID"));

		if (null != $FSWH_ID)
		{
			$this->FSWH_ID = $FSWH_ID;
			$result = $this->Load($this->FSWH_ID);
		}

		return $result;
	}

	function Load($FSWH_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSWH_ID)))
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

		$result = $this->UpdateByPK(array($this->FSWH_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSWH_ID);

		return $result;
	}


	function Delete($FSWH_ID=null)
	{
		if (null != $FSWH_ID)
		{
			$result = $this->DeleteByPK(array($FSWH_ID),$rowsDeleted);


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
			"FSWH_ID",
			"FSWH_UNIT",
			"FSWH_MAKE",
			"FSWH_MODEL",
			"FCSB_ID"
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