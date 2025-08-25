<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 19-01-2015
# DESCRIPTION  : SIFY_DOP_HW_REPLACEMENT
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class SIFY_DOP_HW_REPLACEMENT extends DBObject {

    var $SDHR_ID;
    var $SDHR_SITE_CODE;
    var $SDHR_UAT;
    var $SDHR_ATTR1;
    var $SDHR_ATTR2;
    var $SDHR_CREATED_BY;
    var $SDHR_CREATED_ON;
    var $SDHR_UPDATED_BY;
    var $SDHR_UPDATED_ON;
    var $SDHR_ACTIVE_STATUS;

    function SIFY_DOP_HW_REPLACEMENT($SDHR_ID = null) {

        parent::DBObject("DOP.SIFY_DOP_HW_REPLACEMENT", array("SDHR_ID"));

        if (null != $SDHR_ID) {
            $this->SDHR_ID = $SDHR_ID;
            $result = $this->Load($this->SDHR_ID);
        }
        return $result;
    }

    function Load($SDHR_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($SDHR_ID))) {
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

        $result = $this->UpdateByPK(array($this->SDHR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDHR_ID);

        return $result;
    }

    function Delete($SDHR_ID = null) {
        if (null != $SDHR_ID) {
            $result = $this->DeleteByPK(array($SDHR_ID), $rowsDeleted);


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
                "SDHR_ID",
                "SDHR_SITE_CODE",
                "SDHR_UAT",
                "SDHR_ATTR1",
                "SDHR_ATTR2",
                "SDHR_CREATED_BY",
                "SDHR_CREATED_ON",
                "SDHR_UPDATED_BY",
                "SDHR_UPDATED_ON",
                "SDHR_ACTIVE_STATUS",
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
