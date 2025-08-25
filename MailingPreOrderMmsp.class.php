<?php

	/**
		 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
		 *
		 * 	Class File for Managed Mail Server Premium(MMSP) order request. Sub class for the Mailing Pre order sales class.
		 *  All the basic operations for the MMSP Part will be defined here.
		 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the MMSP related process.
		 * 	File which inherit this class can able to get use of the functions defined here.	 
		 *
		 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
		 *  Created by : P.Karthikeyan
		 * 	Created on : 27 Aug 2009
		 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
		 */

	class MailingPreOrderMmsp extends DBObject{

		// Declaring the class variables

		  var $FMMP_ID;
		  var $FMMP_FMR_ID;
		  var $FMMP_HARD_PRD;
		  var $FMMP_HARD_PRDNAME;
		  var $FMMP_HARD_PRDEMAIL;
		  var $FMMP_HARD_PRDCONTNO;
		  var $FMMP_HARD_PRDCONF_UPLOAD;
		  var $FMMP_DOMAIN_NAME;
		  var $FMMP_BASIC_USERTYPE;
		  var $FMMP_GOLD_USERTYPE;
		  var $FMMP_PLAT_USERTYPE;
		  var $FMMP_USERS_BASIC;
		  var $FMMP_USERS_GOLD;
		  var $FMMP_USERS_PLATINUM;
		  var $FMMP_UPLOAD_LISTID;
		  var $FMMP_REMARK;
		  var $FMMP_CREATEDBY;
		  var $FMMP_CREATEDON;
		  var $FMMP_MODIFIEDBY;
		  var $FMMP_MODIFIEDON;

		/*
		 *  Constructor for Mailing PRE ORDER - MMSP part class
		 */

		function MailingPreOrderMmsp($FMMP_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_MMS_PREMIUM",array("FMMP_ID"));
	    	$result = array();
	    	
	    	if($FMMP_ID != null){
	    		$this->FMMP_ID = $FMMP_ID;
	    		$result = $this->load($this->FMMP_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMMB_ID
		 */
	    
	    function Load($FMMP_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMMP_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMMP_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMMP_ID);
	
			return $result;
		}
	
	
		function Delete($FMMP_ID=null)
		{
			if (null != $FMMP_ID)
			{
				$result = $this->DeleteByPK(array($FMMP_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array( "FMMP_ID",
											"FMMP_FMR_ID",
											"FMMP_HARD_PRD",
											"FMMP_HARD_PRDNAME",
											"FMMP_HARD_PRDEMAIL",
											"FMMP_HARD_PRDCONTNO",
											"FMMP_HARD_PRDCONF_UPLOAD",
											"FMMP_DOMAIN_NAME",
											"FMMP_BASIC_USERTYPE",
											"FMMP_GOLD_USERTYPE",
											"FMMP_PLAT_USERTYPE",
											"FMMP_USERS_BASIC",
											"FMMP_USERS_GOLD",
											"FMMP_USERS_PLATINUM",
											"FMMP_UPLOAD_LISTID",
											"FMMP_REMARK",
											"FMMP_CREATEDBY",
											"FMMP_CREATEDON",
											"FMMP_MODIFIEDBY",
											"FMMP_MODIFIEDON");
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
