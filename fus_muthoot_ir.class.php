<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 27TH AUG 20124
# DESCRIPTION  : FUS_MUTHOOT_IR_UPLOADS CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MUTHOOT_IR_UPLOADS extends DBObject
{
	var $FMIU_ID;
	var $FMIU_LINK_ID;
	var $FMIU_BRANCH_CODE;
	var $FMIU_ORDER_NO;
	var $FMIU_SITECODE;
	var $FMIU_UPLOAD1;
	var $FMIU_UPLOAD2;
	var $FMIU_UPLOAD3;
	var $FMIU_UPLOAD4;
	var $FMIU_UPLOAD5;
	var $FMIU_UPLOAD6;
	var $FMIU_UPLOAD7;
	var $FMIU_UPLOAD8;
	var $FMIU_UPLOAD9;
	var $FMIU_UPLOAD10;
	var $FMIU_UPLOAD11;
	var $FMIU_UPLOAD12;
	var $FMIU_REMARKS;
	var $FMIU_ACTIVE_STATUS;
	var $FMIU_CREATED_BY;
	var $FMIU_CREATED_ON;
	var $FMIU_MODIFIED_BY;
	var $FMIU_MODIFIED_ON;
	var $FMIU_MUTHOOT_FLOW_STATUS;
	var $FMIU_MUTHOOT_MODIFIED_BY;
	var $FMIU_MUTHOOT_MODIFIED_ON;
	var $FCI_ID;
	var $FMIU_MUTHOOT_REMARKS;
	var $FMIU_FTE_IR_STATUS;
	var $FMIU_FTE_IR_FLOW_STATUS;
	var $FMIU_FUS_IR_STATUS;
	var $FMIU_FUS_IR_FLOW_STATUS;
	var $FMIU_SIFY_PMO_IR_STATUS;
	var $FMIU_SIFY_PMO_IR_FLOW_STATUS;
	var $FMIU_MUT_PMO_IR_STATUS;
	var $FMIU_MUT_PMO_IR_FLOW_STATUS;
	var $FCMI_ID;

	
	function FUS_MUTHOOT_IR_UPLOADS($FMIU_ID=null)
	{
		parent::DBObject("FUS_MUTHOOT_IR_UPLOADS", array("FMIU_ID"));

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
				"FMIU_LINK_ID",
				"FMIU_BRANCH_CODE",
				"FMIU_ORDER_NO",
				"FMIU_SITECODE",
				"FMIU_UPLOAD1",
				"FMIU_UPLOAD2",
				"FMIU_UPLOAD3",
				"FMIU_UPLOAD4",
				"FMIU_UPLOAD5",
				"FMIU_UPLOAD6",
				"FMIU_UPLOAD7",
				"FMIU_UPLOAD8",
				"FMIU_UPLOAD9",
				"FMIU_UPLOAD10",
				"FMIU_UPLOAD11",
				"FMIU_UPLOAD12",
				"FMIU_REMARKS",
				"FMIU_ACTIVE_STATUS",
				"FMIU_CREATED_BY",
				"FMIU_CREATED_ON",
				"FMIU_MODIFIED_BY",
				"FMIU_MODIFIED_ON",
				"FMIU_MUTHOOT_FLOW_STATUS",
				"FMIU_MUTHOOT_MODIFIED_BY",
				"FMIU_MUTHOOT_MODIFIED_ON",
				"FCI_ID",
				"FMIU_MUTHOOT_REMARKS",
				"FMIU_FTE_IR_STATUS",
				"FMIU_FTE_IR_FLOW_STATUS",
				"FMIU_FUS_IR_STATUS",
				"FMIU_FUS_IR_FLOW_STATUS",
				"FMIU_SIFY_PMO_IR_STATUS",
				"FMIU_SIFY_PMO_IR_FLOW_STATUS",
				"FMIU_MUT_PMO_IR_STATUS",
				"FMIU_MUT_PMO_IR_FLOW_STATUS",
				"FCMI_ID"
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