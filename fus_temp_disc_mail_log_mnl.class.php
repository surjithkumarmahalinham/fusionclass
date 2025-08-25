<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU
# DATE         : 03-03-2019
# DESCRIPTION  : FUS_TEMP_DISC_MAIL_LOG_MNL
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_TEMP_DISC_MAIL_LOG_MNL extends DBObject {

    var $FTDML_ID;
    var $FTDML_TEMP_ID;
    var $FTDML_INITIALMAIL_SENT;
    var $FTDML_CREATED_BY;
    var $FTDML_CREATED_ON;
    var $FTDML_LINK_ID;
    var $FTDML_CUST_ID;
    var $FTDML_30_SENT;
    var $FTDML_40_SENT;
    var $FTDML_50_SENT;
    var $FTDML_75_SENT;
    var $FTDML_MODIFIED_BY;
    var $FTDML_MODIFIED_ON;
    var $FTDML_80_SENT;
    var $FTDML_MAIL_NOT_SENT_REASON;
    var $FTDML_CUST_MAIL_IDS;
    var $FTDML_MESSAGE;
    var $FTDML_LINKIDS;
    var $FTDML_SALES_CATEGORY;
    var $FTDML_TRX_NUMBERS;
    var $FTDML_REMARKS;
    var $FTDML_AGING_DAYS;

    function FUS_TEMP_DISC_MAIL_LOG_MNL($FTDML_ID = null) {

        parent::DBObject("FUS_TEMP_DISC_MAIL_LOG_MNL", array("FTDML_ID"));
        $result = array();
        if (null != $FTDML_ID) {
            $this->FTDML_ID = $FTDML_ID;
            $result = $this->Load($this->FTDML_ID);
        }
        return $result;
    }

    function Load($FTDML_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FTDML_ID))) {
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

        $result = $this->UpdateByPK(array($this->FTDML_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FTDML_ID);

        return $result;
    }

    function Delete($FTDML_ID = null) {
        if (null != $FTDML_ID) {
            $result = $this->DeleteByPK(array($FTDML_ID), $rowsDeleted);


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
                "FTDML_ID",
                "FTDML_TEMP_ID",
                "FTDML_INITIALMAIL_SENT",
                "FTDML_CREATED_BY",
                "FTDML_CREATED_ON",
                "FTDML_LINK_ID",
                "FTDML_CUST_ID",
                "FTDML_30_SENT",
                "FTDML_40_SENT",
                "FTDML_50_SENT",
                "FTDML_75_SENT",
                "FTDML_MODIFIED_BY",
                "FTDML_MODIFIED_ON",
                "FTDML_80_SENT",
                "FTDML_MAIL_NOT_SENT_REASON",
                "FTDML_CUST_MAIL_IDS",
                "FTDML_MESSAGE",
                "FTDML_LINKIDS",
                "FTDML_SALES_CATEGORY",
                "FTDML_TRX_NUMBERS",
                "FTDML_REMARKS",
                "FTDML_AGING_DAYS"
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