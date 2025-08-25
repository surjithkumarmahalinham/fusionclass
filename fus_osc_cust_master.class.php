<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 01-07-2016
# DESCRIPTION  : FUS_OSC_CUST_MASTER
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_OSC_CUST_MASTER extends DBObject {

    var $FOCM_ID;
    var $OPPO_ID;
    var $SALES_ID;
    var $PARTY_ID;
    var $PARTY_NUMBER;
    var $CREATED_ON;
    var $STATUS;
    var $PARTY_NAME;
    var $SALES_USER;
    var $IS_PARTNER;
    var $OSC_PARTY_ID;

    function FUS_OSC_CUST_MASTER($FOCM_ID = null) {

        parent::DBObject("FUS_OSC_CUST_MASTER", array("FOCM_ID"));
        $result = array();
        if (null != $FOCM_ID) {
            $this->FOCM_ID = $FOCM_ID;
            $result = $this->Load($this->FOCM_ID);
        }
        return $result;
    }

    function Load($FOCM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FOCM_ID))) {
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

        $result = $this->UpdateByPK(array($this->FOCM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FOCM_ID);

        return $result;
    }

    function Delete($FOCM_ID = null) {
        if (null != $FOCM_ID) {
            $result = $this->DeleteByPK(array($FOCM_ID), $rowsDeleted);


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
                "FOCM_ID",
                "OPPO_ID",
                "SALES_ID",
                "PARTY_ID",
                "PARTY_NUMBER",
                "CREATED_ON",
                "STATUS",
                "PARTY_NAME",
                "SALES_USER",
                "IS_PARTNER",
                "OSC_PARTY_ID"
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
