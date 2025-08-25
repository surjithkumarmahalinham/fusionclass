<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA.R
# DATE		   : NOV 25 2011
# DESCRIPTION  : FUS_CONNECTIVITY_SLA CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_SITE_CONNECT_FACILITY extends DBObject
{

	var $FSCF_ID;
	var $FSCF_SLA_ID;
	var $FSCF_LOCATION_FROM;
	var $FSCF_LOCATION_TO;
	var $FSCF_DIAMOND_SPEED;
	var $FSCF_DIAMOND_UNIT;
	var $FSCF_GOLD_SPEED;
	var $FSCF_GOLD_UNIT;
	var $FSCF_BRONZE_SPEED;
	var $FSCF_BRONZE_UNIT;
	var $FSCF_TOTAL_SPEED;
	var $FSCF_TOTAL_UNIT;
	var $FSCF_SERVICE_DESC;
	var $FSCF_PRIMARY;
	var $FSCF_BACKUP;
	var $FSCF_CREATED_BY;
	var $FSCF_MODIFIED_BY;
	var $FSCF_CREATED_ON;
	var $FSCF_MODIFIED_ON;
	var $FSCF_STATUS;


	function FUS_SITE_CONNECT_FACILITY($FSCF_ID=null)
	{
		parent::DBObject("FUS_SITE_CONNECT_FACILITY", array("FSCF_ID"));

		if (null != $FSCF_ID)
		{
			$this->FPC_ID = $FSCF_ID;
			$result = $this->Load($this->FSCF_ID);
		}

		return $result;
	}

	function Load($FSCF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSCF_ID)))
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
		//
		//		$this->FCIW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FSCF_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSCF_ID);

		return $result;
	}


	function Delete($FSCF_ID=null)
	{
		if (null != $FSCF_ID)
		{
			$result = $this->DeleteByPK(array($FSCF_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FSCF_ID",
			"FSCF_SLA_ID",
			"FSCF_LOCATION_FROM",
			"FSCF_LOCATION_TO",
			"FSCF_DIAMOND_SPEED",
			"FSCF_DIAMOND_UNIT",
			"FSCF_GOLD_SPEED",
			"FSCF_GOLD_UNIT",
			"FSCF_BRONZE_SPEED",
			"FSCF_BRONZE_UNIT",
			"FSCF_TOTAL_SPEED",
			"FSCF_TOTAL_UNIT",
			"FSCF_SERVICE_DESC",
			"FSCF_PRIMARY",
			"FSCF_BACKUP",
			"FSCF_STATUS",
			"FSCF_CREATED_BY",
			"FSCF_CREATED_ON",
			"FSCF_MODIFIED_BY",			
			"FSCF_MODIFIED_ON"			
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