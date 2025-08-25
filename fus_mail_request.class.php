<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : JUNE - 17TH 2009
# DESCRIPTION  : FUS_MAIL_REQUEST CLASS
############################################################################
  	 
include_once(ROOTPATH."db/oracledbobject.class.php");
 
class FUS_MAIL_REQUEST extends DBObject
{
	
	 var $FMR_ID;
     var $FMR_REQNAME;
     var $FMR_SOWDATE; 
     var $FMR_SALESREGION;
     var $FMR_SALESCONTNO;
     var $FMR_ORDERTYPE_IDS;
     var $FMR_CUSTNAME;
     var $FMR_CUSTEMAIL;
     var $FMR_CUSTCONTNO;
     var $FMR_ITCONTNAME;
     var $FMR_ITCONTEMAIL;
     var $FMR_ITCONTNO;
     var $FMR_LOCITCONTNAME;
     var $FMR_LOCITCONTEMAIL;
     var $FMR_LOCITCONTNO;
     var $FMR_GEN_CUSTKNOW;
     var $FMR_GEN_CUSTAWAR;
     var $FMR_GEN_DEMOPROD;
     var $FMR_GEN_TIMEFRAME;
     var $FMR_PRESALES_SOLDOC_REQ;
     var $FMR_PRESALES_SOLDOC_CUSTACCEPT;
     var $FMR_PRESALES_SOLDOC_FNAME;
     var $FMR_PRESALES_REMARK;
     var $FMR_WSD_FILENAME;
     var $FMR_CREATEDBY;
     var $FMR_CREATEDON;
     var $FMR_MODIFIEDBY;
     var $FMR_MODIFIEDON;
     var $FMR_STATUS; 
     

	function FUS_MAIL_REQUEST($FMR_ID=null)
	{
		
		 
		parent::DBObject("FUS_MAIL_REQUEST", array("FMR_ID"));
		
		if (null != $FMR_ID)
		{
			$this->FMR_ID = $FMR_ID;
			$result = $this->Load($this->FMR_ID);
			 
		}

		return $result;
	}

	function Load($FMR_ID)
	{
		 
		if ($loaded_feasibility = $this->LoadByPK(array($FMR_ID)))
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
		//		$this->FMR_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMR_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMR_ID);

		return $result;
	}


	function Delete($FMR_ID=null)
	{
		if (null != $FMR_ID)
		{
			$result = $this->DeleteByPK(array($FMR_ID),$rowsDeleted);
			
			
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
			$this->fieldsArray = array(	"FMR_ID",
									     "FMR_REQNAME",
									     "FMR_SOWDATE",
									     "FMR_SALESREGION",
									     "FMR_SALESCONTNO",
									     "FMR_ORDERTYPE_IDS",
									     "FMR_CUSTNAME",
									     "FMR_CUSTEMAIL",
									     "FMR_CUSTCONTNO",
									     "FMR_ITCONTNAME",
									     "FMR_ITCONTEMAIL",
									     "FMR_ITCONTNO",
									     "FMR_LOCITCONTNAME",
									     "FMR_LOCITCONTEMAIL",
									     "FMR_LOCITCONTNO",
									     "FMR_GEN_CUSTKNOW",
									     "FMR_GEN_CUSTAWAR",
									     "FMR_GEN_DEMOPROD",
									     "FMR_GEN_TIMEFRAME",
									     "FMR_PRESALES_SOLDOC_REQ",
									     "FMR_PRESALES_SOLDOC_CUSTACCEPT",
									     "FMR_PRESALES_SOLDOC_FNAME",
									     "FMR_PRESALES_REMARK",
									     "FMR_WSD_FILENAME",
									     "FMR_CREATEDBY",
									     "FMR_CREATEDON",
									     "FMR_MODIFIEDBY",
									     "FMR_MODIFIEDON",
									     "FMR_STATUS");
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