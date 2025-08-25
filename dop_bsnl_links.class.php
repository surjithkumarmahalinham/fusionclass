<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 14-05-2015
# DESCRIPTION  : DOP_BSNL_LINKS
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class DOP_BSNL_LINKS extends DBObject {

    var $LDCA_BSNL_HO_NAME;
    var $LDCA_BSNL_HO_NO;
    var $LDCA_CIRCLE_NAME;
    var $LDCA_CIRCLE_NO;
    var $PARENT_BSNL_ID;
    var $ROOT_BSNL_ID;
    var $SER_AGREEMENT_TYPE;
    var $VPN_ID;
    var $DOMAIN_NAME;
    var $LAST_UPDATED_BY;
    var $CREATED_BY;
    var $BSNL_ID;
    var $SERIAL_NO;
    var $LINK_ID;
    var $SITE_CHECK_ID;
    var $ACTIVITY;
    var $CIRCUIT_ID;
    var $APPLICATION_TYPE;
    var $ADDR_POST_NAME;
    var $HO_UPLOAD_DATE;
    var $BW;
    var $BW_UNIT;
    var $CLASS_SERVICE;
    var $DOP_CATEGORY;
    var $MLLN;
    var $LINK_TYPE;
    var $WIRE_TYPE;
    var $OUTPUT_TYPE;
    var $NODE_ID;
    var $SERVICE_EXCH_NAME;
    var $WORK_ORD_DATE;
    var $COMMISSION_DATE;
    var $LOC_LEAD_READY_DATE;
    var $IP_ALLOC_MPLS_DATE;
    var $DOCUMENT_ID;
    var $IMPL_STATUS;
    var $CUST_ACCPT_DATE;
    var $MEDIA_TYPE;
    var $START_DATE;
    var $END_DATE;
    var $READINESS_DATE;
    var $STATUS;
    var $CREATION_DATE;
    var $PEN_ROLE_TYPE_ID;
    var $PEN_CIRCLE_ID;
    var $PEN_LDCA_ID;
    var $PEN_SDCA_ID;
    var $VERSION;
    var $MAX_ACT_VER_FLAG;
    var $LAST_UPDATE_DATE;

    function DOP_BSNL_LINKS($BSNL_ID = null) {

        parent::DBObject("DOP.DOP_BSNL_LINKS", array("BSNL_ID"));

        if (null != $BSNL_ID) {
            $this->BSNL_ID = $BSNL_ID;
            $result = $this->Load($this->BSNL_ID);
        }
        return $result;
    }

    function Load($BSNL_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($BSNL_ID))) {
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

        $result = $this->UpdateByPK(array($this->BSNL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->BSNL_ID);

        return $result;
    }

    function Delete($BSNL_ID = null) {
        if (null != $BSNL_ID) {
            $result = $this->DeleteByPK(array($BSNL_ID), $rowsDeleted);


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
                "LDCA_BSNL_HO_NAME",
                "LDCA_BSNL_HO_NO",
                "LDCA_CIRCLE_NAME",
                "LDCA_CIRCLE_NO",
                "PARENT_BSNL_ID",
                "ROOT_BSNL_ID",
                "SER_AGREEMENT_TYPE",
                "VPN_ID",
                "DOMAIN_NAME",
                "LAST_UPDATED_BY",
                "CREATED_BY",
                "BSNL_ID",
                "SERIAL_NO",
                "LINK_ID",
                "SITE_CHECK_ID",
                "ACTIVITY",
                "CIRCUIT_ID",
                "APPLICATION_TYPE",
                "ADDR_POST_NAME",
                "HO_UPLOAD_DATE",
                "BW",
                "BW_UNIT",
                "CLASS_SERVICE",
                "DOP_CATEGORY",
                "MLLN",
                "LINK_TYPE",
                "WIRE_TYPE",
                "OUTPUT_TYPE",
                "NODE_ID",
                "SERVICE_EXCH_NAME",
                "WORK_ORD_DATE",
                "COMMISSION_DATE",
                "LOC_LEAD_READY_DATE",
                "IP_ALLOC_MPLS_DATE",
                "DOCUMENT_ID",
                "IMPL_STATUS",
                "CUST_ACCPT_DATE",
                "MEDIA_TYPE",
                "START_DATE",
                "END_DATE",
                "READINESS_DATE",
                "STATUS",
                "CREATION_DATE",
                "PEN_ROLE_TYPE_ID",
                "PEN_CIRCLE_ID",
                "PEN_LDCA_ID",
                "PEN_SDCA_ID",
                "VERSION",
                "MAX_ACT_VER_FLAG",
                "LAST_UPDATE_DATE",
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
