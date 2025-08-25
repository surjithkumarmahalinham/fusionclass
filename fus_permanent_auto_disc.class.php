<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 25-05-2018
# DESCRIPTION  : FUS_PERMANENT_AUTO_DISC
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_PERMANENT_AUTO_DISC extends DBObject {

    var $FPAD_ID;
    var $FPAD_LINK_ID;
    var $FPAD_CUST_TRX_ID;
    var $FPAD_SC_REFERNCE_ID;
    var $FPAD_TRX_NUMBER;
    var $FPAD_TRX_DATE;
    var $FPAD_ACCOUNT_NUMBER;
    var $FPAD_CREATED_ON;
    var $FPAD_STATUS;

    function FUS_PERMANENT_AUTO_DISC($FPAD_ID = null) {

        parent::DBObject("FUS_PERMANENT_AUTO_DISC", array("FPAD_ID"));
        $result = array();
        if (null != $FPAD_ID) {
            $this->FPAD_ID = $FPAD_ID;
            $result = $this->Load($this->FPAD_ID);
        }
        return $result;
    }

    function Load($FPAD_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FPAD_ID))) {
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

        $result = $this->UpdateByPK(array($this->FPAD_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FPAD_ID);

        return $result;
    }

    function Delete($FPAD_ID = null) {
        if (null != $FPAD_ID) {
            $result = $this->DeleteByPK(array($FPAD_ID), $rowsDeleted);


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
                "FPAD_ID",
                "FPAD_LINK_ID",
                "FPAD_CUST_TRX_ID",
                "FPAD_SC_REFERNCE_ID",
                "FPAD_TRX_NUMBER",
                "FPAD_TRX_DATE",
                "FPAD_ACCOUNT_NUMBER",
                "FPAD_CREATED_ON",
                "FPAD_STATUS",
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
