<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 08-01-2016
# DESCRIPTION  : FUS_USER_FAV_LINK
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_USER_FAV_LINK extends DBObject {

    var $FUFL_ID;
    var $FDM_DID;
    var $FUFL_CREATED_ON;
    var $FUFL_CREATED_BY;
    var $FUFL_STATUS;

    function FUS_USER_FAV_LINK($FUFL_ID = null) {

        parent::DBObject("FUS_USER_FAV_LINK", array("FUFL_ID"));
        $result = array();
        if (null != $FUFL_ID) {
            $this->FUFL_ID = $FUFL_ID;
            $result = $this->Load($this->FUFL_ID);
        }
        return $result;
    }

    function Load($FUFL_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FUFL_ID))) {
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

        $result = $this->UpdateByPK(array($this->FUFL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUFL_ID);

        return $result;
    }

    function Delete($FUFL_ID = null) {
        if (null != $FUFL_ID) {
            $result = $this->DeleteByPK(array($FUFL_ID), $rowsDeleted);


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
                "FUFL_ID",
                "FDM_DID",
                "FUFL_CREATED_ON",
                "FUFL_CREATED_BY",
                "FUFL_STATUS"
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
