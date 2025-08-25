<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Basic Anti-Spam Service(BASS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the BASS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the BASS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderBass extends DBObject{

		// Declaring the class variables

		  var $FMBAS_ID;
		  var $FMBAS_FMR_ID;
		  var $FMBAS_DOMAIN_NAME;
		  var $FMBAS_REACHABILITY;
		  var $FMBAS_ANTISPAM_TYPE;
		  var $FMBAS_AS_USERID_BASIC;
		  var $FMBAS_AS_USERID_PREM;
		  var $FMBAS_AS_USERID_BASIC_OPT;
		  var $FMBAS_AS_USERID_PREM_OPT;
		  var $FMBAS_USERLIST_UPLOAD;
		  var $FMBAS_REMARK;
		  var $FMBAS_CREATEDBY;
		  var $FMBAS_CREATEDON;
		  var $FMBAS_MODIFIEDBY;
		  var $FMBAS_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - BASS part class
		 */

		function MailingPreOrderBass($FMBAS_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_BASIC_ANTI_SPAM",array("FMBAS_ID"));
	    	$result = array();
	    	
	    	if($FMBAS_ID != null){
	    		$this->FMBAS_ID = $FMBAS_ID;
	    		$result = $this->load($this->FMBAS_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMBAS_ID
		 */
	    
	    function Load($FMBAS_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMBAS_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMBAS_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FMBAS_ID);
	
			return $result;
		}
	
	
		function Delete($FMBAS_ID=null)
		{
			if (null != $FMBAS_ID)
			{
				$result = $this->DeleteByPK(array($FMBAS_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMBAS_ID",
											  "FMBAS_FMR_ID",
											  "FMBAS_DOMAIN_NAME",
											  "FMBAS_REACHABILITY",
											  "FMBAS_ANTISPAM_TYPE",
											  "FMBAS_AS_USERID_BASIC",
											  "FMBAS_AS_USERID_PREM",
											  "FMBAS_AS_USERID_BASIC_OPT",
											  "FMBAS_AS_USERID_PREM_OPT",
											  "FMBAS_USERLIST_UPLOAD",
											  "FMBAS_REMARK",
											  "FMBAS_CREATEDBY",
											  "FMBAS_CREATEDON",
											  "FMBAS_MODIFIEDBY",
											  "FMBAS_MODIFIEDON");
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