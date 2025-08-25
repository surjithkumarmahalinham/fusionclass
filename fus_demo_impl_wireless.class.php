<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_WIRELESS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_WIRELESS extends DBObject
{


	public $FCIW_ID;
	public $FCIW_SU_MOUNT_TYPE ;
	public $FCIW_POP_NAME;
	public $FCIW_SU_IP;
	public $FCIW_POP_CLASS;
	public $FCIW_SUSERIAL_NUM;
	public $FCIW_AP_IP;
	public $FCIW_SU_MODEL;
	public $FCIW_SWITCH_IP;
	public $FCIW_TOWER_HEIGHT;
	public $FCIW_CABLE_LENGTH;
	public $FCIW_AERIAL_DISTANCE;
	public $FCIW_LAT_CO;
	public $FCIW_BUILDING_HEIGHT;
	public $FCIW_LNG_CO;
	public $FCIW_BSTN_NAME;
	public $FCIW_CONN_NOC;
	public $FCIW_BSTN_IP;
	public $FCIW_WIRELESS_MODE;
	public $FCIW_BUILDING_COM;
	public $FCIW_SU_IR;
	public $FCIW_SUIR_FNAME;
	public $FCIW_REMARKS;
	public $FCIW_ACTIVE_STATUS;
	public $FCIW_CREATED_BY;
	public $FCIW_CREATED_ON;
	public $FCIW_MODIFIED_BY;
	public $FCIW_MODIFIED_ON;
	public $FCIW_FLOW_STATUS;
	public $FCIW_AP_SWITCH_PORT;
	public $FCIW_SWITCH_PORT_NO;
	public $FCIW_SWITCH_PORT_IP;
	public $FCIW_L2PATH;
	public $FCIW_TOWER_DEPLOY;
	public $FCIW_BUILDING_MONTHS;
	public $FCIW_FIBER_LENGTH;  
	public $FCIW_BANDWIDTH_CONF;
	public $FCIW_EARTH_READ; 
	public $FCIW_UPS_AVAIL; 
	public $FCI_ID;



	function FUS_DEMO_IMPL_WIRELESS($FCIW_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_WIRELESS", array("FCIW_ID"));

		if (null != $FCIW_ID)
		{
			$this->FCIW_ID = $FCIW_ID;
			$result = $this->Load($this->FCIW_ID);
		}

		return $result;
	}

	function Load($FCIW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIW_ID)))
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
		//		$this->FCIW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIW_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIW_ID);

		return $result;
	}


	function Delete($FCIW_ID=null)
	{
		if (null != $FCIW_ID)
		{
			$result = $this->DeleteByPK(array($FCIW_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIW_ID",
			"FCIW_SU_MOUNT_TYPE",
			"FCIW_POP_NAME",
			"FCIW_SU_IP",
			"FCIW_POP_CLASS",
			"FCIW_SUSERIAL_NUM",
			"FCIW_AP_IP",
			"FCIW_SU_MODEL",
			"FCIW_SWITCH_IP",
			"FCIW_TOWER_HEIGHT",
			"FCIW_CABLE_LENGTH",
			"FCIW_AERIAL_DISTANCE",
			"FCIW_LAT_CO",
			"FCIW_BUILDING_HEIGHT",
			"FCIW_LNG_CO",
			"FCIW_BSTN_NAME",
			"FCIW_CONN_NOC",
			"FCIW_BSTN_IP",
			"FCIW_WIRELESS_MODE",
			"FCIW_BUILDING_COM",
			"FCIW_SU_IR",
			"FCIW_SUIR_FNAME",
			"FCIW_REMARKS",
			"FCIW_ACTIVE_STATUS",
			"FCIW_CREATED_BY",
			"FCIW_CREATED_ON",
			"FCIW_MODIFIED_BY",
			"FCIW_MODIFIED_ON",
			"FCIW_FLOW_STATUS",
			"FCIW_AP_SWITCH_PORT",  
			"FCIW_SWITCH_PORT_NO", 
			"FCIW_SWITCH_PORT_IP", 
			"FCIW_L2PATH",
			"FCIW_TOWER_DEPLOY",
			"FCIW_BUILDING_MONTHS",
			"FCIW_FIBER_LENGTH",
			"FCIW_BANDWIDTH_CONF",
			"FCIW_EARTH_READ",
			"FCIW_UPS_AVAIL",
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

	function LoadByFciwId($fciw_id= null)
	{

		if (null == $fciw_id) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " fciw_id = '".$fciw_id."'";

		return DB::ExecuteQuery($query);
	}

	function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;

		$query = "select FCIW_ID from FUS_CONN_IMPL a,FUS_DEMO_IMPL_WIRELESS b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>