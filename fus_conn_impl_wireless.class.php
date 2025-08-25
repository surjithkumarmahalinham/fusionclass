<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_WIRELESS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_WIRELESS extends DBObject
{


	var $FCIW_ID;
	var $FCIW_SU_MOUNT_TYPE ;
	var $FCIW_POP_NAME;
	var $FCIW_SU_IP;
	var $FCIW_POP_CLASS;
	var $FCIW_SUSERIAL_NUM;
	var $FCIW_AP_IP;
	var $FCIW_SU_MODEL;
	var $FCIW_SWITCH_IP;
	var $FCIW_TOWER_HEIGHT;
	var $FCIW_CABLE_LENGTH;
	var $FCIW_AERIAL_DISTANCE;
	var $FCIW_LAT_CO;
	var $FCIW_BUILDING_HEIGHT;
	var $FCIW_LNG_CO;
	var $FCIW_BSTN_NAME;
	var $FCIW_CONN_NOC;
	var $FCIW_BSTN_IP;
	var $FCIW_WIRELESS_MODE;
	var $FCIW_BUILDING_COM;
	var $FCIW_SU_IR;
	var $FCIW_SUIR_FNAME;
	var $FCIW_REMARKS;
	var $FCIW_ACTIVE_STATUS;
	var $FCIW_CREATED_BY;
	var $FCIW_CREATED_ON;
	var $FCIW_MODUFIED_BY;
	var $FCIW_MODIFIED_ON;
	var $FCIW_FLOW_STATUS;
	var $FCIW_AP_SWITCH_PORT;
	var $FCIW_SWITCH_PORT_NO;
	var $FCIW_SWITCH_PORT_IP;
	var $FCIW_L2PATH;
	var $FCIW_TOWER_DEPLOY;
	var $FCIW_BUILDING_MONTHS;
	var $FCIW_FIBER_LENGTH;  
	var $FCIW_BANDWIDTH_CONF;
	var $FCIW_EARTH_READ; 
	var $FCIW_UPS_AVAIL; 
	var $FCIW_TER_PEIP; 
	var $FCI_ID;
	var $FCIW_IS_MAP; 
    var $FCIW_RADIO_MODEL;
	var $FCIW_POSSESSOR; 
    var $FCIW_DEPLOY_TYPE;
	var $FCIW_EXIST_LINK_ID;  
    var $FCIW_SU_INSTALLATION_PHOTO;
    var $FCIW_SU_INSTALLATION_PHOTO1;
    var $FCIW_MAST_PHOTO;
    var $FCIW_MAST_PHOTO1;
    var $FCIW_CABLE_ROUTING_PHOTO;
    var $FCIW_CABLE_ROUTING_PHOTO1;
    var $FCIW_POE_RACK_PHOTO;
    var $FCIW_POE_RACK_PHOTO1;
	var $FCIW_SU_MODE_TYPE;
	var $FCIW_C_LAT_CO;
	var $FCIW_C_LNG_CO;
	var $FCIW_GEO_SRC;


	function FUS_CONN_IMPL_WIRELESS($FCIW_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_WIRELESS", array("FCIW_ID"));

		if (null != $FCIW_ID)
		{
			$this->FCIW_ID = $FCIW_ID;
			$result = $this->Load($this->FCIW_ID);
		}

		return $result;
	}

	function Load($FCIW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIW_ID)))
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
		//		$this->FCIW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIW_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIW_ID);

		return $result;
	}

	function Delete($FCIW_ID=null)
	{
		if (null != $FCIW_ID)
		{
			$result = $this->DeleteByPK(array($FCIW_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIW_ID",
			"FCIW_SU_MOUNT_TYPE",
			"FCIW_POP_NAME",
			"FCIW_SU_IP",
			"FCIW_POP_CLASS",
			"FCIW_SUSERIAL_NUM",
			"FCIW_AP_IP",
			"FCIW_SU_MODEL",
			"FCIW_SWITCH_IP",
			"FCIW_TOWER_HEIGHT",
			"FCIW_CABLE_LENGTH",
			"FCIW_AERIAL_DISTANCE",
			"FCIW_LAT_CO",
			"FCIW_BUILDING_HEIGHT",
			"FCIW_LNG_CO",
			"FCIW_BSTN_NAME",
			"FCIW_CONN_NOC",
			"FCIW_BSTN_IP",
			"FCIW_WIRELESS_MODE",
			"FCIW_BUILDING_COM",
			"FCIW_SU_IR",
			"FCIW_SUIR_FNAME",
			"FCIW_REMARKS",
			"FCIW_ACTIVE_STATUS",
			"FCIW_CREATED_BY",
			"FCIW_CREATED_ON",
			"FCIW_MODUFIED_BY",
			"FCIW_MODIFIED_ON",
			"FCIW_FLOW_STATUS",
			"FCIW_AP_SWITCH_PORT",  
			"FCIW_SWITCH_PORT_NO", 
			"FCIW_SWITCH_PORT_IP", 
			"FCIW_L2PATH",
			"FCIW_TOWER_DEPLOY",
			"FCIW_BUILDING_MONTHS",
			"FCIW_FIBER_LENGTH",
			"FCIW_BANDWIDTH_CONF",
			"FCIW_EARTH_READ",
			"FCIW_UPS_AVAIL",
			"FCIW_TER_PEIP",
			"FCI_ID",
			"FCIW_IS_MAP",
			"FCIW_RADIO_MODEL",
			"FCIW_POSSESSOR",
            "FCIW_DEPLOY_TYPE",
			"FCIW_EXIST_LINK_ID",
		    "FCIW_SU_INSTALLATION_PHOTO",
			"FCIW_SU_INSTALLATION_PHOTO1",
			"FCIW_MAST_PHOTO",
			"FCIW_MAST_PHOTO1",
			"FCIW_CABLE_ROUTING_PHOTO",
			"FCIW_CABLE_ROUTING_PHOTO1",
			"FCIW_POE_RACK_PHOTO",
			"FCIW_POE_RACK_PHOTO1",
			"FCIW_SU_MODE_TYPE",
            "FCIW_C_LAT_CO",
            "FCIW_C_LNG_CO",
			"FCIW_GEO_SRC"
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

	function LoadByFciwId($fciw_id= null)
	{

		if (null == $fciw_id) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " fciw_id = '".$fciw_id."'";

		return DB::ExecuteQuery($query);
	}

	function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;

		$query = "select FCIW_ID from FUS_CONN_IMPL a,FUS_CONN_IMPL_WIRELESS b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}
	
	    function LoadActiveLinks($linkID, $headerID, $customerNo = null) {

        if ($customerNo == null)
            return false;

        $resultArr = array();
        $query = "SELECT DISTINCT I.FCI_LINKID AS LINK_ID FROM FUS_LINK_CONNECTIVITY V JOIN FUS_CONN_IMPL I ON I.FCI_LINKID = V.LINK_ID AND I.FCI_HEADER_ID = V.HEADER_ID WHERE I.FCI_LINKID NOT IN ('" . $linkID . "') AND I.FCI_HEADER_ID NOT IN ('" . $headerID . "') AND V.CUSTOMER_NO = '" . $customerNo . "' AND I.FCI_ACTIVE_STATUS = 'Y' ORDER BY I.FCI_LINKID";

        $result = DB::ExecuteQuery($query);
        foreach ($result as $res) {
            $resultArr[] = $res['LINK_ID'];
        }
        return $resultArr;
    }

}
?>