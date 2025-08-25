<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : MARCH 14 2013
# DESCRIPTION  : FUS_MAIL_CONFIG
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MAIL_CONFIG extends DBObject
{
	/**
		 * Primary id of this class		
	*/
	var $FMC_ID;
	/**
		 * Name of the Item		
	*/
	var $FMC_GROUP_NAME;
	var $FMC_MAILS;
	var $FMC_MODULE_NAME;

	/**
		 * Name of the modified
	*/
	var $FMC_MODIFIED_BY;
	/**
		 * Date of the modified
	*/
	var $FMC_MODIFIED_ON;
	/**
		 * To maintain the status for which is active or not
		 * @param Y				- Item is Active
		 * @param N				- Item is In-Active		 
	*/
	var $FMC_ACTIVE_STATUS;		
	

	function FUS_MAIL_CONFIG($FMC_ID=null)
	{
		parent::DBObject("FUS_MAIL_CONFIG", array("FMC_ID"));

		if (null != $FMC_ID)
		{
			$this->FMC_ID = $FMC_ID;
			$result = $this->Load($this->FMC_ID);
		}

		return $result;
	}

	function Load($FMC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMC_ID);

		return $result;
	}
	

	function Delete($FMC_ID=null)
	{
		if (null != $FMC_ID)
		{
			$result = $this->DeleteByPK(array($FMC_ID),$rowsDeleted);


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
			"FMC_ID",
			"FMC_GROUP_NAME",
			"FMC_MAILS",
			"FMC_MODULE_NAME",
			"FMC_MODIFIED_BY",
			"FMC_MODIFIED_ON",
			"FMC_ACTIVE_STATUS"
			);
			//$this->fieldsArray = array("FMC_ID","FBE_INV_NO");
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
	
	function LoadByItem($name)	{
		$query="SELECT FMC_ID,FMC_GROUP_NAME, SUBSTR(FMC_MAILS, 1, 50) As FMC_MAILS  FROM FUS_MAIL_CONFIG WHERE FMC_GROUP_NAME LIKE '".$name."%' AND FMC_ACTIVE_STATUS = 'Y' AND FMC_MODULE_NAME = 'PRE-ORDER-IT-SERVICE'"; 
		return DB::ExecuteQuery($query);
	}
	
	function CheckGroupName($name) {
		$query = "select FMC_ID from FUS_MAIL_CONFIG  where FMC_GROUP_NAME ='".$name."' AND FMC_ACTIVE_STATUS = 'Y' AND FMC_MODULE_NAME = 'PRE-ORDER-IT-SERVICE'";
		return DB::ExecuteQuery($query);
	}
	
	function LoadMails($groupName) {
		$query = "select FMC_MAILS from FUS_MAIL_CONFIG  where FMC_GROUP_NAME ='".trim($groupName)."' AND FMC_ACTIVE_STATUS = 'Y' AND FMC_MODULE_NAME = 'PRE-ORDER-IT-SERVICE' ";
		return DB::ExecuteQuery($query);
	}

	
	
}
?>