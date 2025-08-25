<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE         : 26-01-2016
# DESCRIPTION  : FUS_CONN_TOWER_PA_HIST
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_TOWER_PA_HIST extends DBObject {

    var $FCTPH_ID;
    var $FCTP_ID;
    var $FCTPH_STATUS;
    var $FCTPH_REMARKS;
    var $FCTPH_CREATED_ON;
    var $FCTPH_CREATED_BY;

    function FUS_CONN_TOWER_PA_HIST($FCTPH_ID = null) {

        parent::DBObject("FUS_CONN_TOWER_PA_HIST", array("FCTPH_ID"));
        $result = array();
        if (null != $FCTPH_ID) {
            $this->FCTPH_ID = $FCTPH_ID;
            $result = $this->Load($this->FCTPH_ID);
        }
        return $result;
    }

    function Load($FCTPH_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCTPH_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCTPH_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCTPH_ID);

        return $result;
    }

    function Delete($FCTPH_ID = null) {
        if (null != $FCTPH_ID) {
            $result = $this->DeleteByPK(array($FCTPH_ID), $rowsDeleted);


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
    function addhistory($FCTP_ID, $STATUS="", $REMARKS="", $Created_by="")
    {
        $this->FCTP_ID = $FCTP_ID;
        $this->FCTPH_STATUS = $STATUS;
        $this->FCTPH_REMARKS = $REMARKS;
        $this->FCTPH_CREATED_BY = $Created_by;
        $this->FCTPH_CREATED_ON = $this->sysDate();
        $this->Insert();
    }
    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FCTPH_ID",
                "FCTP_ID",
                "FCTPH_STATUS",
                "FCTPH_REMARKS",
                "FCTPH_CREATED_ON",
                "FCTPH_CREATED_BY",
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
