<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Outgoing Relay Service(ORS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the ORS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the ORS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderOrs extends DBObject{

		// Declaring the class variables

		  var $FMOR_ID;
		  var $FMOR_FMR_ID;
		  var $FMOR_DOMAIN_NAME;
		  var $FMOR_IP_CUST_MAILSENT;
		  var $FMOR_REACHABILITY;
		  var $FMOR_REMARK;
		  var $FMOR_CREATEDBY;
		  var $FMOR_CREATEDON;
		  var $FMOR_MODIFIEDBY;
		  var $FMOR_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - ORS part class
		 */

		function MailingPreOrderOrs($FMOR_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_OUTGOING_RELAY",array("FMOR_ID"));
	    	$result = array();
	    	
	    	if($FMOR_ID != null){
	    		$this->FMOR_ID = $FMOR_ID;
	    		$result = $this->load($this->FMOR_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : FMHB_ID
		 */
	    
	    function Load($FMOR_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMOR_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMOR_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMOR_ID);
	
			return $result;
		}
	
	
		function Delete($FMOR_ID=null)
		{
			if (null != $FMOR_ID)
			{
				$result = $this->DeleteByPK(array($FMOR_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMOR_ID",
											  "FMOR_FMR_ID",
											  "FMOR_DOMAIN_NAME",
											  "FMOR_IP_CUST_MAILSENT",
											  "FMOR_REACHABILITY",
											  "FMOR_REMARK",
											  "FMOR_CREATEDBY",
											  "FMOR_CREATEDON",
											  "FMOR_MODIFIEDBY",
											  "FMOR_MODIFIEDON");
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