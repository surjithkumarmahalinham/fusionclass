<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 08-10-2014
# DESCRIPTION  : FUS_CONN_APPROVER_RANGE
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_APPROVER_RANGE extends DBObject {

    var $FCAR_ID;
    var $FCAR_DESCRIPTION;
    var $MIN_AMOUNT;
    var $MAX_AMOUNT;
    var $START_DATE;
    var $END_DATE;
    var $CREATED_ON;
    var $CREATED_BY;
    var $APPROVER_TYPE;

    function FUS_CONN_APPROVER_RANGE($FCAR_ID = null) {

        parent::DBObject("FUS_CONN_APPROVER_RANGE", array("FCAR_ID"));

        if (null != $FCAR_ID) {
            $this->FCAR_ID = $FCAR_ID;
            $result = $this->Load($this->FCAR_ID);
        }
        return $result;
    }

    function Load($FCAR_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCAR_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCAR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCAR_ID);

        return $result;
    }

    function Delete($FCAR_ID = null) {
        if (null != $FCAR_ID) {
            $result = $this->DeleteByPK(array($FCAR_ID), $rowsDeleted);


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
                "FCAR_ID",
                "FCAR_DESCRIPTION",
                "MIN_AMOUNT",
                "MAX_AMOUNT",
                "START_DATE",
                "END_DATE",
                "CREATED_ON",
                "CREATED_BY",
                "APPROVER_TYPE"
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
            "required,FCAR_DESCRIPTION,This field is required",
            "required,MIN_AMOUNT,This field is required",
            "required,MAX_AMOUNT,This field is required",
            "required,START_DATE,This field is required",
            "required,END_DATE,This field is required",
            "required,CREATED_ON,This field is required",
            "required,CREATED_BY,This field is required",
        );
    }

}
