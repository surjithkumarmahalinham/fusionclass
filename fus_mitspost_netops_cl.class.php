<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 11-09-2015
# DESCRIPTION  : FUS_MITSPOST_NETOPS_CL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_MITSPOST_NETOPS_CL extends DBObject {

 	var $FMNC_ID;
	var $FMMU_ID;
	var $FMI_LINK_ID;
	var $FMI_ORDER_NO;
	var $FMNC_VLAN_NAME;
	var $FMNC_VLAN_IP;
	var $FMNC_PUBLIC_IP;
	var $FMNC_NAT_IP;
	var $FMNC_TAC_NO;
	var $FMNC_DC_NAME;
	var $FMNC_CUS_TYPE;
	var $FMNC_PE_IP;
	var $FMNC_PE_CONFIG;
	var $FMNC_FIREWALL_IP;
	var $FMNC_FIRE_MANG_IP;
	var $FMNC_SUBSCRIBE;
	var $FMNC_BANDWIDTH_RANGE;
	var $FMNC_POLICIES_SUB;
	var $FMNC_FCRF_FORM;
	var $FMNC_LOAD_BAL;
	var $FMNC_NUM_OF_VIP;
	var $FMNC_VIP_IP;
	var $FMNC_LB_MANG_IP;
	var $FMNC_L2_PATH;
	var $FMNC_REMARKS;
	var $FMNC_CREATED_ON;
	var $FMNC_CREATED_BY;
	var $FMNC_MODIFIED_ON;
	var $FMNC_MODIFIED_BY;
	var $FMNC_ACTIVE_STATUS;
	var $FMNC_SWITCH_END_CONFIG;
	var $FMNC_DC_TIER;
	var $FMNC_DC_TIER2;
	var $FMNC_DC_TIER3;
	var $FMNC_VIP_ENABLED;
	var $FMNC_FIREWALL;
	var $FMNC_BANDWIDTH;
	var $FMNC_LAN_OPT;
	var $FMNC_LAN_IP;
        var $FMNC_UNIQUE_NO;
        var $FMNC_CUST_NO;

function FUS_MITSPOST_NETOPS_CL($FMNC_ID = null) { 

        parent::DBObject("FUS_MITSPOST_NETOPS_CL", array("FMNC_ID"));
        $result = array();
        if (null != $FMNC_ID) {
            $this->FMNC_ID = $FMNC_ID;
            $result = $this->Load($this->FMNC_ID);
        }
        return $result;

    }

function Load($FMNC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMNC_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

function Insert() {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FMNC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FMNC_ID);

        return $result;
    }

function Delete($FMNC_ID = null) {
        if (null != $FMNC_ID) {
            $result = $this->DeleteByPK(array($FMNC_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
    }

function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
	"FMNC_ID",
	"FMMU_ID",
	"FMI_LINK_ID",
	"FMI_ORDER_NO",
	"FMNC_VLAN_NAME",
	"FMNC_VLAN_IP",
	"FMNC_PUBLIC_IP",
	"FMNC_NAT_IP",
	"FMNC_TAC_NO",
	"FMNC_DC_NAME",
	"FMNC_CUS_TYPE",
	"FMNC_PE_IP",
	"FMNC_PE_CONFIG",
	"FMNC_FIREWALL_IP",
	"FMNC_FIRE_MANG_IP",
	"FMNC_SUBSCRIBE",
	"FMNC_BANDWIDTH_RANGE",
	"FMNC_POLICIES_SUB",
	"FMNC_FCRF_FORM",
	"FMNC_LOAD_BAL",
	"FMNC_NUM_OF_VIP",
	"FMNC_VIP_IP",
	"FMNC_LB_MANG_IP",
	"FMNC_L2_PATH",
	"FMNC_REMARKS",
	"FMNC_CREATED_ON",
	"FMNC_CREATED_BY",
	"FMNC_MODIFIED_ON",
	"FMNC_MODIFIED_BY",
	"FMNC_ACTIVE_STATUS",
	"FMNC_SWITCH_END_CONFIG",
										"FMNC_DC_TIER",
	"FMNC_DC_TIER2",
	"FMNC_DC_TIER3",
										"FMNC_VIP_ENABLED",
										"FMNC_FIREWALL",
										"FMNC_BANDWIDTH",
										"FMNC_LAN_OPT",
                                        "FMNC_LAN_IP",
                                        "FMNC_UNIQUE_NO",
                                        "FMNC_CUST_NO"
           );
        }
    }

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
} 