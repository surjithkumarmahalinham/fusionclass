<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Connectivity Post-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *	 File used to store the BGP details.
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 23rd Oct 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class FUS_CONN_BGP extends DBObject{

		// Declaring the class variables

		var $FCB_ID;
		var $FCB_AS_NO;
		var $FCB_IP_PREFIX;
		var $FCB_ROUT_OBJ_CREATED;
		var $FCB_HOMING_SEL;
		var $FCB_SPEC_ISP;
		var $FCB_PREFERENCE;
		var $FCB_ROUT_INFO_REQ;
		var $FCB_PARTIAL;
		var $FCB_DIAMOND_CAT;
		var $FCB_SPECIAL_REQMENT;
		var $FCB_STATUS;
		var $FCI_ID;
		var $FCB_NO_OF_PEERS;

		/*
		 *  Constructor for Mailing PRE ORDER - BASS part class
		 */

		function FUS_CONN_BGP($FCI_ID = null) {
	    	
	    	parent::DBObject("FUS_CONN_BGP",array("FCI_ID"));
	    	$result = array();
	    	
	    	if($FCI_ID != null){
	    		$this->FCI_ID = $FCI_ID;
	    		$result = $this->load($this->FCI_ID);
	    	}	    	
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
				$this->fieldsArray = array(	"FCB_ID",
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
											"FCI_ID",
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