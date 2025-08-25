<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE	       : June 15th, 2011
# DESCRIPTION  : FUS_DEMO_BGP CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_DEMO_BGP extends DBObject{

	// Declaring the class variables
	
	public $FCB_ID;
	public $FCI_ID;
	public $FCB_AS_NO; 
	public $FCB_IP_PREFIX;  
	public $FCB_ROUT_OBJ_CREATED; 
	public $FCB_HOMING_SEL; 
	public $FCB_SPEC_ISP; 
	public $FCB_PREFERENCE; 
	public $FCB_ROUT_INFO_REQ; 
	public $FCB_PARTIAL; 
	public $FCB_DIAMOND_CAT; 
	public $FCB_SPECIAL_REQMENT; 
	public $FCB_STATUS;
	public $FCB_NO_OF_PEERS; 

		

	function FUS_DEMO_BGP($FCB_ID = null) {

		parent::DBObject("FUS_DEMO_BGP",array("FCB_ID"));
		$result = array();

		if($FCB_ID != null){
			$this->FCB_ID = $FCB_ID;
			$result = $this->load($this->FCB_ID);
		}	    	
		return $result;	    	
	}

		
	    
	function Load($FCB_ID){

		if ($conn_records = $this->LoadByPK(array($FCB_ID))){				 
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

		$result = $this->UpdateByPK(array($this->FCB_ID), $valuesArray, $rowsUpdated);	
		if (!$result) return false;	
		$this->Load($this->FCB_ID);

		return $result;
	}
	
	
	function Delete($FCB_ID=null)
	{
		if (null != $FCB_ID)
		{
			$result = $this->DeleteByPK(array($FCB_ID),$rowsDeleted);				
			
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
			$this->fieldsArray = array(	"FCB_ID",
										"FCI_ID",
										"FCB_AS_NO",
										"FCB_IP_PREFIX",
										"FCB_ROUT_OBJ_CREATED",
										"FCB_HOMING_SEL",
										"FCB_SPEC_ISP",
										"FCB_PREFERENCE",
										"FCB_ROUT_INFO_REQ",
										"FCB_PARTIAL",
										"FCB_DIAMOND_CAT",
										"FCB_SPECIAL_REQMENT",
										"FCB_STATUS",
										"FCB_NO_OF_PEERS");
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