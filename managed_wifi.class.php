<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 14-07-2017
# DESCRIPTION  : MANAGED_WIFI
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class MANAGED_WIFI extends DBObject {

    var $MW_ID;
    var $MW_TESTING_LOG_DOC_TYPE;
    var $MW_WLC_PUBLIC_KEY_DOC;
    var $MW_WLC_PUBLIC_KEY_DOC_TYPE;
    var $MW_WLC_CSR_DOC;
    var $MW_WLC_CSR_DOC_TYPE;
    var $MW_CPPM_RADIUS_BACKUP_KEY_DOC;
    var $MW_CPPM_RADIUS_CSR_DOC;
    var $MW_CPPM_RADIUS_DOC_TYPE;
    var $MW_CPPM_RADIUS_PUB_KEY_TYPE;
    var $MW_CPPM_RADIUS_CSR_DOC_TYPE;
    var $MW_CPPM_KEY_DOC_TYPE;
    var $MW_AIR_BACKUP_DOC_TYPE;
    var $MW_IAP_RADIUS_BACKUP_KEY_TYPE;
    var $MW_WLC_BACK_DOC_TYPE;
    var $MW_WLC_RADIUS_BACK_DOC_TYPE;
    var $MW_CPPM_RADIUS_PUB_KEY_DOC;
    var $MW_AIR_PUBLIC_KEY_DOC;
    var $MW_AIR_PUBLIC_KEY_DOC_TYPE;
    var $MW_AIR_CSR_DOC;
    var $MW_AIR_CSR_DOC_TYPE;
    var $MW_IAP_PUBLIC_KEY_DOC;
    var $MW_IAP_PUBLIC_KEY_DOC_TYPE;
    var $MW_IAP_CSR_DOC;
    var $MW_IAP_CSR_DOC_TYPE;
    var $MW_IAP_RADIUS_PUBLIC_KEY_DOC;
    var $MW_IAP_RADIUS_PUBLIC_KEY_TYPE;
    var $MW_IAP_RADIUS_CSR_DOC;
    var $MW_IAP_RADIUS_CSR_DOC_TYPE;
    var $MW_WLC_RADIUS_PUBLIC_KEY_DOC;
    var $MW_WLC_RADIUS_PUBLIC_KEY_TYPE;
    var $MW_WLC_RADIUS_CSR_DOC;
    var $MW_WLC_RADIUS_CSR_DOC_TYPE;
    var $MW_TESTING_LOG_DOC;
    var $MW_LINK_ID;
    var $MW_MODE_DEPLOYMENT;
    var $MW_CPPM_PUBLIC_KEY_DOC;
    var $MW_CPPM_PUBLIC_KEY_DOC_TYPE;
    var $MW_CPPM_CSR_DOC;
    var $MW_CPPM_IP;
    var $MW_AIRWAVE_IP;
    var $MW_WLC_IP;
    var $MW_FIREWALL_IP;
    var $MW_FLOOR_PLAN_DOC;
    var $MW_FLOOR_PLAN_DOC_TYPE;
    var $MW_POE_BACKUP_DOC;
    var $MW_POE_BACKUP_DOC_TYPE;
    var $MW_CPPM_BACKUP_DOC;
    var $MW_CPPM_BACKUP_DOC_TYPE;
    var $MW_AP_BACKUP_DOC;
    var $MW_AP_BACKUP_DOC_TYPE;
    var $MW_WLC_CONFIG_DOC;
    var $MW_WLC_CONFIG_DOC_TYPE;
    var $MW_AIR_WAVE_CONFIG_DOC;
    var $MW_AIR_WAVE_CONFIG_DOC_TYPE;
    var $MW_CPPM_HTTP_CERT;
    var $MW_CPPM_CERT_EXPIRY_DATE;
    var $MW_CPPM_KEY_DOC;
    var $MW_CPPM_RADIUS_CERT;
    var $MW_CPPM_RADIUS_EXPIRY_DATE;
    var $MW_CPPM_MODEL;
    var $MW_CPPM_LIC_SUBSCRIBED;
    var $MW_AIRWAVE_CERT;
    var $MW_AIRWAVE_EXPIRY_DATE;
    var $MW_AIRWAVE_BACKUP_KEY_DOC;
    var $MW_AIRWAVE_MODEL;
    var $MW_AP_SWITCH_LIC;
    var $MW_IAP_EXPIRY_DATE;
    var $MW_IAP_BACK_KEY_DOC;
    var $MW_IAP_RADIUS_CERTI;
    var $MW_IAP_RADIUS_EXPIRY_DATE;
    var $MW_IAP_RADIUS_BACKUP_KEY;
    var $MW_WLC_CERT;
    var $MW_WLC_BACKUP_KEY;
    var $MW_WLC_RADIUS_CERT;
    var $MW_WLC_RADIUS_CERT_EXPIRY_DATE;
    var $MW_WLC_RADIUS_BACKUP_KEY;
    var $MW_WLC_MODEL;
    var $MW_WLC_LIC_SUBSCRIBED;
    var $MW_CREATED_DATE;
    var $MW_CREATED_BY;
    var $MW_MODIFIED_DATE;
    var $MW_MODIFIED_BY;
    var $MW_CPPM_LIC_COUNT;
    var $MW_CPPM_LIC_DATE;
    var $MW_WLC_LIC_COUNT;
    var $MW_WLC_LIC_DATE;
    var $MW_CPPM_CSR_DOC_TYPE;
    var $MW_FIRE_WALL_BACKUP_DOC;
    var $MW_FIRE_WALL_BACKUP_DOC_TYPE;
    var $MW_FCI_ID;
    var $MW_IP_ALLOC_REMARKS;
    var $MW_IAP_MODEL;
    var $MW_WIFI_IP_SEGMENT;
    var $MW_CLIENT_IP_SEGMENT;

    function MANAGED_WIFI($MW_ID = null) {

        parent::DBObject("MANAGED_WIFI", array("MW_ID"));
        $result = array();
        if (null != $MW_ID) {
            $this->MW_ID = $MW_ID;
            $result = $this->Load($this->MW_ID);
        }
        return $result;
    }

    function Load($MW_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($MW_ID))) {
            $this->SetValuesToMembers($loadedcbcusers[0]);
            return true;
        } else {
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

        $result = $this->UpdateByPK(array($this->MW_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->MW_ID);

        return $result;
    }

    function Delete($MW_ID = null) {
        if (null != $MW_ID) {
            $result = $this->DeleteByPK(array($MW_ID), $rowsDeleted);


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
                "MW_ID",
                "MW_TESTING_LOG_DOC_TYPE",
                "MW_WLC_PUBLIC_KEY_DOC",
                "MW_WLC_PUBLIC_KEY_DOC_TYPE",
                "MW_WLC_CSR_DOC",
                "MW_WLC_CSR_DOC_TYPE",
                "MW_CPPM_RADIUS_BACKUP_KEY_DOC",
                "MW_CPPM_RADIUS_CSR_DOC",
                "MW_CPPM_RADIUS_DOC_TYPE",
                "MW_CPPM_RADIUS_PUB_KEY_TYPE",
                "MW_CPPM_RADIUS_CSR_DOC_TYPE",
                "MW_CPPM_KEY_DOC_TYPE",
                "MW_AIR_BACKUP_DOC_TYPE",
                "MW_IAP_RADIUS_BACKUP_KEY_TYPE",
                "MW_WLC_BACK_DOC_TYPE",
                "MW_WLC_RADIUS_BACK_DOC_TYPE",
                "MW_CPPM_RADIUS_PUB_KEY_DOC",
                "MW_AIR_PUBLIC_KEY_DOC",
                "MW_AIR_PUBLIC_KEY_DOC_TYPE",
                "MW_AIR_CSR_DOC",
                "MW_AIR_CSR_DOC_TYPE",
                "MW_IAP_PUBLIC_KEY_DOC",
                "MW_IAP_PUBLIC_KEY_DOC_TYPE",
                "MW_IAP_CSR_DOC",
                "MW_IAP_CSR_DOC_TYPE",
                "MW_IAP_RADIUS_PUBLIC_KEY_DOC",
                "MW_IAP_RADIUS_PUBLIC_KEY_TYPE",
                "MW_IAP_RADIUS_CSR_DOC",
                "MW_IAP_RADIUS_CSR_DOC_TYPE",
                "MW_WLC_RADIUS_PUBLIC_KEY_DOC",
                "MW_WLC_RADIUS_PUBLIC_KEY_TYPE",
                "MW_WLC_RADIUS_CSR_DOC",
                "MW_WLC_RADIUS_CSR_DOC_TYPE",
                "MW_TESTING_LOG_DOC",
                "MW_LINK_ID",
                "MW_MODE_DEPLOYMENT",
                "MW_CPPM_PUBLIC_KEY_DOC",
                "MW_CPPM_PUBLIC_KEY_DOC_TYPE",
                "MW_CPPM_CSR_DOC",
                "MW_CPPM_IP",
                "MW_AIRWAVE_IP",
                "MW_WLC_IP",
                "MW_FIREWALL_IP",
                "MW_FLOOR_PLAN_DOC",
                "MW_FLOOR_PLAN_DOC_TYPE",
                "MW_POE_BACKUP_DOC",
                "MW_POE_BACKUP_DOC_TYPE",
                "MW_CPPM_BACKUP_DOC",
                "MW_CPPM_BACKUP_DOC_TYPE",
                "MW_AP_BACKUP_DOC",
                "MW_AP_BACKUP_DOC_TYPE",
                "MW_WLC_CONFIG_DOC",
                "MW_WLC_CONFIG_DOC_TYPE",
                "MW_AIR_WAVE_CONFIG_DOC",
                "MW_AIR_WAVE_CONFIG_DOC_TYPE",
                "MW_CPPM_HTTP_CERT",
                "MW_CPPM_CERT_EXPIRY_DATE",
                "MW_CPPM_KEY_DOC",
                "MW_CPPM_RADIUS_CERT",
                "MW_CPPM_RADIUS_EXPIRY_DATE",
                "MW_CPPM_MODEL",
                "MW_CPPM_LIC_SUBSCRIBED",
                "MW_AIRWAVE_CERT",
                "MW_AIRWAVE_EXPIRY_DATE",
                "MW_AIRWAVE_BACKUP_KEY_DOC",
                "MW_AIRWAVE_MODEL",
                "MW_AP_SWITCH_LIC",
                "MW_IAP_EXPIRY_DATE",
                "MW_IAP_BACK_KEY_DOC",
                "MW_IAP_RADIUS_CERTI",
                "MW_IAP_RADIUS_EXPIRY_DATE",
                "MW_IAP_RADIUS_BACKUP_KEY",
                "MW_WLC_CERT",
                "MW_WLC_BACKUP_KEY",
                "MW_WLC_RADIUS_CERT",
                "MW_WLC_RADIUS_CERT_EXPIRY_DATE",
                "MW_WLC_RADIUS_BACKUP_KEY",
                "MW_WLC_MODEL",
                "MW_WLC_LIC_SUBSCRIBED",
                "MW_CREATED_DATE",
                "MW_CREATED_BY",
                "MW_MODIFIED_DATE",
                "MW_MODIFIED_BY",
                "MW_CPPM_LIC_COUNT",
                "MW_CPPM_LIC_DATE",
                "MW_WLC_LIC_COUNT",
                "MW_WLC_LIC_DATE",
                "MW_CPPM_CSR_DOC_TYPE",
                "MW_FIRE_WALL_BACKUP_DOC",
                "MW_FIRE_WALL_BACKUP_DOC_TYPE",
                "MW_FCI_ID",
                "MW_IP_ALLOC_REMARKS",
                "MW_IAP_MODEL",
                "MW_WIFI_IP_SEGMENT",
                "MW_CLIENT_IP_SEGMENT"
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
