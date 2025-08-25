<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Connectivity Post-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *	 File used to store the Other application details.
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 26th Oct 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class FUS_CONN_CUSTAPP extends DBObject{

		// Declaring the class variables

		var $FCC_ID;
		var $FCC_APPID;
		var $FCC_APP_IP;
		var $FCC_STATUS;
		var $FCI_ID;

		/*
		 *  Constructor for Connectivity Customer Application
		 */

		function FUS_CONN_CUSTAPP($FCI_ID = null) {
	    	
	    	parent::DBObject("FUS_CONN_CUSTAPP",array("FCI_ID"));
	    	$result = array();
	    	
	    	if($FCI_ID != null){
	    		$this->FCI_ID = $FCI_ID;
	    		$result = $this->load($this->FCI_ID);
	    	}	    
	    	
/*	    	echo"<pre>outside IF";
	    	print_r($result);
*/	    		
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the Connectivity BGP Details based on the FCI_ID
		 * 
		 * 	Parameter : $FCI_ID
		 */
	    
	    function Load($FCI_ID){
			if ($conn_records = $this->LoadByPK(array($FCI_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FCI_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FCI_ID);
	
			return $result;
		}
		
		function UpdateCustAppInfo($FCI_ID=null) 
		{     
		
			$query = "Update FUS_CONN_CUSTAPP set FCC_STATUS = 'N' WHERE FCI_ID='".$FCI_ID."'";			   
			return DB::ExecuteQuery($query);		 
			
		} 			
	
		function Delete($FCI_ID=null)
		{
			if (null != $FCI_ID)
			{
				$result = $this->DeleteByPK(array($FCI_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(	"FCC_ID",
											"FCC_APPID",
											"FCC_APP_IP",
											"FCC_STATUS",
											"FCI_ID");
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