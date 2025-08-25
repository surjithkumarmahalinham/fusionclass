<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 09-JUN-2014
# DESCRIPTION  : FUS_CONN_STALE_LOG - CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CONN_STALE_LOG extends DBObject
{
	var $FCSL_ID;
	var $FCSL_FCI_ID;
	var $FCSL_COM_STAUS;
	var $FCSL_CREATED_BY;
	var $FCSL_CREATED_ON;
	var $FCSL_ACTIVE_STATUS;

	function FUS_CONN_STALE_LOG($FTSL_ID=null)
	{
		parent::DBObject("FUS_CONN_STALE_LOG", array("FTSL_ID"));

		if (null != $FTSL_ID)
		{
			$this->FTSL_ID = $FTSL_ID;
			$result = $this->Load($this->FTSL_ID);
		}

		return $result;
	}

	function Load($FTSL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FTSL_ID)))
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

		$result = $this->UpdateByPK(array($this->FTSL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FTSL_ID);

		return $result;
	}


	function Delete($FTSL_ID=null)
	{
		if (null != $FTSL_ID)
		{
			$result = $this->DeleteByPK(array($FTSL_ID),$rowsDeleted);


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
			"FCSL_ID",
			"FCSL_FCI_ID",
			"FCSL_COM_STAUS",
			"FCSL_CREATED_BY",
			"FCSL_CREATED_ON",
			"FCSL_ACTIVE_STATUS"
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