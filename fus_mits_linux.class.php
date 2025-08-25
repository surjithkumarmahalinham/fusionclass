<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITS_LINUX extends DBObject
{
		var $FML_ID;
		var $FMS_ID;
		var $FML_SERVER_NAME;
		var $FML_FUNCTION;
		var $FML_INSTALLATION_TYPE;
		var $FML_OS_VERSION;
		var $FML_ARCHITECTURE;
		var $FML_CPU;
		var $FML_MEMORY;
		var $FML_PHY_DISK_CAPACITY;
		var $FML_PRIMARY_PARTITIONS;
		var $FML_LOGICAL_VALUMES;
		var $FML_NW_INTERFACE_CARD;
		var $FML_CPMPACT_DISK;
		var $FML_SERVER_ROLE;
		var $FML_KERNEL_VERSION;
		var $FML_DOMAIN_NAME;
		var $FML_SEREVR_TCP_IP_ADDR;
		var $FML_DNS_SERVER;
		var $FML_DHCP_CONFIG;
		var $FML_ADD_ON_PACKAGE;
		var $FML_ADMIN_ACCOUNTS;
		var $FML_SUBNET;
		var $FML_DNS_SERVER1;
		var $FML_GATEWAY;
		var $FML_CREATED_BY;
		var $FML_CREATED_ON;
		var $FML_MODIFIED_BY;
		var $FML_MODIFIED_ON;
		var $FML_ACTIVE_STATUS;
		var $FML_SWAPSIZE;
		var $FML_REMARKS;	
		var $FML_FLAG;
		var $FML_LOGICAL_DRIVE1;
		var $FML_LOGICAL_DRIVE2;
		var $FML_LOGICAL_DRIVE3;
		var $FML_LOGICAL_DRIVE4;
		var $FML_LOGICAL_DRIVE5;
		var $FML_LOGICAL_VOLUME1;
		var $FML_LOGICAL_VOLUME2;
		var $FML_LOGICAL_VOLUME3;
		var $FML_LOGICAL_VOLUME4;
		var $FML_LOGICAL_VOLUME5;
		var $FMI_ORDER_NO;

	
	function FUS_MITS_LINUX($FML_ID=null)
	{
		parent::DBObject("FUS_MITS_LINUX", array("FML_ID"));

		if (null != $FML_ID)
		{
			$this->FML_ID = $FML_ID;
			$result = $this->Load($this->FML_ID);
		}

		return $result;
	}

	function Load($FML_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FML_ID)))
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
		//		$this->FML_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FML_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FML_ID);

		return $result;
	}


	function Delete($FML_ID=null)
	{
		if (null != $FML_ID)
		{
			$result = $this->DeleteByPK(array($FML_ID),$rowsDeleted);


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
				"FML_ID",
				"FMS_ID",
				"FML_SERVER_NAME",
				"FML_FUNCTION",
				"FML_INSTALLATION_TYPE",
				"FML_OS_VERSION",
				"FML_ARCHITECTURE",
				"FML_CPU",
				"FML_MEMORY",
				"FML_PHY_DISK_CAPACITY",
				"FML_PRIMARY_PARTITIONS",
				"FML_LOGICAL_VALUMES",
				"FML_NW_INTERFACE_CARD",
				"FML_CPMPACT_DISK",
				"FML_SERVER_ROLE",
				"FML_KERNEL_VERSION",
				"FML_DOMAIN_NAME",
				"FML_SEREVR_TCP_IP_ADDR",
				"FML_DNS_SERVER",
				"FML_DHCP_CONFIG",
				"FML_ADD_ON_PACKAGE",
				"FML_ADMIN_ACCOUNTS",
				"FML_SUBNET",
				"FML_DNS_SERVER1",
				"FML_GATEWAY",
				"FML_REMARKS",
				"FML_CREATED_BY",
				"FML_CREATED_ON",
				"FML_MODIFIED_BY",
				"FML_MODIFIED_ON",
				"FML_ACTIVE_STATUS",
				"FML_SWAPSIZE",
				"FMI_ORDER_NO",
				"FML_FLAG",
				"FML_LOGICAL_DRIVE1",
				"FML_LOGICAL_DRIVE2",
				"FML_LOGICAL_DRIVE3",
				"FML_LOGICAL_DRIVE4",
				"FML_LOGICAL_DRIVE5",
				"FML_LOGICAL_VOLUME1",
				"FML_LOGICAL_VOLUME2",
				"FML_LOGICAL_VOLUME3",
				"FML_LOGICAL_VOLUME4",
				"FML_LOGICAL_VOLUME5"
			);

			//$this->fieldsArray = array("FML_ID","FBE_INV_NO");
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