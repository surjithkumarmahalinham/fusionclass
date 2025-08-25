<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_WIRELESS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_POTENTIAL_CUSTOMER extends DBObject
{


	var $FPC_ID;
	var $FPC_STATE_ID ;
	var $FPC_STATE_NAME;
	var $FPC_NODE_ID;
	var $FPC_NODE_NAME;
	var $FPC_BASE_ADDRESS;
	var $FPC_LOCATION_TYPE;
	var $FPC_CUSTOMER_NAME;
	var $FPC_CUSTOMER_ADDRESS;
	var $FPC_CONTACT_DETAILS;
	var $FPC_FACILITY_ID;
	var $FPC_CITY;
	var $FPC_HO_LOCATION;
	var $FPC_CREATED_BY;
	var $FPC_CREATED_ON;
	var $FPC_REGION;
	var $FPC_BULK_FILE_NAME;
	var $FPC_BULK_STATUS;
	var $FPC_NO_OF_LOCATION;
	var $FPC_CUSTOMER_TYPE;
        var $FPC_OPPORTUNITY_NO;
	



	function FUS_POTENTIAL_CUSTOMER($FPC_ID=null)
	{
		parent::DBObject("FUS_POTENTIAL_CUSTOMER", array("FPC_ID"));

		if (null != $FPC_ID)
		{
			$this->FPC_ID = $FPC_ID;
			$result = $this->Load($this->FPC_ID);
		}

		return $result;
	}

	function Load($FPC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPC_ID)))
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

		$result = $this->UpdateByPK(array($this->FPC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FPC_ID);

		return $result;
	}


	function Delete($FPC_ID=null)
	{
		if (null != $FPC_ID)
		{
			$result = $this->DeleteByPK(array($FPC_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FPC_ID",
			"FPC_STATE_ID",
			"FPC_STATE_NAME",
			"FPC_NODE_ID",
			"FPC_NODE_NAME",
			"FPC_BASE_ADDRESS",
			"FPC_LOCATION_TYPE",
			"FPC_CUSTOMER_NAME",
			"FPC_CUSTOMER_ADDRESS",
			"FPC_CONTACT_DETAILS",
			"FPC_FACILITY_ID",
			"FPC_CREATED_BY",
			"FPC_CREATED_ON",
			"FPC_REGION",
			"FPC_CITY",
			"FPC_HO_LOCATION",
			"FPC_CUSTOMER_TYPE",
			"FPC_NO_OF_LOCATION",
			"FPC_BULK_FILE_NAME",
			"FPC_BULK_STATUS",
			"FPC_OPPORTUNITY_NO"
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

}
?>