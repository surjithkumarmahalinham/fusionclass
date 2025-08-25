<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, OCTOBER 7 2009
# DESCRIPTION  : FUS_SIFY_SFA_PARTY_SITE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_SIFY_SFA_PARTY_SITE extends DBObject
{

	var $FSS_ID;
	var $FSS_PARTY_NUMBER;
	var $FSS_PARTY_NAME;
	var $FSS_ADDRESS_NAME;
	var $FSS_ADDRESS1;
	var $FSS_ADDRESS2;
	var $FSS_ADDRESS3;
	var $FSS_CITY;
	var $FSS_STATE;
	var $FSS_POSTAL_CODE;
	var $FSS_TERRITORY;
	var $FSS_SUBSBU;
	var $FSS_BILL_TO_FLAG;
	var $FSS_SHIP_TO_FLAG;
	var $FSS_COUNTRY;
	var $FSS_LOCATION;

	var $FSS_PROCESSED_FLAG;

	var $FSS_PARTY_SITE_ID;
	var $FSS_ERROR_CODE;
	var $FSS_ERROR_DESC;


	var $FSS_CREATED_BY;
	var $FSS_CREATED_ON;
	var $FSS_MODIFIED_BY;
	var $FSS_MODIFIED_ON;





	function FUS_SIFY_SFA_PARTY_SITE($FSS_ID=null)
	{
		parent::DBObject("FUS_SIFY_SFA_PARTY_SITE", array("FSS_ID"));

		if (null != $FSS_ID)
		{
			$this->FSS_ID = $FSS_ID;
			$result = $this->Load($this->FSS_ID);
		}

		return $result;
	}

	function Load($FSS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSS_ID)))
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

		//		$this->FSS_ID = $insertedId;
		return $insertedId;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FSS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSS_ID);

		return $result;
	}


	function Delete($FSS_ID=null)
	{
		if (null != $FSS_ID)
		{
			$result = $this->DeleteByPK(array($FSS_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FSS_ID",
			"FSS_PARTY_NUMBER",
			"FSS_PARTY_NAME",
			"FSS_ADDRESS_NAME",
			"FSS_ADDRESS1",
			"FSS_ADDRESS2",
			"FSS_ADDRESS3",
			"FSS_CITY",
			"FSS_STATE",
			"FSS_POSTAL_CODE",
			"FSS_TERRITORY",
			"FSS_SUBSBU",
			"FSS_BILL_TO_FLAG",
			"FSS_SHIP_TO_FLAG",
			"FSS_COUNTRY",
			"FSS_LOCATION",
			"FSS_PROCESSED_FLAG",
			"FSS_PARTY_SITE_ID",
			"FSS_ERROR_CODE",
			"FSS_ERROR_DESC",
			"FSS_CREATED_BY",
			"FSS_CREATED_ON",
			"FSS_MODIFIED_BY",
			"FSS_MODIFIED_ON"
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


	function getPartyName($party_number){

		//		$sql = "select PARTY_NAME from custom.sify_sfa_fusion_customer_v@fusion2sfa WHERE PARTY_NUMBER =$party_number";
		$sql = "SELECT PARTY_NAME,(ADDRESS1||ADDRESS2||ADDRESS3||ADDRESS4) AS  CUST_ADDRESS,PARTY_NUMBER FROM APPS.HZ_PARTIES@fusion2sfa where party_type = 'ORGANIZATION' AND status = 'A' AND PARTY_NUMBER ='".$party_number."' ORDER BY party_name";
		$res =  DB::ExecuteQuery($sql);
		return $res;
	}


	function filterPartyName($partyName){

		//$sql = "select * from custom.sify_sfa_fusion_customer_v@fusion2sfa WHERE  UPPER(TRIM(PARTY_NAME)) LIKE '".$partyName."%'";
		$sql = "SELECT PARTY_NUMBER,PARTY_NAME FROM APPS.HZ_PARTIES@fusion2airoli where party_type = 'ORGANIZATION' AND status = 'A' AND UPPER(TRIM(PARTY_NAME)) LIKE '".$partyName."%' ORDER BY party_name";

		return DB::ExecuteQuery($sql);

	}

	function filterMitsPartyName($partyName){

		$sql = "SELECT PARTY_NUMBER, PARTY_NAME,NVL(HCA.ACCOUNT_NUMBER,'NA') ACCOUNT_NUMBER FROM APPS.HZ_CUST_ACCOUNTS_ALL@FUSION2SFA HCA,APPS.HZ_PARTIES@fusion2sfa HP where 1=1 AND HP.PARTY_ID=HCA.PARTY_ID(+) AND HP.party_type = 'ORGANIZATION' AND HP.status = 'A' AND UPPER(TRIM(HP.PARTY_NAME)) LIKE '".strtoupper($partyName)."%' ORDER BY HP.party_name";
		return DB::ExecuteQuery($sql);
	}

	function getCityNameSFA($city){
		//		$sql = "select * from custom.sify_sfa_fusion_city_v@fusion2sfa where UPPER(LOOKUP_CODE) = '".strtoupper($city)."'";
		$sql = "SELECT DISTINCT LOOKUP_CODE,DESCRIPTION,TAG FROM apps.fnd_lookup_values@fusion2sfa WHERE lookup_type = 'TAP_CITY' AND enabled_flag = 'Y' AND SYSDATE BETWEEN NVL(start_date_active, SYSDATE) AND NVL(end_date_active, SYSDATE) AND UPPER(LOOKUP_CODE) = '".strtoupper(trim($city))."' ORDER BY lookup_code";
		$res =  DB::ExecuteQuery($sql); 
		return $res; 
	}
	function getAllCityNameSFA(){
		//		$sql = "select * from custom.sify_sfa_fusion_city_v@fusion2sfa where UPPER(LOOKUP_CODE) = '".strtoupper($city)."'";
		$sql = "SELECT DISTINCT LOOKUP_CODE,DESCRIPTION,TAG FROM apps.fnd_lookup_values@fusion2sfa WHERE lookup_type = 'TAP_CITY' AND enabled_flag = 'Y' AND SYSDATE BETWEEN NVL(start_date_active, SYSDATE) AND NVL(end_date_active, SYSDATE) ORDER BY lookup_code ASC";
		$res =  DB::ExecuteQuery($sql);
		return $res;
	}


}
?>