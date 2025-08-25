<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 10-07-2018
# DESCRIPTION  : FUS_CONN_CRACK_TRACK
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_CRACK_TRACK extends DBObject {

    var $FCCT_ID;
    var $FCI_ID;
    var $FCCT_STATUS;
    var $FCCT_CREATED_BY;
    var $FCCT_CREATED_ON;
    var $FCCT_MODIFIED_BY;
    var $FCCT_MODIFIED_ON;
    var $FCCT_USER_ID;
    var $FCCT_REGION_NAME;
    var $FCCT_FLOW_STATUS;
    var $FCCT_LINK_ID;

    function FUS_CONN_CRACK_TRACK($FCCT_ID = null) {

        parent::DBObject("FUS_CONN_CRACK_TRACK", array("FCCT_ID"));
        $result = array();
        if (null != $FCCT_ID) {
            $this->FCCT_ID = $FCCT_ID;
            $result = $this->Load($this->FCCT_ID);
        }
        return $result;
    }

    function Load($FCCT_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCCT_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCCT_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCT_ID);

        return $result;
    }

    function Delete($FCCT_ID = null) {
        if (null != $FCCT_ID) {
            $result = $this->DeleteByPK(array($FCCT_ID), $rowsDeleted);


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
                "FCCT_ID",
                "FCI_ID",
                "FCCT_STATUS",
                "FCCT_CREATED_BY",
                "FCCT_CREATED_ON",
                "FCCT_MODIFIED_BY",
                "FCCT_MODIFIED_ON",
                "FCCT_USER_ID",
                "FCCT_REGION_NAME",
                "FCCT_FLOW_STATUS",
                "FCCT_LINK_ID"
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
