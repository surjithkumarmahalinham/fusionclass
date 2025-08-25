<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Incoming Relay Service(IRS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the IRS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the IRS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderIrs extends DBObject{

		// Declaring the class variables

			var $FMIR_ID;
			var $FMIR_FMR_ID;
			var $FMIR_DOMAIN_NAME;
			var $FMIR_CUST_ROUTINGMAIL;
			var $FMIR_REACHABILITY;
			var $FMIR_USERLIST_UPLOAD;
			var $FMIR_REMARK;
			var $FMIR_CREATEDBY;
			var $FMIR_CREATEDON;
			var $FMIR_MODIFIEDBY;
			var $FMIR_MODIFIEDON;
			
		/*
		 *  Constructor for Mailing PRE ORDER - IRS part class
		 */

		function MailingPreOrderIrs($FMIR_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_INCOMING_RELAY",array("FMIR_ID"));
	    	$result = array();
	    	
	    	if($FMIR_ID != null){
	    		$this->FMIR_ID = $FMIR_ID;
	    		$result = $this->load($this->FMIR_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : FMHB_ID
		 */
	    
	    function Load($FMIR_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMIR_ID))){				 
				$this->SetValuesToMembers($mail_records[0]);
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
	
			$result = $this->UpdateByPK(array($this->FMIR_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMIR_ID);
	
			return $result;
		}
	
	
		function Delete($FMIR_ID=null)
		{
			if (null != $FMIR_ID)
			{
				$result = $this->DeleteByPK(array($FMIR_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array("FMIR_ID",
											"FMIR_FMR_ID",
											"FMIR_DOMAIN_NAME",
											"FMIR_CUST_ROUTINGMAIL",
											"FMIR_REACHABILITY",
											"FMIR_USERLIST_UPLOAD",
											"FMIR_REMARK",
											"FMIR_CREATEDBY",
											"FMIR_CREATEDON",
											"FMIR_MODIFIEDBY",
											"FMIR_MODIFIEDON");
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