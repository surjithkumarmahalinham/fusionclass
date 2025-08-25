<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Murali.Ravindran
# DATE		   : FRIDAY, April 13 2012
# MODIFIED BY  : M.B.JOHN
# MODIFIED DATE: 05-11-2012
# DESCRIPTION  : FUS_MITS_SERVICE_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
/**
		 * Class related to MITS Service Master
*/
class FUS_MITS_SERVICE_MASTER extends DBObject
{
	/**
		 * Primary id of this class		
	*/
	var $FMSM_ID;
	/**
		 * Name of the Service	
	*/
	var $FMSM_NAME;
	/**
		 * Name of the Service created
	*/
	var $FMSM_CREATED_BY;
	/**
		 * Date of the Service created
	*/
	var $FMSM_CREATED_ON;
	/**
		 * Name of the Service modified	
	*/
	var $FMSM_MODIFIED_BY;
	/**
		 * Date of the Service modified	
	*/
	var $FMSM_MODIFIED_ON;
	/**
		 * To maintain the status for which is active or not
		 * @param Y				- Service is Active
		 * @param N				- Service is In-Active		 
	*/
	var $FMSM_ACTIVE_STATUS;
	

	function FUS_MITS_SERVICE_MASTER($FMSM_ID=null)
	{
		parent::DBObject("FUS_MITS_SERVICE_MASTER", array("FMSM_ID"));

		if (null != $FMSM_ID)
		{
			$this->FMSM_ID = $FMSM_ID;
			$result = $this->Load($this->FMSM_ID);
		}

		return $result;
	}

	function Load($FMSM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMSM_ID)))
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

		$result = $this->UpdateByPK(array($this->FMSM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMSM_ID);

		return $result;
	}


	function Delete($FMSM_ID=null)
	{
		if (null != $FMSM_ID)
		{
			$result = $this->DeleteByPK(array($FMSM_ID),$rowsDeleted);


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
			"FMSM_ID",
			"FMSM_NAME",
			"FMSM_CREATED_BY",
			"FMSM_CREATED_ON",
			"FMSM_MODIFIED_BY",
			"FMSM_MODIFIED_ON",
			"FMSM_ACTIVE_STATUS"
			);

			//$this->fieldsArray = array("FMSM_ID","FBE_INV_NO");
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
	
	function CheckServiceName($name,$action,$FMSM_ID) {
		if($action == 1 ) {
			$query="SELECT FMSM_ID,FMSM_NAME FROM FUS_MITS_SERVICE_MASTER WHERE FMSM_NAME = '".$name."' AND FMSM_ACTIVE_STATUS = 'Y'"; 
			$Res = DB::ExecuteQuery($query);
			if(count($Res) != 0)
			{
				return false;
			}
			else {
				return true;
			}
		}
		else if ($action == 2) {
			$query="SELECT FMSM_ID FROM FUS_MITS_PRODUCT_MAPPING WHERE FMSM_ID = '".$FMSM_ID."' AND FMPM_ACTIVE_STATUS = 'Y'"; 
			$Res = DB::ExecuteQuery($query);
			if(count($Res) == 0) {
				$query="SELECT FMSM_ID,FMSM_NAME FROM FUS_MITS_SERVICE_MASTER WHERE FMSM_NAME = '".$name."' AND FMSM_ACTIVE_STATUS = 'Y'"; 
				$Res = DB::ExecuteQuery($query);
				if(count($Res) == 0)
				{
					return 1;
				}
				else {
					return 2;
				}
			}
			else {
				return 3;
			}
		}
	}
}
?>