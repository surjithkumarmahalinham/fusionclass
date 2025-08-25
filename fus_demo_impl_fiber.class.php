<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_FIBER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_FIBER extends DBObject
{

	public $FCIF_ID;
	public $FCIF_PROVIDER;
	public $FCIF_POP_NAME;
	public $FCIF_LL_TERMINATION;
	public $FCIF_POP_CLASS;
	public $FCIF_REMARKS;
	public $FCIF_CREATED_BY;
	public $FCIF_CREATED_ON;
	public $FCIF_MODIFIED_BY;
	public $FCIF_MODIFIED_ON;
	public $FCIF_FLOW_STATUS;
	public $FCIF_ACTIVE_STATUS;
	public $FCIF_BSTN_NAME;
	public $FCIF_TER_SWITCHIP_BSTN;
	public $FCIF_TER_SWITCHIP_POP;
	public $FCIF_TER_SWITCHPORT_BSTN;
	public $FCIF_TER_SWITCHPORT_POP;
	public $FCI_ID;


	function FUS_DEMO_IMPL_FIBER($FCIF_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_FIBER", array("FCIF_ID"));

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

		$query = "select FCIF_ID from FUS_CONN_IMPL a,FUS_DEMO_IMPL_FIBER b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>