<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 03-02-2017
# DESCRIPTION  : SIFY_DOP_FALL_BACK_UPLOAD
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class SIFY_DOP_FALL_BACK_UPLOAD extends DBObject {

    var $SDFBU_ID;
    var $SDFBU_SITECODE;
    var $SDFBU_UATFILE;
    var $SDFBU_CREATED_BY;
    var $SDFBU_CREATED_ON;
    var $SDFBU_MODIFIED_BY;
    var $SDFBU_MODIFIED_ON;
    var $SDFBU_REMARKS;
    var $SDFBU_STATUS;
    var $SDFBU_DELETE_STATUS;
    var $SDFBU_FLAG;

    function SIFY_DOP_FALL_BACK_UPLOAD($SDFBU_ID = null) {

        parent::DBObject("SIFY_DOP_FALL_BACK_UPLOAD", array("SDFBU_ID"));
        $result = array();
        if (null != $SDFBU_ID) {
            $this->SDFBU_ID = $SDFBU_ID;
            $result = $this->Load($this->SDFBU_ID);
        }
        return $result;
    }

    function Load($SDFBU_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($SDFBU_ID))) {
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

        $result = $this->UpdateByPK(array($this->SDFBU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDFBU_ID);

        return $result;
    }

    function Delete($SDFBU_ID = null) {
        if (null != $SDFBU_ID) {
            $result = $this->DeleteByPK(array($SDFBU_ID), $rowsDeleted);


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
                "SDFBU_ID",
                "SDFBU_SITECODE",
                "SDFBU_UATFILE",
                "SDFBU_CREATED_BY",
                "SDFBU_CREATED_ON",
                "SDFBU_MODIFIED_BY",
                "SDFBU_MODIFIED_ON",
                "SDFBU_REMARKS",
                "SDFBU_STATUS",
                "SDFBU_DELETE_STATUS",
                "SDFBU_FLAG"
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
