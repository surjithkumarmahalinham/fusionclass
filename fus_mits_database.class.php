<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : BALAJI K
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITS_DATABASE extends DBObject
{
	var $FMD_ID;
	var $FMS_ID;
	var $FMD_HOSTNAME;
	var $FMD_DATABASE;
	var $FMD_DATABASE_VERSION;
	var $FMD_SERVICES;
	var $FMD_NO_OF_INSTANCE;
	var $FMD_INSTANCE_NAME;
	var $FMD_HIGH_AVAILABILITY;
	var $FMD_HA_NODE_NAME;
	var $FMD_APPLICATIONS;
	var $FMD_DATABASE_TYPE;
	var $FMD_NO_OF_USERS;
	var $FMD_NAME_CONVENTION;
	var $FMD_DUMP_RESTORE;
	var $FMD_DB_CHAR_SET;
	var $FMD_DB_READ_WRITE;
	var $FMD_NO_OF_USERS_CONNECT;
	var $FMD_ADMIN_USERNAME1;
	var $FMD_ADMIN_USERNAME2;
	var $FMD_READ_ONLY_USERNAME1;
	var $FMD_READ_ONLY_USERNAME2;
	var $FMD_USER_IP_DB;
	var $FMD_CREATED_BY;
	var $FMD_CREATED_ON;
	var $FMD_MODIFIED_BY;
	var $FMD_MODIFIED_ON;
	var $FMD_ACTIVE_STATUS;
	var $FMD_OPERATING_SYSTEM;
	var $FMD_MYSQL_INSTALLED;
	var $FMD_DATABASE_CONFIGURED;
	var $FMD_TABLES_CREATED;
	var $FMD_REMARKS;
	var $FMD_LINK_ID;
	var $FMD_FLAG;
	var $FMD_PATCH;
	var $FMD_STORAGE;
	var $FMI_ORDER_NO;


	
	function FUS_MITS_DATABASE($FMD_ID=null)
	{
		parent::DBObject("FUS_MITS_DATABASE", array("FMD_ID"));

		if (null != $FMD_ID)
		{
			$this->FMD_ID = $FMD_ID;
			$result = $this->Load($this->FMD_ID);
		}

		return $result;
	}

	function Load($FMD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMD_ID)))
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
		//		$this->FMD_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMD_ID);

		return $result;
	}


	function Delete($FMD_ID=null)
	{
		if (null != $FMD_ID)
		{
			$result = $this->DeleteByPK(array($FMD_ID),$rowsDeleted);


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
				"FMD_ID",
				"FMS_ID",
				"FMD_HOSTNAME",
				"FMD_DATABASE",
				"FMD_DATABASE_VERSION",
				"FMD_SERVICES",
				"FMD_NO_OF_INSTANCE",
				"FMD_INSTANCE_NAME",
				"FMD_HIGH_AVAILABILITY",
				"FMD_HA_NODE_NAME",
				"FMD_APPLICATIONS",
				"FMD_DATABASE_TYPE",
				"FMD_NO_OF_USERS",
				"FMD_NAME_CONVENTION",
				"FMD_DUMP_RESTORE",
				"FMD_DB_CHAR_SET",
				"FMD_DB_READ_WRITE",
				"FMD_NO_OF_USERS_CONNECT",
				"FMD_ADMIN_USERNAME1",
				"FMD_ADMIN_USERNAME2",
				"FMD_READ_ONLY_USERNAME1",
				"FMD_READ_ONLY_USERNAME2",
				"FMD_USER_IP_DB",
				"FMD_REMARKS",
				"FMD_CREATED_BY",
				"FMD_CREATED_ON",
				"FMD_MODIFIED_BY",
				"FMD_MODIFIED_ON",
				"FMD_ACTIVE_STATUS",
				"FMD_OPERATING_SYSTEM",
				"FMD_MYSQL_INSTALLED",
				"FMD_DATABASE_CONFIGURED",
				"FMD_TABLES_CREATED",
				"FMD_LINK_ID",
				"FMD_STORAGE",
				"FMD_PATCH",
				"FMD_FLAG",
				"FMI_ORDER_NO"

			);

			//$this->fieldsArray = array("FMD_ID","FBE_INV_NO");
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