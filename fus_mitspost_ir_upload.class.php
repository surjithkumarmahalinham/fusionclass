<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 15TH SEP 2012 
# DESCRIPTION  : FUS_MITSPOST_IR_UPLOAD CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_IR_UPLOAD extends DBObject
{
	var $FMIU_ID;
	var $FMIU_DATE;
	var $FMIU_FILE_NAME;
	var $FMIU_REMARKS;
	var $FMI_ORDER_NO;
	var $FMIU_CREATED_BY;
	var $FMIU_CREATED_ON;
	var $FMIU_MODIFIED_BY;
	var $FMIU_MODIFIED_ON;
	var $FMIU_ACTIVE_STATUS;
	var $FMIU_OPG_STATUS;
	var $FMIU_OPG_FLOW_STATUS;
	var $FMIU_OPG_ACCEPTANCE_IR;
	var $FMIU_OPG_ACCEPTANCE_DATE;
	var $FMIU_OPG_REMARKS;
	var $FMIU_OPG_CREATED_BY;
	var $FMIU_OPG_CREATED_ON;
	var $FMIU_OPG_MODIFIED_BY;
	var $FMIU_OPG_MODIFIED_ON;
	var $FMIU_ORDER_STATUS;
	var $FMIU_OPG_REJECTED_BY;
	var $FMIU_OPG_REJECTED_ON;
	var $FMIU_OPG_REJECTED_REMARKS;
	var $FMIUP_ID;
	var $FMIU_ITER;
	var $FMIU_APPROVED_BY;
	var $FMIU_EMAIL_ID_PRI;
	var $FMIU_LANDLINE_NO_PRI;
	var $FMIU_MOB_NO_PRI;
	var $FMIU_FAX_NO_PRI;
	var $FMIU_PREPARED_BY;
	var $FMIU_CUS_NAME;
	var $FMIU_EMAIL_ID_SEC;
	var $FMIU_LANDLINE_NO_SEC;
	var $FMIU_MOB_NO_SEC;
	var $FMIU_FAX_NO_SEC;
	var $FMIU_CONTACT_PERSON_PRI;
	var $FMIU_CONTACT_ADDR_PRI;
	var $FMIU_CONTACT_PERSON_SEC;
	var $FMIU_CONTACT_ADDR_SEC;
	var $FMIU_IR_REMARKS;
	var $FMIU_ATTACHMENTS;
	var $FMIU_HOSTING_LOC;
	var $FMI_ID;

	
	function FUS_MITSPOST_IR_UPLOAD($FMIU_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_IR_UPLOAD", array("FMIU_ID"));

		if (null != $FMIU_ID)
		{
			$this->FMIU_ID = $FMIU_ID;
			$result = $this->Load($this->FMIU_ID);
		}

		return $result;
	}

	function Load($FMIU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMIU_ID)))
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
		//		$this->FMIU_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMIU_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMIU_ID);

		return $result;
	}


	function Delete($FMIU_ID=null)
	{
		if (null != $FMIU_ID)
		{
			$result = $this->DeleteByPK(array($FMIU_ID),$rowsDeleted);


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
				"FMIU_ID",
				"FMIU_DATE",
				"FMIU_FILE_NAME",
				"FMIU_REMARKS",
				"FMI_ORDER_NO",
				"FMIU_CREATED_BY",
				"FMIU_CREATED_ON",
				"FMIU_MODIFIED_BY",
				"FMIU_MODIFIED_ON",
				"FMIU_ACTIVE_STATUS",
				"FMIU_OPG_STATUS",
				"FMIU_OPG_FLOW_STATUS",
				"FMIU_OPG_ACCEPTANCE_IR",
				"FMIU_OPG_ACCEPTANCE_DATE",
				"FMIU_OPG_REMARKS",
				"FMIU_OPG_CREATED_BY",
				"FMIU_OPG_CREATED_ON",
				"FMIU_OPG_MODIFIED_BY",
				"FMIU_OPG_MODIFIED_ON",
				"FMIU_ORDER_STATUS",
				"FMIU_OPG_REJECTED_BY",
				"FMIU_OPG_REJECTED_ON",
				"FMIU_OPG_REJECTED_REMARKS",
				"FMIUP_ID",
				"FMIU_ITER",
				"FMIU_APPROVED_BY",
				"FMIU_EMAIL_ID_PRI",
				"FMIU_LANDLINE_NO_PRI",
				"FMIU_MOB_NO_PRI",
				"FMIU_FAX_NO_PRI",
				"FMIU_PREPARED_BY",
				"FMIU_CUS_NAME",
				"FMIU_EMAIL_ID_SEC",
				"FMIU_LANDLINE_NO_SEC",
				"FMIU_MOB_NO_SEC",
				"FMIU_FAX_NO_SEC",
				"FMIU_CONTACT_PERSON_PRI",
				"FMIU_CONTACT_ADDR_PRI",
				"FMIU_CONTACT_PERSON_SEC",
				"FMIU_CONTACT_ADDR_SEC",
				"FMIU_IR_REMARKS",
				"FMIU_ATTACHMENTS",
				"FMIU_HOSTING_LOC",
				"FMI_ID"
			);

			//$this->fieldsArray = array("FMIU_ID","FBE_INV_NO");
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