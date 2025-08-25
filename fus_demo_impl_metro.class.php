<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_METRO CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_METRO extends DBObject
{
	public $FCIM_ID;
	public $FCIM_TERPE_IP;
	public $FCIM_TER_SWITCHIP;
	public $FCIM_TERPE_INTERFACE;
	public $FCIM_TER_SWITCHPORT;
	public $FCIM_REMARKS;
	public $FCIM_CREATED_BY;
	public $FCIM_CREATED_ON;
	public $FCIM_MODIFIED_BY;
	public $FCIM_MODIFIED_ON;
	public $FCIM_FLOW_STATUS;
	public $FCIM_ACTIVE_STATUS;
	public $FCIM_BSO_NAME;
	public $FCIM_CIRCUIT_ID;
	public $FCI_ID;
	public $FCIM_BSO_BANDWIDTH;
	public $FCIM_BSO_BANDWIDTH_TYPE;
	
	


	function FUS_DEMO_IMPL_METRO($FCIM_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_METRO", array("FCIM_ID"));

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

		$query = "select FCIM_ID from FUS_CONN_IMPL a,FUS_DEMO_IMPL_METRO b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}

	/* function getServiceProvider(){
		
		$sp_sql = "select FSP_ID,FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y'";
		
		return DB::ExecuteQuery($sp_sql);  
	} */

}
?>