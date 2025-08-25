<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Sridhar Panneerselvam
# DATE	       : 24/10/2009
# DESCRIPTION  : FUS_CONNECTIVITY_MAIL_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_MAIL_MASTER extends DBObject
{
	var $FCMM_ID;
	var $FCMM_GROUPID;
	var $FCMM_MAILTO;
	var $FCMM_MAILFROM;
	var $FCMM_MAILCC;
	var $FCMM_MAIL_SUBJECT;
	var $FCMM_MAIL_MESSAGE;
	var $FCMM_CREATED_BY;
	var $FCMM_CREATED_ON;
	var $FCMM_MODIFIED_BY;
	var $FCMM_MODIFIED_ON;
	var $FCMM_MAIL_STATUS;
	function FUS_CONN_MAIL_MASTER($FCMM_ID=null)
	{
		parent::DBObject("FUS_CONN_MAIL_MASTER", array("FCMM_ID"));
		$result = null;
		if (null != $FCMM_ID)
		{
			$this->FCMM_ID = $FCMM_ID;
			$result = $this->Load($this->FCMM_ID);
		}

		return $result;
	}
	function Load($FCMM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCMM_ID)))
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
		//		$this->FCMM_ID = $insertedId;
		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCMM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCMM_ID);

		return $result;
	}


	function Delete($FCMM_ID=null)
	{
		if (null != $FCMM_ID)
		{
			$result = $this->DeleteByPK(array($FCMM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCMM_ID",
			"FCMM_GROUPID",
			"FCMM_MAILTO",
			"FCMM_MAILFROM",
			"FCMM_MAILCC",
			"FCMM_MAIL_SUBJECT",
			"FCMM_MAIL_MESSAGE",
			"FCMM_CREATED_BY",
			"FCMM_CREATED_ON",
			"FCMM_MODIFIED_BY",
			"FCMM_MODIFIED_ON",
			"FCMM_MAIL_STATUS",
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

	function getGroupName($id=null)
	{
		if(null==$id)
		$query="select FGM_GNAME from FUS_GROUP_MASTER where FGM_GSTATUS='Y'";
		else
		$query="select FGM_GNAME from FUS_GROUP_MASTER where FGM_GID=$id";
		return DB::ExecuteQuery($query);
	}
	function getGroupid($name)
	{
		$query="select FGM_GID from FUS_GROUP_MASTER where FGM_GNAME='$name'";
		return DB::ExecuteQuery($query);
	}
	function getList($fields,$contion)
	{
		$query="select $fields,FGM_GNAME from  FUS_CONN_MAIL_MASTER a,FUS_GROUP_MASTER b where a.FCMM_GROUPID=b.FGM_GID and $contion order by FCMM_ID desc";
		return DB::ExecuteQuery($query);
	}
	public function VIEW_RESULT($fcmm_id){

		$query 		= "SELECT * FROM FUS_CONN_MAIL_MASTER WHERE  FCMM_ID='".$fcmm_id."'";
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval) {
			$this->ConnlinkResult->{$akey} = $aval;
		}
		return 	$this->ConnlinkResult;
	}

}
?>