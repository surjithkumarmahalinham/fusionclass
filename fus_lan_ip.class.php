<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : RAM 
# DATE         : 16-09-2020  
# DESCRIPTION  : FUS_LAN_IP 

############################################################################

include_once(ROOTPATH . 'db/oracledbobject.class.php'); 
class FUS_LAN_IP extends DBObject {

 	var $FLP_ID	;
	var $FLP_LAN_IP; 
	var $FCI_ID;
	var $LINK_ID; 
	var $ORDER_NUMBER; 
	var $HEADER_ID; 
	var $FLP_CREATED_BY;               
	var $FLP_CREATED_ON;               	
	var $FLP_UPDATED_BY;               		
	var $FLP_UPDATED_ON;   	
	var $FLP_STATUS; 	 

	function FUS_LAN_IP($FLP_ID = null) {  
	
		parent::DBObject("FUS_LAN_IP", array("FLP_ID"));     
		$result = array();
		if (null != $FLP_ID) {
			$this->FLP_ID = $FLP_ID;
			
			$result = $this->Load($this->FLP_ID);
		}
		return $result; 
		
	} 

	function Load($FLP_ID){ 
		
		if ($loadedcbcusers = $this->LoadByPK(array($FLP_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

	function Insert() {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

	function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FBP_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FIL_ID);

        return $result;
    }

	function UpdateLanIpInfo($FCI_ID=null)  
	{     
	
		$query = "Update FUS_LAN_IP set flp_status = 'N' WHERE FCI_ID='".$FCI_ID."'";			   
		return DB::ExecuteQuery($query);		     
		
	} 
				
	function Delete($FIL_ID = null) {
		
        if (null != $FIL_ID) {
            $result = $this->DeleteByPK(array($FIL_ID), $rowsDeleted);
            if (!$result)
                return false;
            return $result;
        }
		
    }

	function SetValuesToMembers($fieldValuePair) {
	
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
		
    }
	function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
			"FLP_ID",
			"FLP_LAN_IP",
			"FCI_ID",
			"LINK_ID",
			"ORDER_NUMBER",
			"HEADER_ID",
			"FLP_CREATED_BY",
			"FLP_CREATED_ON",
			"FLP_UPDATED_BY",			
			"FLP_UPDATED_ON",
			"FLP_STATUS"			
           );
        }
    }  

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
	function ActiveLanIpDetails($fciID)
	{
		
		$query = "SELECT FLP_LAN_IP FROM FUS_LAN_IP WHERE FCI_ID='".$fciID."' AND FLP_STATUS='Y'"; 
		
		return DB::ExecuteQuery($query);

	}	
} 