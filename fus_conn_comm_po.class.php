<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 20-09-2014
# DESCRIPTION  : FUS_CONN_COMM_PO
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_COMM_PO extends DBObject {

    var $FCCP_ID;
    var $VENDOR_NAME;
    var $VENDOR_ID;
    var $SHIP_TO_LOCATION_ID;
    var $ORGANIZATION_ID;
    var $REQUESTER_NAME;
    var $VENDOR_SITE_ID;
    var $REQUESTER_LOCATION;
    var $PO_CLASSIFICATION;
    var $VENDOR_ADDRESS_CODE;
    var $SBU;
    var $LINK_TYPE;
    var $LINK_DESCRIPTION;
    var $INVENTORY_ITEM_ID;
    var $REQUESTER_LOCATION_CODE;
    var $ORGANIZATION_CODE;
    var $SHIP_TO_LOCATION_CODE;
    var $FCCP_ARC_AMOUNT;
    var $FCCP_OTC_AMOUNT;
    var $FCCP_HW_AMOUNT;
    var $FCCP_HW_TYPE;
    var $FCCP_INTERFACE;
    var $FCCP_COMM_CIRCUIT_ID;
    var $FCCP_HW_NO;
    var $FCCP_VENDOR_QUOTE;
    var $FCCP_TOTAL_AMOUNT;
    var $FCCP_VENDOR_PO;
    var $FCCP_SWAP_LM_TYPE;
    var $FCCP_SWAP_ACTIVITY;
    var $FCCP_BSO_LM_BW_SPEED;
    var $FCCP_BSO_LM_BW_SPEED_UNIT;
    var $FCCP_EBSO_LM_BW_SPEED;
    var $FCCP_EBSO_LM_BW_SPEED_UNIT;
    var $FCCP_A_END_ADDR;
    var $FCCP_B_END_ADDR;
    var $FCCP_EA_END_ADDR;
    var $FCCP_EB_END_ADDR;
    var $FCCP_COMM_REMARKS;
    var $FCCP_LINK_ID;
    var $FCCP_REF_ID;
    var $FCCP_ORDER_ID;
    var $FCCP_REF_TYPE_ID;
    var $FCCP_FEASIBILITY_ID;
    var $DIST_CODE_COMB_ID;
    var $PO_NUMBER;
    var $START_DATE;
    var $CURRENCY;
    var $CLM_ID;
    var $FCCP_STATUS;
    var $FCCP_CREATED_ON;
    var $FCCP_CREATED_BY;
    var $FCCP_MODIFIED_ON;
    var $FCCP_MODIFIED_BY;
    var $TERMS_SERVICE;
    var $TERMS_PAYMENT_TERMS;
    var $TERMS_PO_VALID;
    var $TERMS_CONTRACT_TERMS;
    var $TERMS_SPECIAL_TERMS;
    var $FCCP_CLM_ID;
    var $FCCP_PREVIOUS_DATE;
    var $FCI_ID;
    var $FCI_HEADER_ID;
    var $FCCP_REV_NO;
    var $FCCP_CUSTOMER_NAME;
    var $FCCP_CUSTOMER_ID;
    VAR $FCCP_CANCEL_REMARKS;
    var $FCCP_FROM_LOCATION;
    var $FCCP_TO_LOCATION;

    function FUS_CONN_COMM_PO($FCCP_ID = null) {

        parent::DBObject("FUS_CONN_COMM_PO", array("FCCP_ID"));

        if (null != $FCCP_ID) {
            $this->FCCP_ID = $FCCP_ID;
            $result = $this->Load($this->FCCP_ID);
        }
        return $result;
    }

    function Load($FCCP_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCCP_ID))) {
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

        $valuesArrays = array_filter($valuesArray, 'strlen');
        $result = $this->UpdateByPK(array($this->FCCP_ID), $valuesArrays, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCP_ID);

        return $result;
    }

    function Delete($FCCP_ID = null) {
        if (null != $FCCP_ID) {
            $result = $this->DeleteByPK(array($FCCP_ID), $rowsDeleted);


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
                "FCCP_ID",
                "VENDOR_NAME",
                "VENDOR_ID",
                "SHIP_TO_LOCATION_ID",
                "ORGANIZATION_ID",
                "REQUESTER_NAME",
                "VENDOR_SITE_ID",
                "REQUESTER_LOCATION",
                "PO_CLASSIFICATION",
                "VENDOR_ADDRESS_CODE",
                "SBU",
                "LINK_TYPE",
                "LINK_DESCRIPTION",
                "INVENTORY_ITEM_ID",
                "REQUESTER_LOCATION_CODE",
                "ORGANIZATION_CODE",
                "SHIP_TO_LOCATION_CODE",
                "FCCP_ARC_AMOUNT",
                "FCCP_OTC_AMOUNT",
                "FCCP_HW_AMOUNT",
                "FCCP_HW_TYPE",
                "FCCP_INTERFACE",
                "FCCP_COMM_CIRCUIT_ID",
                "FCCP_HW_NO",
                "FCCP_VENDOR_QUOTE",
                "FCCP_TOTAL_AMOUNT",
                "FCCP_VENDOR_PO",
                "FCCP_SWAP_LM_TYPE",
                "FCCP_SWAP_ACTIVITY",
                "FCCP_BSO_LM_BW_SPEED",
                "FCCP_BSO_LM_BW_SPEED_UNIT",
                "FCCP_EBSO_LM_BW_SPEED",
                "FCCP_EBSO_LM_BW_SPEED_UNIT",
                "FCCP_A_END_ADDR",
                "FCCP_B_END_ADDR",
                "FCCP_EA_END_ADDR",
                "FCCP_EB_END_ADDR",
                "FCCP_COMM_REMARKS",
                "FCCP_LINK_ID",
                "FCCP_REF_ID",
                "FCCP_ORDER_ID",
                "FCCP_REF_TYPE_ID",
                "FCCP_FEASIBILITY_ID",
                "DIST_CODE_COMB_ID",
                "PO_NUMBER",
                "CURRENCY",
                "CLM_ID",
                "START_DATE",
                "FCCP_STATUS",
                "FCCP_CREATED_ON",
                "FCCP_CREATED_BY",
                "FCCP_MODIFIED_ON",
                "FCCP_MODIFIED_BY",
                "TERMS_SERVICE",
                "TERMS_PAYMENT_TERMS",
                "TERMS_PO_VALID",
                "TERMS_CONTRACT_TERMS",
                "TERMS_SPECIAL_TERMS",
                "FCCP_CLM_ID",
                "FCCP_PREVIOUS_DATE",
                "FCI_ID",
                "FCI_HEADER_ID",
                "FCCP_REV_NO",
                "FCCP_CUSTOMER_NAME",
                "FCCP_CUSTOMER_ID",
                "FCCP_CANCEL_REMARKS",
                "FCCP_FROM_LOCATION",
                "FCCP_TO_LOCATION"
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
