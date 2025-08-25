<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_PSTN CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_PSTN extends DBObject
{
	public $FCIP_ID;
	public $FCIP_L2TP;
	public $FCIP_LNS_IP;
	public $FCIP_HYPER_IP;
	public $FCIP_DIAL_IP;
	public $FCIP_DIAL_PASS;
	public $FCIP_FRAMED_IP;
	public $FCIP_REMARKS;
	public $FCIP_CREATED_BY;
	public $FCIP_CREATED_ON;
	public $FCIP_MODIFIED_BY;
	public $FCIP_MODIFIED_ON;
	public $FCIP_FLOW_STATUS;
	public $FCIP_ACTIVE_STATUS;
	public $FCI_ID;

	function FUS_DEMO_IMPL_PSTN($FCIP_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_PSTN", array("FCIP_ID"));

		if (null != $FCIP_ID)
		{
			$this->FCIP_ID = $FCIP_ID;
			$result = $this->Load($this->FCIP_ID);
		}

		return $result;
	}

	function Load($FCIP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIP_ID)))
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
		//		$this->FCIP_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIP_ID);

		return $result;
	}


	function Delete($FCIP_ID=null)
	{
		if (null != $FCIP_ID)
		{
			$result = $this->DeleteByPK(array($FCIP_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIP_ID",
			"FCIP_L2TP",
			"FCIP_LNS_IP",
			"FCIP_HYPER_IP",
			"FCIP_DIAL_IP",
			"FCIP_DIAL_PASS",
			"FCIP_FRAMED_IP",
			"FCIP_REMARKS",
			"FCIP_CREATED_BY",
			"FCIP_CREATED_ON",
			"FCIP_MODIFIED_BY",
			"FCIP_MODIFIED_ON",
			"FCIP_FLOW_STATUS",
			"FCIP_ACTIVE_STATUS",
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

		$query = "select FCIP_ID from FUS_CONN_IMPL a,FUS_DEMO_IMPL_PSTN b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}

}
?>