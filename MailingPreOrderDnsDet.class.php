<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for DNS Details part . Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the DNS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the DNS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderDnsDet extends DBObject{

		// Declaring the class variables
		  
		  var $FMDM_ID; 
		  var $FMDM_FMR_ID;
		  var $FMDM_DNS_OWNER;
		  var $FMDM_WANT_TO_SHIFT;
		  var $FMDM_HAVE_CONTACT_DET;
		  var $FMDM_CUST_CHANGE_NS;		  
		  var $FMDM_RECORD_TYPE;
		  var $FMDM_RECORD_IP;
		  var $FMDM_RECORD_NAME; 
		  var $FMDM_CREATEDBY;
		  var $FMDM_CREATEDON;
		  var $FMDM_MODIFIEDBY;
		  var $FMDM_MODIFIEDON;
		  
		/*
		 *  Constructor for Mailing PRE ORDER - M2M part class
		 */

		function MailingPreOrderDnsDet($FMDM_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_DNS_MASTER",array("FMDM_ID"));
	    	$result = array();
	    	
	    	if($FMDM_ID != null){
	    		$this->FMDM_ID = $FMDM_ID;
	    		$result = $this->load($this->FMDM_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMDM_ID
		 */
	    
	    function Load($FMDM_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMDM_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMDM_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FMDM_ID);
	
			return $result;
		}
	
	
		function Delete($FMDM_ID=null)
		{
			if (null != $FMDM_ID)
			{
				$result = $this->DeleteByPK(array($FMDM_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMDM_ID", 
											  "FMDM_FMR_ID",
											  "FMDM_DNS_OWNER",
											  "FMDM_WANT_TO_SHIFT",
											  "FMDM_HAVE_CONTACT_DET",
											  "FMDM_CUST_CHANGE_NS",
											  "FMDM_RECORD_TYPE",
											  "FMDM_RECORD_IP",
											  "FMDM_RECORD_NAME", 
											  "FMDM_CREATEDBY",
											  "FMDM_CREATEDON",
											  "FMDM_MODIFIEDBY",
											  "FMDM_MODIFIEDON");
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