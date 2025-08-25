<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : SOW_LOCATION CLASS
############################################################################

class SOW_LOCATION extends DBObject
{

	var $SOW_LOCATIONID;
	var $STATUS;
	var $ROOF_RIGHT_AVAILABLE;
	var $CUR_USER ;
	var $BSTN ;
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
	var $SERVICE_TYPE;
	var $LINK_CATEGORY;
	var $INTERNET_PATH;
	var $ACCEPTED;
	var $FEASIBILITY_DT;
	var $FEASIBILITY_CHECK;
	var $SOW_LOCATION_NAME;
	var $QOS_REQUIRED_IN_LASTMILE;
	var $SERVICE_CATEGORY;
	var $SU_MOUNT_TYPE;
	var $PROVIDER;
	var $PORT_BANDWIDTH;
	var $EMAIL;
	var $PHONE_1;
	var $STATE;
	var $ADDRESS_LINE_2;
	var $LOCAL_LOOP_PROTOCOL; 
	var $LOCATIONID;
	var $CUSTOMER_NAME;
	var $CUSTOMER_ID;
	var $SOW_ID;
	var $RSDG_UPDATED_DATE;
	var $RSDG_USER_ID;
	var $RSDG_STATUS;
	var $LOCATION_NAME;
	var $STATUS_OPG;
	var $OPG_CRDATE;
	var $STATUS_SDH;
	var $SDH_CRDATE;
	var $OPG_USER_ID;
	var $SDH_USER_ID;
	var $STATUS_TH;
	var $TH_USER_ID;
	var $STATUS_SAH;
	var $TH_CRDATE;
	var $SAH_CRDATE;
	var $SAH_USER_ID;
	var $PSALE_USER_ID;
	var $PRE_SALE_CRDATE;
	var $STATUS_PSALE;
	var $STATUS_PMO;
	var $PMO_CRDATE;
	var $PMO_USER_ID;
	var $COMMENTS_FROM_FTO;
	var $COMMETS_FROM_RSDG;
	var $COMMETS_FROM_SDH;
	var $COMMNET_FROM_TH;
	var $COMMENT_FROM_SAH;
	var $LANIP_DOC_ID;
	var $LAN_DOC_ID;
	var $BGP_DOC_ID;
	var $SECONDARY_STATUS;
	var $LOCAL_LOOP_VALUE;	 
	var $LAN_IP_DOC_ID;
	var $BGP_QOS_ANNEXURE_ID;
	var $LAN_SEGMENT_ANNEXURE_ID;
	var $LOCAL_LOOP_REQUIRED_DATE;
	var $REJ_REASON;
	var $REASON_FOR_REJECTION;
	var $PMO_REJ_REASON;
	var $CONTACT_PERSON_NAME;

	//CAF LOCATION RELARED FIELDS
	var $LOC_EXPRESSCONNECT;
	var $LOC_VALUEADDED;
	var $LOC_BUNDLED;
	var $LOC_CLEANCONNECT;
	var $LOC_SEC_LASTMILE;
	var $LOC_SEC_PORT_BW;
	var $LOC_SEC_LOOP_BW;
	var $LOC_TER_LASTMILE ;
	var $LOC_TER_PORT_BW ;
	var $LOC_TER_LOOP_BW ;
	var $LOC_PRI1;
	var $LOC_SEC1;
	var $LOC_WBB1;
	var $LOC_LAST1 ;
	var $LOC_CC1;
	var $LOC_PRI;
	var $LOC_SEC;
	var $LOC_WBB;
	var $LOC_LAST;
	var $LOC_CC;
	var $LOC_IS_SELECT;
	
	//SOF LOCATION RELATED FIELDS
	var $LOC_SP_SERVINGPOP;
	var $LOC_SP_ISP;
	var $LOC_SA_ROUTINGINFO;
	var $LOC_SA_ROUTINGPRO;
	var $LOC_SA_PUBPRIVATE;
	var $LOC_SA_ASN;
	var $LOC_SA_IPADDRESS;
	var $LOC_SA_APNIC;
	var $LOC_SA_DESC;
	var $LOC_SLA_REPORTING;
	var $LOC_SLA_SSN;
	var $LOC_SLA_LINK;
	var $LOC_SLA_SERVICEAVAIL;
	var $LOC_SLA_PACKET;
	var $LOC_SLA_LETENCY;
	

	function SOW_LOCATION($SOW_LOCATIONID=null)
	{


		parent::DBObject("SOW_LOCATION", array("SOW_LOCATIONID"));

		if (null != $SOW_LOCATIONID)
		{
			$this->SOW_LOCATIONID = $SOW_LOCATIONID;
			$result = $this->Load($this->SOW_LOCATIONID);

		}

		return $result;
	}

	function Load($SOW_LOCATIONID)
	{

		if ($loaded_SOW_LOCATION = $this->LoadByPK(array($SOW_LOCATIONID)))
		{

			$this->SetValuesToMembers($loaded_SOW_LOCATION[0]);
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

		$query = "SELECT  SOW_LOCATIONID FROM ".$this->tableName." WHERE ";
		$query .= " SALESID = '".$SalesId."'";

		return DB::ExecuteQuery($query);


	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

		//		if (!$success)	return false;
		//		$this->SOW_LOCATIONID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->SOW_LOCATIONID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->SOW_LOCATIONID);

		return $result;
	}


	function Delete($SOW_LOCATIONID=null)
	{
		if (null != $SOW_LOCATIONID)
		{
			$result = $this->DeleteByPK(array($SOW_LOCATIONID),$rowsDeleted);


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
			$this->fieldsArray = array("SOW_LOCATIONID",
			"STATUS",
			"ROOF_RIGHT_AVAILABLE",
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
			"SERVICE_TYPE",
			"LINK_CATEGORY",
			"INTERNET_PATH",
			"ACCEPTED",
			"FEASIBILITY_DT",
			"FEASIBILITY_CHECK",
			"SOW_LOCATION_NAME",
			"QOS_REQUIRED_IN_LASTMILE",
			"SERVICE_CATEGORY",
			"SU_MOUNT_TYPE",
			"PROVIDER",
			"PORT_BANDWIDTH",
			"EMAIL",
			"PHONE_1",
			"STATE",
			"ADDRESS_LINE_2",
			"LOCAL_LOOP_PROTOCOL", 
			"LOCATIONID",
			"CUSTOMER_NAME",
			"CUSTOMER_ID",
			"SOW_ID",
			"RSDG_UPDATED_DATE",
			"RSDG_USER_ID",
			"RSDG_STATUS",
			"LOCATION_NAME",
			"STATUS_OPG",
			"OPG_CRDATE",
			"STATUS_SDH",
			"SDH_CRDATE",
			"OPG_USER_ID",
			"SDH_USER_ID",
			"STATUS_TH",
			"TH_USER_ID",
			"STATUS_SAH",
			"TH_CRDATE",
			"SAH_CRDATE",
			"SAH_USER_ID",
			"PSALE_USER_ID",
			"PRE_SALE_CRDATE",
			"STATUS_PSALE",
			"STATUS_PMO",
			"PMO_CRDATE",
			"PMO_USER_ID",
			"COMMENTS_FROM_FTO",
			"COMMETS_FROM_RSDG",
			"COMMETS_FROM_SDH",
			"COMMNET_FROM_TH",
			"COMMENT_FROM_SAH",
			"LANIP_DOC_ID",
			"LAN_DOC_ID",
			"BGP_DOC_ID",
			"SECONDARY_STATUS",
			"LOCAL_LOOP_VALUE",			 
			"LAN_IP_DOC_ID",
			"BGP_QOS_ANNEXURE_ID",
			"LAN_SEGMENT_ANNEXURE_ID",
			"LOCAL_LOOP_REQUIRED_DATE",
			"REJ_REASON",
			"REASON_FOR_REJECTION",
			"PMO_REJ_REASON",
			"CONTACT_PERSON_NAME",
			"LOC_EXPRESSCONNECT",
			"LOC_VALUEADDED",
			"LOC_BUNDLED",
			"LOC_CLEANCONNECT",
			"LOC_SEC_LASTMILE",
			"LOC_SEC_PORT_BW",
			"LOC_SEC_LOOP_BW",
			"LOC_TER_LASTMILE",
			"LOC_TER_PORT_BW",
			"LOC_TER_LOOP_BW",
			"LOC_PRI1",
			"LOC_SEC1",
			"LOC_WBB1",
			"LOC_LAST1",
			"LOC_CC1",
			"LOC_PRI",
			"LOC_SEC",
			"LOC_WBB",
			"LOC_LAST",
			"LOC_CC",			
			"LOC_IS_SELECT",
			"LOC_SP_SERVINGPOP",
			"LOC_SP_ISP",
			"LOC_SA_ROUTINGINFO",
			"LOC_SA_ROUTINGPRO",
			"LOC_SA_PUBPRIVATE",
			"LOC_SA_ASN",
			"LOC_SA_IPADDRESS",
			"LOC_SA_APNIC",
			"LOC_SA_DESC",
			"LOC_SLA_REPORTING",
			"LOC_SLA_SSN",
			"LOC_SLA_LINK",
			"LOC_SLA_SERVICEAVAIL",
			"LOC_SLA_PACKET",
			"LOC_SLA_LETENCY");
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