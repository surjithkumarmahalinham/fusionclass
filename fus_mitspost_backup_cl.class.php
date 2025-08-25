<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_BACKUP_CL extends DBObject
{
		var $FMBC_ID;
		var $FMI_ORDER_NO;
		var $FMB_ID;
		var $FMBC_BACKUP_CLIENT_INST;
		var $FMBC_AGENT_INST;
		var $FMBC_BACKUP_COMPLETED;
		var $FMBC_REPORT_CONFIG;
		var $FMBC_BACKUP_INST_REP;
		var $FMBC_REMRKS;
		var $FMBC_ACTIVE_STATUS;
		var $FMBC_CREATED_BY;
		var $FMBC_CREATED_ON;
		var $FMBC_MODIFIED_BY;
		var $FMBC_MODIFIED_ON;


	function FUS_MITSPOST_BACKUP_CL($FMBC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_BACKUP_CL", array("FMBC_ID"));

		if (null != $FMBC_ID)
		{
			$this->FMBC_ID = $FMBC_ID;
			$result = $this->Load($this->FMBC_ID);
		}

		return $result;
	}

	function Load($FMBC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMBC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMBC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMBC_ID);

		return $result;
	}


	function Delete($FMBC_ID=null)
	{
		if (null != $FMBC_ID)
		{
			$result = $this->DeleteByPK(array($FMBC_ID),$rowsDeleted);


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
			"FMBC_ID",
			"FMI_ORDER_NO",
			"FMB_ID",
			"FMBC_BACKUP_CLIENT_INST",
			"FMBC_AGENT_INST",
			"FMBC_BACKUP_COMPLETED",
			"FMBC_REPORT_CONFIG",
			"FMBC_BACKUP_INST_REP",
			"FMBC_REMRKS",
			"FMBC_ACTIVE_STATUS",
			"FMBC_CREATED_BY",
			"FMBC_CREATED_ON",
			"FMBC_MODIFIED_BY",
			"FMBC_MODIFIED_ON"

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
