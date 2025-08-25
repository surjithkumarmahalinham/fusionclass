<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITS_WINDOWS extends DBObject
{
	var $FMW_ID;
	var $FMS_ID;
	var $FMW_SERVER_NAME;
	var $FMW_FUNCTION;
	var $FMW_INSTALLATION_TYPE;
	var $FMW_OS_VERSION;
	var $FMW_ARCHITECTURE;
	var $FMW_CPU;
	var $FMW_MEMORY;
	var $FMW_PHY_DISK_CAPACITY;
	var $FMW_PRIMARY_PARTITIONS;
	var $FMW_LOGICAL_VALUMES;
	var $FMW_ADDITIONAL_VOLUME;
	var $FMW_NW_INTERFACE_CARD;
	var $FMW_CPMPACT_DISK;
	var $FMW_SERVER_ROLE;
	var $FMW_DOMAIN_NAME;
	var $FMW_SEREVR_TCP_IP_ADDR;
	var $FMW_DNS_SERVER;
	var $FMW_DHCP_CONFIG;
	var $FMW_WINS_NO;
	var $FMW_ADMIN_ACCOUNTS;
	var $FMW_SUBNET;
	var $FMW_DNS_SERVER1;
	var $FMW_WINS_NO1;
	var $FMW_CREATED_BY;
	var $FMW_CREATED_ON;
	var $FMW_MODIFIED_BY;
	var $FMW_MODIFIED_ON;
	var $FMW_ACTIVE_STATUS;
	var $FMW_GATEWAY;
	var $FMW_REMARKS;
	var $FMW_LOGICAL_DRIVE1;
	var $FMW_LOGICAL_DRIVE2;
	var $FMW_LOGICAL_DRIVE3;
	var $FMW_LOGICAL_DRIVE4;
	var $FMW_LOGICAL_DRIVE5;
	var $FMW_LOGICAL_VOLUME1;
	var $FMW_LOGICAL_VOLUME2;
	var $FMW_LOGICAL_VOLUME3;
	var $FMW_LOGICAL_VOLUME4;
	var $FMW_LOGICAL_VOLUME5;
	var $FMI_ORDER_NO;
	var $FMW_FLAG;
	var $FMW_MONITORING_TOOL;
	var $FMW_ANTIVIRUS;

	
	function FUS_MITS_WINDOWS($FMW_ID=null)
	{
		parent::DBObject("FUS_MITS_WINDOWS", array("FMW_ID"));

		if (null != $FMW_ID)
		{
			$this->FMW_ID = $FMW_ID;
			$result = $this->Load($this->FMW_ID);
		}

		return $result;
	}

	function Load($FMW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMW_ID)))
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
		//		$this->FMW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMW_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMW_ID);

		return $result;
	}


	function Delete($FMW_ID=null)
	{
		if (null != $FMW_ID)
		{
			$result = $this->DeleteByPK(array($FMW_ID),$rowsDeleted);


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
				"FMW_ID",
				"FMS_ID",
				"FMW_SERVER_NAME",
				"FMW_FUNCTION",
				"FMW_INSTALLATION_TYPE",
				"FMW_OS_VERSION",
				"FMW_ARCHITECTURE",
				"FMW_CPU",
				"FMW_MEMORY",
				"FMW_PHY_DISK_CAPACITY",
				"FMW_PRIMARY_PARTITIONS",
				"FMW_LOGICAL_VALUMES",
				"FMW_ADDITIONAL_VOLUME",
				"FMW_NW_INTERFACE_CARD",
				"FMW_CPMPACT_DISK",
				"FMW_SERVER_ROLE",
				"FMW_DOMAIN_NAME",
				"FMW_SEREVR_TCP_IP_ADDR",
				"FMW_DNS_SERVER",
				"FMW_DHCP_CONFIG",
				"FMW_WINS_NO",
				"FMW_ADMIN_ACCOUNTS",
				"FMW_SUBNET",
				"FMW_DNS_SERVER1",
				"FMW_WINS_NO1",
				"FMW_REMARKS",
				"FMW_CREATED_BY",
				"FMW_CREATED_ON",
				"FMW_MODIFIED_BY",
				"FMW_MODIFIED_ON",
				"FMW_ACTIVE_STATUS",
				"FMW_GATEWAY",
				"FMW_LOGICAL_DRIVE1",
				"FMW_LOGICAL_DRIVE2",
				"FMW_LOGICAL_DRIVE3",
				"FMW_LOGICAL_DRIVE4",
				"FMW_LOGICAL_DRIVE5",
				"FMW_LOGICAL_VOLUME1",
				"FMW_LOGICAL_VOLUME2",
				"FMW_LOGICAL_VOLUME3",
				"FMW_LOGICAL_VOLUME4",
				"FMW_LOGICAL_VOLUME5",
				"FMI_ORDER_NO",
				"FMW_MONITORING_TOOL",
				"FMW_ANTIVIRUS",
				"FMW_FLAG"
			);

			//$this->fieldsArray = array("FMW_ID","FBE_INV_NO");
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