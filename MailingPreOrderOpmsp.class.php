<?php

	/**
		 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
		 *
		 * 	Class File for On Premise Mail Server Premium(OPMSP) order request. Sub class for the Mailing Pre order sales class.
		 *  All the basic operations for the OPMSP Part will be defined here.
		 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the OPMSP related process.
		 * 	File which inherit this class can able to get use of the functions defined here.	 
		 *
		 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
		 *  Created by : P.Karthikeyan
		 * 	Created on : 27 Aug 2009
		 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
		 */

	class MailingPreOrderOpmsp extends DBObject{

		// Declaring the class variables

		  var $FMOP_ID;
		  var $FMOP_FMR_ID;
		  var $FMOP_HARD_PRD;
		  var $FMOP_HARD_PRDNAME;
		  var $FMOP_HARD_PRDEMAIL;
		  var $FMOP_HARD_PRDCONTNO;
		  var $FMOP_HARD_PRDCONF_UPLOAD;
		  var $FMOP_DOMAIN_NAME;
		  var $FMOP_BASIC_USERTYPE;
		  var $FMOP_GOLD_USERTYPE;
		  var $FMOP_PLAT_USERTYPE;  
		  var $FMOP_USERS_BASIC;
		  var $FMOP_USERS_GOLD;
		  var $FMOP_USERS_PLATINUM;
		  var $FMOP_UPLOAD_LISTID;  
		  var $FMOP_REMARK;
		  var $FMOP_CREATEDBY;
		  var $FMOP_CREATEDON;
		  var $FMOP_MODIFIEDBY;
		  var $FMOP_MODIFIEDON;
		/*
		 *  Constructor for Mailing PRE ORDER - OPMSP part class
		 */

		function MailingPreOrderOpmsp($FMOP_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_OPMS_PREMIUM",array("FMOP_ID"));
	    	$result = array();
	    	
	    	if($FMOP_ID != null){
	    		$this->FMOP_ID = $FMOP_ID;
	    		$result = $this->load($this->FMOP_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMOP_ID
		 */
	    
	    function Load($FMOP_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMOP_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMOP_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMOP_ID);
	
			return $result;
		}
	
	
		function Delete($FMOP_ID=null)
		{
			if (null != $FMOP_ID)
			{
				$result = $this->DeleteByPK(array($FMOP_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMOP_ID",
											  "FMOP_FMR_ID",
											  "FMOP_HARD_PRD",
											  "FMOP_HARD_PRDNAME",
											  "FMOP_HARD_PRDEMAIL",
											  "FMOP_HARD_PRDCONTNO",
											  "FMOP_HARD_PRDCONF_UPLOAD",
											  "FMOP_DOMAIN_NAME",
											  "FMOP_BASIC_USERTYPE",
											  "FMOP_GOLD_USERTYPE",
											  "FMOP_PLAT_USERTYPE",  
											  "FMOP_USERS_BASIC",
											  "FMOP_USERS_GOLD",
											  "FMOP_USERS_PLATINUM",
											  "FMOP_UPLOAD_LISTID",  
											  "FMOP_REMARK",
											  "FMOP_CREATEDBY",
											  "FMOP_CREATEDON",
											  "FMOP_MODIFIEDBY",
											  "FMOP_MODIFIEDON");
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
