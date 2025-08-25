<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 26-JUN-2015
# DESCRIPTION  : FUS_CONN_STALE_BIN CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CONN_STALE_BIN extends DBObject
{
	var $FCSB_ID;
	var $FCI_ID;
	var $FCSB_SB_UPLOAD_FILE;
	var $FCSB_SB_REASON;
	var $FCSB_SB_REMARKS;
	var $FCSB_ACTIVE_STATUS;
	var $FCSB_TRK_STATUS;
	var $FCSB_SB_STATUS;
	var $FCSB_CREATED_BY;
	var $FCSB_CREATED_ON;
	var $FCSB_SALES_STATUS;
	var $FCSB_CPE_STATUS;
	var $FCSB_WSG_STATUS;
	var $FCSB_COMM_STATUS;
	var $FCSB_OPG_STATUS;
	var $FCSB_SALES_CREATED_BY;
	var $FCSB_SALES_CREATED_ON;
	var $FCSB_CPE_CREATED_BY;
	var $FCSB_CPE_CREATED_ON;
	var $FCSB_WSG_CREATED_BY;
	var $FCSB_WSG_CREATED_ON;
	var $FCSB_COMM_CREATED_BY;
	var $FCSB_COMM_CREATED_ON;
	var $FCSB_WSG_FLOW_STATUS;
	var $FCSB_CPE_FLOW_STATUS;
	var $FCSB_COMM_FLOW_STATUS;
	var $FCSB_ACTIVATION;
	var $FCSB_PERSON_ID;
	var $FCSB_FLAG;
	var $FCSB_WSG_ATTEMPT;
	var $FCSB_WSG_SU_RET;
	var $FCSB_WSG_COND_SU;
	var $FCSB_WSG_REA_NON_RET;
	var $FCSB_WSG_RET_DATE;
	var $FCSB_PEIP;
	var $FCSB_PE_INTFACE;
	var $FCSB_CPE_PER_DIS_REM;
	var $FCSB_COMM_PER_DIS_REM;
	var $FCSB_OPG_CREATED_BY;
	var $FCSB_OPG_CREATED_ON;
	var $FCSB_PRE_FCI_ACTIVE_STATUS;
	var $FCSB_REOPEN_REMARKS;

	function FUS_CONN_STALE_BIN($FCSB_ID=null)
	{
		parent::DBObject("FUS_CONN_STALE_BIN", array("FCSB_ID"));

		if (null != $FCSB_ID)
		{
			$this->FCSB_ID = $FCSB_ID;
			$result = $this->Load($this->FCSB_ID);
		}

		return $result;
	}

	function Load($FCSB_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSB_ID)))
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

		$result = $this->UpdateByPK(array($this->FCSB_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCSB_ID);

		return $result;
	}

	function Delete($FCSB_ID=null)
	{
		if (null != $FCSB_ID)
		{
			$result = $this->DeleteByPK(array($FCSB_ID),$rowsDeleted);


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
			"FCSB_ID",
			"FCI_ID",
			"FCSB_SB_UPLOAD_FILE",
			"FCSB_SB_REASON",
			"FCSB_SB_REMARKS",
			"FCSB_ACTIVE_STATUS",
			"FCSB_TRK_STATUS",
			"FCSB_SB_STATUS",
			"FCSB_CREATED_BY",
			"FCSB_CREATED_ON",
			"FCSB_SALES_STATUS",
			"FCSB_CPE_STATUS",
			"FCSB_WSG_STATUS",
			"FCSB_COMM_STATUS",
			"FCSB_OPG_STATUS",
			"FCSB_SALES_CREATED_BY",
			"FCSB_SALES_CREATED_ON",
			"FCSB_CPE_CREATED_BY",
			"FCSB_CPE_CREATED_ON",
			"FCSB_WSG_CREATED_BY",
			"FCSB_WSG_CREATED_ON",
			"FCSB_COMM_CREATED_BY",
			"FCSB_COMM_CREATED_ON",
			"FCSB_WSG_FLOW_STATUS",
			"FCSB_CPE_FLOW_STATUS",
			"FCSB_COMM_FLOW_STATUS",
			"FCSB_ACTIVATION",
			"FCSB_PERSON_ID",
			"FCSB_FLAG",
			"FCSB_WSG_ATTEMPT",
			"FCSB_WSG_SU_RET",
			"FCSB_WSG_COND_SU",
			"FCSB_WSG_REA_NON_RET",
			"FCSB_WSG_RET_DATE",
			"FCSB_PEIP",
			"FCSB_PE_INTFACE",
			"FCSB_CPE_PER_DIS_REM",
			"FCSB_COMM_PER_DIS_REM",
			"FCSB_OPG_CREATED_BY",
			"FCSB_OPG_CREATED_ON",
			"FCSB_PRE_FCI_ACTIVE_STATUS",
			"FCSB_REOPEN_REMARKS"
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