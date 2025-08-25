<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : VICTOR SHYAM
# DESCRIPTION  : PARTIES INSERT
############################################################################
include_once (ROOTPATH."db/oracledbobject.class.php");
class FUS_ALLIANCE_PARTY_MAPPING extends DBObject
{
	var $FAPM_ID;
	var $FAPM_LOGIN_ID;
	var $FAPM_PARTY_NAME;
	var $FAPM_PARTY_NO;
	var $FAPM_PARTY_ID;
	var $OSC_PARTY_NAME;
	var $OSC_PARTY_NO;
	var $OSC_PARTY_ID;
	var $FAPM_CREATED_ON;
	var $FAPM_CREATED_BY;
	var $OPPORTUNITY_ID;
	var $STATUS;

	function FUS_ALLIANCE_PARTY_MAPPING($FAPM_ID=null)
	{   
		$result = '';
		parent::DBObject("FUS_ALLIANCE_PARTY_MAPPING", array("FAPM_ID"));

		if (null != $FAPM_ID)
		{
			$this->FAPM_ID = $FAPM_ID;
			$result = $this->Load($this->FAPM_ID);
		}

		return $result;
	}

	function Load($FAPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FAPM_ID)))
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


		if (!$success)	return false;

		//		$this->FAPM_ID = $insertedId;
		return $insertedId;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FAPM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FAPM_ID);

		return $result;
	}


	function Delete($FAPM_ID=null)
	{
		if (null != $FAPM_ID)
		{
			$result = $this->DeleteByPK(array($FAPM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FAPM_ID",
			"FAPM_LOGIN_ID",
			"FAPM_PARTY_NAME",
			"FAPM_PARTY_NO",
			"FAPM_PARTY_ID",
			"OSC_PARTY_NAME",
			"OSC_PARTY_NO",
			"OSC_PARTY_ID",
			"FAPM_CREATED_ON",
			"FAPM_CREATED_BY",
			"OPPORTUNITY_ID",
			"STATUS"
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