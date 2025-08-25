<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : FRIDAY, NOV 23 2012
# DESCRIPTION  : FUS_MITS_MAILER_LOG CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
/**
		 * Class related to MITS pre order email logs related operations
*/
class FUS_MITS_MAILER_LOG extends DBObject
{
	var $FMML_ID;
	var $MITS_ID;
	var $FMML_TO;	
	var $FMML_CC;
	var $FMML_STATUS;
	var $FMML_MODULE_NAME;
	var $FMML_TEAM_NAME;
	var $FMML_FLAG;
	var $FMML_CREATED_ON;
	var $FMML_CREATED_BY;
	

	function FUS_MITS_MAILER_LOG($FMML_ID=null)
	{
		parent::DBObject("FUS_MITS_MAILER_LOG", array("FMML_ID"));

		if (null != $FMML_ID)
		{
			$this->FMML_ID = $FMML_ID;
			$result = $this->Load($this->FMML_ID);
		}

		return $result;
	}

	function Load($FMML_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMML_ID)))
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
		//		$this->FMML_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMML_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMML_ID);

		return $result;
	}


	function Delete($FMML_ID=null)
	{
		if (null != $FMML_ID)
		{
			$result = $this->DeleteByPK(array($FMML_ID),$rowsDeleted);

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
			"FMML_ID",
			"FMML_TO",	
			"FMML_STATUS",
			"FMML_CREATED_ON",
			"FMML_CREATED_BY",
			"FMML_CC",		
			"FMML_MODULE_NAME",
			"FMML_TEAM_NAME",
			"FMML_FLAG",
			"MITS_ID"
			);

			//$this->fieldsArray = array("FMML_ID","FBE_INV_NO");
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