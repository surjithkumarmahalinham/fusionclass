<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE		   : 30-MAR-2012
# DESCRIPTION  : FUS_CONN_CUST_CONTACT CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_CUST_CONTACT extends DBObject
{

	var $FCCC_ID;
	var $FCI_ID;
	var $FCCC_CUST_NAME;
	var $FCCC_CUST_EMAIL;
	var $FCCC_CUST_PHONE;
	var $FCCC_STATUS;
	var $FCCC_CREATED_BY;
	var $FCCC_CREATED_ON;
	

	function FUS_CONN_CUST_CONTACT($FCCC_ID=null)
	{
		parent::DBObject("FUS_CONN_CUST_CONTACT", array("FCCC_ID"));

		if (null != $FCCC_ID)
		{
			$this->FCCC_ID = $FCCC_ID;
			$result = $this->Load($this->FCCC_ID);
		}

		return $result;
	}

	function Load($FCCC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCCC_ID)))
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

	function UpdateContactInfo($FCI_ID=null) 
	{ 
		
		$query = "Update FUS_CONN_CUST_CONTACT set FCCC_STATUS = 'N' WHERE FCI_ID='".$FCI_ID."'"; 
		return DB::ExecuteQuery($query);		
	}            

	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCCC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCCC_ID);

		return $result;
	}


	function Delete($FCCC_ID=null)
	{
		if (null != $FCCC_ID)
		{
			$result = $this->DeleteByPK(array($FCCC_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCCC_ID",	
				"FCI_ID",
				"FCCC_CUST_NAME",
				"FCCC_CUST_EMAIL",
				"FCCC_CUST_PHONE",
				"FCCC_STATUS",
				"FCCC_CREATED_BY",
				"FCCC_CREATED_ON"						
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
	function slectrecordbyfcid($FCI_ID=null)
	{
		$query = "SELECT *  FROM FUS_CONN_CUST_CONTACT WHERE FCI_ID='".$FCI_ID."'";
	
		return DB::ExecuteQuery($query);
	}
	
	
}
?>