<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# UPDATED BY   : SATHISH KUMAR.K
# UPDATED DATE : 28TH DECEMBER 2012
# DESCRIPTION  : FUS_CONN_IMPL_METRO CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_METRO extends DBObject
{
	var $FCIM_ID;
	var $FCIM_TERPE_IP;
	var $FCIM_TER_SWITCHIP;
	var $FCIM_TERPE_INTERFACE;
	var $FCIM_TER_SWITCHPORT;
	var $FCIM_REMARKS;
	var $FCIM_CREATED_BY;
	var $FCIM_CREATED_ON;
	var $FCIM_MODIFIED_BY;
	var $FCIM_MODIFIED_ON;
	var $FCIM_FLOW_STATUS;
	var $FCIM_ACTIVE_STATUS;
	var $FCIM_BSO_NAME;
	var $FCIM_CIRCUIT_ID;
	var $FCI_ID;	
	var $FCIM_BSO_BANDWIDTH;
	var $FCIM_BSO_BANDWIDTH_TYPE;
	// added by saranya for commercial team
	var $FCIM_SIFY_PO_NO;
	var $FCIM_SIFY_PO_DATE;
	var $FCIM_VENDOR_NAME;
	var $FCIM_BSO_LM_BW_SPEED;
	var $FCIM_BSO_LM_BW_SPEED_UNIT;
	var $FCIM_OTC_AMOUNT;
	var $FCIM_ARC_AMOUNT;
	var $FCIM_HW_TYPE;
	var $FCIM_COMM_CIRCUIT_ID;
	var $FCIM_HW_NO;
	var $FCIM_VENDOR_QUOTE;
	var $FCIM_HW_AMOUNT;
	var $FCIM_VENDOR_PO;
	var $FCIM_A_END_ADDR;
	var $FCIM_COMM_CREATED_BY;
	var $FCIM_COMM_CREATED_ON;
	var $FCIM_NCG_STATUS;
	var $FCIM_COMM_REMARKS;
	// RSDE PO REQUEST ADDED BY K.SATHISH KUMAR
	var $FCIM_PO_BSO_QUOTE;
	var $FCIM_PO_A_END_ADDR_TYPE;
//	var $FCIM_PO_A_END_ADDR;
	var $FCIM_POP_NAME;
	var $FCIM_BSTN_NAME;
	var $FCIM_PO_MODIFIED_BY;
	var $FCIM_PO_MODIFIED_ON;
	var $FCIM_PO_CREATED_BY;
	var $FCIM_PO_CREATED_ON;
	var $FCIM_PO_REMARKS;
	var $FCIM_PO_BSO_MODEM;
	var $FCIM_INTERFACE;
	
	// RSDE: FTO CHANGES M.B.JOHN  / 07-02-2012
	var $FCIM_INTER_TYPE;
	var	$FCIM_COMM_DATE;
	
	var $FCIM_PO_FLOW_STATUS;
	var $FCIM_SWAP_ACTIVITY;
	var $FCIM_SWAP_LM_TYPE;
	var $FCIM_PO_VISIBILITY;
	var $FCIM_PO_REJECTED_REMARKS;
	var $FCIM_PO_REJECTED_BY;
	var $FCIM_PO_REJECTED_DATE;
	var $FCIM_B_END_ADDR;
	var $FCIM_EA_END_ADDR;
	var $FCIM_EB_END_ADDR;
	var $FCIM_EBSO_LM_BW_SPEED;
	var $FCIM_EBSO_LM_BW_SPEED_UNIT;
	var $FCIM_PO_RAND;
	var $FCIM_PO_MIGRATED;

	function FUS_CONN_IMPL_METRO($FCIM_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_METRO", array("FCIM_ID"));

		if (null != $FCIM_ID)
		{
			$this->FCIM_ID = $FCIM_ID;
			$result = $this->Load($this->FCIM_ID);
		}

		return $result;
	}

	function Load($FCIM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIM_ID)))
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
		//		$this->FCIM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIM_ID);

		return $result;
	}


	function Delete($FCIM_ID=null)
	{
		if (null != $FCIM_ID)
		{
			$result = $this->DeleteByPK(array($FCIM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIM_ID",
			"FCIM_TERPE_IP",
			"FCIM_TER_SWITCHIP",
			"FCIM_TERPE_INTERFACE",
			"FCIM_TER_SWITCHPORT",
			"FCIM_REMARKS",
			"FCIM_CREATED_BY",
			"FCIM_CREATED_ON",
			"FCIM_MODIFIED_BY",
			"FCIM_MODIFIED_ON",
			"FCIM_FLOW_STATUS",
			"FCIM_ACTIVE_STATUS",
			"FCIM_BSO_NAME",
			"FCIM_CIRCUIT_ID",
			"FCIM_BSO_BANDWIDTH",
			"FCIM_BSO_BANDWIDTH_TYPE",
			//fields added by saranya for commercial
			"FCIM_SIFY_PO_NO",
			"FCIM_SIFY_PO_DATE",
			"FCIM_VENDOR_NAME",
			"FCIM_BSO_LM_BW_SPEED",
			"FCIM_BSO_LM_BW_SPEED_UNIT",
			"FCIM_OTC_AMOUNT",
			"FCIM_ARC_AMOUNT",
			"FCIM_HW_TYPE",
			"FCIM_COMM_CIRCUIT_ID",
			"FCIM_HW_NO",
			"FCIM_VENDOR_QUOTE",
			"FCIM_HW_AMOUNT",
			"FCIM_VENDOR_PO",
			"FCIM_A_END_ADDR",
			"FCIM_COMM_REMARKS",
			"FCIM_COMM_CREATED_BY",
			"FCIM_COMM_CREATED_ON",
			"FCIM_NCG_STATUS",
			"FCIM_PO_BSO_QUOTE",
			"FCIM_PO_A_END_ADDR_TYPE",
//			"FCIM_PO_A_END_ADDR",
			"FCIM_POP_NAME",
			"FCIM_BSTN_NAME",
			"FCIM_PO_MODIFIED_BY",
			"FCIM_PO_MODIFIED_ON",
			"FCIM_PO_CREATED_BY",
			"FCIM_PO_CREATED_ON",
			"FCIM_PO_REMARKS",
			"FCIM_INTERFACE",
			"FCIM_PO_BSO_MODEM",
			"FCI_ID",
			"FCIM_INTER_TYPE",
			"FCIM_PO_FLOW_STATUS",
			"FCIM_SWAP_ACTIVITY",
			"FCIM_SWAP_LM_TYPE",
			"FCIM_PO_VISIBILITY",
			"FCIM_PO_REJECTED_REMARKS",
			"FCIM_PO_REJECTED_BY",
			"FCIM_PO_REJECTED_DATE",
			"FCIM_B_END_ADDR",
			"FCIM_EA_END_ADDR",
			"FCIM_EB_END_ADDR",
			"FCIM_EBSO_LM_BW_SPEED",
			"FCIM_EBSO_LM_BW_SPEED_UNIT",
			"FCIM_PO_RAND",
			"FCIM_PO_MIGRATED",
			"FCIM_COMM_DATE");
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
	function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;

		$query = "select FCIM_ID from FUS_CONN_IMPL a,FUS_CONN_IMPL_METRO b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>