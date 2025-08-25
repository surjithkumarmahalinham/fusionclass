<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 01-03-2017
# DESCRIPTION  : ESCALATION_MATRIX
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class ESCALATION_MATRIX extends DBObject {

    var $EM_ID;
    var $EM_LEVEL;
    var $EM_REGION_NAME;
    var $EM_NAME;
    var $EM_MOBILE_NO;
    var $EM_EMAIL_ID;
    var $EM_STATUS;
    var $EM_CREATED_BY;
    var $EM_CREATED_ON;
    var $EM_MODIFIED_BY;
    var $EM_MODIFIED_ON;

    function ESCALATION_MATRIX($EM_ID = null) {

        parent::DBObject("ESCALATION_MATRIX", array("EM_ID"));
        $result = array();
        if (null != $EM_ID) {
            $this->EM_ID = $EM_ID;
            $result = $this->Load($this->EM_ID);
        }
        return $result;
    }

    function Load($EM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($EM_ID))) {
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

        $result = $this->UpdateByPK(array($this->EM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->EM_ID);

        return $result;
    }

    function Delete($EM_ID = null) {
        if (null != $EM_ID) {
            $result = $this->DeleteByPK(array($EM_ID), $rowsDeleted);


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
                "EM_ID",
                "EM_LEVEL",
                "EM_REGION_NAME",
                "EM_NAME",
                "EM_MOBILE_NO",
                "EM_EMAIL_ID",
                "EM_STATUS",
                "EM_CREATED_BY",
                "EM_CREATED_ON",
                "EM_MODIFIED_BY",
                "EM_MODIFIED_ON",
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
