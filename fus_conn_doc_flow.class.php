<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 18-05-2015
# DESCRIPTION  : FUS_CONN_DOC_FLOW
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_DOC_FLOW extends DBObject {

    var $FCDF_ID;
    var $FCPI_ID;
    var $FCDF_UPDATED_BY;
    var $FCDF_UPDATED_ON;
    var $FCDF_STATUS;
    var $FCDF_LEVEL_ID;
    var $FCDF_REMARKS;

    function FUS_CONN_DOC_FLOW($FCDF_ID = null) {

        parent::DBObject("FUS_CONN_DOC_FLOW", array("FCDF_ID"));

        if (null != $FCDF_ID) {
            $this->FCDF_ID = $FCDF_ID;
            $result = $this->Load($this->FCDF_ID);
        }
        return $result;
    }

    function Load($FCDF_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCDF_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCDF_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCDF_ID);

        return $result;
    }

    function Delete($FCDF_ID = null) {
        if (null != $FCDF_ID) {
            $result = $this->DeleteByPK(array($FCDF_ID), $rowsDeleted);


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
                "FCDF_ID",
                "FCPI_ID",
                "FCDF_UPDATED_BY",
                "FCDF_UPDATED_ON",
                "FCDF_STATUS",
                "FCDF_LEVEL_ID",
                "FCDF_REMARKS"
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
