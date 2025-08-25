<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_MSFS_USE extends DBObject
{
	  var $FMMU_ID;   		            
	  var $FMMU_SOURCE_IP;          
	  var $FMMU_SOURCE_MASK;        
	  var $FMMU_DESTINATION_IP;     
	  var $FMMU_DESTINATION_MASK;   
	  var $FMMU_PORTS;    	        
	  var $FMMU_PROTOCOL;            
	  var $FMMU_CREATED_BY;         
	  var $FMMU_CREATED_ON;         
	  var $FMMU_MODIFIED_BY;        
	  var $FMMU_MODIFIED_ON;        
	  var $FMMU_ACTIVE_STATUS;   
	  var $FMS_ID;
	  var $FMMU_ITER;
	  var $FMMU_LINK_ID;
	  var $FMMU_FLAG;
	  var $FMI_ORDER_NO;

	function FUS_MITSPOST_MSFS_USE($FMMU_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_MSFS_USE", array("FMMU_ID"));

		if (null != $FMMU_ID)
		{
			$this->FMMU_ID = $FMMU_ID;
			$result = $this->Load($this->FMMU_ID);
		}

		return $result;
	}

	function Load($FMMU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMMU_ID)))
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


		//		if (!$success)	return false;
		//
		//		$this->FMMU_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMMU_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMMU_ID);

		return $result;
	}


	function Delete($FMMU_ID=null)
	{
		if (null != $FMMU_ID)
		{
			$result = $this->DeleteByPK(array($FMMU_ID),$rowsDeleted);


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
			  "FMMU_ID",  				            
			  "FMMU_SOURCE_IP",          
			  "FMMU_SOURCE_MASK",        
			  "FMMU_DESTINATION_IP",     
			  "FMMU_DESTINATION_MASK",   
			  "FMMU_PORTS",    	        
			  "FMMU_PROTOCOL",            
			  "FMMU_CREATED_BY",         
			  "FMMU_CREATED_ON",         
			  "FMMU_MODIFIED_BY",        
			  "FMMU_MODIFIED_ON",        
			  "FMMU_ACTIVE_STATUS",    			
			  "FMS_ID",
			  "FMMU_ITER",
			  "FMMU_LINK_ID",
			  "FMMU_FLAG",
			  "FMI_ORDER_NO"
			);

			//$this->fieldsArray = array("FMMU_ID","FBE_INV_NO");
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

	/*function fetchMsfsInfo(){
	}*/
	
}
?>