<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Premium Anti Spam Service(PASS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the PASS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the PASS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderPass extends DBObject{

		// Declaring the class variables

		  var $FMPAS_ID;
		  var $FMPAS_FMR_ID;
		  var $FMPAS_DOMAIN_NAME;
		  var $FMPAS_REACHABILITY;
		  var $FMPAS_ANTISPAM_TYPE;
		  var $FMPAS_AS_USERID_BASIC;
		  var $FMPAS_AS_USERID_PREM;
		  var $FMPAS_AS_USERID_BASIC_OPT;
		  var $FMPAS_AS_USERID_PREM_OPT;
		  var $FMPAS_USERLIST_UPLOAD;
		  var $FMPAS_REMARK;
		  var $FMPAS_CREATEDBY;
		  var $FMPAS_CREATEDON;
		  var $FMPAS_MODIFIEDBY;
		  var $FMPAS_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - PASS part class
		 */

		function MailingPreOrderPass($FMPAS_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_PREM_ANTI",array("FMPAS_ID"));
	    	$result = array();
	    	
	    	if($FMPAS_ID != null){
	    		$this->FMPAS_ID = $FMPAS_ID;
	    		$result = $this->load($this->FMPAS_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMPAS_ID
		 */
	    
	    function Load($FMPAS_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMPAS_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMPAS_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FMPAS_ID);
	
			return $result;
		}
	
	
		function Delete($FMPAS_ID=null)
		{
			if (null != $FMPAS_ID)
			{
				$result = $this->DeleteByPK(array($FMPAS_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMPAS_ID",
											  "FMPAS_FMR_ID",
											  "FMPAS_DOMAIN_NAME",
											  "FMPAS_REACHABILITY",
											  "FMPAS_ANTISPAM_TYPE",
											  "FMPAS_AS_USERID_BASIC",
											  "FMPAS_AS_USERID_PREM",
											  "FMPAS_AS_USERID_BASIC_OPT",
											  "FMPAS_AS_USERID_PREM_OPT",
											  "FMPAS_USERLIST_UPLOAD",
											  "FMPAS_REMARK",
											  "FMPAS_CREATEDBY",
											  "FMPAS_CREATEDON",
											  "FMPAS_MODIFIEDBY",
											  "FMPAS_MODIFIEDON");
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