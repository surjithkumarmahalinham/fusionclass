<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE	       : June 15th, 2011
# DESCRIPTION  : FUS_DEMO_CUSTAPP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_DEMO_CUSTAPP extends DBObject{

	// Declaring the class variables
	public $FCC_ID;
	public $FCI_ID;
	public $FCC_APP_ID;
	public $FCC_IP_DETAIL;
	public $FCC_STATUS;
			

	function FUS_DEMO_CUSTAPP($FCC_ID = null) {

		parent::DBObject("FUS_DEMO_CUSTAPP",array("FCC_ID"));
		$result = array();

		if($FCC_ID != null){
			$this->FCC_ID = $FCC_ID;
			$result = $this->load($this->FCC_ID);
		}	    

		return $result;	    	
	}

		
	    
	function Load($FCC_ID){
		if ($conn_records = $this->LoadByPK(array($FCC_ID))){				 
			$this->SetValuesToMembers($conn_records[0]);
			return true;
		}
		else{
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

		$result = $this->UpdateByPK(array($this->FCC_ID), $valuesArray, $rowsUpdated);	
		if (!$result) return false;	
		$this->Load($this->FCC_ID);

		return $result;
	}
	
	
	function Delete($FCC_ID=null)
	{
		if (null != $FCC_ID)
		{
			$result = $this->DeleteByPK(array($FCC_ID),$rowsDeleted);				
			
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
			$this->fieldsArray = array("FCC_ID","FCI_ID",
						   "FCC_APP_ID",
						   "FCC_IP_DETAIL",
						   "FCC_STATUS"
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