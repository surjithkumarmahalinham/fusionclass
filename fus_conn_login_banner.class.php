<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 30-09-2016
# DESCRIPTION  : FUS_CONN_LOGIN_BANNER
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_LOGIN_BANNER extends DBObject {

    var $FCLB_ID;
    var $FCLB_IMAGE_URL;
    var $FCLB_STATUS;
    var $FCLB_TITLE;
    var $FCLB_CREATED_BY;
    var $FCLB_CREATED_ON;
    var $FCLB_UPDATED_BY;
    var $FCLB_UPDATED_ON;
    var $FCLB_APPROVED_BY;
    var $FCLB_APPROVED_ON;

    function FUS_CONN_LOGIN_BANNER($FCLB_ID = null) {

        parent::DBObject("FUS_CONN_LOGIN_BANNER", array("FCLB_ID"));
        $result = array();
        if (null != $FCLB_ID) {
            $this->FCLB_ID = $FCLB_ID;
            $result = $this->Load($this->FCLB_ID);
        }
        return $result;
    }

    function Load($FCLB_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCLB_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCLB_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCLB_ID);

        return $result;
    }

    function Delete($FCLB_ID = null) {
        if (null != $FCLB_ID) {
            $result = $this->DeleteByPK(array($FCLB_ID), $rowsDeleted);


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
                "FCLB_ID",
                "FCLB_IMAGE_URL",
                "FCLB_STATUS",
                "FCLB_TITLE",
                "FCLB_CREATED_BY",
                "FCLB_CREATED_ON",
                "FCLB_UPDATED_BY",
                "FCLB_UPDATED_ON",
                "FCLB_APPROVED_BY",
                "FCLB_APPROVED_ON"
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
