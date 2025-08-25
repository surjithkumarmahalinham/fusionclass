<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 17-07-2014
# DESCRIPTION  : FUS_CONN_STALE_MAIL_LIST
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_STALE_MAIL_LIST extends DBObject {

    var $FCSML_ID;
    var $FCSML_NAME;
    var $FCSML_EMAIL;
    var $FCSML_ACTIVE_STATIS;
    var $FCSML_CREATED_BY;
    var $FCSML_CREATED_ON;
    var $FCSML_GRP_NAME;

    function FUS_CONN_STALE_MAIL_LIST($FCSML_ID = null) {

        parent::DBObject("FUS_CONN_STALE_MAIL_LIST", array("FCSML_ID"));

        if (null != $FCSML_ID) {
            $this->FCSML_ID = $FCSML_ID;
            $result = $this->Load($this->FCSML_ID);
        }
        return $result;
    }

    function Load($FCSML_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCSML_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCSML_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCSML_ID);

        return $result;
    }

    function Delete($FCSML_ID = null) {
        if (null != $FCSML_ID) {
            $result = $this->DeleteByPK(array($FCSML_ID), $rowsDeleted);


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
                "FCSML_ID",
                "FCSML_NAME",
                "FCSML_EMAIL",
                "FCSML_ACTIVE_STATIS",
                "FCSML_CREATED_BY",
                "FCSML_CREATED_ON",
                "FCSML_GRP_NAME",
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
