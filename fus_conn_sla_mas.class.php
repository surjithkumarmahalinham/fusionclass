<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Connectivity Post-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *	 File used to store the SLA Master details.
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27th Oct 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class FUS_CONN_SLA_MAS extends DBObject{

		// Declaring the class variables

		var $FCSM_ID;
		var $FCSM_SLA_TYPE;
		var $FCSM_LINK_UTIL;
		var $FCSM_AVAIL;
		var $FCSM_CE_ROUTCPU;
		var $FCSM_CE_ROUTMEM;
		var $FCSM_SIFY_BKGRID;
		var $FCSM_COS_REP;
		var $FCSM_CECE_JIT;
		var $FCSM_CECE_PACKLOSS1;
		var $FCSM_CECE_LATENCY;
		var $FCSM_POP;
		var $FCSM_STATUS;
		var $FCI_ID;

		/*
		 *  Constructor for Connectivity SLA Master
		 */

		function FUS_CONN_SLA_MAS($FCI_ID = null) {
	    	
	    	parent::DBObject("FUS_CONN_SLA_MAS",array("FCI_ID"));
	    	$result = array();
	    	
	    	if($FCI_ID != null){
	    		$this->FCI_ID = $FCI_ID;
	    		$result = $this->load($this->FCI_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the Connectivity SLA Master Details based on the FCI_ID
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
	
		function UpdateSlaAttrInfo($FCI_ID=null) {     
			
			$query = "Update FUS_CONN_SLA_MAS set FCSM_STATUS = 'N' WHERE FCI_ID='".$FCI_ID."'";
			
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
				$this->fieldsArray = array(	"FCSM_ID",
											"FCSM_SLA_TYPE",
											"FCSM_LINK_UTIL",
											"FCSM_AVAIL",
											"FCSM_CE_ROUTCPU",
											"FCSM_CE_ROUTMEM",
											"FCSM_SIFY_BKGRID",
											"FCSM_COS_REP",
											"FCSM_CECE_JIT",
											"FCSM_CECE_PACKLOSS1",
											"FCSM_CECE_LATENCY",
											"FCSM_POP",
											"FCSM_STATUS",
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