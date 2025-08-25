<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 22-NOV-2011
# DESCRIPTION  : FUS_HOSTING_SL_MATRIX CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_HOSTING_SL_MATRIX extends DBObject
{


	var $FHSM_ID;
	var $FHSM_CITY_ID;
	var $FHSM_CITY_NAME;
	var $FHSM_NETWORK;
	var $FHSM_POWER;
	var $FHSM_HVAC;
	var $FHSM_REMOTE;
	var $FHSM_SMART;
	var $FHSM_SEATING;
	var $FHSM_IP;
	var $FHSM_BACKUP;
	var $FHSM_OFF_SITE;
	var $FHSM_2ND_COPY;
	var $FHSM_TAPE;
	var $FHSM_SERVER_LOAD;
	var $FHSM_MANAGED_FIREWALL;
	var $FHSM_DOMAIN;
	var $FHSM_MAIL_RELAY;
	var $FHSM_WEB_SERVER_LOG;
	var $FHSM_PERFORMANCE;
	var $FHSM_CREATED_BY;
	var $FHSM_CREATED_ON;
	var $FHSM_MODIFIED_BY;
	var $FHSM_MODIFIED_ON;
	var $FHSM_STATUS;
	var	$FHSM_OFF_SITE1;


	function FUS_HOSTING_SL_MATRIX($FHSM_ID=null)
	{
		parent::DBObject("FUS_HOSTING_SL_MATRIX", array("FHSM_ID"));

		if (null != $FHSM_ID)
		{
			$this->FHSM_ID = $FHSM_ID;
			$result = $this->Load($this->FHSM_ID);
		}

		return $result;
	}

	function Load($FHSM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FHSM_ID)))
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

		$result = $this->UpdateByPK(array($this->FHSM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FHSM_ID);

		return $result;
	}


	function Delete($FHSM_ID=null)
	{
		if (null != $FHSM_ID)
		{
			$result = $this->DeleteByPK(array($FHSM_ID),$rowsDeleted);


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
				"FHSM_ID",
				"FHSM_CITY_ID",
				"FHSM_CITY_NAME",
				"FHSM_NETWORK",
				"FHSM_POWER",
				"FHSM_HVAC",
				"FHSM_REMOTE",
				"FHSM_SMART",
				"FHSM_SEATING",
				"FHSM_IP",
				"FHSM_BACKUP",
				"FHSM_OFF_SITE",
				"FHSM_2ND_COPY",
				"FHSM_TAPE",
				"FHSM_SERVER_LOAD",
				"FHSM_MANAGED_FIREWALL",
				"FHSM_DOMAIN",
				"FHSM_MAIL_RELAY",
				"FHSM_WEB_SERVER_LOG",
				"FHSM_CREATED_BY",
				"FHSM_CREATED_ON",
				"FHSM_MODIFIED_BY",
				"FHSM_DOMAIN",
				"FHSM_MODIFIED_ON",
				"FHSM_OFF_SITE1",
				"FHSM_STATUS"
			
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

	function cityName($val){	
		$query="select * from FUS_HOSTING_SL_MATRIX where FHSM_CITY_ID=".$val;
		$viewName =  DB::ExecuteQuery($query);
		//print_pre($viewName);exit;
		return $viewName;
	}
	
}
?>