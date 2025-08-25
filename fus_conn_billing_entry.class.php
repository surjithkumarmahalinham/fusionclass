<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_LEASEDLINE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_BILLING_ENTRY extends DBObject
{
	var $FBE_ID;
	var $FBE_INV_NO;
	var $FBE_INV_DATE;
	var $FBE_INV_TYPE;
	var $FBE_PERIOD_FROM;
	var $FBE_PERIOD_TO;
	var $FBE_DEBIT_NO;
	var $FBE_INST_CHARGES;
	var $FBE_MOD_CHARGES;
	var $FBE_BANWID_CHARGES;
	var $FBE_TAX_VALUE;
	var $FBE_GROSS_AMT;
	var $FBE_SUB_CHARGES;
	var $FBE_TOT_AMT;
	var $FBE_DEB_RAISED;
	var $INFO_LAST_MILE_TYPE;
	var $FCI_ID;
	var $FBE_LINK_ID;
	var $FBE_CREATED_BY;
	var $FBE_CREATED_ON;
	var $FBE_HEADER_ID;
	var $FBE_STATUS;
	var $FBE_REMARKS;
	var $FBE_INV_ATMT;
	var $FBE_TAX_PER;
		

	function FUS_CONN_BILLING_ENTRY($FBE_ID=null)
	{
		parent::DBObject("FUS_CONN_BILLING_ENTRY", array("FBE_ID"));

		if (null != $FBE_ID)
		{
			$this->FBE_ID = $FBE_ID;
			$result = $this->Load($this->FBE_ID);
		}

		return $result;
	}

	function Load($FBE_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FBE_ID)))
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
		//		$this->FBE_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FBE_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FBE_ID);

		return $result;
	}


	function Delete($FBE_ID=null)
	{
		if (null != $FBE_ID)
		{
			$result = $this->DeleteByPK(array($FBE_ID),$rowsDeleted);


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
			"FBE_ID",
			"FBE_INV_NO",
			"FBE_INV_DATE",
			"FBE_INV_TYPE",
			"FBE_PERIOD_FROM",
			"FBE_PERIOD_TO",
			"FBE_DEBIT_NO",
			"FBE_INST_CHARGES",
			"FBE_MOD_CHARGES",
			"FBE_BANWID_CHARGES",
			"FBE_TAX_VALUE",
			"FBE_GROSS_AMT",
			"FBE_SUB_CHARGES",
			"FBE_DEB_RAISED",
			"FBE_TOT_AMT",
            "INFO_LAST_MILE_TYPE",
			"FCI_ID",
			"FBE_LINK_ID",
			"FBE_CREATED_BY",
			"FBE_CREATED_ON",
			"FBE_HEADER_ID",
			"FBE_REMARKS",
			"FBE_INV_ATMT",
			"FBE_TAX_PER",
			"FBE_STATUS"
			);

			//$this->fieldsArray = array("FBE_ID","FBE_INV_NO");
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