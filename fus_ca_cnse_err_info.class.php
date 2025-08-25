<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 02-09-2015
# DESCRIPTION  : FUS_CA_CNSE_ERR_INFO
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CA_CNSE_ERR_INFO extends DBObject {

    var $FCCEI_ID;
    var $FCI_ID;
    var $LINK_ID;
    var $CREATED_BY;
    var $CREATED_ON;
    var $REMARKS;
    var $ACTIVE_STATUS;

    function FUS_CA_CNSE_ERR_INFO($FCCEI_ID = null) {

        parent::DBObject("FUS_CA_CNSE_ERR_INFO", array("FCCEI_ID"));
        $result = array();
        if (null != $FCCEI_ID) {
            $this->FCCEI_ID = $FCCEI_ID;
            $result = $this->Load($this->FCCEI_ID);
        }
        return $result;
    }

    function Load($FCCEI_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCCEI_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCCEI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCEI_ID);

        return $result;
    }

    function Delete($FCCEI_ID = null) {
        if (null != $FCCEI_ID) {
            $result = $this->DeleteByPK(array($FCCEI_ID), $rowsDeleted);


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
                "FCCEI_ID",
                "FCI_ID",
                "LINK_ID",
                "CREATED_BY",
                "CREATED_ON",
                "REMARKS",
                "ACTIVE_STATUS"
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
