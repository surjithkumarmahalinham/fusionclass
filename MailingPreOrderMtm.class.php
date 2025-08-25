<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Mail2Mobile(M2M) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the M2M Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the M2M related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderMtm extends DBObject{

		// Declaring the class variables
  
		  var $FMMM_ID;
		  var $FMMM_FMR_ID;
		  var $FMMM_DOMAIN_NAME;
		  var $FMMM_MAILSRVR_REACH;
		  var $FMMM_ISPORT_MAIL_SRVR_REACH;
		  var $FMMM_IMAP_IP;
		  var $FMMM_SMTP_IP;
		  var $FMMM_POP3_IP;
		  var $FMMM_HTTP_IP;
		  var $FMMM_HTTPS_IP;
		  var $FMMM_IP_ADDRESS;
		  var $FMMM_GPRS_ENABLED;
		  var $FMMM_REMARK;
		  var $FMMM_CREATEDBY;
		  var $FMMM_CREATEDON;
		  var $FMMM_MODIFIEDBY;
		  var $FMMM_MODIFIEDON;

		/*
		 *  Constructor for Mailing Implementation - M2M part class
		 */

		function MailingPreOrderMtm($FMMM_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_MAIL2_MOBILE",array("FMMM_ID"));
	    	$result = array();
	    	
	    	if($FMMM_ID != null){
	    		$this->FMBMS_ID = $FMMM_ID;
	    		$result = $this->load($this->FMBMS_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMFBS_ID
		 */
	    
	    function Load($FMMM_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMMM_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMMM_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FMMM_ID);
	
			return $result;
		}
	
	
		function Delete($FMMM_ID=null)
		{
			if (null != $FMMM_ID)
			{
				$result = $this->DeleteByPK(array($FMMM_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMMM_ID",
											  "FMMM_FMR_ID",
											  "FMMM_DOMAIN_NAME",
											  "FMMM_MAILSRVR_REACH",
											  "FMMM_ISPORT_MAIL_SRVR_REACH",
											  "FMMM_IMAP_IP",
											  "FMMM_SMTP_IP",
											  "FMMM_POP3_IP",
											  "FMMM_HTTP_IP",
											  "FMMM_HTTPS_IP",
											  "FMMM_IP_ADDRESS",
											  "FMMM_GPRS_ENABLED",
											  "FMMM_REMARK",
											  "FMMM_CREATEDBY",
											  "FMMM_CREATEDON",
											  "FMMM_MODIFIEDBY",
											  "FMMM_MODIFIEDON");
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