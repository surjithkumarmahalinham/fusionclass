<?php

	/**
		 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
		 *
		 * 	Class File for On Premise Mail Server Basic(OPMSB) order request. Sub class for the Mailing Pre order sales class.
		 *  All the basic operations for the OPMSB Part will be defined here.
		 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the OPMSB related process.
		 * 	File which inherit this class can able to get use of the functions defined here.	 
		 *
		 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
		 *  Created by : P.Karthikeyan
		 * 	Created on : 27 Aug 2009
		 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
		 */

	class MailingPreOrderOpmsb extends DBObject{

		// Declaring the class variables

		  var $FMOB_ID;
		  var $FMOB_FMR_ID;
		  var $FMOB_HARD_PRD;
		  var $FMOB_HARD_PRDNAME;
		  var $FMOB_HARD_PRDEMAIL;
		  var $FMOB_HARD_PRDCONTNO;
		  var $FMOB_HARD_PRDCONF_UPLOAD;
		  var $FMOB_DOMAINNAME;
		  var $FMOB_TOTMAILSPACE;
		  var $FMOB_MAXMAILSIZE;
		  var $FMOB_MAXNO_POP;
		  var $FMOB_MAXNO_ALIASUSER;
		  var $FMOB_MAXINCOME_MAILSIZE;
		  var $FMOB_MAXOUTGOING_MAILSIZE;
		  var $FMOB_DISCLAIM_REQ;
		  var $FMOB_ARCH_REQ;
		  var $FMOB_LOGINPAGE_CUST;
		  var $FMOB_CABINET_REQ;
		  var $FMOB_USERLIST_UPLOAD;
		  var $FMOB_REMARK;
		  var $FMOB_CREATEDBY;
		  var $FMOB_CREATEDON;
		  var $FMOB_MODIFIEDBY;
		  var $FMOB_MODIFIEDON;

		/*
		 *  Constructor for Mailing Implementation - OPMSB part class
		 */

		function MailingPreOrderOpmsb($FMOB_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_OPMS_BASIC",array("FMOB_ID"));
	    	$result = array();
	    	
	    	if($FMOB_ID != null){
	    		$this->FMOB_ID = $FMOB_ID;
	    		$result = $this->load($this->FMOB_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMMB_ID
		 */
	    
	    function Load($FMOB_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMOB_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMMB_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMOB_ID);
	
			return $result;
		}
	
	
		function Delete($FMOB_ID=null)
		{
			if (null != $FMOB_ID)
			{
				$result = $this->DeleteByPK(array($FMOB_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMOB_ID",
											  "FMOB_FMR_ID",
											  "FMOB_HARD_PRD",
											  "FMOB_HARD_PRDNAME",
											  "FMOB_HARD_PRDEMAIL",
											  "FMOB_HARD_PRDCONTNO",
											  "FMOB_HARD_PRDCONF_UPLOAD",
											  "FMOB_DOMAINNAME",
											  "FMOB_TOTMAILSPACE",
											  "FMOB_MAXMAILSIZE",
											  "FMOB_MAXNO_POP",
											  "FMOB_MAXNO_ALIASUSER",
											  "FMOB_MAXINCOME_MAILSIZE",
											  "FMOB_MAXOUTGOING_MAILSIZE",
											  "FMOB_DISCLAIM_REQ",
											  "FMOB_ARCH_REQ",
											  "FMOB_LOGINPAGE_CUST",
											  "FMOB_CABINET_REQ",
											  "FMOB_USERLIST_UPLOAD",
											  "FMOB_REMARK",
											  "FMOB_CREATEDBY",
											  "FMOB_CREATEDON",
											  "FMOB_MODIFIEDBY",
											  "FMOB_MODIFIEDON");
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
