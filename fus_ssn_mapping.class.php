<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE		   : May 18th, 2011
# DESCRIPTION  : FUS_SSN_MAPPING CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_SSN_MAPPING extends DBObject
{

	var $FSM_ID;
	var $FSM_LINK_ID;
	var $FSM_PARTY_NAME;
	var $FSM_PARTY_NUMBER;
	var $FSM_ACCOUNT_NUMBER;
	var $FSM_ACCOUNT_NAME;
	var $FSM_CUST_ACCOUNT_ID;
	var $FSM_CPE_ATTRIBUTE34;
	var $FSM_ADDRESS;
	var $FSM_OPG_ATTRIBUTE1;
	var $FSM_OPG_ATTRIBUTE4;
	var $FSM_OPG_ATTRIBUTE2;
	var $FSM_OPG_ATTRIBUTE3;
	var $FSM_CITY;
	var $FSM_STATE;
	var $FSM_ERP_ID;
	var $FSM_DID;
	var $FSM_MID;
	var $FSM_NID;
	var $FSM_IID;
	var $FSM_SID;
	var $FSM_DESCR;
	var $FSM_CMPYID;
	var $FSM_CLIENTID;
	var $FSM_CLIENTNAME;
	var $FSM_IP;
	var $FSM_LOCID;
	var $FSM_STATUS;       
	var $FSM_CREATED_BY;     
	var $FSM_CREATED_ON;    
	var $FSM_MODIFIED_BY;   
	var $FSM_MODIFIED_ON;
	var $FSM_FLAG;

	function FUS_SSN_MAPPING($FSM_ID=null)
	{
		parent::DBObject("FUS_SSN_MAPPING", array("FSM_ID"));

		if (null != $FSM_ID)
		{
			$this->FSM_ID = $FSM_ID;
			$result = $this->Load($this->FSM_ID);
		}

		return $result;
	}

	function Load($FSM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSM_ID)))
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


		if (!$success)	return false;

		$this->FSM_ID = $insertedId;
		return $success;
	}

	
	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FSM_ID), $valuesArray, $rowsUpdated);
		
		if (!$result) return false;

		$this->Load($this->FSM_ID);

		return $result;
	}


	function Delete($FSM_ID=null)
	{
		if (null != $FSM_ID)
		{
			$result = $this->DeleteByPK(array($FSM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FSM_ID",
			 "FSM_LINK_ID",
			 "FSM_PARTY_NAME",
			 "FSM_PARTY_NUMBER",
			 "FSM_ACCOUNT_NUMBER",
			 "FSM_ACCOUNT_NAME",
			 "FSM_CUST_ACCOUNT_ID",
			 "FSM_CPE_ATTRIBUTE34",
			 "FSM_ADDRESS",
			 "FSM_OPG_ATTRIBUTE1",
			 "FSM_OPG_ATTRIBUTE4",
			 "FSM_OPG_ATTRIBUTE2",
			 "FSM_OPG_ATTRIBUTE3",
			 "FSM_CITY",
			 "FSM_STATE",
			 "FSM_ERP_ID",
			 "FSM_DID",
			 "FSM_MID",
			 "FSM_NID",
			 "FSM_IID",
			 "FSM_SID",
			 "FSM_DESCR",
			 "FSM_CMPYID",
			 "FSM_CLIENTID",
			 "FSM_CLIENTNAME",
			 "FSM_IP",
			 "FSM_LOCID",
			 "FSM_STATUS",       
			 "FSM_CREATED_BY",     
			 "FSM_CREATED_ON",    
			 "FSM_MODIFIED_BY", 
			 "FSM_FLAG",
			 "FSM_MODIFIED_ON" 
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