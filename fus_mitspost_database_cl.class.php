<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : BALAJI K
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_DATABASE_CL extends DBObject
{
		var $FMDC_ID;
		var $FMI_ORDER_NO;
		var $FMD_ID;
		var $FMDC_PROCESS_COMPLETED;
		var $FMDC_ACCESS_DETAIL;
		var $FMDC_MEDIA;
		var $FMDC_REMARKS;
		var $FMDC_PACKAGE;
		var $FMDC_SWAP_PAGE;
		var $FMDC_LUN_DETAILS;
		var $FMDC_DB_NAME;
		var $FMDC_DB_PORT;
		var $FMDC_DB_LISTENER;
		var $FMDC_DB_HOSTNAME;
		var $FMDC_ACTIVE_STATUS;
		var $FMDC_CREATED_BY;
		var $FMDC_CREATED_ON;
		var $FMDC_MODIFIED_BY;
		var $FMDC_MODIFIED_ON;


	function FUS_MITSPOST_DATABASE_CL($FMDC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_DATABASE_CL", array("FMDC_ID"));

		if (null != $FMDC_ID)
		{
			$this->FMDC_ID = $FMDC_ID;
			$result = $this->Load($this->FMDC_ID);
		}

		return $result;
	}

	function Load($FMDC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMDC_ID)))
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
		$result = $this->UpdateByPK(array($this->FMDC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMDC_ID);

		return $result;
	}


	function Delete($FMDC_ID=null)
	{
		if (null != $FMDC_ID)
		{
			$result = $this->DeleteByPK(array($FMDC_ID),$rowsDeleted);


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
			"FMDC_ID",
			"FMI_ORDER_NO",
			"FMDC_PROCESS_COMPLETED",
			"FMDC_ACCESS_DETAIL",
			"FMDC_MEDIA",
			"FMDC_REMARKS",
			"FMDC_PACKAGE",
			"FMDC_SWAP_PAGE",
			"FMDC_LUN_DETAILS",
			"FMDC_DB_NAME",
			"FMDC_DB_PORT",
			"FMDC_DB_LISTENER",
			"FMDC_DB_HOSTNAME",
			"FMDC_ACTIVE_STATUS",
			"FMDC_CREATED_BY",
			"FMDC_CREATED_ON",
			"FMDC_MODIFIED_BY",
			"FMDC_MODIFIED_ON"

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
