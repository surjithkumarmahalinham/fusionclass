<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 14-08-2014
# DESCRIPTION  : FUS_TOWER_BATCH
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_TOWER_BATCH extends DBObject {

    var $FTB_ID;
    var $FTB_BATCH_NUMBER;
    var $FTB_BATCH_REMARKS;
    var $FTB_BANK_NAME;
    var $FTB_DRAFT_NAME;
    var $FTB_DRAFT_NO;
    var $FTB_DRAFT_BY;
    var $FTB_DRAFT_ON;
    var $FTB_AP_REMARKS;

    function FUS_TOWER_BATCH($FTB_ID = null) {
        parent::DBObject("FUS_TOWER_BATCH", array("FTB_ID"));
        if (null != $FTB_ID) {
            $this->FTB_ID = $FTB_ID;
            $result = $this->Load($this->FTB_ID);
        }
        return $result;
    }
    function Load($FTB_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FTB_ID))) {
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

        $result = $this->UpdateByPK(array($this->FTB_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FTB_ID);

        return $result;
    }
    function Delete($FTB_ID = null) {
        if (null != $FTB_ID) {
            $result = $this->DeleteByPK(array($FTB_ID), $rowsDeleted);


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
                "FTB_ID",
                "FTB_BATCH_NUMBER",
                "FTB_BATCH_REMARKS",
                "FTB_BANK_NAME",
                "FTB_DRAFT_NAME",
                "FTB_DRAFT_NO",
                "FTB_DRAFT_BY",
                "FTB_DRAFT_ON",
                "FTB_AP_REMARKS"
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
            "required,FTB_BATCH_NUMBER,This field is required",
            "required,FTB_BATCH_REMARKS,This field is required",
            "required,FTB_BANK_NAME,This field is required",
            "required,FTB_DRAFT_NAME,This field is required",
            "required,FTB_DRAFT_NO,This field is required",
            "required,FTB_DRAFT_BY,This field is required",
            "required,FTB_DRAFT_ON,This field is required",
            "required,FTB_AP_REMARKS,This field is required"
        );
    }
}