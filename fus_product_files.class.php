<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : FRIDAY, NOV 15 2011
# DESCRIPTION  : FUS PRODUCT FILES CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_PRODUCT_FILES extends DBObject
{
	var $FPF_FID;
	var $FPF_CATID;
	var $FPF_SUBCATID;
	var $FPF_FILE_NAME;
	var $FPF_FILE;
	var $FPF_STATUS;
	var $FPF_CREATED_BY;
	var $FPF_CREATED_ON;
	var $FPF_MODIFIED_BY;
	var $FPF_MODIFIED_ON;
	var $FPF_CAT_TYPE;

	function FUS_PRODUCT_FILES($FPF_FID=null)
	{
		parent::DBObject("FUS_PRODUCT_FILES", array("FPF_FID"));
		$result = null;
		if (null != $FPF_FID)
		{
			$this->FPF_FID = $FPF_FID;
			$result = $this->Load($this->FPF_FID);
		}

		return $result;
	}

	function Load($FPF_FID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPF_FID)))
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
		//		$this->FPF_FID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FPF_FID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FPF_FID);

		return $result;
	}


	function Delete($FPF_FID=null)
	{
		if (null != $FPF_FID)
		{
			$result = $this->DeleteByPK(array($FPF_FID),$rowsDeleted);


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
			$this->fieldsArray = array("FPF_FID",
				"FPF_CATID",
				"FPF_SUBCATID",
				"FPF_FILE_NAME",
				"FPF_FILE",
				"FPF_STATUS",
				"FPF_CREATED_BY",
				"FPF_CREATED_ON",
				"FPF_MODIFIED_BY",
				"FPF_MODIFIED_ON",
				"FPF_CAT_TYPE");
		}
	}

	function getCSFiles($cat_id){		
		$qry	= "SELECT FPF_FILE, FPF_FILE_NAME, FPF_CATID, FPF_SUBCATID FROM FUS_PRODUCT_FILES WHERE FPF_CAT_TYPE IS NULL AND FPF_CATID='".$cat_id."' AND FPF_STATUS='Y' ORDER BY FPF_FID DESC";		
		$res    = DB::ExecuteQuery($qry);
		return $res;
	}
	
	function getBidMgmtCSFiles($cat_id){
		
		$qry	= "SELECT FPF_FILE, FPF_FILE_NAME, FPF_CATID, FPF_SUBCATID FROM FUS_PRODUCT_FILES WHERE FPF_CAT_TYPE = 'BID-MGMT' AND FPF_CATID='".$cat_id."' AND FPF_STATUS='Y' ORDER BY FPF_FID DESC";		
		$res    = DB::ExecuteQuery($qry);
		return $res;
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