<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_USERTYPE_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_USERTYPE_MASTER extends DBObject
{
	
	 
	var $FUM_UTID;
	var $FUM_UTNAME;
	var $FUM_UTSTATUS;
	var $FUM_UTCREATED_BY;
	var $FUM_UTCREATED_ON;
	var $FUM_UTMODIFIED_BY;
	var $FUM_UTMODIFIED_ON;
 

	

	function FUS_USERTYPE_MASTER($FUM_UTID=null)
	{
		parent::DBObject("FUS_USERTYPE_MASTER", array("FUM_UTID"));

		if (null != $FUM_UTID)
		{
			$this->FUM_UTID = $FUM_UTID;
			$result = $this->Load($this->FUM_UTID);
		}

		return $result;
	}

	function Load($FUM_UTID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUM_UTID)))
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
		//		$this->FUM_UTID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FUM_UTID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FUM_UTID);

		return $result;
	}


	function Delete($FUM_UTID=null)
	{
		if (null != $FUM_UTID)
		{
			$result = $this->DeleteByPK(array($FUM_UTID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FUM_UTID",
										"FUM_UTNAME",
										"FUM_UTSTATUS",
										"FUM_UTCREATED_BY",
										"FUM_UTCREATED_ON",
										"FUM_UTMODIFIED_BY",
										"FUM_UTMODIFIED_ON");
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
	
	function LoadByUserType($UTNAME= null)
	{
		
		if (null == $UTNAME) return false;

		$query = "SELECT FUM_UTNAME FROM FUS_USERTYPE_MASTER WHERE FUM_UTNAME='".$UTNAME."' AND FUM_UTSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByUserTypeID($UTNAME= null, $UTID= null)
	{
		
		if (null == $UTNAME) return false;

		$query = "SELECT FUM_UTNAME FROM FUS_USERTYPE_MASTER WHERE FUM_UTNAME='".$UTNAME."' AND FUM_UTID !='".$UTID."' AND FUM_UTSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
}
?>