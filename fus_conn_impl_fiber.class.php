<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# UPDATED BY   : SATHISH KUMAR.K
# UPDATED DATE : 28TH DECEMBER 2012
# DESCRIPTION  : FUS_CONN_IMPL_FIBER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_FIBER extends DBObject
{

	var $FCIF_ID;
	var $FCIF_PROVIDER;
	var $FCIF_POP_NAME;
	var $FCIF_LL_TERMINATION;
	var $FCIF_POP_CLASS;
	var $FCIF_REMARKS;
	var $FCIF_CREATED_BY;
	var $FCIF_CREATED_ON;
	var $FCIF_MODIFIED_BY;
	var $FCIF_MODIFIED_ON;
	var $FCIF_FLOW_STATUS;
	var $FCIF_ACTIVE_STATUS;
	var $FCIF_BSTN_NAME;
	var $FCIF_TER_SWITCHIP_BSTN;
	var $FCIF_TER_SWITCHIP_POP;
	var $FCIF_TER_SWITCHPORT_BSTN;
	var $FCIF_TER_SWITCHPORT_POP;
	var $FCI_ID;
	// added by saranya for commercial team
	var $FCIF_SIFY_PO_NO;
	var $FCIF_SIFY_PO_DATE;
	var $FCIF_VENDOR_NAME;
	var $FCIF_BSO_LM_BW_SPEED;
	var $FCIF_BSO_LM_BW_SPEED_UNIT;
	var $FCIF_OTC_AMOUNT;
	var $FCIF_ARC_AMOUNT;
	var $FCIF_HW_TYPE;
	var $FCIF_COMM_CIRCUIT_ID;
	var $FCIF_HW_NO;
	var $FCIF_VENDOR_QUOTE;
	var $FCIF_HW_AMOUNT;
	var $FCIF_VENDOR_PO;
	var $FCIF_A_END_ADDR;
	var $FCIF_COMM_CREATED_BY;
	var $FCIF_COMM_CREATED_ON;
	var $FCIF_NCG_STATUS;
	var $FCIF_COMM_REMARKS;
	// RSDE PO REQUEST ADDED BY K.SATHISH KUMAR
	var $FCIF_PO_BSO_CONVERTER;
	var $FCIF_PO_BSO_QUOTE;
	var $FCIF_BSO_BANDWIDTH;
	var $FCIF_PO_A_END_ADDR_TYPE;
//	var $FCIF_PO_A_END_ADDR;
	var $FCIF_PO_MODIFIED_BY;
	var $FCIF_PO_MODIFIED_ON;
	var $FCIF_PO_REMARKS;
	var $FCIF_PO_CREATED_BY;
	var $FCIF_PO_CREATED_ON;
	var $FCIF_BSO_BANDWIDTH_TYPE;
	var $FCIF_INTERFACE;
	
	// RSDE: FTO CHANGES M.B.JOHN  / 07-02-2012
	var $FCIF_INTER_TYPE;
	var	$FCIF_COMM_DATE;
	var $FCIF_CIR_ID;

	var $FCIF_PO_FLOW_STATUS;
	var $FCIF_SWAP_ACTIVITY;
	var $FCIF_SWAP_LM_TYPE;
	var $FCIF_PO_VISIBILITY;	
	var $FCIF_PO_REJECTED_REMARKS;
	var $FCIF_PO_REJECTED_BY;
	var $FCIF_PO_REJECTED_DATE;
	var $FCIF_B_END_ADDR;
	var $FCIF_EA_END_ADDR;
	var $FCIF_EB_END_ADDR;
	var $FCIF_EBSO_LM_BW_SPEED;
	var $FCIF_EBSO_LM_BW_SPEED_UNIT;
	var $FCIF_PO_RAND;
	var $FCIF_PO_MIGRATED;
	var $FCIF_TERM_PE_IP;


	function FUS_CONN_IMPL_FIBER($FCIF_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_FIBER", array("FCIF_ID"));

		if (null != $FCIF_ID)
		{
			$this->FCIF_ID = $FCIF_ID;
			$result = $this->Load($this->FCIF_ID);
		}

		return $result;
	}

	function Load($FCIF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIF_ID)))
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
		//		$this->FCIF_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIF_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIF_ID);

		return $result;
	}


	function Delete($FCIF_ID=null)
	{
		if (null != $FCIF_ID)
		{
			$result = $this->DeleteByPK(array($FCIF_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIF_ID",
			"FCIF_PROVIDER",
			"FCIF_POP_NAME",
			"FCIF_LL_TERMINATION",
			"FCIF_POP_CLASS",
			"FCIF_REMARKS",
			"FCIF_CREATED_BY",
			"FCIF_CREATED_ON",
			"FCIF_MODIFIED_BY",
			"FCIF_MODIFIED_ON",
			"FCIF_FLOW_STATUS",
			"FCIF_ACTIVE_STATUS",
			"FCIF_BSTN_NAME",
			"FCIF_TER_SWITCHIP_BSTN",
			"FCIF_TER_SWITCHIP_POP",
			"FCIF_TER_SWITCHPORT_BSTN",
			"FCIF_TER_SWITCHPORT_POP",
			//fields added by saranya for commercial
			"FCIF_SIFY_PO_NO",
			"FCIF_SIFY_PO_DATE",
			"FCIF_VENDOR_NAME",
			"FCIF_BSO_LM_BW_SPEED",
			"FCIF_BSO_LM_BW_SPEED_UNIT",
			"FCIF_OTC_AMOUNT",
			"FCIF_ARC_AMOUNT",
			"FCIF_HW_TYPE",
			"FCIF_COMM_CIRCUIT_ID",
			"FCIF_HW_NO",
			"FCIF_VENDOR_QUOTE",
			"FCIF_HW_AMOUNT",
			"FCIF_VENDOR_PO",
			"FCIF_A_END_ADDR",
			"FCIF_COMM_REMARKS",
			"FCIF_COMM_CREATED_BY",
			"FCIF_COMM_CREATED_ON",
			"FCIF_NCG_STATUS",
			"FCIF_PO_BSO_CONVERTER",
			"FCIF_PO_BSO_QUOTE",
			"FCIF_BSO_BANDWIDTH",
			"FCIF_PO_A_END_ADDR_TYPE",
//			"FCIF_PO_A_END_ADDR",
			"FCIF_PO_MODIFIED_BY",
			"FCIF_PO_MODIFIED_ON",
			"FCIF_PO_REMARKS",
			"FCIF_PO_CREATED_BY",
			"FCIF_PO_CREATED_ON",
			"FCIF_INTERFACE",
			"FCIF_BSO_BANDWIDTH_TYPE",
			"FCI_ID",
			"FCIF_INTER_TYPE",
			"FCIF_COMM_DATE",
			"FCIF_PO_FLOW_STATUS",
			"FCIF_SWAP_ACTIVITY",
			"FCIF_SWAP_LM_TYPE",
			"FCIF_PO_VISIBILITY",
			"FCIF_PO_REJECTED_REMARKS",
			"FCIF_PO_REJECTED_BY",
			"FCIF_PO_REJECTED_DATE",
			"FCIF_B_END_ADDR",
			"FCIF_EA_END_ADDR",
			"FCIF_EB_END_ADDR",
			"FCIF_EBSO_LM_BW_SPEED",
			"FCIF_EBSO_LM_BW_SPEED_UNIT",
			"FCIF_PO_RAND",
			"FCIF_PO_MIGRATED",
			"FCIF_CIR_ID",
			"FCIF_TERM_PE_IP"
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
	function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;		

		$query = "select FCIF_ID from FUS_CONN_IMPL a,FUS_CONN_IMPL_FIBER b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>