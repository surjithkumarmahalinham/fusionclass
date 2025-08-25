<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 08-10-2014
# DESCRIPTION  : FUS_CONN_APP_RANGE_MAPP
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_APP_RANGE_MAPP extends DBObject {

    var $FCARM_ID;
    var $FCAR_ID;
    var $FCAR_STATUS;
    var $FCAL_ID;

    function FUS_CONN_APP_RANGE_MAPP($FCARM_ID = null) {

        parent::DBObject("FUS_CONN_APP_RANGE_MAPP", array("FCARM_ID"));

        if (null != $FCARM_ID) {
            $this->FCARM_ID = $FCARM_ID;
            $result = $this->Load($this->FCARM_ID);
        }
        return $result;
    }

    function Load($FCARM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCARM_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCARM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCARM_ID);

        return $result;
    }

    function Delete($FCARM_ID = null) {
        if (null != $FCARM_ID) {
            $result = $this->DeleteByPK(array($FCARM_ID), $rowsDeleted);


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
                "FCARM_ID",
                "FCAR_ID",
                "FCAR_STATUS",
                "FCAL_ID",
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
            "required,FCAR_ID,This field is required",
            "required,FCAR_STATUS,This field is required",
            "required,FCAL_ID,This field is required",
        );
    }

}
