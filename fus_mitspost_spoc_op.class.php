<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_SPOC_OP extends DBObject
{
		VAR $FMSO_ID;
		VAR $FMS_ID;
		VAR $FMI_ID;
		VAR $FMI_ORDER_NO;
		VAR $FMSO_TEAM_NAME;
		VAR $FMSO_REMARKS;
		VAR $FMSO_ACTIVE_STATUS;
		VAR $FMSO_CREATED_BY;
		VAR $FMSO_CREATED_ON;
		VAR $FMSO_MODIFIED_BY;
		VAR $FMSO_MODIFIED_ON;   


	function FUS_MITSPOST_SPOC_OP($FMSO_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_SPOC_OP", array("FMSO_ID"));

		if (null != $FMSO_ID)
		{
			$this->FMSO_ID = $FMSO_ID;
			$result = $this->Load($this->FMSO_ID);
		}

		return $result;
	}

	function Load($FMSO_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMSO_ID)))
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

		$result = $this->UpdateByPK(array($this->FMSO_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMSO_ID);

		return $result;
	}


	function Delete($FMSO_ID=null)
	{
		if (null != $FMSO_ID)
		{
			$result = $this->DeleteByPK(array($FMSO_ID),$rowsDeleted);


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
				"FMSO_ID",
				"FMS_ID",
				"FMI_ID",
				"FMI_ORDER_NO",
				"FMSO_TEAM_NAME",
				"FMSO_REMARKS",
				"FMSO_ACTIVE_STATUS",
				"FMSO_CREATED_BY",
				"FMSO_CREATED_ON",
				"FMSO_MODIFIED_BY",
				"FMSO_MODIFIED_ON"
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
