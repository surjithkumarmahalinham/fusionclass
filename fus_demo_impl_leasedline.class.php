<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_LEASEDLINE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_LEASEDLINE extends DBObject
{
	public $FCIL_ID;
	public $FCIL_PRO_NAME;
	public $FCIL_POP_NAME;
	public $FCIL_TIME_SLOT;
	public $FCIL_POP_CLASS;
	public $FCIL_MODEM_SERIAL;
	public $FCIL_TER_PEIP;
	public $FCIL_MODEM_MAKE;
	public $FCIL_TERPE_INTERFACE;
	public $FCIL_MODEM_OWN;
	public $FCIL_REMARKS;
	public $FCIL_CREATED_BY;
	public $FCIL_CREATED_ON;
	public $FCIL_MODIFIED_BY;
	public $FCIL_MODIFIED_ON;
	public $FCIL_FLOW_STATUS;
	public $FCIL_ACTIVE_STATUS;
	public $FCIL_INTER_TYPE;
	public $FCIL_COMM_DATE;
	public $FCIL_CIR_ID;
	public $FCIL_BSO_NAME;
	public $FCIL_BSO_BANDWIDTH;
	public $FCIL_BSO_BANDWIDTH_TYPE;
	public $FCI_ID;

	function FUS_DEMO_IMPL_LEASEDLINE($FCIL_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_LEASEDLINE", array("FCIL_ID"));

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
			//print_pre($loadedcbcusers);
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
	{ //print_pre($fieldValuePair);
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}


	function SetAllTableFields()
	{ //echo $this->fieldsArray."<==cc";
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array("FCIL_ID",
			"FCIL_PRO_NAME",
			"FCIL_POP_NAME",
			"FCIL_TIME_SLOT",
			"FCIL_POP_CLASS",
			"FCIL_MODEM_SERIAL",
			"FCIL_TER_PEIP",
			"FCIL_MODEM_MAKE",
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
			"FCIL_COMM_DATE",
			"FCIL_CIR_ID",
			"FCIL_BSO_NAME",
			"FCIL_BSO_BANDWIDTH",
			"FCIL_BSO_BANDWIDTH_TYPE",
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
	/* function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;

		$query = "select FCIL_ID from FUS_DEMO_IMPL a,FUS_DEMO_IMPL_LEASEDLINE b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	} */


}
?>