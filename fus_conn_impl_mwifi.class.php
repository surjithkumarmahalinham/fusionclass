<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 25-02-2020
# DESCRIPTION  : FUS_CONN_IMPL_MWIFI

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_MWIFI extends DBObject {

 	var $FCI_GENERATED_LINK_ID;
	var $FCI_MWIFI_REMARKS;
	var $FCI_SITE_PHOTOGRAPH;
	var $FCI_NETWORK_DIAGRAM;
	var $FCI_MWIFI_TEAM_REMARK;
	var $FCI_LINKID;
	var $FCI_CPPM_IP;
	var $FCI_AIRWAWE;
	var $FCI_CPPM_VDOM_NAME;
	var $FCI_AIRWAVE_VDOM_NAME;
	var $FCI_HEATMAP_UPLOAD;
	var $FCI_REMARKS;
	var $FCI_YES_CHEKBOX;
	var $FCI_WLC_LICENSE_LOADED;
	var $FCI_WLC_PASSWORD_ADMIN;
	var $FCI_SOLUTION_DOCUMENT;
	var $FCI_CREATED_DATE;
	var $FCI_MODIFIED;
	var $FCI_DEALLOCATED_REMARKS;
	var $FCI_ADD_AP_CPONT;
	var $FCI_ADD_AP_REMARK;
	var $FCI_RSDE_REMARK_NMS;
	var $FCI_CEP_ONBOARDING_REMARK;
	var $FCI_MWIFI_AIR_ONBORD_REMARK;
	var $FCI_HARDWRE_ROUTER_COUNT;
	var $FCI_HARDWRE_SWITCH_COUNT;
	var $FCI_HARDWRE_ACCESS_POINT_COUNT;
    var $FCI_ID;
	var $FCI_CREATED_ON;
	var $FCI_CREATED_BY;
	var $FCI_UPDATED_BY;
	var $FCI_UPDATED_ON;
	var $FCI_CEP_ON_CREATED_ON;
	var $FCI_CEP_ON_CREATED_BY;
	var $FCI_NMS_CREATED_ON;
	var $FCI_NMS_CREATED_BY;
	var $FCI_MWIFI_CRE_BY;
    var $FCI_MWIFI_CRE_ON;
	var $FCI_AP_DEVICE_CLOCK;
	var $FCI_AP_PORT_VLAN;
	var $FCI_AP_WAN_LINK_MPLS_LINK;


function FUS_CONN_IMPL_MWIFI($FCI_LINKID = null) { 

        parent::DBObject("FUS_CONN_IMPL_MWIFI", array("FCI_LINKID"));
        $result = array();
        if (null != $FCI_LINKID) {
            $this->FCI_LINKID = $FCI_LINKID;
            $result = $this->Load($this->FCI_LINKID);
        }
        return $result;

    }

function Load($FCI_LINKID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI_LINKID)))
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

        $result = $this->UpdateByPK(array($this->FCI_LINKID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCI_LINKID);

        return $result;
    }

function Delete($FCI_LINKID = null) {
        if (null != $FCI_LINKID) {
            $result = $this->DeleteByPK(array($FCI_LINKID), $rowsDeleted);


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
	"FCI_GENERATED_LINK_ID",
	"FCI_MWIFI_REMARKS",
	"FCI_SITE_PHOTOGRAPH",
	"FCI_NETWORK_DIAGRAM",
	"FCI_MWIFI_TEAM_REMARK",
	"FCI_LINKID",
	"FCI_CPPM_IP",
	"FCI_AIRWAWE",
	"FCI_CPPM_VDOM_NAME",
	"FCI_AIRWAVE_VDOM_NAME",
	"FCI_HEATMAP_UPLOAD",
	"FCI_REMARKS",
	"FCI_YES_CHEKBOX",
	"FCI_WLC_LICENSE_LOADED",
	"FCI_WLC_PASSWORD_ADMIN",
	"FCI_SOLUTION_DOCUMENT",
	"FCI_CREATED_DATE",
	"FCI_MODIFIED",
	"FCI_DEALLOCATED_REMARKS",
	"FCI_ADD_AP_CPONT",
	"FCI_ADD_AP_REMARK",
	"FCI_RSDE_REMARK_NMS",
	"FCI_CEP_ONBOARDING_REMARK",
	"FCI_MWIFI_AIR_ONBORD_REMARK",
	"FCI_HARDWRE_ROUTER_COUNT",
	"FCI_HARDWRE_SWITCH_COUNT",
	"FCI_HARDWRE_ACCESS_POINT_COUNT",
        "FCI_ID",
	"FCI_CREATED_ON",
	"FCI_CREATED_BY",
	"FCI_UPDATED_BY",
	"FCI_UPDATED_ON",
	"FCI_CEP_ON_CREATED_ON",
	"FCI_CEP_ON_CREATED_BY",
	"FCI_NMS_CREATED_ON",
	"FCI_NMS_CREATED_BY",
	"FCI_MWIFI_CRE_BY",
    "FCI_MWIFI_CRE_ON",
	"FCI_AP_WAN_LINK_MPLS_LINK",
	"FCI_AP_DEVICE_CLOCK",
	"FCI_AP_PORT_VLAN",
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