<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Fall Back Service(FBS) order request. Sub class for the Mailing Pre order sales class.
	 *  All the basic operations for the FBS Part will be defined here.
	 * 	This class file will act as Sub class for the Mailing Pre-Order process sales and handle only the FBS related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 27 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderFbs extends DBObject{

		// Declaring the class variables

		  var $FMFBS_ID;
		  var $FMFBS_FMR_ID;
		  var $FMFBS_DOMAIN_NAME;
		  var $FMFBS_CUST_ROUTINGMAIL;
		  var $FMFBS_REACHABILITY;
		  var $FMFBS_USERLIST_UPLOAD;
		  var $FMFBS_REMARK;
		  var $FMFBS_CREATEDBY;
		  var $FMFBS_CREATEDON;
		  var $FMFBS_MODIFIEDBY;
		  var $FMFBS_MODIFIEDON;			
		/*
		 *  Constructor for Mailing PRE ORDER - IRS part class
		 */

		function MailingPreOrderFbs($FMFBS_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_FALL_BACK_SERVICE",array("FMFBS_ID"));
	    	$result = array();
	    	
	    	if($FMFBS_ID != null){
	    		$this->FMFBS_ID = $FMFBS_ID;
	    		$result = $this->load($this->FMFBS_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : $FMFBS_ID
		 */
	    
	    function Load($FMFBS_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMFBS_ID))){				 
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
	
			$result = $this->UpdateByPK(array($this->FMFBS_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMFBS_ID);
	
			return $result;
		}
	
	
		function Delete($FMFBS_ID=null)
		{
			if (null != $FMFBS_ID)
			{
				$result = $this->DeleteByPK(array($FMFBS_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(  "FMFBS_ID",
											  "FMFBS_FMR_ID",
											  "FMFBS_DOMAIN_NAME",
											  "FMFBS_CUST_ROUTINGMAIL",
											  "FMFBS_REACHABILITY",
											  "FMFBS_USERLIST_UPLOAD",
											  "FMFBS_REMARK",
											  "FMFBS_CREATEDBY",
											  "FMFBS_CREATEDON",
											  "FMFBS_MODIFIEDBY",
											  "FMFBS_MODIFIEDON");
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