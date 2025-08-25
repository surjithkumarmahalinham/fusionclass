<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Bulk Mail Service(BMS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the BMS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the BMS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderBms extends DBObject{

		// Declaring the class variables
  
		  var $FMBMS_ID;
		  var $FMBMS_FMR_ID;
		  var $FMBMS_DOMAIN_NAME;
		  var $FMBMS_BOUNCEBACK_ID_DOMAIN;
		  var $FMBMS_REMARK;
		  var $FMBMS_CREATEDBY;
		  var $FMBMS_CREATEDON;
		  var $FMBMS_MODIFIEDBY;
		  var $FMBMS_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - BMS part class
		 */

		function MailingPreOrderBms($FMBMS_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_BULK_MAIL_SERVICE",array("FMBMS_ID"));
	    	$result = array();
	    	
	    	if($FMBMS_ID != null){
	    		$this->FMBMS_ID = $FMBMS_ID;
	    		$result = $this->load($this->FMBMS_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMBMS_ID
		 */
	    
	    function Load($FMBMS_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMBMS_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMBMS_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FMBMS_ID);
	
			return $result;
		}
	
	
		function Delete($FMBMS_ID=null)
		{
			if (null != $FMBMS_ID)
			{
				$result = $this->DeleteByPK(array($FMBMS_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(	  "FMBMS_ID",
											  "FMBMS_FMR_ID",
											  "FMBMS_DOMAIN_NAME",
											  "FMBMS_BOUNCEBACK_ID_DOMAIN",
											  "FMBMS_REMARK",
											  "FMBMS_CREATEDBY",
											  "FMBMS_CREATEDON",
											  "FMBMS_MODIFIEDBY",
											  "FMBMS_MODIFIEDON");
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