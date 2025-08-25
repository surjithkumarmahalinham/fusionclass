<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : SOW_FEASIBILITY CLASS
############################################################################

class SOW_FEASIBILITY extends DBObject
{

	var $SOW_FEASIBILITYID;
	var $PROVISIONING_TYPE;
	var $COMPANY_DESCRIPTION;
	var $CUSTOMER_NAME;
	var $STATUS;
	var $CPE_SUPPLIED_BY_SIFY;
	var $CPE_CONFIGURED_BY;
	var $PO_DATE;	 
	var $SATUS_FTO;
	var $SALES_STATUS;
	var $VALID_SOW;
	var $CUR_USER;
	var $SYSTEM_DATE;
	var $NUMBER_OF_HUB;
	var $NUMBER_OF_SPOKE;
	var $SALES_ID;
	// CAF RELATED FIELD
	var $CAF_CONTACT_PERSON;
	var $CAF_DESIGNATION;
	var $CAF_BILLING_ADDRESS;
	var $CAF_EMAIL;
	var $CAF_MOBILE;
	var $CAF_FAX;
	var $CAF_NO_OF_LOCATION;
	var $CAF_TOT_BANDWIDTH;
	var $CAF_TOT_ONETIME;
	var $CAF_TOT_RECCHARGES;
	var $CAF_TAX_REG;
	var $CAF_NETAMT;
	var $CAF_SERVICE_TAX;
	var $CAF_SERVICE_TERM;
	var $CAF_BILLINGTYPE;
	var $CAF_PAYMENT;
	var $CAF_PO_NO;
	var $CAF_DESC;
	var $CAF_TERMS;
	var $CAF_USER_ID;
	var $CAF_MOD_STATUS;

	//   var $MULTI_LOCATIONS;
	//   var $SOLUTION_ID;
	//   var $SALES_DOC_ID;
	//   var $PURCHASE_ID;
	//   var $VERIFY_LOGIC;
	//   var $DATA;
	//   var $VOICE;
	//   var $APPLICATION;
	//   var $OTHERS;
	//   var $NON_SIFY_LINK;
	//   var $SLA_TYPE;
	//   var $SERVICE_PROVIDER_DET;
	//   var $STANDARD_DOC_NAME;
	//   var $HO_LOCATION;
	//   var $COMMENT_FROM_PMO;
	//   var $COMMENT_FROM_OPG;
	//   var $COMMENTS_FROM_PRE_SALES;
	//   var $REQUEST_DATE;
	//   var $TOTAL_VALUE_FOR_PURCHASE;
	//   var $SOLUTION_DOC_REQUIRED;
	//   var $CUSTOMER_ACCEPT_SOLUTION;
	//   var $STATUS_SOW ;
	//   var $STATUS_PMO;
	//   var $STATUS_OPG;
	//   var $SOW_CRDATE;
	//   var $PMO_CRDATE;
	//   var $OPG_CRDATE;
	//   var $STATUS_PSALE;
	//   var $FTO_CRDATE;
	//   var $SALE_CRDATE;
	//   var $PRE_SALE_CRDATE;
	//   var $COMMENTS_FROM_SALES;
	//   var $SOW_ID;
	//   var $SOW_USER_ID;
	//   var $PMO_USER_ID ;
	//   var $RDSG_USER_ID;
	//   var $OPG_USER_ID;
	//   var $FTO_USER_ID;
	//   var $SALES_USER_ID;
	//   var $PSALE_USER_ID;
	//   var $SALES_ID;
	//   var $PURCHASE_DOC_ID;
	//   var $SOLUTION_DOC_ID;
	//   var $SUPPORT_DOC_ID;
	//   var $FEASIBILITYID;
	//   var $STATUS_RSDG ;
	//   var $VALID_PMO;
	//   var $VALID_OPG;
	//   var $HARDWARE_DOC_ID;
	//   var $ATTACH_APP_DOC_ID;
	//   var $COMMENT_FROM_RSDG;
	//   var $LOCAL_LOOP_TYPE;
	//   var $LOCAL_LOOP_BANDWIDTH;
	//   var $PORT_BANDWIDTH;
	//   var $SERVICE_TYPE;
	//   var $LINK_CATEGORY;
	//   var $INTERNET_PATH_PARTNER_NE;
	//   var $SERVICE_CATEGORY;
	//   var $LOCAL_LOOP_PROTOCOL;
	//   var $QOS_REQUIRED_IN_LASTMILE;
	//   var $SERVICE_TYPE_LIST ;
	//   var $SERVICE_CATAGORY_LIST ;
	//   var $LINK_CATAGORY_LIST;
	//   var $LAST_MILE_PROTOCOL_LIST;
	//   var $INTERNET_PATH_LIST;
	//   var $QOS_LIST;
	//   var $LOCAL_LOOP_TYPE_LIST;
	//   var $SOW_DATE;
	//   var $CHILD_VALID_SOW;
	//   var $CHILD_VALID_FTO;
	//   var $CUSTOMER_DOC_ID;
	//   var $NUMBER_OF_HUB ;
	//   var $NUMBER_OF_SPOKE;
	//   var $DATA_LINK ;
	//   var $DATA_LINK_SEC;
	//   var $LOCAL_LOOP_REQUIRED_DATE;
	//   var $LATENCY;
	//   var $AVAILABILITY;
	//   var $JITTER;
	//   var $PACKET_LOSS;
	//   var $CPE_NO;
	//   var $CPE_YES;
	//   var $CPE_SIFY;
	//   var $VALIDATION_ATTACHMENT;
	//   var $NON_SIFY_YES ;
	//   var $SLA_TYPE_STANDARD;


	function SOW_FEASIBILITY($SOW_FEASIBILITYID=null)
	{


		parent::DBObject("SOW_FEASIBILITY", array("SOW_FEASIBILITYID"));

		if (null != $SOW_FEASIBILITYID)
		{
			$this->SOW_FEASIBILITYID = $SOW_FEASIBILITYID;
			$result = $this->Load($this->SOW_FEASIBILITYID);

		}

		return $result;
	}

	function Load($SOW_FEASIBILITYID)
	{

		if ($loaded_sow_feasibility = $this->LoadByPK(array($SOW_FEASIBILITYID)))
		{

			$this->SetValuesToMembers($loaded_sow_feasibility[0]);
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
		//		$this->SOW_FEASIBILITYID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->SOW_FEASIBILITYID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->SOW_FEASIBILITYID);

		return $result;
	}


	function Delete($SOW_FEASIBILITYID=null)
	{
		if (null != $SOW_FEASIBILITYID)
		{
			$result = $this->DeleteByPK(array($SOW_FEASIBILITYID),$rowsDeleted);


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
			$this->fieldsArray = array("SOW_FEASIBILITYID",
			"PROVISIONING_TYPE",
			"COMPANY_DESCRIPTION",
			"CUSTOMER_NAME",
			"STATUS",
			"CPE_SUPPLIED_BY_SIFY",
			"CPE_CONFIGURED_BY",
			"PO_DATE",			 
			"SATUS_FTO",
			"SALES_STATUS",
			"VALID_SOW",
			"CUR_USER",
			"NUMBER_OF_SPOKE",
			"NUMBER_OF_HUB",
			"SALES_ID",
			"SYSTEM_DATE",
			"CAF_CONTACT_PERSON",
			"CAF_DESIGNATION",
			"CAF_BILLING_ADDRESS",
			"CAF_EMAIL",
			"CAF_MOBILE",
			"CAF_FAX",
			"CAF_NO_OF_LOCATION",
			"CAF_TOT_BANDWIDTH",
			"CAF_TOT_ONETIME",
			"CAF_TOT_RECCHARGES",
			"CAF_TAX_REG",
			"CAF_NETAMT",
			"CAF_SERVICE_TAX",
			"CAF_SERVICE_TERM",
			"CAF_BILLINGTYPE",
			"CAF_PAYMENT",
			"CAF_PO_NO",
			"CAF_DESC",
			"CAF_TERMS",
			"CAF_USER_ID",
			"CAF_MOD_STATUS");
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