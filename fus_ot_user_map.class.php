<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KALAI ARASI M
# DATE         : 19-01-2017
# DESCRIPTION  : FUS_OT_USER_MAP
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_OT_USER_MAP extends DBObject {

    var $FOUM_ID;
    var $FOUM_USER_ID;
    var $FOUM_ROLE;
    var $FOUM_CUSTOMER_NO;
    var $FOUM_STATUS;
    var $FOUM_CREATED_BY;
    var $FOUM_CREATED_ON;
    var $FOUM_MODIFIED_BY;
    var $FOUM_MODIFIED_ON;

    function FUS_OT_USER_MAP($FOUM_ID = null) {

        parent::DBObject("FUS_OT_USER_MAP", array("FOUM_ID"));
        $result = array();
        if (null != $FOUM_ID) {
            $this->FOUM_ID = $FOUM_ID;
            $result = $this->Load($this->FOUM_ID);
        }
        return $result;
    }

    function Load($FOUM_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FOUM_ID))) {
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

        $result = $this->UpdateByPK(array($this->FOUM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FOUM_ID);

        return $result;
    }

    function Delete($FOUM_ID = null) {
        if (null != $FOUM_ID) {
            $result = $this->DeleteByPK(array($FOUM_ID), $rowsDeleted);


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
                "FOUM_ID",
                "FOUM_USER_ID",
                "FOUM_ROLE",
                "FOUM_CUSTOMER_NO",
                "FOUM_STATUS",
                "FOUM_CREATED_BY",
                "FOUM_CREATED_ON",
                "FOUM_MODIFIED_BY",
                "FOUM_MODIFIED_ON"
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

?>