<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Hosted Basic Mail Space(HBMS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the HBMS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the HBMS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderHbms extends DBObject{

		// Declaring the class variables

		  var $FMHB_ID;
		  var $FMHB_FMR_ID;
		  var $FMHB_DOMAINNAME;
		  var $FMHB_TOTMAILSPACE;
		  var $FMHB_MAXMAILSIZE;
		  var $FMHB_MAXNO_POP;
		  var $FMHB_MAXNO_ALIASUSER;
		  var $FMHB_MAXINCOME_MAILSIZE;
		  var $FMHB_MAXOUTGOING_MAILSIZE;
		  var $FMHB_DISCLAIM_REQ;
		  var $FMHB_ARCH_REQ;
		  var $FMHB_LOGINPAGE_CUST;
		  var $FMHB_CABINET_REQ;
		  var $FMHB_USERLIST_UPLOAD;
		  var $FMHB_REMARK;
		  var $FMHB_CREATEDBY;
		  var $FMHB_CREATEDON;
		  var $FMHB_MODIFIEDBY;
		  var $FMHB_MODIFIEDON;	  

		/*
		 *  Constructor for Mailing PRE ORDER - Sales part class
		 */

		function MailingPreOrderHbms($FMHB_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_HOSTED_BASIC",array("FMHB_ID"));
	    	$result = array();
	    	
	    	if($FMHB_ID != null){
	    		$this->FMHB_ID = $FMHB_ID;
	    		$result = $this->load($this->FMHB_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : FMHB_ID
		 */
	    
	    function Load($FMHB_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMHB_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMHB_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMHB_ID);
	
			return $result;
		}
	
	
		function Delete($FMHB_ID=null)
		{
			if (null != $FMHB_ID)
			{
				$result = $this->DeleteByPK(array($FMHB_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMHB_ID",
											 "FMHB_FMR_ID",
											 "FMHB_DOMAINNAME",
											 "FMHB_TOTMAILSPACE",
											 "FMHB_MAXMAILSIZE",
											 "FMHB_MAXNO_POP",
											 "FMHB_MAXNO_ALIASUSER",
											 "FMHB_MAXINCOME_MAILSIZE",
											 "FMHB_MAXOUTGOING_MAILSIZE",
											 "FMHB_DISCLAIM_REQ",
											 "FMHB_ARCH_REQ",
											 "FMHB_LOGINPAGE_CUST",
											 "FMHB_CABINET_REQ",
											 "FMHB_USERLIST_UPLOAD",
											 "FMHB_REMARK",
											 "FMHB_CREATEDBY",
											 "FMHB_CREATEDON",
											 "FMHB_MODIFIEDBY",
											 "FMHB_MODIFIEDON");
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