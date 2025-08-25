<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 11-07-2014
# DESCRIPTION  : FUS_CONN_IMPL_L2_PATH
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_IMPL_L2_PATH extends DBObject {

    var $FCILP_ID;
    var $FCILP_IN;
    var $FCILP_IP;
    var $FCILP_OUT;
    var $FCILP_PATH_TYPE;
    var $FCILP_SEQ;
    var $FCILP_FCIL_ID;
    var $FCILP_ACTIVE_STATUS;
    var $FCILP_CREATED_ON;
    var $FCILP_CREATED_BY;
    var $FCILP_MODIFIED_ON;
    var $FCILP_MODIFIED_BY;

    function FUS_CONN_IMPL_L2_PATH($FCILP_ID = null) {

        parent::DBObject("FUS_CONN_IMPL_L2_PATH", array("FCILP_ID"));

        if (null != $FCILP_ID) {
            $this->FCILP_ID = $FCILP_ID;
            $result = $this->Load($this->FCILP_ID);
        }
        return $result;
    }

    function Load($FCILP_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCILP_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCILP_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCILP_ID);

        return $result;
    }

    function Delete($FCILP_ID = null) {
        if (null != $FCILP_ID) {
            $result = $this->DeleteByPK(array($FCILP_ID), $rowsDeleted);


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
                "FCILP_ID",
                "FCILP_IN",
                "FCILP_IP",
                "FCILP_OUT",
                "FCILP_PATH_TYPE",
                "FCILP_SEQ",
                "FCILP_FCIL_ID",
                "FCILP_ACTIVE_STATUS",
                "FCILP_CREATED_ON",
                "FCILP_CREATED_BY",
                "FCILP_MODIFIED_ON",
                "FCILP_MODIFIED_BY",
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
