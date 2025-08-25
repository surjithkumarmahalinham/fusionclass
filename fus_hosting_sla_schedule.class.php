<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 22-NOV-2011
# DESCRIPTION  : FUS_HOSTING_SLA_SCHEDULE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_HOSTING_SLA_SCHEDULE extends DBObject
{
	var $FHSS_ID;
	var $FHS_ID;
	var $FHSS_DESC;
	var $FHSS_ONETIME_SER_COST;
	var $FHSS_ANN_RECURRING_COST;
	var $FHSS_STATUS;
	var $FHSS_CREATED_BY;
	var $FHSS_CREATED_ON;
	var $FHSS_MODIFIED_BY;
	var $FHSS_MODIFIED_ON;

	function FUS_HOSTING_SLA_SCHEDULE($FHSS_ID=null)
	{
		parent::DBObject("FUS_HOSTING_SLA_SCHEDULE", array("FHSS_ID"));

		if (null != $FHSS_ID)
		{
			$this->FHSS_ID = $FHSS_ID;
			$result = $this->Load($this->FHSS_ID);
		}

		return $result;
	}

	function Load($FHSS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FHSS_ID)))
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

		$result = $this->UpdateByPK(array($this->FHSS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FHSS_ID);
		
		return $result;
	}


	function Delete($FHSS_ID=null)
	{
		if (null != $FHSS_ID)
		{
			$result = $this->DeleteByPK(array($FHSS_ID),$rowsDeleted);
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
				"FHSS_ID",
				"FHS_ID",
				"FHSS_DESC",
				"FHSS_ONETIME_SER_COST",
				"FHSS_ANN_RECURRING_COST",
				"FHSS_STATUS",
				"FHSS_CREATED_BY",
				"FHSS_CREATED_ON",
				"FHSS_MODIFIED_BY",
				"FHSS_MODIFIED_ON"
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