<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 28-JAN-2013
# DESCRIPTION  : FUS_MITSPOST_IR_UPLOAD_PRO CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_IR_UPLOAD_PRO extends DBObject
{
	var $FMIUP_ID;
	var $FMIUP_PRODUCT_ITEM;
	var $FMIUP_PRODUCT_STATUS;
	var $FMIUP_REMARKS;
	var $FMI_ORDER_NO;
	var $FMIUP_CREATED_BY;
	var $FMIUP_CREATED_ON;
	var $FMIUP_MODIFIED_BY;
	var $FMIUP_MODIFIED_ON;
	var $FMIUP_ACTIVE_STATUS;
	var $FMIUP_CAT_NAME;
	var $FMIUP_IMPLEMENT_DATE;
	var $FMIUP_ITER;
	var $FMIUP_LINE_ID;
	
	function FUS_MITSPOST_IR_UPLOAD_PRO($FMIUP_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_IR_UPLOAD_PRO", array("FMIUP_ID"));

		if (null != $FMIUP_ID)
		{
			$this->FMIUP_ID = $FMIUP_ID;
			$result = $this->Load($this->FMIUP_ID);
		}

		return $result;
	}

	function Load($FMIUP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMIUP_ID)))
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
		//		$this->FMIUP_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMIUP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMIUP_ID);

		return $result;
	}


	function Delete($FMIUP_ID=null)
	{
		if (null != $FMIUP_ID)
		{
			$result = $this->DeleteByPK(array($FMIUP_ID),$rowsDeleted);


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
				"FMIUP_ID",
				"FMIUP_PRODUCT_ITEM",
				"FMIUP_PRODUCT_STATUS",
				"FMIUP_REMARKS",
				"FMI_ORDER_NO",
				"FMIUP_CREATED_BY",
				"FMIUP_CREATED_ON",
				"FMIUP_MODIFIED_BY",
				"FMIUP_MODIFIED_ON",
				"FMIUP_ACTIVE_STATUS",
				"FMIUP_CAT_NAME",
				"FMIUP_IMPLEMENT_DATE",
				"FMIUP_ITER",
				"FMIUP_LINE_ID"
			);
			//$this->fieldsArray = array("FMIUP_ID","FBE_INV_NO");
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