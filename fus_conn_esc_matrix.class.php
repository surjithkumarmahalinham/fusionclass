<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 26-11-2014
# DESCRIPTION  : FUS_CONN_ESC_MATRIX
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_ESC_MATRIX extends DBObject {

    var $FEM_ID;
    var $FEM_REGION;
    var $FEM_LOCATION;
    var $FEM_FIRST_LEVEL;
    var $FEM_SECOND_LEVEL;
    var $FEM_THIRD_LEVEL;
    var $FEM_FOURTH_LEVEL;
    var $FEM_ACTIVE_STATUS;
    var $FEM_CREATED_BY;
    var $FEM_CREATED_ON;
    var $FEM_UPDATED_BY;
    var $FEM_UPDATED_ON;

    function FUS_CONN_ESC_MATRIX($FEM_ID = null) {

        parent::DBObject("FUS_CONN_ESC_MATRIX", array("FEM_ID"));

        if (null != $FEM_ID) {
            $this->FEM_ID = $FEM_ID;
            $result = $this->Load($this->FEM_ID);
        }
        return $result;
    }

    function Load($FEM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FEM_ID))) {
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

        $result = $this->UpdateByPK(array($this->FEM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FEM_ID);

        return $result;
    }

    function Delete($FEM_ID = null) {
        if (null != $FEM_ID) {
            $result = $this->DeleteByPK(array($FEM_ID), $rowsDeleted);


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
                "FEM_ID",
                "FEM_REGION",
                "FEM_LOCATION",
                "FEM_FIRST_LEVEL",
                "FEM_SECOND_LEVEL",
                "FEM_THIRD_LEVEL",
                "FEM_FOURTH_LEVEL",
                "FEM_ACTIVE_STATUS",
                "FEM_CREATED_BY",
                "FEM_CREATED_ON",
                "FEM_UPDATED_BY",
                "FEM_UPDATED_ON",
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
