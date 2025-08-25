<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : JUNE - 17TH 2009
# DESCRIPTION  : FUS_MAIL_DNS_MASTER CLASS
############################################################################ 
  	 
include_once(ROOTPATH."db/oracledbobject.class.php");
 
class FUS_MAIL_DNS_MASTER extends DBObject
{
	

	 var $FMDM_ID;
     var $FMDM_RECORD_TYPE;
     var $FMDM_RECORD_IP;
     var $FMDM_RECORD_NAME;
     var $FMDM_FMR_ID;
     var $FMDM_FMDM_ID;
     var $FMDM_CREATEDBY;
     var $FMDM_CREATEDON;
     var $FMDM_MODIFIEDBY;
     var $FMDM_MODIFIEDON;
     var $FMDM_STATUS;
	 
	 
      
     

	function FUS_MAIL_DNS_MASTER($FMDM_ID=null)
	{
		
		 
		parent::DBObject("FUS_MAIL_DNS_MASTER", array("FMDM_ID"));
		
		if (null != $FMDM_ID)
		{
			$this->FMDM_ID = $FMDM_ID;
			$result = $this->Load($this->FMDM_ID);
			 
		}

		return $result;
	}

	function Load($FMDM_ID)
	{
		 
		if ($loaded_feasibility = $this->LoadByPK(array($FMDM_ID)))
		{
			 
			$this->SetValuesToMembers($loaded_feasibility[0]);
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
		//		$this->FMDM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMDM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMDM_ID);

		return $result;
	}


	function Delete($FMDM_ID=null)
	{
		if (null != $FMDM_ID)
		{
			$result = $this->DeleteByPK(array($FMDM_ID),$rowsDeleted);
			
			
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
			$this->fieldsArray = array(	 "FMDM_ID",
									     "FMDM_RECORD_TYPE",
									     "FMDM_RECORD_IP",
									     "FMDM_RECORD_NAME",
									     "FMDM_FMR_ID",
									     "FMDM_FMDM_ID",
									     "FMDM_CREATEDBY",
									     "FMDM_CREATEDON",
									     "FMDM_MODIFIEDBY",
									     "FMDM_MODIFIEDON",
									     "FMDM_STATUS");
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