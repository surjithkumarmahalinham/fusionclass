<?php

	/**
		 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
		 *
		 * 	Class File for On Premise LAN Mail Server(LMS) order request. Sub class for the Mailing Pre order sales class.
		 *  All the basic operations for the LMS Part will be defined here.
		 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the LMS related process.
		 * 	File which inherit this class can able to get use of the functions defined here.	 
		 *
		 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
		 *  Created by : P.Karthikeyan
		 * 	Created on : 27 Aug 2009
		 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
		 */

	class MailingPreOrderLms extends DBObject{

		// Declaring the class variables

		  var $FMLM_ID;
		  var $FMLM_FMR_ID;
		  var $FMLM_HARD_PRD;
		  var $FMLM_HARD_PRDNAME;
		  var $FMLM_HARD_PRDEMAIL;
		  var $FMLM_HARD_PRDCONTNO;
		  var $FMLM_HARD_PRDCONF_UPLOAD;
		  var $FMLM_DOMAINNAME;
		  var $FMLM_TOTMAILSPACE;
		  var $FMLM_MAXMAILSIZE;
		  var $FMLM_MAXNO_POP;
		  var $FMLM_MAXNO_ALIASUSER;
		  var $FMLM_MAXINCOME_MAILSIZE;
		  var $FMLM_MAXOUTGOING_MAILSIZE;
		  var $FMLM_DISCLAIM_REQ;
		  var $FMLM_ARCH_REQ;
		  var $FMLM_LOGINPAGE_CUST;
		  var $FMLM_CABINET_REQ;
		  var $FMLM_USERLIST_UPLOAD;
		  var $FMLM_REMARK;
		  var $FMLM_CREATEDBY;
		  var $FMLM_CREATEDON;
		  var $FMLM_MODIFIEDBY;
		  var $FMLM_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - LMS part class
		 */

		function MailingPreOrderLms($FMLM_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_LAN_MAILSERVER",array("FMLM_ID"));
	    	$result = array();
	    	
	    	if($FMLM_ID != null){
	    		$this->FMLM_ID = $FMLM_ID;
	    		$result = $this->load($this->FMLM_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMOP_ID
		 */
	    
	    function Load($FMLM_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMLM_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMLM_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMLM_ID);
	
			return $result;
		}
	
	
		function Delete($FMLM_ID=null)
		{
			if (null != $FMLM_ID)
			{
				$result = $this->DeleteByPK(array($FMLM_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMLM_ID",
											  "FMLM_FMR_ID",
											  "FMLM_HARD_PRD",
											  "FMLM_HARD_PRDNAME",
											  "FMLM_HARD_PRDEMAIL",
											  "FMLM_HARD_PRDCONTNO",
											  "FMLM_HARD_PRDCONF_UPLOAD",
											  "FMLM_DOMAINNAME",
											  "FMLM_TOTMAILSPACE",
											  "FMLM_MAXMAILSIZE",
											  "FMLM_MAXNO_POP",
											  "FMLM_MAXNO_ALIASUSER",
											  "FMLM_MAXINCOME_MAILSIZE",
											  "FMLM_MAXOUTGOING_MAILSIZE",
											  "FMLM_DISCLAIM_REQ",
											  "FMLM_ARCH_REQ",
											  "FMLM_LOGINPAGE_CUST",
											  "FMLM_CABINET_REQ",
											  "FMLM_USERLIST_UPLOAD",
											  "FMLM_REMARK",
											  "FMLM_CREATEDBY",
											  "FMLM_CREATEDON",
											  "FMLM_MODIFIEDBY",
											  "FMLM_MODIFIEDON");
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
