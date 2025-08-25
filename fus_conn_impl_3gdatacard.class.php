<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : WEDNESDAY, December 01 2010
# UPDATED BY   : SATHISH KUMAR.K
# UPDATED DATE : 28TH DECEMBER 2012
# DESCRIPTION  : FUS_DEMO_BANDWIDTH CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_3GDATACARD extends DBObject
{
	public $FCI3G_ID;
	public $FCI3G_PRO_NAME;
	public $FCI3G_ME_ID;
	public $FCI3G_USER_NAME;
	public $FCI3G_PASS;
	public $FCI3G_VRF;
	public $FCI3G_DCARD;
	public $FCI3G_REMARKS;
	public $FCI3G_CREATED_BY;
	public $FCI3G_CREATED_ON;
	public $FCI3G_MODIFIED_BY;
	public $FCI3G_MODIFIED_ON;
	public $FCI3G_FLOW_STATUS;
	public $FCI3G_ACTIVE_STATUS;
	public $FCI_ID;
	// added by saranya for commercial team
	public $FCI3G_SIFY_PO_NO;
	public $FCI3G_SIFY_PO_DATE;
	public $FCI3G_VENDOR_NAME;
	public $FCI3G_BSO_LM_BW_SPEED;
	public $FCI3G_BSO_LM_BW_SPEED_UNIT;
	public $FCI3G_OTC_AMOUNT;
	public $FCI3G_ARC_AMOUNT;
	public $FCI3G_HW_TYPE;
	public $FCI3G_COMM_CIRCUIT_ID;
	public $FCI3G_HW_NO;
	public $FCI3G_VENDOR_QUOTE;
	public $FCI3G_HW_AMOUNT;
	public $FCI3G_VENDOR_PO;
	public $FCI3G_A_END_ADDR;
	public $FCI3G_COMM_CREATED_BY;
	public $FCI3G_COMM_CREATED_ON;
	public $FCI3G_NCG_STATUS;
	public $FCI3G_COMM_REMARKS;
	// RSDE PO REQUEST ADDED BY K.SATHISH KUMAR
	public $FCI3G_BSO_BANDWIDTH;
	public $FCI3G_BSO_BANDWIDTH_TYPE;
	public $FCI3G_PO_DATA_CARDS;
	public $FCI3G_PO_BSO_QUOTE;
	public $FCI3G_PO_MODIFIED_BY;
	public $FCI3G_PO_MODIFIED_ON;
	public $FCI3G_PO_REMARKS;
	public $FCI3G_PO_CREATED_BY;
	public $FCI3G_PO_CREATED_ON;
	public $FCI3G_INTERFACE;

	public $FCI3G_PO_FLOW_STATUS;
	public $FCI3G_SWAP_ACTIVITY;
	public $FCI3G_SWAP_LM_TYPE;
	public $FCI3G_PO_VISIBILITY;
	public $FCI3G_PO_REJECTED_REMARKS;
	public $FCI3G_PO_REJECTED_BY;
	public $FCI3G_PO_REJECTED_DATE;
	public $FCI3G_B_END_ADDR;
	public $FCI3G_EA_END_ADDR;
	public $FCI3G_EB_END_ADDR;
	public $FCI3G_EBSO_LM_BW_SPEED;
	public $FCI3G_EBSO_LM_BW_SPEED_UNIT;	
	public $FCI3G_PO_RAND;
	public $FCI3G_PO_MIGRATED;


	function FUS_CONN_IMPL_3GDATACARD($FCI3G_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_3GDATACARD", array("FCI3G_ID"));

		if (null != $FCI3G_ID)
		{
			$this->FCI3G_ID = $FCI3G_ID;
			$result = $this->Load($this->FCI3G_ID);
		}

		return $result;
	}

	function Load($FCI3G_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI3G_ID)))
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
		//		$this->FCI3G_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCI3G_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCI3G_ID);

		return $result;
	}


	function Delete($FCI3G_ID=null)
	{
		if (null != $FCI3G_ID)
		{
			$result = $this->DeleteByPK(array($FCI3G_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCI3G_ID",
			"FCI3G_PRO_NAME",
			"FCI3G_ME_ID",
			"FCI3G_USER_NAME",
			"FCI3G_PASS",
			"FCI3G_VRF",
			"FCI3G_DCARD",
			"FCI3G_REMARKS",
			"FCI3G_CREATED_BY",
			"FCI3G_CREATED_ON",
			"FCI3G_MODIFIED_BY",
			"FCI3G_MODIFIED_ON",
			"FCI3G_FLOW_STATUS",
			"FCI3G_ACTIVE_STATUS",
			//fields added by saranya for commercial
			"FCI3G_SIFY_PO_NO",
			"FCI3G_SIFY_PO_DATE",
			"FCI3G_VENDOR_NAME",
			"FCI3G_BSO_LM_BW_SPEED",
			"FCI3G_BSO_LM_BW_SPEED_UNIT",
			"FCI3G_OTC_AMOUNT",
			"FCI3G_ARC_AMOUNT",
			"FCI3G_HW_TYPE",
			"FCI3G_COMM_CIRCUIT_ID",
			"FCI3G_HW_NO",
			"FCI3G_VENDOR_QUOTE",
			"FCI3G_HW_AMOUNT",
			"FCI3G_VENDOR_PO",
			"FCI3G_A_END_ADDR",
			"FCI3G_COMM_REMARKS",
			"FCI3G_COMM_CREATED_BY",
			"FCI3G_COMM_CREATED_ON",
			"FCI3G_NCG_STATUS",
			"FCI3G_BSO_BANDWIDTH",
			"FCI3G_BSO_BANDWIDTH_TYPE",
			"FCI3G_PO_DATA_CARDS",
			"FCI3G_PO_BSO_QUOTE",
			"FCI3G_PO_MODIFIED_BY",
			"FCI3G_PO_MODIFIED_ON",
			"FCI3G_PO_REMARKS",
			"FCI3G_PO_CREATED_BY",
			"FCI3G_PO_CREATED_ON",
			"FCI3G_INTERFACE",
			"FCI3G_PO_FLOW_STATUS",
			"FCI3G_SWAP_ACTIVITY",
			"FCI3G_SWAP_LM_TYPE",
			"FCI3G_PO_VISIBILITY",
			"FCI3G_PO_REJECTED_REMARKS",
			"FCI3G_PO_REJECTED_BY",
			"FCI3G_PO_REJECTED_DATE",
			"FCI3G_B_END_ADDR",
			"FCI3G_EA_END_ADDR",
			"FCI3G_EB_END_ADDR",
			"FCI3G_EBSO_LM_BW_SPEED",
			"FCI3G_EBSO_LM_BW_SPEED_UNIT",
			"FCI3G_PO_RAND",
			"FCI3G_PO_MIGRATED",
			"FCI_ID");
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