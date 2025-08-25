<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_LEASEDLINE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_MITS_SALES extends DBObject
{
	var $FMS_ID;                   
	var $FMS_CUSTNAME;          
	var $FMS_CUSTID;                
	var $FMS_LOC;                   
	var $FMS_CUST_PO_REF;         
	var $FMS_CUST_PO_DATE;         
	var $FMS_VALID_REQ_DATE;     
	var $FMS_CREATED_BY;         
	var $FMS_CREATED_ON;          
	var $FMS_MODIFIED_BY;           
	var $FMS_MODIFIED_ON;         
	var $FMS_SALESHEAD_NAME;       
	var $FMS_SALESHEAD_REC_ACT;     
	var $FMS_SALESHEAD_APP_DATE;   
	var $FMS_SALESHEAD_REJ_DATE;   
	var $FMS_SALESHEAD_MODIFIED_ON; 
	var $FMS_TECHHEAD1_NAME;       
	var $FMS_TECHHEAD1_SBU;        
	var $FMS_TECHHEAD1_VALID_DATE;  
	var $FMS_TECHHEAD2_NAME;       
	var $FMS_TECHHEAD2_SBU;        
	var $FMS_TECHHEAD2_APP_DATE;    
	var $FMS_TECHHEAD_NAME;        
	var $FMS_TECHHEAD_REC_ACT;     
	var $FMS_TECHHEAD_APP_DATE;   
	var $FMS_TECHHEAD_REJ_DATE;    
	var $FMS_TECHHEAD_MODIFIED_ON; 
	var $FMS_TECH_STATUS;           
	var $FMS_TECH_REMARKS;  
	var $FMS_FLOW_STATUS;           
	var $FMS_TRK_STATUS;            
	var $FMS_FLAG;                 
	var $FMS_ACTIVE_STATUS;        
	var $FMS_REMARKS; 
	var $FMS_SALESHEAD_REMARKS;
	var $FMS_TECHHEAD1_REMARKS;
	var $FMS_PRODUCT_STATUS; 
	var $FMS_SS_STATUS; 
	var $FMS_SA_STATUS; 
	var $FMS_AM_STATUS;
	var $FMS_EIT_OVERALL_REMARKS;
	var $FMS_TT_STATUS;
	var $FMS_EIT_STATUS;
	var $FMS_ORDER_STATUS;
	var $FMS_ORDER_TYPE;
	var $FMS_OPG_AR_STATUS;
  var $FMS_OPG_ACC_DATE;
  var $FMS_OPG_REMARKS;
  var $FMS_OPG_CREATED_ON;
  var $FMS_OPG_MODIFIED_ON;
  var $FMS_OPG_BY;
  var $FMS_OPG_STATUS;
		


	function FUS_MITS_SALES($FMS_ID=null)
	{
		parent::DBObject("FUS_MITS_SALES", array("FMS_ID"));

		if (null != $FMS_ID)
		{
			$this->FMS_ID = $FMS_ID;
			$result = $this->Load($this->FMS_ID);
		}

		return $result;
	}

	function Load($FMS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMS_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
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
		//
		//		$this->FMS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMS_ID);

		return $result;
	}


	function Delete($FMS_ID=null)
	{
		if (null != $FMS_ID)
		{
			$result = $this->DeleteByPK(array($FMS_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
			"FMS_ID",                   
			"FMS_CUSTNAME",            
			"FMS_CUSTID",                
			"FMS_LOC",                   
			"FMS_CUST_PO_REF",         
			"FMS_CUST_PO_DATE",         
			"FMS_VALID_REQ_DATE",
			"FMS_CREATED_BY",         
			"FMS_CREATED_ON",          
			"FMS_MODIFIED_BY",           
			"FMS_MODIFIED_ON",         
			"FMS_SALESHEAD_NAME",       
			"FMS_SALESHEAD_REC_ACT",     
			"FMS_SALESHEAD_APP_DATE",   
			"FMS_SALESHEAD_REJ_DATE",   
			"FMS_SALESHEAD_MODIFIED_ON", 
			"FMS_TECHHEAD1_NAME",       
			"FMS_TECHHEAD1_SBU",        
			"FMS_TECHHEAD1_VALID_DATE",  
			"FMS_TECHHEAD2_NAME",       
			"FMS_TECHHEAD2_SBU",        
			"FMS_TECHHEAD2_APP_DATE",    
			"FMS_TECHHEAD_NAME",        
			"FMS_TECHHEAD_REC_ACT",     
			"FMS_TECHHEAD_APP_DATE",   
			"FMS_TECHHEAD_REJ_DATE",    
			"FMS_TECHHEAD_MODIFIED_ON", 
			"FMS_TECH_STATUS",           
			"FMS_TECH_REMARKS",         
			"FMS_FLOW_STATUS",           
			"FMS_TRK_STATUS",            
			"FMS_FLAG",                 
			"FMS_ACTIVE_STATUS",			
			"FMS_SALESHEAD_REMARKS",
			"FMS_REMARKS",
			"FMS_TECHHEAD1_REMARKS",
			"FMS_PRODUCT_STATUS", 
			"FMS_SS_STATUS",
			"FMS_SA_STATUS",
			"FMS_EIT_OVERALL_REMARKS",
			"FMS_TT_STATUS",
			"FMS_EIT_STATUS",
			"FMS_AM_STATUS",
			"FMS_ORDER_STATUS",
			"FMS_ORDER_TYPE",
			"FMS_OPG_AR_STATUS",
			"FMS_OPG_ACC_DATE",
			"FMS_OPG_REMARKS",
			"FMS_OPG_CREATED_ON",
			"FMS_OPG_MODIFIED_ON",
			"FMS_OPG_BY",
			"FMS_OPG_STATUS"
			);

			//$this->fieldsArray = array("FMS_ID","FBE_INV_NO");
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
	function fetchSalesInfo($fmsID) {	
		$query = "SELECT FMS_TECHHEAD2_NAME,FMS_TECHHEAD1_REMARKS,FMS_SS_REMARKS,FMS_SALESHEAD_REMARKS,FMS_TECH_REMARKS,FMS_SALESHEAD_NAME, TO_CHAR(FMS_SALESHEAD_MODIFIED_ON, 'DD-MON-YYYY HH24:MI:SS') AS  FMS_SALESHEAD_MODIFIED_ON, FMS_TECHHEAD1_NAME, FMS_TECHHEAD2_APP_DATE, TO_CHAR(FMS_TECHHEAD_MODIFIED_ON, 'DD-MON-YYYY HH24:MI:SS') AS FMS_TECHHEAD_MODIFIED_ON, FMS_TECHHEAD_NAME,FMS_SS_NAME,TO_CHAR(FMS_SS_MODIFIED_ON, 'DD-MON-YYYY HH24:MI:SS') AS FMS_SS_MODIFIED_ON,FMS_EIT_OVERALL_REMARKS,FMS_EIT_STATUS FROM FUS_MITS_SALES WHERE FMS_ID='".$fmsID."'";	
		return DB::ExecuteQuery($query);
	}
	
	function chkProduct($fmsID) {	
		$query = "SELECT FMSD_ID FROM FUS_MITS_SUBSCRIP_DET WHERE FMS_ID='".$fmsID."' AND FMSD_FLAG = 'O' AND FMSD_ACTIVE_STATUS = 'Y'";	
		return DB::ExecuteQuery($query);
	}
}
?>