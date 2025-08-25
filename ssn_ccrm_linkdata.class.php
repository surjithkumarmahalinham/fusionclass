<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE		   : May 18th, 2011
# DESCRIPTION  : SSN_CCRM_LINKDATA CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class SSN_CCRM_LINKDATA extends DBObject
{

	var $DID;
	var $MID;
	var $NID;
	var $IID;
	var $SID;
	var $DESCR;
	var $IP;
	var $LOCID;
	var $DTYPE;
	var $MUSER;
	var $MDATE;
	var $STATUS;
	var $BANDWIDTH;
	var $LTYPE;
	var $MAPID;
	var $MAILIDS;
	var $SMSNOS;
	var $DURATIONS;
	var $ONLINEALERT;
	var $THRESHOLDALERT;
	var $SECLOCID;
	var $EVENTID;
	var $EVENTDATE;
	var $AVAILFLAG;
	var $AVAILSTDATE;
	var $BB_THRESHOLDALERT;
	var $EXPIRY_DATE;
	var $CMPYID;
	var $LINKTYPE;
	var $REFID;
	var $ERP_ID;
	var $CLIENTID;
	var $CLIENTNAME;
	

	function SSN_CCRM_LINKDATA($DID=null)
	{
		parent::DBObject("SSN_CCRM_LINKDATA", array("DID"));

		if (null != $DID)
		{
			$this->DID = $DID;
			$result = $this->Load($this->DID);
		}

		return $result;
	}

	function Load($DID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($DID)))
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


		if (!$success)	return false;

		$this->DID = $insertedId;
		return $success;
	}

	
	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->DID), $valuesArray, $rowsUpdated);
		
		if (!$result) return false;

		$this->Load($this->DID);

		return $result;
	}


	function Delete($DID=null)
	{
		if (null != $DID)
		{
			$result = $this->DeleteByPK(array($DID),$rowsDeleted);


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
				"DID",
				"MID",
				"NID",
				"IID",
				"SID",
				"DESCR",
				"IP",
				"LOCID",
				"DTYPE",
				"MUSER",
				"MDATE",
				"STATUS",
				"BANDWIDTH",
				"LTYPE",
				"MAPID",
				"MAILIDS",
				"SMSNOS",
				"DURATIONS",
				"ONLINEALERT",
				"THRESHOLDALERT",
				"SECLOCID",
				"EVENTID",
				"EVENTDATE",
				"AVAILFLAG",
				"AVAILSTDATE",
				"BB_THRESHOLDALERT",
				"EXPIRY_DATE",
				"CMPYID",
				"LINKTYPE",
				"REFID",
				"ERP_ID",
				"CLIENTID",
				"CLIENTNAME"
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