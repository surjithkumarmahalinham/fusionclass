<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 07-04-2016
# DESCRIPTION  : FUS_CONN_WELCOME_MAIL
# UPDATED BY   : KALAI ARASI M
# UPDATED ON   : 21-02-2017
# REASON       : FCUM_WELCOME_SENT COLUMN ADDED.
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_WELCOME_MAIL extends DBObject {

    var $FCWM_ID;
    var $FCWM_LINK_ID;
    var $FCWM_ORDER_NO;
    var $FCWM_CUS_ID;
    var $FCWM_ACTIVE_STATUS;
    var $FCWM_MAIL_SENT;
    var $FCWM_DATE;
    var $FCWM_MAIL_ID;
    var $FCWM_CREATED_BY;
    var $FCWM_WELCOME_SENT;

    function FUS_CONN_WELCOME_MAIL($FCWM_ID = null) {

        parent::DBObject("FUS_CONN_WELCOME_MAIL", array("FCWM_ID"));
        $result = array();
        if (null != $FCWM_ID) {
            $this->FCWM_ID = $FCWM_ID;
            $result = $this->Load($this->FCWM_ID);
        }
        return $result;
    }

    function Load($FCWM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCWM_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCWM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCWM_ID);

        return $result;
    }

    function Delete($FCWM_ID = null) {
        if (null != $FCWM_ID) {
            $result = $this->DeleteByPK(array($FCWM_ID), $rowsDeleted);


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
                "FCWM_ID",
                "FCWM_LINK_ID",
                "FCWM_ORDER_NO",
                "FCWM_CUS_ID",
                "FCWM_ACTIVE_STATUS",
                "FCWM_MAIL_SENT",
                "FCWM_DATE",
                "FCWM_MAIL_ID",
                "FCWM_CREATED_BY",
                "FCWM_WELCOME_SENT"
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
