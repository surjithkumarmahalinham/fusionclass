<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 15 NOV 2013
# DESCRIPTION  : FUS_CONN_PERM_DIS_PENDING
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_PERM_DIS_PENDING extends DBObject
{
	var $FCPDP_ID;
	var $FCPDP_REA_NON_RETR;
	var $FCPDP_CONTACT_NAME;
	var $FCPDP_CONTACT_NO;
	var $FCPD_ID;
	var $FCPDP_ACTIVE_STATUS;
	var $FCPDP_CREATED_BY;
	var $FCPDP_CREATED_ON;
	var $FCPDP_MODIFIED_BY;
	var $FCPDP_MODIFIED_ON;
	var $FCPDP_LINK_ID;
	var $FCPDP_ATTEMPT_DATE;

	function FUS_CONN_PERM_DIS_PENDING($FCPDP_ID=null)
	{
		parent::DBObject("FUS_CONN_PERM_DIS_PENDING", array("FCPDP_ID"));
		$result = null;
		if (null != $FCPDP_ID)
		{
			$this->FCPDP_ID = $FCPDP_ID;
			$result = $this->Load($this->FCPDP_ID);
		}

		return $result;
	}

	function Load($FCPDP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPDP_ID)))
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
		//		$this->FCPDP_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCPDP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPDP_ID);

		return $result;
	}


	function Delete($FCPDP_ID=null)
	{
		if (null != $FCPDP_ID)
		{
			$result = $this->DeleteByPK(array($FCPDP_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCPDP_ID",
			"FCPDP_REA_NON_RETR",
			"FCPDP_CONTACT_NAME",
			"FCPDP_CONTACT_NO",
			"FCPD_ID",
			"FCPDP_ACTIVE_STATUS",
			"FCPDP_CREATED_BY",
			"FCPDP_CREATED_ON",
			"FCPDP_MODIFIED_BY",
			"FCPDP_MODIFIED_ON",
			"FCPDP_LINK_ID",
			"FCPDP_ATTEMPT_DATE");
		}
	}	
}
?>