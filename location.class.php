<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : JUNE - 17TH 2009
# DESCRIPTION  : LOCATION CLASS
############################################################################
class LOCATION extends DBObject
{
	
			var $LOCATIONID;
			var $STATUS;
			var $CUR_USER;
			var $BSTN;
			var $POP_CLASS;
			var $POP;
			var $SALESID;
			var $SPOKE_ID;
			var $HUB_ID;
			var $LOCATION_ID;
			var $ADDRESS_LINE_1;
			var $CITY;
			var $PINCODE;
			var $PHONE_2;
			var $LOCAL_LOOP_TYPE;
			var $LOCAL_LOOP_BANDWIDTH;
			var $AP;
			var $HEIGHT_OF_TOWER;
			var $SU_MOUNT_TYPE;
			var $PROVIDER;
			var $PORT_BANDWIDTH;
			var $EMAIL;
			var $PHONE_1;
			var $STATE;
			var $ADDRESS_LINE_2;
			var $FEASIBILITY_DT;
			var $FEASIBILITY_CHECK;
			var $FEASIBILITY_CRDT;
			var $FTO_CRDATE;
			var $FTO_UPDATE;
			var $STATUS_FTO;
			var $LOCATION_LIST;
			var $LOCATION_NAME;
			var $COMMENTS_FROM_FTO;
			var $CUSTOMER_NAME;
			var $CUSTOMER_ID;
			var $SALES_USER_ID;
			var $FTO_USER_ID;
			var $CUSTOMER_COMMUNICATION;
			var $CUST_LIST;
			var $SECONDARY_STATUS;
			var $SYS_DATE;
			var $FTO_FILTER;
			var $SU_LIST;
			var $PREFERRED_OPERATOR;
			var $PRE_OPERATOR_LIST;
			var $DEVIATIONS_IF_ANY;
			var $DEVIATIONS_LIST;
			var $COMMETS_FROM_SALES;
			var $COMMUNICATION_COMMENT;
			var $MAIL_BODY;
			var $CONTACT_PERSON_NAME;
			var $LAT_MINUTES;
			var $LAT_DEGREES;
			var $LNG_DEGREES;
			var $LNG_MINUTES;
			var $LAT_SECONDS;
			var $LNG_SECONDS;
			var $CABLE_LENGTH;
			var $BUILDING_HEIGHT;
			var $ROOF_RIGHT_AVAILABLE;
			var $RADIO_FIRMWARE_VERSION_A;
			var $RADIO_FIRMWARE_VERSION_SU;
			var $SWITCH_PORT_AVAILABLE;
			var $VLAN_AVAILABLE;
			var $SELECT_BROADBAND; 
 

	function LOCATION($LOCATIONID=null)
	{
		
		 
		parent::DBObject("LOCATION", array("LOCATIONID"));
		
		if (null != $LOCATIONID)
		{
			$this->LOCATIONID = $LOCATIONID;
			$result = $this->Load($this->LOCATIONID);
			 
		}

		return $result;
	}

	function Load($LOCATIONID)
	{
		 
		if ($loaded_feasibility = $this->LoadByPK(array($LOCATIONID)))
		{
			 
			$this->SetValuesToMembers($loaded_feasibility[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

	
	
	function LoadBySalesId($SalesId= null)
	{

		if (null == $SalesId) return false;

		$query = "select * from ".$this->tableName." where ";
		 
		$query .= " salesid = '".$SalesId."'";
		 
		return DB::ExecuteQuery($query);
		 

	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

		//		if (!$success)	return false;
		//		$this->LOCATIONID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->LOCATIONID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->LOCATIONID);

		return $result;
	}


	function Delete($LOCATIONID=null)
	{
		if (null != $LOCATIONID)
		{
			$result = $this->DeleteByPK(array($LOCATIONID),$rowsDeleted);
			
			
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
			$this->fieldsArray = array(	"LOCATIONID",
											"STATUS",
											"CUR_USER",
											"BSTN",
											"POP_CLASS",
											"POP",
											"SALESID",
											"SPOKE_ID",
											"HUB_ID",
											"LOCATION_ID",
											"ADDRESS_LINE_1",
											"CITY",
											"PINCODE",
											"PHONE_2",
											"LOCAL_LOOP_TYPE",
											"LOCAL_LOOP_BANDWIDTH",
											"AP",
											"HEIGHT_OF_TOWER",
											"SU_MOUNT_TYPE",
											"PROVIDER",
											"PORT_BANDWIDTH",
											"EMAIL",
											"PHONE_1",
											"STATE",
											"ADDRESS_LINE_2",
											"FEASIBILITY_DT",
											"FEASIBILITY_CHECK",
											"FEASIBILITY_CRDT",
											"FTO_CRDATE",
											"FTO_UPDATE",
											"STATUS_FTO",
											"LOCATION_LIST",
											"LOCATION_NAME",
											"COMMENTS_FROM_FTO",
											"CUSTOMER_NAME",
											"CUSTOMER_ID",
											"SALES_USER_ID",
											"FTO_USER_ID",
											"CUSTOMER_COMMUNICATION",
											"CUST_LIST",
											"SECONDARY_STATUS",
											"SYS_DATE",
											"FTO_FILTER",
											"SU_LIST",
											"PREFERRED_OPERATOR",
											"PRE_OPERATOR_LIST",
											"DEVIATIONS_IF_ANY",
											"DEVIATIONS_LIST",
											"COMMETS_FROM_SALES",
											"COMMUNICATION_COMMENT",
											"MAIL_BODY",
											"CONTACT_PERSON_NAME",
											"LAT_MINUTES",
											"LAT_DEGREES",
											"LNG_DEGREES",
											"LNG_MINUTES",
											"LAT_SECONDS",
											"LNG_SECONDS",
											"CABLE_LENGTH",
											"BUILDING_HEIGHT",
											"ROOF_RIGHT_AVAILABLE",
											"RADIO_FIRMWARE_VERSION_A",
											"RADIO_FIRMWARE_VERSION_SU",
											"SWITCH_PORT_AVAILABLE",
											"VLAN_AVAILABLE",
											"SELECT_BROADBAND");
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