<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 14TH SEP 2012
# DESCRIPTION  : FUS_ES_WELCOME_MAIL CLASS
############################################################################

include_once(ROOTPATH . "db/oracledbobject.class.php");

class FUS_ES_WELCOME_MAIL extends DBObject {

    var $FEWM_ID;
    var $FEWM_DEAR;
    var $FEWM_NAME;
    var $FEWM_CUST_EMAIL;
    var $FEWM_ACCOUNT;
    var $FEWM_SIFY_ORDER;
    var $FEWM_PURCHASE_ORDER;
    var $FEWM_DATE;
    var $FEWM_SDE;
    var $FEWM_MAIL_SDE;
    var $FEWM_SDM;
    var $FEWM_MAIL_SDM;
    var $FEWM_SDM_MOBILE;
    var $FEWM_SDH;
    var $FEWM_MAIL_SDH;
    var $FEWM_ACTIVE_STATUS;
    var $FEWM_FLAG;
    var $FEWM_CREATED_BY;
    var $FEWM_CREATED_ON;
    var $FEWM_MODIFIED_BY;
    var $FEWM_MODIFIED_ON;
    var $FEWM_SDE_MOBILE;

    function FUS_ES_WELCOME_MAIL($FEWM_ID = null) {
        parent::DBObject("FUS_ES_WELCOME_MAIL", array("FEWM_ID"));

        if (null != $FEWM_ID) {
            $this->FEWM_ID = $FEWM_ID;
            $result = $this->Load($this->FEWM_ID);
        }

        return $result;
    }

    function Load($FEWM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FEWM_ID))) {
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

        $result = $this->UpdateByPK(array($this->FEWM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FEWM_ID);

        return $result;
    }

    function Delete($FEWM_ID = null) {
        if (null != $FEWM_ID) {
            $result = $this->DeleteByPK(array($FEWM_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

    function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = trim($value);
        }
    }

    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FEWM_ID",
                "FEWM_DEAR",
                "FEWM_NAME",
                "FEWM_CUST_EMAIL",
                "FEWM_ACCOUNT",
                "FEWM_SIFY_ORDER",
                "FEWM_PURCHASE_ORDER",
                "FEWM_DATE",
                "FEWM_SDE",
                "FEWM_MAIL_SDE",
                "FEWM_SDM",
                "FEWM_MAIL_SDM",
                "FEWM_SDH",
                "FEWM_MAIL_SDH",
                "FEWM_ACTIVE_STATUS",
                "FEWM_FLAG",
                "FEWM_CREATED_BY",
                "FEWM_CREATED_ON",
                "FEWM_MODIFIED_BY",
                "FEWM_MODIFIED_ON",
                "FEWM_SDM_MOBILE",
                "FEWM_SDE_MOBILE"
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

?>
