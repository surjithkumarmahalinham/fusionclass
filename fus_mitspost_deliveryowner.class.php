<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : RATHIKA J
# DATE	       : 02-DEC-2013
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_DELIVERYOWNER extends DBObject
{
		   
	var $FMD_ID;
	var $FMD_ORDER_NO;
	var $FMD_HEADER_ID;
	var $FMD_QUOTE_NUMBER;
	var $FMD_CUSTOMER_NO;
	var $FMD_CUSTOMER_NAME;
	
	var $FMD_ACTIVITY;
	var $FMD_FMS_ID;
	var $FMD_BOOKED_DATE;
	var $FMD_HOSTING_LOCATION;
	var $FMD_CITY;
	var $FMD_DELIVERY_OWNER;
	
	var $FMD_ORDER_STATUS;
	var $FMD_ACTIVE_STATUS;
	var $FMD_CREATED_BY;
	var $FMD_CREATED_DATE;
	var $FMD_MODIFIED_BY;
	var $FMD_MODIFIED_DATE;
	var $FMD_SALE_PERSON_NAME;
        var $FMD_DELIVERY_OWNER_NAME;
	
	

	function FUS_MITSPOST_DELIVERYOWNER($FMD_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_DELIVERYOWNER", array("FMD_ID"));

		if (null != $FMD_ID)
		{
			$this->FMD_ID = $FMD_ID;
			$result = $this->Load($this->FMD_ID);
		}

		return $result;
	}

	function Load($FMD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMD_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMD_ID);

		return $result;
	}


	function Delete($FMD_ID=null)
	{
		if (null != $FMD_ID)
		{
			$result = $this->DeleteByPK(array($FMD_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = trim($value);
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
			
			"FMD_ID",
			"FMD_ORDER_NO",
			"FMD_HEADER_ID",
			"FMD_QUOTE_NUMBER",
			"FMD_CUSTOMER_NO",
			"FMD_CUSTOMER_NAME",
			"FMD_ACTIVITY",
			"FMD_FMS_ID",
			"FMD_BOOKED_DATE",
			"FMD_HOSTING_LOCATION",
			"FMD_CITY",
			"FMD_DELIVERY_OWNER",
			"FMD_ORDER_STATUS",
			"FMD_ACTIVE_STATUS",
			"FMD_CREATED_BY",
			"FMD_CREATED_DATE",
			"FMD_MODIFIED_BY",
			"FMD_MODIFIED_DATE",
			"FMD_SALE_PERSON_NAME",
                        "FMD_DELIVERY_OWNER_NAME"
				
			);
		}
	}
	
	function findOrder($orderno){
	
		$query = "select * from FUS_MITSPOST_DELIVERYOWNER where FMD_ORDER_NO='".$orderno."'";
		$res = DB::ExecuteQuery($query);
		return $res;
	
	}
	
	function findDeliveryOwner($orderno){
	
		$query = "select FMD_DELIVERY_OWNER,FMD_HOSTING_LOCATION,FMD_SALE_PERSON_NAME from FUS_MITSPOST_DELIVERYOWNER where FMD_ORDER_NO='".$orderno."'";
		$res = DB::ExecuteQuery($query);
		return $res;
	
	}


}
?>
