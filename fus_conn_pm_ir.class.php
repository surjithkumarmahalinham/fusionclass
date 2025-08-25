<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 17 06 2013
# DESCRIPTION  : FUS_CONN_PM_IR
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_PM_IR extends DBObject
{
	var $FCPI_ID;
	var $FCPI_PORT_IR_DATE;
	var $FCPI_PORT_IR_FILE;
	var $FCPI_TURN_UP_SUC;
	var $FCPI_PORT_IR_COMMENTS;
	var $FCPI_CREATED_BY;
	var $FCPI_CREATED_ON;
	var $FCPI_MODIFIED_BY;
	var $FCPI_MODIFIED_ON;
	var $FCPI_ACTIVE_STATUS;
	var $FCI_ID;

	function FUS_CONN_PM_IR($FCPI_ID=null)
	{
		parent::DBObject("FUS_CONN_PM_IR", array("FCPI_ID"));

		if (null != $FCPI_ID)
		{
			$this->FCPI_ID = $FCPI_ID;
			$result = $this->Load($this->FCPI_ID);
		}

		return $result;
	}

	function Load($FCPI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPI_ID)))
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

		$result = $this->UpdateByPK(array($this->FCPI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPI_ID);

		return $result;
	}


	function Delete($FCPI_ID=null)
	{
		if (null != $FCPI_ID)
		{
			$result = $this->DeleteByPK(array($FCPI_ID),$rowsDeleted);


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
				"FCPI_ID",
				"FCPI_PORT_IR_DATE",
				"FCPI_PORT_IR_FILE",
				"FCPI_TURN_UP_SUC",
				"FCPI_PORT_IR_COMMENTS",
				"FCPI_CREATED_BY",
				"FCPI_CREATED_ON",
				"FCPI_MODIFIED_BY",
				"FCPI_MODIFIED_ON",
				"FCPI_ACTIVE_STATUS",
				"FCI_ID"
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