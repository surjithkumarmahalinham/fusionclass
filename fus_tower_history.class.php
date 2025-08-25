<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 14-08-2014
# DESCRIPTION  : FUS_TOWER_HISTORY
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_TOWER_HISTORY extends DBObject {

    var $FTH_ID;
    var $FTW_ID;
    var $FTH_REMARKS;
    var $FTH_USER;
    var $FTH_DATE;
    var $FTH_ACTIVE_STATUS;
    var $FTH_STATUS_CODE;

    function FUS_TOWER_HISTORY($FTH_ID = null) {

        parent::DBObject("FUS_TOWER_HISTORY", array("FTH_ID"));

        if (null != $FTH_ID) {
            $this->FTH_ID = $FTH_ID;
            $result = $this->Load($this->FTH_ID);
        }
        return $result;
    }

    function Load($FTH_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FTH_ID))) {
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

        $result = $this->UpdateByPK(array($this->FTH_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FTH_ID);

        return $result;
    }
    function Delete($FTH_ID = null) {
        if (null != $FTH_ID) {
            $result = $this->DeleteByPK(array($FTH_ID), $rowsDeleted);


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
                "FTH_ID",
                "FTW_ID",
                "FTH_REMARKS",
                "FTH_USER",
                "FTH_DATE",
                "FTH_ACTIVE_STATUS",
                "FTH_STATUS_CODE"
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
    function validateRules() {
        return array(
            "required,FTW_ID,This field is required",
            "required,FTH_REMARKS,This field is required",
            "required,FTH_USER,This field is required",
            "required,FTH_DATE,This field is required",
            "required,FTH_ACTIVE_STATUS,This field is required",
            "required,FTH_STATUS_CODE,This field is required"
        );
    }
}
