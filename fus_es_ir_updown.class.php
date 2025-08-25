<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA N
# DATE		   : 4th DEC 2012
# DESCRIPTION  : FUS_ES_IR_UPDOWN CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_ES_IR_UPDOWN extends DBObject
{
		   
	var $FEIU_ID;               
	var $FEIU_LINK_ID;         
	var $FEIU_SALUTATION;
	var $FEIU_CONTACT_PERSON;    
	var $FEIU_LOCATION;          
	var $FEIU_CONTACT_EMAIL;     
	var $FEIU_COMPANY_NAME;     
	var $FEIU_CONTACT_DESI;      
	var $FEIU_PO_REFER_NO;       
	var $FEIU_CONTACT_NO;        
	var $FEIU_PO_REFER_DATE;    
	var $FEIU_ALTER_CON_NO;      
	var $FEIU_ADDRESS;          
	var $FEIU_SERVICE_TYPE;        
	var $FEIU_DETAILS;             
	var $FEIU_PROVISION_LINKID;  
	var $FEIU_FROM;  
	var $FEIU_FROM_UNIT;
	var $FEIU_TO;     
	var $FEIU_TO_UNIT;
	var $FEIU_EFFECT_DATE;      
	var $FEIU_PRI_LASTMILE; 	
	var $FEIU_SEC_LASTMILE;      
	var $FEIU_TER_LASTMILE;      
	var $FEIU_PE_NAME;           
	var $FEIU_PE_EMAIL;             
	var $FEIU_PM_NAME;           
	var $FEIU_PM_EMAIL; 
	var $FEIU_MAIL_FLAG;
	var $FEIU_CREATED_BY;       
	var $FEIU_CREATED_ON;      
	var $FEIU_MODIFIED_BY;      
	var $FEIU_MODIFIED_ON;      
	var $FEIU_ACTIVE_STATUS;
	var $FEIU_PRI_BRAND_TYPE;
	var $FEIU_PRI_TOWER;
	var $FEIU_PRI_BSO;
	var $FEIU_PRI_CIR_ID;
	var $FEIU_PRI_COMM_DATE;
	var $FEIU_SEC_BRAND_TYPE;
	var $FEIU_SEC_TOWER;
	var $FEIU_SEC_BSO;
	var $FEIU_SEC_CIR_ID;
	var $FEIU_SEC_COMM_DATE;
	var $FEIU_TER_BRAND_TYPE;
	var $FEIU_TER_TOWER;
	var $FEIU_TER_BSO;
	var $FEIU_TER_CIR_ID;
	var $FEIU_TER_COMM_DATE;
	var $FEIU_MAIL_UNAME;	
	var $FEIU_MAIL_PASSWORD;
	var $FEIU_MAIL_ACTIVATE;


	function FUS_ES_IR_UPDOWN($FEIU_ID=null)
	{
		parent::DBObject("FUS_ES_IR_UPDOWN", array("FEIU_ID"));

		if (null != $FEIU_ID)
		{
			$this->FEIU_ID = $FEIU_ID;
			$result = $this->Load($this->FEIU_ID);
		}

		return $result;
	}

	function Load($FEIU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FEIU_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FEIU_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FEIU_ID);

		return $result;
	}


	function Delete($FEIU_ID=null)
	{
		if (null != $FEIU_ID)
		{
			$result = $this->DeleteByPK(array($FEIU_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = trim($value);
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
				  "FEIU_ID",               
				  "FEIU_LINK_ID",          
				  "FEIU_SALUTATION",        
				  "FEIU_CONTACT_PERSON",    
				  "FEIU_LOCATION",          
				  "FEIU_CONTACT_EMAIL",    
				  "FEIU_COMPANY_NAME",     
				  "FEIU_CONTACT_DESI",      
				  "FEIU_PO_REFER_NO",       
				  "FEIU_CONTACT_NO",        
				  "FEIU_PO_REFER_DATE",    
				  "FEIU_ALTER_CON_NO",      
				  "FEIU_ADDRESS",          
				  "FEIU_SERVICE_TYPE",        
				  "FEIU_DETAILS",             
				  "FEIU_PROVISION_LINKID",  
				  "FEIU_FROM",  
				  "FEIU_FROM_UNIT",
				  "FEIU_TO",     
				  "FEIU_TO_UNIT",
				  "FEIU_EFFECT_DATE",      
				  "FEIU_PRI_LASTMILE",				 
				  "FEIU_SEC_LASTMILE",      
				  "FEIU_TER_LASTMILE",      
				  "FEIU_PE_NAME",
				  "FEIU_PE_EMAIL",             
				  "FEIU_PM_NAME",           
				  "FEIU_PM_EMAIL",  
				  "FEIU_PRI_BRAND_TYPE",
				  "FEIU_PRI_TOWER",
				  "FEIU_PRI_BSO",
				  "FEIU_PRI_CIR_ID",
				  "FEIU_PRI_COMM_DATE",
				  "FEIU_SEC_BRAND_TYPE",
				  "FEIU_SEC_TOWER",
				  "FEIU_SEC_BSO",
				  "FEIU_SEC_CIR_ID",
				  "FEIU_SEC_COMM_DATE",
				  "FEIU_TER_BRAND_TYPE",
				  "FEIU_TER_TOWER",
				  "FEIU_TER_BSO",
				  "FEIU_TER_CIR_ID",
				  "FEIU_TER_COMM_DATE",
				  "FEIU_MAIL_FLAG",
				  "FEIU_CREATED_BY",       
				  "FEIU_CREATED_ON",       
				  "FEIU_MODIFIED_BY",      
				  "FEIU_MODIFIED_ON",      
				  "FEIU_ACTIVE_STATUS",
				  "FEIU_MAIL_UNAME",
				  "FEIU_MAIL_PASSWORD",
	              "FEIU_MAIL_ACTIVATE"
			);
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
