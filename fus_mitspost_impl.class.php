<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SATHISH KUMAR K
# DATE	       : 28-SEPT-2012
# MODIFIED BY  : PRABU N
# MODIFIED DATE: 17-NOV-2015
# DESCRIPTION  : FUS_MITSPOST_IMPL
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_IMPL extends DBObject
{
		   
	var $FMI_ID;
	var $FMI_HEADER_ID;
	var $FMI_LINE_ID;
	var $FMI_LINK_ID;
	var $FMS_ID;
	var $FMI_ORDER_NO;
	var $FMI_CUSTOMER_NO;
	var $FMI_CUSTOMER_NAME;
	var $FMI_CUSTOMER_ADDRESS;
	var $FMI_BILLING_ADDRESS;
	var $FMI_CITY;
	var $FMI_REGION_NAME;
	var $FMI_ACTIVITY;
	var $FMI_SALES_PERSON_NAME;
	var $FMI_BOOKED_DATE;
	var $FMI_ORDER_STATUS;
	var $FMI_ACTIVE_STATUS;
	var $FMI_TRANS_SOF;
	var $FMI_TRANS_PSS;
	var $FMI_TRANS_EST_DATE;
	var $FMI_TRANS_OTHERS;
	var $FMI_TRANS_REMARKS;
	var $FMI_TRANS_FLOW_STATUS;
	var $FMI_TRANS_STATUS;
	var $FMI_TRANS_CREATED_BY;
	var $FMI_TRANS_CREATED_DATE;
	var $FMI_TRANS_MODIFIED_BY;
	var $FMI_TRANS_MODIFIED_DATE;
	var $FMI_EIT_FLOW_STATUS;
	var $FMI_EIT_STATUS;
	var $FMI_EIT_SPOC_NAME;
	var $FMI_EIT_REMARKS;
	var $FMI_EIT_CREATED_BY;
	var $FMI_EIT_MODIFIED_BY;
	var $FMI_EIT_CREATED_DATE;
	var $FMI_EIT_MODIFIED_DATE;
	var $FMI_SPOC_REMARKS;
	var $FMI_SPOC_FLOW_STATUS;
	var $FMI_SPOC_STATUS;
	var $FMI_SPOC_CREATED_BY;
	var $FMI_SPOC_MODIFIED_BY;
	var $FMI_SPOC_CREATED_DATE;
	var $FMI_SPOC_MODIFIED_DATE;
	var $FMI_NETWORK_REMARKS;
	var $FMI_NETWORK_FLOW_STATUS;
	var $FMI_NETWORK_STATUS;
	var $FMI_NETWORK_CREATED_BY;
	var $FMI_NETWORK_MODIFIED_BY;
	var $FMI_NETWORK_CREATED_DATE;
	var $FMI_NETWORK_MODIFIED_DATE;
	var $FMI_CLOUD_REMARKS;
	var $FMI_CLOUD_FLOW_STATUS;
	var $FMI_CLOUD_STATUS;
	var $FMI_CLOUD_CREATED_BY;
	var $FMI_CLOUD_MODIFIED_BY;
	var $FMI_CLOUD_CREATED_DATE;
	var $FMI_CLOUD_MODIFIED_DATE;
	var $FMI_STORAGE_REMARKS;
	var $FMI_STORAGE_FLOW_STATUS;
	var $FMI_STORAGE_STATUS;
	var $FMI_STORAGE_CREATED_BY;
	var $FMI_STORAGE_MODIFIED_BY;
	var $FMI_STORAGE_CREATED_DATE;
	var $FMI_STORAGE_MODIFIED_DATE;
	var $FMI_WINDOWS_REMARKS;
	var $FMI_WINDOWS_FLOW_STATUS;
	var $FMI_WINDOWS_STATUS;
	var $FMI_WINDOWS_CREATED_BY;
	var $FMI_WINDOWS_MODIFIED_BY;
	var $FMI_WINDOWS_CREATED_DATE;
	var $FMI_WINDOWS_MODIFIED_DATE;
	var $FMI_LINUX_REMARKS;
	var $FMI_LINUX_FLOW_STATUS;
	var $FMI_LINUX_STATUS;
	var $FMI_LINUX_CREATED_BY;
	var $FMI_LINUX_MODIFIED_BY;
	var $FMI_LINUX_CREATED_DATE;
	var $FMI_LINUX_MODIFIED_DATE;
	var $FMI_SECURITY_REMARKS;
	var $FMI_SECURITY_FLOW_STATUS;
	var $FMI_SECURITY_STATUS;
	var $FMI_SECURITY_CREATED_BY;
	var $FMI_SECURITY_MODIFIED_BY;
	var $FMI_SECURITY_CREATED_DATE;
	var $FMI_SECURITY_MODIFIED_DATE;
	var $FMI_BACKUP_REMARKS;
	var $FMI_BACKUP_FLOW_STATUS;
	var $FMI_BACKUP_STATUS;
	var $FMI_BACKUP_CREATED_BY;
	var $FMI_BACKUP_MODIFIED_BY;
	var $FMI_BACKUP_CREATED_DATE;
	var $FMI_BACKUP_MODIFIED_DATE;
	var $FMI_DB_REMARKS;
	var $FMI_DB_FLOW_STATUS;
	var $FMI_DB_STATUS;
	var $FMI_DB_CREATED_BY;
	var $FMI_DB_MODIFIED_BY;
	var $FMI_DB_CREATED_DATE;
	var $FMI_DB_MODIFIED_DATE;
	var $FMI_DC_REMARKS;
	var $FMI_DC_FLOW_STATUS;
	var $FMI_DC_STATUS;
	var $FMI_DC_CREATED_BY;
	var $FMI_DC_MODIFIED_BY;
	var $FMI_DC_CREATED_DATE;
	var $FMI_DC_MODIFIED_DATE;
	var $FMI_OPG_STATUS;
	var $FMI_OPG_FLOW_STATUS;
	var $FMI_OPG_ACCEPTANCE_IR;
	var $FMI_OPG_ACCEPTANCE_DATE;
	var $FMI_OPG_REMARKS;
	var $FMI_OPG_CREATED_BY;
	var $FMI_OPG_CREATED_ON;
	var $FMI_OPG_MODIFIED_BY;
	var $FMI_OPG_MODIFIED_ON;
	var $FMI_DELIVERY_OWNER;
	var $FMI_HOSTING_LOCATION;
	var $FMI_TARGET_DATE;
	var $FMI_NETOPS_CREATED_BY;
	var $FMI_NETOPS_CREATED_ON;
	var $FMI_NETOPS_MODIFIED_BY;
	var $FMI_NETOPS_MODIFIED_ON;
	var $FMI_NETOPS_REMARKS;
	var $FMI_NETOPS_FLOW_STATUS;
	var $FMI_NETOPS_STATUS;
	var $FMI_MOVE_TO_IR_GENERATION;  	
	

	function FUS_MITSPOST_IMPL($FMI_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_IMPL", array("FMI_ID"));

		if (null != $FMI_ID)
		{
			$this->FMI_ID = $FMI_ID;
			$result = $this->Load($this->FMI_ID);
		}

		return $result;
	}

	function Load($FMI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMI_ID)))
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

		$result = $this->UpdateByPK(array($this->FMI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMI_ID);

		return $result;
	}


	function Delete($FMI_ID=null)
	{
		if (null != $FMI_ID)
		{
			$result = $this->DeleteByPK(array($FMI_ID),$rowsDeleted);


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
				"FMI_ID",
				"FMI_HEADER_ID",
				"FMI_LINE_ID",
				"FMI_LINK_ID",
				"FMS_ID",
				"FMI_ORDER_NO",
				"FMI_CUSTOMER_NO",
				"FMI_CUSTOMER_NAME",
				"FMI_CUSTOMER_ADDRESS",
				"FMI_BILLING_ADDRESS",
				"FMI_CITY",
				"FMI_REGION_NAME",
				"FMI_ACTIVITY",
				"FMI_SALES_PERSON_NAME",
				"FMI_BOOKED_DATE",
				"FMI_ORDER_STATUS",
				"FMI_ACTIVE_STATUS",
				"FMI_TRANS_SOF",
				"FMI_TRANS_PSS",
				"FMI_TRANS_EST_DATE",
				"FMI_TRANS_OTHERS",
				"FMI_TRANS_REMARKS",
				"FMI_TRANS_FLOW_STATUS",
				"FMI_TRANS_STATUS",
				"FMI_TRANS_CREATED_BY",
				"FMI_TRANS_CREATED_DATE",
				"FMI_TRANS_MODIFIED_BY",
				"FMI_TRANS_MODIFIED_DATE",
				"FMI_EIT_FLOW_STATUS",
				"FMI_EIT_STATUS",
				"FMI_EIT_SPOC_NAME",
				"FMI_EIT_REMARKS",
				"FMI_EIT_CREATED_BY",
				"FMI_EIT_MODIFIED_BY",
				"FMI_EIT_CREATED_DATE",
				"FMI_EIT_MODIFIED_DATE",
				"FMI_SPOC_REMARKS",	
				"FMI_SPOC_FLOW_STATUS",
				"FMI_SPOC_STATUS",
				"FMI_SPOC_CREATED_BY",
				"FMI_SPOC_MODIFIED_BY",
				"FMI_SPOC_CREATED_DATE",
				"FMI_SPOC_MODIFIED_DATE",
				"FMI_NETWORK_REMARKS",
				"FMI_NETWORK_FLOW_STATUS",
				"FMI_NETWORK_STATUS",
				"FMI_NETWORK_CREATED_BY",
				"FMI_NETWORK_MODIFIED_BY",
				"FMI_NETWORK_CREATED_DATE",
				"FMI_NETWORK_MODIFIED_DATE",
				"FMI_CLOUD_REMARKS",
				"FMI_CLOUD_FLOW_STATUS",
				"FMI_CLOUD_STATUS",
				"FMI_CLOUD_CREATED_BY",
				"FMI_CLOUD_MODIFIED_BY",
				"FMI_CLOUD_CREATED_DATE",
				"FMI_CLOUD_MODIFIED_DATE",
				"FMI_STORAGE_REMARKS",
				"FMI_STORAGE_FLOW_STATUS",
				"FMI_STORAGE_STATUS",
				"FMI_STORAGE_CREATED_BY",
				"FMI_STORAGE_MODIFIED_BY",
				"FMI_STORAGE_CREATED_DATE",
				"FMI_STORAGE_MODIFIED_DATE",
				"FMI_WINDOWS_REMARKS",
				"FMI_WINDOWS_FLOW_STATUS",
				"FMI_WINDOWS_STATUS",
				"FMI_WINDOWS_CREATED_BY",
				"FMI_WINDOWS_MODIFIED_BY",
				"FMI_WINDOWS_CREATED_DATE",
				"FMI_WINDOWS_MODIFIED_DATE",
				"FMI_LINUX_REMARKS",
				"FMI_LINUX_FLOW_STATUS",
				"FMI_LINUX_STATUS",
				"FMI_LINUX_CREATED_BY",
				"FMI_LINUX_MODIFIED_BY",
				"FMI_LINUX_CREATED_DATE",
				"FMI_LINUX_MODIFIED_DATE",
				"FMI_SECURITY_REMARKS",
				"FMI_SECURITY_FLOW_STATUS",
				"FMI_SECURITY_STATUS",
				"FMI_SECURITY_CREATED_BY",
				"FMI_SECURITY_MODIFIED_BY",
				"FMI_SECURITY_CREATED_DATE",
				"FMI_SECURITY_MODIFIED_DATE",
				"FMI_BACKUP_REMARKS",
				"FMI_BACKUP_FLOW_STATUS",
				"FMI_BACKUP_STATUS",
				"FMI_BACKUP_CREATED_BY",
				"FMI_BACKUP_MODIFIED_BY",
				"FMI_BACKUP_CREATED_DATE",
				"FMI_BACKUP_MODIFIED_DATE",
				"FMI_DB_REMARKS",
				"FMI_DB_FLOW_STATUS",
				"FMI_DB_STATUS",
				"FMI_DB_CREATED_BY",
				"FMI_DB_MODIFIED_BY",
				"FMI_DB_CREATED_DATE",
				"FMI_DB_MODIFIED_DATE",
				"FMI_DC_REMARKS",
				"FMI_DC_FLOW_STATUS",
				"FMI_DC_STATUS",
				"FMI_DC_CREATED_BY",
				"FMI_DC_MODIFIED_BY",
				"FMI_DC_CREATED_DATE",
				"FMI_DC_MODIFIED_DATE",
				"FMI_OPG_ACCEPTANCE_IR",
				"FMI_OPG_ACCEPTANCE_DATE",
				"FMI_OPG_REMARKS",
				"FMI_OPG_CREATED_BY",
				"FMI_OPG_CREATED_ON",
				"FMI_OPG_MODIFIED_BY",
				"FMI_OPG_MODIFIED_ON",
				"FMI_OPG_STATUS",
				"FMI_OPG_FLOW_STATUS",
				"FMI_DELIVERY_OWNER",
				"FMI_HOSTING_LOCATION",
				"FMI_TARGET_DATE",
				"FMI_NETOPS_CREATED_BY",
				"FMI_NETOPS_CREATED_ON",
				"FMI_NETOPS_MODIFIED_BY",
				"FMI_NETOPS_MODIFIED_ON",
				"FMI_NETOPS_REMARKS",
				"FMI_NETOPS_FLOW_STATUS",
				"FMI_NETOPS_STATUS",
				"FMI_MOVE_TO_IR_GENERATION" 				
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

	function EITgroup($grpId){
		$query="select FUA_LOGINNAME from fus_user_appmaster a,fus_grp_mod_usermapping b where a.fua_userid =b.fgmu_user_id and b.fgmu_status='Y' and a.fua_status='Y' and FGMU_GROUP_ID='".$grpId."'";
		$res = DB::ExecuteQuery($query);
		return $res;
	}
	
	function fetchMailTo($grpId){
		$query = "select FUA_LOGINNAME from fus_user_appmaster where FUA_USERID in (select FGMU_USER_ID from fus_grp_mod_usermapping WHERE FGMU_GROUP_ID='".$grpId."' and FGMU_MODULE_ID=35)";
		$res = DB::ExecuteQuery($query);
		return $res;
	}
	
	function findDeliveryOwner($orderno){
	
		$query = "select FMI_DELIVERY_OWNER,FMI_HOSTING_LOCATION,FMI_SALES_PERSON_NAME from FUS_MITSPOST_IMPL where FMI_ORDER_NO='".$orderno."'";
		$res = DB::ExecuteQuery($query);
		return $res;
	
	}
}
?>
