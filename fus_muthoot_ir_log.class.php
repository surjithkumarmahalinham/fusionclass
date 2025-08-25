<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 03 MAY 2014
# DESCRIPTION  : FUS_MUTHOOT_IR_LOG CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MUTHOOT_IR_LOG extends DBObject
{
	var $FMIL_ID;
	var $FMIL_CODE;
	var $FMIL_LINK_ID;
	var $FMIL_SITECODE;
	var $FMIL_BRANCH_CODE;
	var $FMIL_STATUS;
	var $FMIL_REMARKS;
	var $FMIL_ACTIVE_STATUS;
	var $FMIL_CREATED_ON;
	var $FMIL_CREATED_BY;

	
	function FUS_MUTHOOT_IR_LOG($FMIL_ID=null)
	{
		parent::DBObject("FUS_MUTHOOT_IR_LOG", array("FMIL_ID"));

		if (null != $FMIL_ID)
		{
			$this->FMIL_ID = $FMIL_ID;
			$result = $this->Load($this->FMIL_ID);
		}

		return $result;
	}

	function Load($FMIL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMIL_ID)))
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
		//		$this->FMIL_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMIL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMIL_ID);

		return $result;
	}


	function Delete($FMIL_ID=null)
	{
		if (null != $FMIL_ID)
		{
			$result = $this->DeleteByPK(array($FMIL_ID),$rowsDeleted);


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
				"FMIL_ID",
				"FMIL_CODE",
				"FMIL_LINK_ID",
				"FMIL_SITECODE",
				"FMIL_BRANCH_CODE",
				"FMIL_STATUS",
				"FMIL_REMARKS",
				"FMIL_ACTIVE_STATUS",
				"FMIL_CREATED_ON",
				"FMIL_CREATED_BY"
			);

			//$this->fieldsArray = array("FMIL_ID","FBE_INV_NO");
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