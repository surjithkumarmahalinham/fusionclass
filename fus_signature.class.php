<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : MONDAY, AUGUST 10 2009
# DESCRIPTION  : FUS_SIGNATURE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_SIGNATURE extends DBObject
{

	var $FS_ID;
	var $FS_SOW_LOCATIONID;
	var $FS_SOW_FEASIBILITYID;
	var $FS_SERVER_ACTION;
	var $FS_CLIENT_ACTION;
	var $FS_CRITICAL_ACTION;
	var $FS_HIGH_ACTION;
	var $FS_MEDIUM_ACTION;
	var $FS_LOW_ACTION;
	var $FS_BO_ACTION;
	var $FS_DCE_ACTION;
	var $FS_DNS_ACTION;
	var $FS_FTP_ACTION;
	var $FS_H323_ACTION;
	var $FS_HTTP_ACTION;
	var $FS_ICMP_ACTION;
	var $FS_IM_ACTION;
	var $FS_IMAP_ACTION;
	var $FS_LDAP_ACTION;
	var $FS_MSSQL_ACTION;
	var $FS_NBSS_ACTION;
	var $FS_P2P_ACTION;
	var $FS_POP3_ACTION;
	var $FS_RADIUS_ACTION;
	var $FS_RPC_ACTION;
	var $FS_SIP_ACTION;
	var $FS_SMTP_ACTION;
	var $FS_SNMP_ACTION;
	var $FS_SSH_ACTION;
	var $FS_SSL_ACTION;
	var $FS_TCP_ACTION;
	var $FS_TELNET_ACTION;
	var $FS_UDP_ACTION;
	var $FS_OTHER_ACTION;
	var $FS_ASP_ACTION;
	var $FS_ADOBE_ACTION;
	var $FS_APACHE_ACTION;
	var $FS_APPLE_ACTION;
	var $FS_CA_ACTION;
	var $FS_CGI_ACTION;
	var $FS_CISCO_ACTION;
	var $FS_DB2_ACTION;
	var $FS_HP_ACTION;
	var $FS_IBM_ACTION;
	var $FS_IE_ACTION;
	var $FS_IIS_ACTION;
	var $FS_IM2_ACTION;
	var $FS_IPS_ACTION;
	var $FS_MSSQL2_ACTION;
	var $FS_MSEXC_ACTION;
	var $FS_MSOFF_ACTION;
	var $FS_MAIL_ACTION;
	var $FS_MEDIA_ACTION;
	var $FS_MOZILA_ACTION;
	var $FS_MYSQL_ACTION;
	var $FS_NETSCAPE_ACTION;
	var $FS_NOVELL_ACTION;
	var $FS_ORACLE_ACTIO;
	var $FS_P2P2_ACTION;
	var $FS_PHP_ACTION;
	var $FS_POST_ACTION;
	var $FS_REAL_ACTION;
	var $FS_SAP_ACTION;
	var $FS_SCADA_ACTION;
	var $FS_SAMBA_ACTION;
	var $FS_SENDMAIL_ACTION;
	var $FS_SUN_ACTION;
	var $FS_VERITAS_ACTION;
	var $FS_WINAMP_ACTION;
	var $FS_CREATED_BY;
	var $FS_CREATED_ON;


	function FUS_SIGNATURE($FS_ID=null)
	{
		parent::DBObject("FUS_SIGNATURE", array("FS_ID"));

		if (null != $FS_ID)
		{
			$this->FS_ID = $FS_ID;
			$result = $this->Load($this->FS_ID);
		}

		return $result;
	}

	function Load($FS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FS_ID)))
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
		//		$this->FS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FS_ID);

		return $result;
	}


	function Delete($FS_ID=null)
	{
		if (null != $FS_ID)
		{
			$result = $this->DeleteByPK(array($FS_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FS_ID",			 
			"FS_SOW_LOCATIONID",
			"FS_SOW_FEASIBILITYID",
			"FS_SERVER_ACTION",
			"FS_CLIENT_ACTION",
			"FS_CRITICAL_ACTION",
			"FS_HIGH_ACTION",
			"FS_MEDIUM_ACTION",
			"FS_LOW_ACTION",
			"FS_BO_ACTION",
			"FS_DCE_ACTION",
			"FS_DNS_ACTION",
			"FS_FTP_ACTION",
			"FS_H323_ACTION",
			"FS_HTTP_ACTION",
			"FS_ICMP_ACTION",
			"FS_IM_ACTION",
			"FS_IMAP_ACTION",
			"FS_LDAP_ACTION",
			"FS_MSSQL_ACTION",
			"FS_NBSS_ACTION",
			"FS_P2P_ACTION",
			"FS_POP3_ACTION",
			"FS_RADIUS_ACTION",
			"FS_RPC_ACTION",
			"FS_SIP_ACTION",
			"FS_SMTP_ACTION",
			"FS_SNMP_ACTION",
			"FS_SSH_ACTION",
			"FS_SSL_ACTION",
			"FS_TCP_ACTION",
			"FS_TELNET_ACTION",
			"FS_UDP_ACTION",
			"FS_OTHER_ACTION",
			"FS_ASP_ACTION",
			"FS_ADOBE_ACTION",
			"FS_APACHE_ACTION",
			"FS_APPLE_ACTION",
			"FS_CA_ACTION",
			"FS_CGI_ACTION",
			"FS_CISCO_ACTION",
			"FS_DB2_ACTION",
			"FS_HP_ACTION",
			"FS_IBM_ACTION",
			"FS_IE_ACTION",
			"FS_IIS_ACTION",
			"FS_IM2_ACTION",
			"FS_IPS_ACTION",
			"FS_MSSQL2_ACTION",
			"FS_MSEXC_ACTION",
			"FS_MSOFF_ACTION",
			"FS_MAIL_ACTION",
			"FS_MEDIA_ACTION",
			"FS_MOZILA_ACTION",
			"FS_MYSQL_ACTION",
			"FS_NETSCAPE_ACTION",
			"FS_NOVELL_ACTION",
			"FS_ORACLE_ACTIO",
			"FS_P2P2_ACTION",
			"FS_PHP_ACTION",
			"FS_POST_ACTION",
			"FS_REAL_ACTION",
			"FS_SAP_ACTION",
			"FS_SCADA_ACTION",
			"FS_SAMBA_ACTION",
			"FS_SENDMAIL_ACTION",
			"FS_SUN_ACTION",
			"FS_VERITAS_ACTION",
			"FS_WINAMP_ACTION",
			"FS_CREATED_BY",
			"FS_CREATED_ON"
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