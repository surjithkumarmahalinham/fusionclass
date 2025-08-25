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
class FUS_CONN_IMPL_LEASEDLINE extends DBObject
{
	var $FCIL_ID;
	var $FCIL_PRO_NAME;
	var $FCIL_POP_NAME;
	var $FCIL_TIME_SLOT;
	var $FCIL_POP_CLASS;
	var $FCIL_MODEM_SERIAL;
	var $FCIL_TER_PEIP;
	var $FCIF_MODEM_MAKE;
	var $FCIL_TERPE_INTERFACE;
	var $FCIL_MODEM_OWN;
	var $FCIL_REMARKS;
	var $FCIL_CREATED_BY;
	var $FCIL_CREATED_ON;
	var $FCIL_MODIFIED_BY;
	var $FCIL_MODIFIED_ON;
	var $FCIL_FLOW_STATUS;
	var $FCIL_ACTIVE_STATUS;
	var $FCIL_INTER_TYPE;
	var $FCIF_COMM_DATE;
	var $FCIL_CIR_ID;
	var $FCIF_BSO_NAME;
	var $FCIL_BSO_BANDWIDTH;
	var $FCIL_BSO_BANDWIDTH_TYPE;
	var $FCI_ID;
	// added by saranya for commercial team
	var $FCIL_SIFY_PO_NO;
	var $FCIL_SIFY_PO_DATE;
	var $FCIL_VENDOR_NAME;
	var $FCIL_BSO_LM_BW_SPEED;
	var $FCIL_BSO_LM_BW_SPEED_UNIT;
	var $FCIL_OTC_AMOUNT;
	var $FCIL_ARC_AMOUNT;
	var $FCIL_HW_TYPE;
	var $FCIL_COMM_CIRCUIT_ID;
	var $FCIL_HW_NO;
	var $FCIL_VENDOR_QUOTE;
	var $FCIL_HW_AMOUNT;
	var $FCIL_VENDOR_PO;
	var $FCIL_A_END_ADDR;
	var $FCIL_COMM_CREATED_BY;
	var $FCIL_COMM_CREATED_ON;
	var $FCIL_NCG_STATUS;
	var $FCIL_COMM_REMARKS;
	// RSDE PO REQUEST ADDED BY K.SATHISH KUMAR
	var $FCIL_BSTN_NAME;
	var $FCIL_PO_BSO_MODEM;
	var $FCIL_PO_A_END_ADDR_TYPE;
//	var $FCIL_PO_A_END_ADDR;
	var $FCIL_PO_BSO_QUOTE;
	var $FCIL_PO_CREATED_BY;
	var $FCIL_PO_CREATED_ON;
	var $FCIL_PO_MODIFIED_BY;
	var $FCIL_PO_MODIFIED_ON;
	var $FCIL_PO_REMARKS;
	var $FCIL_INTERFACE;

	var $FCIL_PO_FLOW_STATUS;
	var $FCIL_SWAP_ACTIVITY;
	var $FCIL_SWAP_LM_TYPE;	
	var $FCIL_PO_VISIBILITY;
	var $FCIL_PO_REJECTED_REMARKS;
	var $FCIL_PO_REJECTED_BY;
	var $FCIL_PO_REJECTED_DATE;
	var $FCIL_B_END_ADDR;
	var $FCIL_EA_END_ADDR;
	var $FCIL_EB_END_ADDR;
	var $FCIL_EBSO_LM_BW_SPEED;
	var $FCIL_EBSO_LM_BW_SPEED_UNIT;
	var $FCIL_PO_RAND;
	var $FCIL_PO_MIGRATED;

	function FUS_CONN_IMPL_LEASEDLINE($FCIL_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_LEASEDLINE", array("FCIL_ID"));

		if (null != $FCIL_ID)
		{
			$this->FCIL_ID = $FCIL_ID;
			$result = $this->Load($this->FCIL_ID);
		}

		return $result;
	}

	function Load($FCIL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIL_ID)))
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
		//		$this->FCIL_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIL_ID);

		return $result;
	}


	function Delete($FCIL_ID=null)
	{
		if (null != $FCIL_ID)
		{
			$result = $this->DeleteByPK(array($FCIL_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIL_ID",
			"FCIL_PRO_NAME",
			"FCIL_POP_NAME",
			"FCIL_TIME_SLOT",
			"FCIL_POP_CLASS",
			"FCIL_MODEM_SERIAL",
			"FCIL_TER_PEIP",
			"FCIF_MODEM_MAKE",
			"FCIL_TERPE_INTERFACE",
			"FCIL_MODEM_OWN",
			"FCIL_REMARKS",
			"FCIL_CREATED_BY",
			"FCIL_CREATED_ON",
			"FCIL_MODIFIED_BY",
			"FCIL_MODIFIED_ON",
			"FCIL_FLOW_STATUS",
			"FCIL_ACTIVE_STATUS",
			"FCIL_INTER_TYPE",
			"FCIF_COMM_DATE",
			"FCIL_CIR_ID",
			"FCIF_BSO_NAME",
			"FCIL_BSO_BANDWIDTH",
			"FCIL_BSO_BANDWIDTH_TYPE",
			//fields added by saranya for commercial
			"FCIL_SIFY_PO_NO",
			"FCIL_SIFY_PO_DATE",
			"FCIL_VENDOR_NAME",
			"FCIL_BSO_LM_BW_SPEED",
			"FCIL_BSO_LM_BW_SPEED_UNIT",
			"FCIL_OTC_AMOUNT",
			"FCIL_ARC_AMOUNT",
			"FCIL_HW_TYPE",
			"FCIL_COMM_CIRCUIT_ID",
			"FCIL_HW_NO",
			"FCIL_VENDOR_QUOTE",
			"FCIL_HW_AMOUNT",
			"FCIL_VENDOR_PO",
			"FCIL_A_END_ADDR",
			"FCIL_COMM_REMARKS",
			"FCIL_COMM_CREATED_BY",
			"FCIL_COMM_CREATED_ON",
			"FCIL_NCG_STATUS",
			"FCIL_BSTN_NAME",
			"FCIL_PO_BSO_MODEM",
			"FCIL_PO_A_END_ADDR_TYPE",
//			"FCIL_PO_A_END_ADDR",
			"FCIL_PO_BSO_QUOTE",
			"FCIL_PO_CREATED_BY",
			"FCIL_PO_CREATED_ON",
			"FCIL_PO_MODIFIED_BY",
			"FCIL_PO_MODIFIED_ON",
			"FCIL_PO_REMARKS",
			"FCIL_INTERFACE",
			"FCIL_PO_FLOW_STATUS",
			"FCIL_SWAP_ACTIVITY",
			"FCIL_SWAP_LM_TYPE",
			"FCIL_PO_VISIBILITY",
			"FCIL_PO_REJECTED_REMARKS",
			"FCIL_PO_REJECTED_BY",
			"FCIL_PO_REJECTED_DATE",
			"FCIL_B_END_ADDR",
			"FCIL_EA_END_ADDR",
			"FCIL_EB_END_ADDR",
			"FCIL_EBSO_LM_BW_SPEED",
			"FCIL_EBSO_LM_BW_SPEED_UNIT",
			"FCIL_PO_RAND",
			"FCIL_PO_MIGRATED",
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
	function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;

		$query = "select FCIL_ID from FUS_CONN_IMPL a,FUS_CONN_IMPL_LEASEDLINE b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>