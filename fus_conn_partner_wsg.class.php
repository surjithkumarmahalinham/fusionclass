<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : FEB 04 2012
# MODULE NAME  : FUS_CONN_PARTNER_WSG CLASS
#########################################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_PARTNER_WSG extends DBObject
{
	var $FCPW_ID;
	var $FCPW_MAST_TYPE;
	var $FCPW_MAST_HEIGHT;
	var $FCPW_BUILDING_HEIGHT;
	var $FCPW_BASE_NAME;
	var $FCPW_AERIAL_DIST;
	var $FCPW_POP_NAME;
	var $FCPW_LONG_DIST;
	var $FCPW_STP_LEN;
	var $FCPW_FIBER_DETAILS;
	var $FCPW_LATTITUDE;
	var $FCPW_LONGITUDE;
	var $FCPW_INT_REMARKS;
	var $FCPW_EXT_REMARKS;
	var $FCPW_TECH_FEA;
	var $FCPW_CAPEX_COST;
	var $FCPW_CREATED_ON;
	var $FCPW_CREATED_BY;
	var $FCPW_MODIFIED_BY;
	var $FCPW_MODIFIED_ON;
	var $FCPW_LM_TYPE;
	var $FCPW_FEA_STATUS;
	var $FCPW_FLOW_STATUS;		
	var $FCPW_NF_REASON;
	var $FCPW_ACTIVE_STATUS;
	var $FCP_ID;
	var $FCPW_DIS_TYPE;
	var $FCPW_AZIMUTH_ANGLE;
	var $FCPW_SECTOR_AVAILABILITY;
	var $FCPW_FEASIBLE_COMPLETE;
	var $FCPW_TOWER_LOCATION;
	var $FCPW_ROOF_CAPABLE;
	var $FCPW_MAST;

	function __construct($FCPW_ID=null)
	{
		parent::DBObject("FUS_CONN_PARTNER_WSG", array("FCPW_ID"));

		if (null != $FCPW_ID)
		{
			$this->FCPW_ID = $FCPW_ID;
			$result = $this->Load($this->FCPW_ID);
		}

		return $result;
	}

	function Load($FCPW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPW_ID)))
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
		//		$this->FCPW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCPW_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPW_ID);

		return $result;
	}


	function Delete($FCPW_ID=null)
	{
		if (null != $FCPW_ID)
		{
			$result = $this->DeleteByPK(array($FCPW_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	
			"FCPW_ID",
			"FCPW_MAST_TYPE",
			"FCPW_MAST_HEIGHT",
			"FCPW_BUILDING_HEIGHT",
			"FCPW_BASE_NAME",
			"FCPW_AERIAL_DIST",
			"FCPW_POP_NAME",
			"FCPW_LONG_DIST",
			"FCPW_STP_LEN",
			"FCPW_FIBER_DETAILS",
			"FCPW_LATTITUDE",
			"FCPW_LONGITUDE",
			"FCPW_INT_REMARKS",
			"FCPW_EXT_REMARKS",
			"FCPW_TECH_FEA",
			"FCPW_CAPEX_COST",
			"FCPW_CREATED_ON",
			"FCPW_CREATED_BY",
			"FCPW_MODIFIED_BY",
			"FCPW_MODIFIED_ON",
			"FCPW_LM_TYPE",	
			"FCPW_FEA_STATUS",
			"FCPW_FLOW_STATUS",			
			"FCPW_NF_REASON",
			"FCPW_ACTIVE_STATUS",
			"FCP_ID",
			"FCPW_DIS_TYPE",
			"FCPW_AZIMUTH_ANGLE",
			"FCPW_SECTOR_AVAILABILITY",
			"FCPW_FEASIBLE_COMPLETE",
			"FCPW_TOWER_LOCATION",
			"FCPW_ROOF_CAPABLE",
			"FCPW_MAST"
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


	function updateFields()
	{
		echo $this->FCPW_ID;
	}
}
?>