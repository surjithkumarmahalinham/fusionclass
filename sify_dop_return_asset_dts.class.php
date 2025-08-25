<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 08-01-2015
# DESCRIPTION  : SIFY_DOP_RETURN_ASSET_DTS
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class SIFY_DOP_RETURN_ASSET_DTS extends DBObject {

    var $SDRA_ID;
    var $SDRA_SERIAL_NO;
    var $SDRA_HARDWARE_REQ_ID;
    var $SDRA_SITE_CODE;
    var $SDRA_BOX_COUNT;
    var $SDRA_COURIER;
    var $SDRA_DOCKET_NO;
    var $SDRA_DATE;
    var $SDRA_DISPATCH_BY;
    var $SDRA_CONTACT_NO;
    var $SDRA_ACTIVE_STATUS;
    var $SDRA_CREATED_BY;
    var $SDRA_CREATED_ON;
    var $SDRA_UPDATED_BY;
    var $SDRA_UPDATED_ON;

    function SIFY_DOP_RETURN_ASSET_DTS($SDRA_ID = null) {

        parent::DBObject("DOP.SIFY_DOP_RETURN_ASSET_DTS", array("SDRA_ID"));

        if (null != $SDRA_ID) {
            $this->SDRA_ID = $SDRA_ID;
            $result = $this->Load($this->SDRA_ID);
        }
        return $result;
    }

    function Load($SDRA_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($SDRA_ID))) {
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

        $result = $this->UpdateByPK(array($this->SDRA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDRA_ID);

        return $result;
    }

    function Delete($SDRA_ID = null) {
        if (null != $SDRA_ID) {
            $result = $this->DeleteByPK(array($SDRA_ID), $rowsDeleted);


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
                "SDRA_ID",
                "SDRA_SERIAL_NO",
                "SDRA_HARDWARE_REQ_ID",
                "SDRA_SITE_CODE",
                "SDRA_BOX_COUNT",
                "SDRA_COURIER",
                "SDRA_DOCKET_NO",
                "SDRA_DATE",
                "SDRA_DISPATCH_BY",
                "SDRA_CONTACT_NO",
                "SDRA_ACTIVE_STATUS",
                "SDRA_CREATED_BY",
                "SDRA_CREATED_ON",
                "SDRA_UPDATED_BY",
                "SDRA_UPDATED_ON",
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

    function getLabels($attribute = '') {
        $labels = array(
            //"SDRA_SERIAL_NO" => 'Serial No',
            "SDRA_BOX_COUNT" => 'No of boxes dispatch',
            "SDRA_COURIER" => 'Name of the Courier',
            "SDRA_DOCKET_NO" => 'Docket No / Consignment No',
            "SDRA_DISPATCH_BY" => 'Dispatch by (Name of DOP Field Engineer)',
            "SDRA_DATE" => 'Date of Dispatch',
            "SDRA_CONTACT_NO" => 'Contact No',
            //"SDRA_SITE_CODE" => 'Site Code',
        );
        if (!empty($attributes)) {
            return $labels;
        } else {
            return array_key_exists($attribute, $labels) ? $labels[$attribute] : '';
        }
    }

}
