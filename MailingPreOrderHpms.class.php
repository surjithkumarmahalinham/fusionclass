<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Hosted Premium Mail Space(HPMS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the HPMS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the HPMS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderHpms extends DBObject{

		// Declaring the class variables

		var $FMHP_ID;
		var $FMHP_FMR_ID;
		var $FMHP_DOMAIN_NAME;
		var $FMHP_BASIC_USERTYPE;
		var $FMHP_GOLD_USERTYPE;
		var $FMHP_PLAT_USERTYPE;
		var $FMHP_USERS_BASIC;
		var $FMHP_USERS_GOLD;
		var $FMHP_USERS_PLATINUM;
		var $FMHP_UPLOAD_LISTID;
		var $FMHP_REMARK;
		var $FMHP_CREATEDBY;
		var $FMHP_CREATEDON;
		var $FMHP_MODIFIEDBY;
		var $FMHP_MODIFIEDON;	  

		/*
		 *  Constructor for Mailing PRE ORDER - HPMS class
		 */

		function MailingPreOrderHpms($FMHP_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_HOSTED_PREMIUM",array("FMHP_ID"));
	    	$result = array();
	    	
	    	if($FMHP_ID != null){
	    		$this->FMHP_ID = $FMHP_ID;
	    		$result = $this->load($this->FMHP_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : FMHP_ID
		 */
	    
	    function Load($FMHP_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMHP_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMHP_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMHP_ID);
	
			return $result;
		}
	
	
		function Delete($FMHP_ID=null)
		{
			if (null != $FMHP_ID)
			{
				$result = $this->DeleteByPK(array($FMHP_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array("FMHP_ID",
											"FMHP_FMR_ID",
											"FMHP_DOMAIN_NAME",
											"FMHP_BASIC_USERTYPE",
											"FMHP_GOLD_USERTYPE",
											"FMHP_PLAT_USERTYPE",
											"FMHP_USERS_BASIC",
											"FMHP_USERS_GOLD",
											"FMHP_USERS_PLATINUM",
											"FMHP_UPLOAD_LISTID",
											"FMHP_REMARK",
											"FMHP_CREATEDBY",
											"FMHP_CREATEDON",
											"FMHP_MODIFIEDBY",
											"FMHP_MODIFIEDON");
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