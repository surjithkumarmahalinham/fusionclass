<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE		   : June 20th, 2012
# UPDATED BY   : SATHISH KUMAR.K
# UPDATED DATE : 28TH DECEMBER 2012
# DESCRIPTION  : FUS_CONN_IMPL_COMM CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_COMM extends DBObject
{
	
	public $FCIC_ID;
	public $FCI_ID;
	public $FCIC_PO_VENDOR_NAME;
	public $FCIC_PO_BSO_QUOTE;
	public $FCIC_PO_BSO_BANDWIDTH;
	public $FCIC_PO_BSO_BANDWIDTH_TYPE;
	public $FCIC_PO_BSO_MODEM;
	public $FCIC_PO_A_END_ADDR_TYPE;
	public $FCIC_PO_BSTN_NAME;
	public $FCIC_PO_A_END_ADDR;
	public $FCIC_PO_REMARKS;
	public $FCIC_PO_ACTIVE_STATUS;
	public $FCIC_PO_CREATED_BY;
	public $FCIC_PO_CREATED_ON;
	public $FCIC_PO_MODIFIED_BY;
	public $FCIC_PO_MODIFIED_ON;
	public $FCIC_COMM_PO_NUMBER;
	public $FCIC_COMM_PO_DATE;
	public $FCIC_COMM_VENDOR_NAME;
	public $FCIC_COMM_BSO_QUOTE;
	public $FCIC_COMM_BSO_BANDWIDTH;
	public $FCIC_COMM_BSO_BANDWIDTH_TYPE;
	public $FCIC_COMM_OTC_AMOUNT;
	public $FCIC_COMM_ARC_AMOUNT;
	public $FCIC_COMM_HW_AMOUNT;
	public $FCIC_COMM_HW_TYPE;
	public $FCIC_COMM_HW_NO;
	public $FCIC_COMM_A_END_ADDR;
	public $FCIC_COMM_INTERFACE;
	public $FCIC_COMM_CIRCUIT_ID;
	public $FCIC_COMM_PO_QUOTE;
	public $FCIC_COMM_REMARKS;
	public $FCIC_COMM_ACTIVE_STATUS;
	public $FCIC_COMM_CREATED_BY;
	public $FCIC_COMM_CREATED_ON;
	public $FCIC_COMM_MODIFIED_BY;
	public $FCIC_COMM_MODIFIED_ON;
	
	public $FCIC_PO_FLOW_STATUS;
	public $FCIC_SWAP_ACTIVITY;
	public $FCIC_SWAP_LM_TYPE;
	public $FCIC_PO_VISIBILITY;
	public $FCIC_PO_REJECTED_REMARKS;
	public $FCIC_PO_REJECTED_BY;
	public $FCIC_PO_REJECTED_DATE;
	public $FCIC_B_END_ADDR;
	public $FCIC_EA_END_ADDR;
	public $FCIC_EB_END_ADDR;
	public $FCIC_EBSO_LM_BW_SPEED;
	public $FCIC_EBSO_LM_BW_SPEED_UNIT;
	public $FCIC_PO_RAND;
	public $FCIC_PO_MIGRATED;
	

	function __construct($FCIC_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_COMM", array("FCIC_ID"));

		if (null != $FCIC_ID)
		{
			$this->FCIC_ID = $FCIC_ID;
			$result = $this->Load($this->FCIC_ID);
		}

		return $result;
	}

	function Load($FCIC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIC_ID))) 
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
		//		$this->FCIC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIC_ID), $valuesArray, $rowsUpdated); 

		if (!$result) return false;

		$this->Load($this->FCIC_ID);

		return $result;
	}


	function Delete($FCIC_ID=null)
	{
		if (null != $FCIC_ID)
		{
			$result = $this->DeleteByPK(array($FCIC_ID),$rowsDeleted);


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
				"FCIC_ID",
				"FCI_ID",
				"FCIC_PO_VENDOR_NAME",
				"FCIC_PO_BSO_QUOTE",
				"FCIC_PO_BSO_BANDWIDTH",
				"FCIC_PO_BSO_BANDWIDTH_TYPE",
				"FCIC_PO_BSO_MODEM",
				"FCIC_PO_A_END_ADDR_TYPE",
				"FCIC_PO_BSTN_NAME",
				"FCIC_PO_A_END_ADDR",
				"FCIC_PO_REMARKS",
				"FCIC_PO_ACTIVE_STATUS",
				"FCIC_PO_CREATED_BY",
				"FCIC_PO_CREATED_ON",
				"FCIC_PO_MODIFIED_BY",
				"FCIC_PO_MODIFIED_ON",
				"FCIC_COMM_PO_NUMBER",
				"FCIC_COMM_PO_DATE",
				"FCIC_COMM_VENDOR_NAME",
				"FCIC_COMM_BSO_QUOTE",
				"FCIC_COMM_BSO_BANDWIDTH",
				"FCIC_COMM_BSO_BANDWIDTH_TYPE",
				"FCIC_COMM_OTC_AMOUNT",
				"FCIC_COMM_ARC_AMOUNT",
				"FCIC_COMM_HW_AMOUNT",
				"FCIC_COMM_HW_TYPE",
				"FCIC_COMM_HW_NO",
				"FCIC_COMM_A_END_ADDR",
				"FCIC_COMM_INTERFACE",
				"FCIC_COMM_CIRCUIT_ID",
				"FCIC_COMM_PO_QUOTE",
				"FCIC_COMM_REMARKS",
				"FCIC_COMM_ACTIVE_STATUS",
				"FCIC_COMM_CREATED_BY",
				"FCIC_COMM_CREATED_ON",
				"FCIC_COMM_MODIFIED_BY",
				"FCIC_COMM_MODIFIED_ON",
				"FCIC_PO_FLOW_STATUS",
				"FCIC_SWAP_ACTIVITY",
				"FCIC_PO_VISIBILITY",
				"FCIC_PO_REJECTED_REMARKS",
				"FCIC_PO_REJECTED_BY",
				"FCIC_PO_REJECTED_DATE",
				"FCIC_B_END_ADDR",
				"FCIC_EA_END_ADDR",
				"FCIC_EB_END_ADDR",
				"FCIC_EBSO_LM_BW_SPEED",
				"FCIC_EBSO_LM_BW_SPEED_UNIT",
				"FCIC_PO_RAND",
				"FCIC_PO_MIGRATED",
				"FCIC_SWAP_LM_TYPE"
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