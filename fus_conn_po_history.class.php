<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan 
# DATE         : 24-10-2014
# DESCRIPTION  : FUS_CONN_PO_HISTORY
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_HISTORY extends DBObject {
    var $FCPH_ID;
    var $FCCP_ID;
    var $FCPH_REMARKS;
    var $FCPH_UPDAED_BY;
    var $FCPH_UPDATED_ON;
    function FUS_CONN_PO_HISTORY($FCPH_ID = null) {

        parent::DBObject("FUS_CONN_PO_HISTORY", array("FCPH_ID"));

        if (null != $FCPH_ID) {
            $this->FCPH_ID = $FCPH_ID;
            $result = $this->Load($this->FCPH_ID);
        }
        return $result;
    }
    function Load($FCPH_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCPH_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCPH_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPH_ID);

        return $result;
    }

    function Delete($FCPH_ID = null) {
        if (null != $FCPH_ID) {
            $result = $this->DeleteByPK(array($FCPH_ID), $rowsDeleted);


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
                "FCPH_ID",
                "FCCP_ID",
                "FCPH_REMARKS",
                "FCPH_UPDAED_BY",
                "FCPH_UPDATED_ON"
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
            "required,FCCP_ID,This field is required",
            "required,FCPH_REMARKS,This field is required",
            "required,FCPH_UPDAED_BY,This field is required",
            "required,FCPH_UPDATED_ON,This field is required",
        );
    }

}