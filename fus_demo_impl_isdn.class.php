<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_ISDN CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_ISDN extends DBObject
{
	public $FCII_ID;
	public $FCII_L2TP;
	public $FCII_LNS_IP;
	public $FCII_HYPER_IP;
	public $FCII_DIAL_IP;
	public $FCII_DIAL_PASS;
	public $FCII_FRAMED_IP;
	public $FCII_REMARKS;
	public $FCII_CREATED_BY;
	public $FCII_CREATED_ON;
	public $FCII_MODIFIED_BY;
	public $FCII_MODIFIED_ON;
	public $FCII_FLOW_STATUS;
	public $FCII_ACTIVE_STATUS;
	public $FCI_ID;


	function FUS_DEMO_IMPL_ISDN($FCII_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_ISDN", array("FCII_ID"));

		if (null != $FCII_ID)
		{
			$this->FCII_ID = $FCII_ID;
			$result = $this->Load($this->FCII_ID);
		}

		return $result;
	}

	function Load($FCII_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCII_ID)))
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
		//		$this->FCII_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCII_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCII_ID);

		return $result;
	}


	function Delete($FCII_ID=null)
	{
		if (null != $FCII_ID)
		{
			$result = $this->DeleteByPK(array($FCII_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCII_ID",
			"FCII_L2TP",
			"FCII_LNS_IP",
			"FCII_HYPER_IP",
			"FCII_DIAL_IP",
			"FCII_DIAL_PASS",
			"FCII_FRAMED_IP",
			"FCII_REMARKS",
			"FCII_CREATED_BY",
			"FCII_CREATED_ON",
			"FCII_MODIFIED_BY",
			"FCII_MODIFIED_ON",
			"FCII_FLOW_STATUS",
			"FCII_ACTIVE_STATUS",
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

		$query = "select FCII_ID from FUS_CONN_IMPL a,FUS_DEMO_IMPL_ISDN b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>