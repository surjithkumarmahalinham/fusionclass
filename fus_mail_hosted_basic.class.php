<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : JUNE - 17TH 2009
# DESCRIPTION  : FUS_MAIL_HOSTED_BASIC CLASS
############################################################################ 
  	 
include_once(ROOTPATH."db/oracledbobject.class.php");
 
class FUS_MAIL_HOSTED_BASIC extends DBObject
{
	
	
	 var $FMHB_ID;
     var $FMHB_FMR_ID;
     var $FMHB_DOMAINNAME;
     var $FMHB_TOTMAILSPACE;
     var $FMHB_MAXMAILSIZE;
     var $FMHB_MAXNO_POP;
     var $FMHB_MAXNO_ALIASUSER;
     var $FMHB_MAXINCOME_MAILSIZE;
     var $FMHB_MAXOUTGOING_MAILSIZE;
     var $FMHB_DISCLAIM_REQ;
     var $FMHB_ARCH_REQ;
     var $FMHB_LOGINPAGE_CUST;
     var $FMHB_CABINET_REQ;
     var $FMHB_DNS_OWNER;
     var $FMHB_DNS_SHIFT;
     var $FMHB_NS_RECORD;
     var $FMHB_USERLIST_UPLOAD;
     var $FMHB_REMARK;
     var $FMHB_CREATEDBY;
     var $FMHB_CREATEDON;
     var $FMHB_MODIFIEDON;
     var $FMHB_STATUS;    
     

	function FUS_MAIL_HOSTED_BASIC($FMHB_ID=null)
	{
		
		 
		parent::DBObject("FUS_MAIL_HOSTED_BASIC", array("FMHB_ID"));
		
		if (null != $FMHB_ID)
		{
			$this->FMHB_ID = $FMHB_ID;
			$result = $this->Load($this->FMHB_ID);
			 
		}

		return $result;
	}

	function Load($FMHB_ID)
	{
		 
		if ($loaded_feasibility = $this->LoadByPK(array($FMHB_ID)))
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
		//		$this->FMHB_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMHB_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMHB_ID);

		return $result;
	}


	function Delete($FMHB_ID=null)
	{
		if (null != $FMHB_ID)
		{
			$result = $this->DeleteByPK(array($FMHB_ID),$rowsDeleted);
			
			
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
			$this->fieldsArray = array(	 "FMHB_ID",
									     "FMHB_FMR_ID",
									     "FMHB_DOMAINNAME",
									     "FMHB_TOTMAILSPACE",
									     "FMHB_MAXMAILSIZE",
									     "FMHB_MAXNO_POP",
									     "FMHB_MAXNO_ALIASUSER",
									     "FMHB_MAXINCOME_MAILSIZE",
									     "FMHB_MAXOUTGOING_MAILSIZE",
									     "FMHB_DISCLAIM_REQ",
									     "FMHB_ARCH_REQ",
									     "FMHB_LOGINPAGE_CUST",
									     "FMHB_CABINET_REQ",
									     "FMHB_DNS_OWNER",
									     "FMHB_DNS_SHIFT",
									     "FMHB_NS_RECORD",
									     "FMHB_USERLIST_UPLOAD",
									     "FMHB_REMARK",
									     "FMHB_CREATEDBY",
									     "FMHB_CREATEDON",
									     "FMHB_MODIFIEDON",
									     "FMHB_STATUS");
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