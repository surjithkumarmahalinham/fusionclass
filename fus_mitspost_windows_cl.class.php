<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_WINDOWS_CL extends DBObject
{
	var $FMWC_ID;
	var $FMWC_REMOTE_CONN_ALLOWED;
	var $FMWC_AUNTIVIRUS_INST;
	var $FMWC_MONITORING_CLIENT;
	var $FMWC_IIS_INST;
	var $FMWC_FTP_PUB_SERV;
	var $FMWC_WIN_FIREWALL_SET;
	var $FMWC_TCP_NET_SERV;
	var $FMWC_PRINTER_SERV;
	var $FMWC_MANAGED_SERV;
	var $FMWC_WIN_LICENSE_ACTIV;
	var $FMWC_STOP_WIN_AUTO_UPD;
	var $FMWC_PAGE_SETTINGS;
	var $FMWC_EVENT_VIEWER;
	var $FMWC_VM_TOOLS;
	var $FMWC_SERVER_ROLES;
	var $FMWC_AD_ACTIVITY;
	var $FMWC_CREATED_ON;
	var $FMWC_CREATED_BY;
	var $FMWC_MODIFIED_ON;
	var $FMWC_MODIFIED_BY;
	var $FMWC_ACTIVE_STATUS;
	var $FMI_ORDER_NO;
	var $FMWC_REMARKS;
	var $FMWC_CD_MOUNT_REQ;
	var $FMWC_CD_VERSION;
	var $FMW_ID;
	var $FMI_LINK_ID;
	var $FMWC_HOSTNAME;
	var $FMWC_FUNCTIONALITY;
	var $FMWC_IP_ADDRESS;

		

	function FUS_MITSPOST_WINDOWS_CL($FMWC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_WINDOWS_CL", array("FMWC_ID"));

		if (null != $FMWC_ID)
		{
			$this->FMWC_ID = $FMWC_ID;
			$result = $this->Load($this->FMWC_ID);
		}

		return $result;
	}

	function Load($FMWC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMWC_ID)))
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
		//		$this->FMWC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMWC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMWC_ID);

		return $result;
	}


	function Delete($FMWC_ID=null)
	{
		if (null != $FMWC_ID)
		{
			$result = $this->DeleteByPK(array($FMWC_ID),$rowsDeleted);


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
			"FMWC_ID",
			"FMWC_REMOTE_CONN_ALLOWED",
			"FMWC_AUNTIVIRUS_INST",
			"FMWC_MONITORING_CLIENT",
			"FMWC_IIS_INST",
			"FMWC_FTP_PUB_SERV",
			"FMWC_WIN_FIREWALL_SET",
			"FMWC_TCP_NET_SERV",
			"FMWC_PRINTER_SERV",
			"FMWC_MANAGED_SERV",
			"FMWC_WIN_LICENSE_ACTIV",
			"FMWC_STOP_WIN_AUTO_UPD",
			"FMWC_PAGE_SETTINGS",
			"FMWC_EVENT_VIEWER",
			"FMWC_VM_TOOLS",
			"FMI_LINK_ID",
			"FMWC_SERVER_ROLES",
			"FMWC_AD_ACTIVITY",
			"FMWC_CREATED_ON",
			"FMWC_CREATED_BY",
			"FMWC_MODIFIED_ON",
			"FMWC_MODIFIED_BY",
			"FMWC_ACTIVE_STATUS",
			"FMI_ORDER_NO",
			"FMWC_REMARKS",
			"FMWC_CD_MOUNT_REQ",
			"FMWC_CD_VERSION",
			"FMWC_HOSTNAME",
			"FMWC_FUNCTIONALITY",
			"FMWC_IP_ADDRESS",
			"FMW_ID"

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