<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : FEASIBILITY CLASS
############################################################################  	

class FEASIBILITY extends DBObject
{
	
	var $FEASIBILITYID;
	var $MULTI_LOCATIONS;
	var $COMPANY_DESCRIPTION;
	var $CUSTOMER_NAME;
	var $SALES_ID;
	var $STATUS;
	var $CUR_USER;
	var $VERIFY_LOGIC;
	var $COMMENTS_FROM_FTO;
	var $COMMENTS_FROM_PRE_SALES;
	var $COMMENTS_FROM_SALES;
	var $ADDRESS_LINE_1;
	var $PINCODE;
	var $LOCATION;
	var $ADDRESS_LINE_2;
	var $PHONE_1;
	var $EMAIL;
	var $REQUEST_DATE;
	var $SOLUTION_DOC_REQUIRED;
	var $CUSTOMER_ACCEPT_SOLUTION;
	var $MULTI_LOCATION_LIST;
	var $LOCATION_LIST;
	var $LOCAL_LOOP_TYPE_LIST;
	var $SALES_STATUS;
	var $STATUS_PSALE;
	var $SALE_CRDATE;
	var $PRE_SALE_CRDATE;
	var $FTO_CRDATE;
	var $NUMBER_OF_HUB;
	var $CITY;
	var $CITY_LIST;
	var $SOLUTION_DOC_ID;
	var $PURCHASE_DOC_ID;
	var $SUPPORT_DOC_ID;
	var $STATUS_FTO;
	var $CUSTOMER_ID;
	var $NUMBER_OF_SPOKE;
	var $CUST_LIST;
	var $STATE_LIST;
	var $SALE_UPDATE;
	var $PRESUPDATE;
	var $FTO_UPDATE;
	var $HO_CITY;
	var $STATE;
	var $SALES_USER_ID;
	var $PRESALE_USER_ID;
	var $FTO_USER_ID;
	var $SOW_FILTER;
	var $PHONE_2;
	var $LOCAL_LOOP_TYPE;
	var $PORT_BANDWIDTH;
	var $LOCAL_LOOP_BANDWIDTH;
	var $COMPANY_DESC_LIST;
	var $REMARKS_FOR_REJECTION;
	var $CUSTOMER_COMMUNICATION;
	var $COMMUNICATION_COMMENT;
	var $NEW_LOCATION;
	var $PRE_OPERATOR_LIST;
	var $PREFERRED_OPERATOR;
	var $VALIDATION_ATTACHMENT;
	var $COMM_MAIL;
	var $COMM_MAIL_DOC;
	var $COMM_MAIL_VIEW;
	var $CONTACT_PERSON_NAME;
	  

	function FEASIBILITY($FEASIBILITYID=null)
	{
		
		 
		parent::DBObject("FEASIBILITY", array("FEASIBILITYID"));
		
		if (null != $FEASIBILITYID)
		{
			$this->FEASIBILITYID = $FEASIBILITYID;
			$result = $this->Load($this->FEASIBILITYID);
			 
		}

		return $result;
	}

	function Load($FEASIBILITYID)
	{
		 
		if ($loaded_feasibility = $this->LoadByPK(array($FEASIBILITYID)))
		{
			 
			$this->SetValuesToMembers($loaded_feasibility[0]);
			return true;
		}
		else
		{
			return false;
		}
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

		//		if (!$success)	return false;
		//		$this->FEASIBILITYID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FEASIBILITYID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FEASIBILITYID);

		return $result;
	}


	function Delete($FEASIBILITYID=null)
	{
		if (null != $FEASIBILITYID)
		{
			$result = $this->DeleteByPK(array($FEASIBILITYID),$rowsDeleted);
			
			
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
			$this->fieldsArray = array(	"FEASIBILITYID",
										"MULTI_LOCATIONS",
										"COMPANY_DESCRIPTION",
										"CUSTOMER_NAME",
										"SALES_ID",
										"STATUS",
										"CUR_USER",
										"VERIFY_LOGIC",
										"COMMENTS_FROM_FTO",
										"COMMENTS_FROM_PRE_SALES",
										"COMMENTS_FROM_SALES",
										"ADDRESS_LINE_1",
										"PINCODE",
										"LOCATION",
										"ADDRESS_LINE_2",
										"PHONE_1",
										"EMAIL",
										"REQUEST_DATE",
										"SOLUTION_DOC_REQUIRED",
										"CUSTOMER_ACCEPT_SOLUTION",
										"MULTI_LOCATION_LIST",
										"LOCATION_LIST",
										"LOCAL_LOOP_TYPE_LIST",
										"SALES_STATUS",
										"STATUS_PSALE",
										"SALE_CRDATE",
										"PRE_SALE_CRDATE",
										"FTO_CRDATE",
										"NUMBER_OF_HUB",
										"CITY",
										"CITY_LIST",
										"SOLUTION_DOC_ID",
										"PURCHASE_DOC_ID",
										"SUPPORT_DOC_ID",
										"STATUS_FTO",
										"CUSTOMER_ID",
										"NUMBER_OF_SPOKE",
										"CUST_LIST",
										"STATE_LIST",
										"SALE_UPDATE",
										"PRESUPDATE",
										"FTO_UPDATE",
										"HO_CITY",
										"STATE",
										"SALES_USER_ID",
										"PRESALE_USER_ID",
										"FTO_USER_ID",
										"SOW_FILTER",
										"PHONE_2",
										"LOCAL_LOOP_TYPE",
										"PORT_BANDWIDTH",
										"LOCAL_LOOP_BANDWIDTH",
										"COMPANY_DESC_LIST",
										"REMARKS_FOR_REJECTION",
										"CUSTOMER_COMMUNICATION",
										"COMMUNICATION_COMMENT",
										"NEW_LOCATION",
										"PRE_OPERATOR_LIST",
										"PREFERRED_OPERATOR",
										"VALIDATION_ATTACHMENT",
										"COMM_MAIL",
										"COMM_MAIL_DOC",
										"COMM_MAIL_VIEW",
										"CONTACT_PERSON_NAME");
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