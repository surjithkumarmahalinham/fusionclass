<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# UPDATED BY   : SATHISH KUMAR.K
# UPDATED DATE : 28TH DECEMBER 2012
# DESCRIPTION  : FUS_CONN_IMPL_LEASEDLINE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_VSAT extends DBObject
{
	var $FCIV_ID;
	var $FCIV_PRO_NAME;
	var $FCIV_VSAT_IDU;
	var $FCIV_CIRC_HAND;
	var $FCIV_CIR_NUMBER;
	var $FCIV_MANAGED_BY;
	var $FCIV_REMARKS;
	var $FCIV_CREATED_BY;
	var $FCIV_MODIFIED_BY;	
	var $FCIV_FLOW_STATUS;
	var $FCIV_ACTIVE_STATUS;
	var $FCI_ID;
	// added by saranya for commercial team
	var $FCIV_SIFY_PO_NO;
	var $FCIV_SIFY_PO_DATE;
	var $FCIV_VENDOR_NAME;
	var $FCIV_BSO_LM_BW_SPEED;
	var $FCIV_BSO_LM_BW_SPEED_UNIT;
	var $FCIV_OTC_AMOUNT;
	var $FCIV_ARC_AMOUNT;
	var $FCIV_HW_TYPE;
	var $FCIV_COMM_CIRCUIT_ID;
	var $FCIV_HW_NO;
	var $FCIV_VENDOR_QUOTE;
	var $FCIV_HW_AMOUNT;
	var $FCIV_VENDOR_PO;
	var $FCIV_A_END_ADDR;
	var $FCIV_COMM_CREATED_BY;
	var $FCIV_COMM_CREATED_ON;
	var $FCIV_NCG_STATUS;
	var $FCIV_COMM_REMARKS;
	// RSDE PO REQUEST ADDED BY K.SATHISH KUMAR
	var $FCIV_BSO_BANDWIDTH;
	var $FCIV_BSO_BANDWIDTH_TYPE;
	var $FCIV_PO_A_END_ADDR_TYPE;
//	var $FCIV_PO_A_END_ADDR;
	var $FCIV_POP_NAME;
	var $FCIV_BSTN_NAME;
	var $FCIV_PO_BSO_QUOTE;
	var $FCIV_PO_MODIFIED_BY;
	var $FCIV_PO_MODIFIED_ON;
	var $FCIV_PO_REMARKS;
	var $FCIV_PO_CREATED_BY;
	var $FCIV_PO_CREATED_ON;
	var $FCIV_PO_BSO_MODEM;
	var $FCIV_INTERFACE;

	var $FCIV_PO_FLOW_STATUS;
	var $FCIV_SWAP_ACTIVITY;
	var $FCIV_SWAP_LM_TYPE;
	var $FCIV_PO_VISIBILITY;
	var $FCIV_PO_REJECTED_REMARKS;
	var $FCIV_PO_REJECTED_BY;
	var $FCIV_PO_REJECTED_DATE;
	var $FCIV_B_END_ADDR;
	var $FCIV_EA_END_ADDR;
	var $FCIV_EB_END_ADDR;
	var $FCIV_EBSO_LM_BW_SPEED;
	var $FCIV_EBSO_LM_BW_SPEED_UNIT;
	var $FCIV_PO_RAND;
	var $FCIV_PO_MIGRATED;
	
	function FUS_CONN_IMPL_VSAT($FCIV_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_VSAT", array("FCIV_ID"));

		if (null != $FCIV_ID)
		{
			$this->FCIV_ID = $FCIV_ID;
			$result = $this->Load($this->FCIV_ID);
		}

		return $result;
	}

	function Load($FCIV_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIV_ID)))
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
		//		$this->FCIV_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIV_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIV_ID);

		return $result;
	}


	function Delete($FCIV_ID=null)
	{
		if (null != $FCIV_ID)
		{
			$result = $this->DeleteByPK(array($FCIV_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIV_ID",
			"FCIV_PRO_NAME",
			"FCIV_VSAT_IDU",
			"FCIV_CIRC_HAND",
			"FCIV_CIR_NUMBER",
			"FCIV_MANAGED_BY",
			"FCIV_REMARKS",	
			"FCIV_CREATED_BY",		
			"FCIV_MODIFIED_BY",	
			"FCIV_FLOW_STATUS",
			"FCIV_ACTIVE_STATUS",	
			//fields added by saranya for commercial
			"FCIV_SIFY_PO_NO",
			"FCIV_SIFY_PO_DATE",
			"FCIV_VENDOR_NAME",
			"FCIV_BSO_LM_BW_SPEED",
			"FCIV_BSO_LM_BW_SPEED_UNIT",
			"FCIV_OTC_AMOUNT",
			"FCIV_ARC_AMOUNT",
			"FCIV_HW_TYPE",
			"FCIV_COMM_CIRCUIT_ID",
			"FCIV_HW_NO",
			"FCIV_VENDOR_QUOTE",
			"FCIV_HW_AMOUNT",
			"FCIV_VENDOR_PO",
			"FCIV_A_END_ADDR",
			"FCIV_COMM_REMARKS",
			"FCIV_COMM_CREATED_BY",
			"FCIV_COMM_CREATED_ON",
			"FCIV_NCG_STATUS",
			"FCIV_BSO_BANDWIDTH",
			"FCIV_BSO_BANDWIDTH_TYPE",
			"FCIV_PO_A_END_ADDR_TYPE",
//			"FCIV_PO_A_END_ADDR",
			"FCIV_POP_NAME",
			"FCIV_BSTN_NAME",
			"FCIV_PO_BSO_QUOTE",
			"FCIV_PO_MODIFIED_BY",
			"FCIV_PO_MODIFIED_ON",
			"FCIV_PO_REMARKS",
			"FCIV_PO_CREATED_BY",
			"FCIV_PO_CREATED_ON",
			"FCIV_INTERFACE",
			"FCIV_PO_BSO_MODEM",
			"FCIV_PO_FLOW_STATUS",
			"FCIV_SWAP_ACTIVITY",
			"FCIV_SWAP_LM_TYPE",
			"FCIV_PO_VISIBILITY",
			"FCIV_PO_REJECTED_REMARKS",
			"FCIV_PO_REJECTED_BY",
			"FCIV_PO_REJECTED_DATE",
			"FCIV_B_END_ADDR",
			"FCIV_EA_END_ADDR",
			"FCIV_EB_END_ADDR",
			"FCIV_EBSO_LM_BW_SPEED",
			"FCIV_EBSO_LM_BW_SPEED_UNIT",
			"FCIV_PO_RAND",
			"FCIV_PO_MIGRATED",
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