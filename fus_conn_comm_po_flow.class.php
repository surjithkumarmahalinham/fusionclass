<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 10-10-2014
# DESCRIPTION  : FUS_CONN_COMM_PO_FLOW
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_COMM_PO_FLOW extends DBObject {

    var $FCCPF_ID;
    var $FCCPS_ID;
    var $FCAL_ID;
    var $FCCPF_REMARKS;
    var $FCCPF_APPROVED_BY;
    var $FCCPF_APPROVED_ON;
    var $FCCPS_STATUS;
    var $FCI_ID;
    var $FCCP_ID;

    function FUS_CONN_COMM_PO_FLOW($FCCPF_ID = null) {

        parent::DBObject("FUS_CONN_COMM_PO_FLOW", array("FCCPF_ID"));

        if (null != $FCCPF_ID) {
            $this->FCCPF_ID = $FCCPF_ID;
            $result = $this->Load($this->FCCPF_ID);
        }
        return $result;
    }

    function Load($FCCPF_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCCPF_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCCPF_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCPF_ID);

        return $result;
    }

    function Delete($FCCPF_ID = null) {
        if (null != $FCCPF_ID) {
            $result = $this->DeleteByPK(array($FCCPF_ID), $rowsDeleted);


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
            $this->fieldsArray = array("FCCPF_ID",
                "FCCPS_ID",
                "FCAL_ID",
                "FCCPF_REMARKS",
                "FCCPF_APPROVED_BY",
                "FCCPF_APPROVED_ON",
                "FCCPS_STATUS",                
                "FCI_ID",
                "FCCP_ID",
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
            "required,FCCPS_ID,This field is required",
            "required,FCAL_ID,This field is required",
            "required,FCCPF_REMARKS,This field is required",
            "required,FCCPF_APPROVED_BY,This field is required",
            "required,FCCPF_APPROVED_ON,This field is required",
            "required,FCCPS_STATUS,This field is required",
            "required,FCI_ID,This field is required",
            "required,FCCP_ID,This field is required",
        );
    }

}
