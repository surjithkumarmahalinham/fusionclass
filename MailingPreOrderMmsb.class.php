<?php

	/**
		 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
		 *
		 * 	Class File for Managed Mail Server Basic(MMSB) order request. Sub class for the Mailing Pre order sales class.
		 *  All the basic operations for the MMSB Part will be defined here.
		 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the MMSB related process.
		 * 	File which inherit this class can able to get use of the functions defined here.	 
		 *
		 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
		 *  Created by : P.Karthikeyan
		 * 	Created on : 27 Aug 2009
		 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
		 */

	class MailingPreOrderMmsb extends DBObject{

		// Declaring the class variables

		  var $FMMB_ID;
		  var $FMMB_FMR_ID;
		  var $FMMB_HARD_PRD;
		  var $FMMB_HARD_PRDNAME;
		  var $FMMB_HARD_PRDEMAIL;
		  var $FMMB_HARD_PRDCONTNO;
		  var $FMMB_HARD_PRDCONF_UPLOAD;
		  var $FMMB_DOMAINNAME;
		  var $FMMB_TOTMAILSPACE;
		  var $FMMB_MAXMAILSIZE;
		  var $FMMB_MAXNO_POP;
		  var $FMMB_MAXNO_ALIASUSER;
		  var $FMMB_MAXOUTGOING_MAILSIZE;
		  var $FMMB_MAXINCOME_MAILSIZE;
		  var $FMMB_DISCLAIM_REQ;
		  var $FMMB_ARCH_REQ;
		  var $FMMB_LOGINPAGE_CUST;
		  var $FMMB_CABINET_REQ;
		  var $FMMB_USERLIST_UPLOAD;
		  var $FMMB_REMARK;
		  var $FMMB_CREATEDBY;
		  var $FMMB_CREATEDON;
		  var $FMMB_MODIFIEDBY;
		  var $FMMB_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - MMSB part class
		 */

		function MailingPreOrderMmsb($FMMB_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_MMS_BASIC",array("FMMB_ID"));
	    	$result = array();
	    	
	    	if($FMMB_ID != null){
	    		$this->FMMB_ID = $FMMB_ID;
	    		$result = $this->load($this->FMMB_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMMB_ID
		 */
	    
	    function Load($FMMB_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMMB_ID))){				 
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
	
			$this->Load($this->FMMB_ID);
	
			return $result;
		}
	
	
		function Delete($FMMB_ID=null)
		{
			if (null != $FMMB_ID)
			{
				$result = $this->DeleteByPK(array($FMMB_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array("FMMB_ID",
											"FMMB_FMR_ID",
											"FMMB_HARD_PRD",
											"FMMB_HARD_PRDNAME",
											"FMMB_HARD_PRDEMAIL",
											"FMMB_HARD_PRDCONTNO",
											"FMMB_HARD_PRDCONF_UPLOAD",
											"FMMB_DOMAINNAME",
											"FMMB_TOTMAILSPACE",
											"FMMB_MAXMAILSIZE",
											"FMMB_MAXNO_POP",
											"FMMB_MAXNO_ALIASUSER",
											"FMMB_MAXOUTGOING_MAILSIZE",
											"FMMB_MAXINCOME_MAILSIZE",
											"FMMB_DISCLAIM_REQ",
											"FMMB_ARCH_REQ",
											"FMMB_LOGINPAGE_CUST",
											"FMMB_CABINET_REQ",
											"FMMB_USERLIST_UPLOAD",
											"FMMB_REMARK",
											"FMMB_CREATEDBY",
											"FMMB_CREATEDON",
											"FMMB_MODIFIEDBY",
											"FMMB_MODIFIEDON");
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
