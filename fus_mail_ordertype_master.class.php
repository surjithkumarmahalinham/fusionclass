<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : JUNE - 17TH 2009
# DESCRIPTION  : FUS_MAIL_ORDERTYPE_MASTER CLASS
############################################################################ 
  	 
include_once(ROOTPATH."db/oracledbobject.class.php");
 
class FUS_MAIL_ORDERTYPE_MASTER extends DBObject
{
	
	 
	 
	 var $FMOM_ID;
     var $FMOM_NAME;
     var $FMOM_CREATEDBY; 
     var $FMOM_CREATEDON;
     var $FMOM_MODIFIEDBY;
     var $FMOM_MODIFIEDON;
     var $FMOM_STATUS;
      
     

	function FUS_MAIL_ORDERTYPE_MASTER($FMOM_ID=null)
	{
		
		 
		parent::DBObject("FUS_MAIL_ORDERTYPE_MASTER", array("FMOM_ID"));
		
		if (null != $FMOM_ID)
		{
			$this->FMOM_ID = $FMOM_ID;
			$result = $this->Load($this->FMOM_ID);
			 
		}

		return $result;
	}

	function Load($FMOM_ID)
	{
		 
		if ($loaded_feasibility = $this->LoadByPK(array($FMOM_ID)))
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
		//		$this->FMOM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMOM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMOM_ID);

		return $result;
	}


	function Delete($FMOM_ID=null)
	{
		if (null != $FMOM_ID)
		{
			$result = $this->DeleteByPK(array($FMOM_ID),$rowsDeleted);
			
			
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
			$this->fieldsArray = array(	"FMOM_ID",
									    "FMOM_NAME",
									    "FMOM_CREATEDBY", 
									    "FMOM_CREATEDON",
									    "FMOM_MODIFIEDBY",
									    "FMOM_MODIFIEDON",
									    "FMOM_STATUS");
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