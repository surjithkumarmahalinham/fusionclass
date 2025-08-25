<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA
# DATE		   : 10-10-12
# DESCRIPTION  : FUS DOP USER
############################################################################

	class FUS_DOP_USER extends DBObject{

		// Declaring the class variables

		var $FDU_ID;
		var $FDU_USERNAME;
		var $FDU_CREATED_BY;
		var $FDU_CREATED_ON;
		var $FDU_MODIFIED_BY;
		var $FDU_MODIFIED_ON;
		var $FDU_ACTIVE_STATUS;
		var $FDU_CIRCLE;		

		function FUS_DOP_USER($FDU_ID = null) {
	    	
	    	parent::DBObject("FUS_DOP_USER",array("FDU_ID"));
	    	$result = array();
	    	
	    	if($FDU_ID != null){
	    		$this->FDU_ID = $FDU_ID;
	    		$result = $this->load($this->FDU_ID);
	    	}	    	
	    	return $result;	    	
	    }	
	    
	    function Load($FDU_ID){
	    	
			if ($conn_records = $this->LoadByPK(array($FDU_ID))){				 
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
			
			//echo"<pre>";
			//print_r($this->GetValuesFromFields());
				
			$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);
	
			//		if (!$success)	return false;
			//		$this->FEASIBILITYID = $insertedId;
	
			return $success;
		}

		function Update($valuesArray=null)
		{
			$this->SetAllTableFields();
			if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
	
			$result = $this->UpdateByPK(array($this->FDU_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FDU_ID);
	
			return $result;
		}
	
	
		function Delete($FDU_ID=null)
		{
			if (null != $FDU_ID)
			{
				$result = $this->DeleteByPK(array($FDU_ID),$rowsDeleted);				
				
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
										"FDU_ID",
										"FDU_USERNAME",
										"FDU_CREATED_BY",
										"FDU_CREATED_ON",
										"FDU_MODIFIED_BY",
										"FDU_MODIFIED_ON",
										"FDU_ACTIVE_STATUS",
										"FDU_CIRCLE"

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

		function checkDOPUser($user, $DBuser, $circle, $ID, $act){			
			if($DBuser == $user){
				return 0;
			}else{
				$qry = "SELECT COUNT(1) AS cnt FROM FUS_DOP_USER WHERE FDU_ACTIVE_STATUS = 'Y' AND UPPER(FDU_USERNAME)='".strtoupper($user)."'";
				$res = DB::ExecuteQuery($qry);
				return $res[0]['CNT'];
			}
		}

	}
?>