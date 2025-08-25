<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : VICTOR SHYAM
# DESCRIPTION  : PARTIES INSERT
############################################################################
include_once (ROOTPATH."db/oracledbobject.class.php");
class FUS_ALLIANCE_LINK_MAPPING extends DBObject
{
	var $FALM_ID;
	var $FALM_PARTY_NUMBER;
	var $FALM_LINK_ID;
	var $FALM_CREATED_ON;
	var $FALM_CREATED_BY;
	var $FALM_STATUS;
	var $FALM_UPDATED_ON;
	var $FALM_UPDATED_BY;
	
	function FUS_ALLIANCE_LINK_MAPPING($FALM_ID=null)
	{   
		$result = '';
		parent::DBObject("FUS_ALLIANCE_LINK_MAPPING", array("FALM_ID"));

		if (null != $FALM_ID)
		{
			$this->FALM_ID = $FALM_ID;
			$result = $this->Load($this->FALM_ID);
		}

		return $result;
	}

	function Load($FALM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FALM_ID)))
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

		//		$this->FALM_ID = $insertedId;
		return $insertedId;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FALM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FALM_ID);

		return $result;
	}


	function Delete($FALM_ID=null)
	{
		if (null != $FALM_ID)
		{
			$result = $this->DeleteByPK(array($FALM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FALM_ID",
			"FALM_PARTY_NUMBER",
			"FALM_LINK_ID",
			"FALM_CREATED_ON",
			"FALM_CREATED_BY",
			"FALM_STATUS",
			"FALM_UPDATED_ON",
			"FALM_UPDATED_BY"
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