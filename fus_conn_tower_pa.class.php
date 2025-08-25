<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 25-01-2016
# DESCRIPTION  : FUS_CONN_TOWER_PA
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class FUS_CONN_TOWER_PA extends DBObject {

    var $FCTP_ID;
    var $FCTP_QUOTE_NUMBER;
    var $FCF_ID;
    var $FCTP_REQ_ID;
    var $FCTP_REMARKS;
    var $FCTP_STATUS;
    var $FCTP_CREATED_ON;
    var $FCTP_CREATED_BY;
    var $FCTP_UPDATED_BY;
    var $FCTP_UPDATED_ON;
    var $FCTP_APPROVED_BY;
    var $FCTP_APPROVED_ON;
    var $FCTP_APPROVED_REMARKS;
    var $FCFB_ID;
    var $FCTP_MAST_TYPE;
    var $FCTP_MAST_HEIGHT;
    var $FCTP_MAST_MODEL;
    var $FCTP_APP_REMARKS;
    var $FCTP_UPLOAD1;
    var $FCTP_UPLOAD2;
    var $FCTP_UPLOAD3;
    var $FCTP_UPLOAD4;
    var $FCTP_UPLOAD5;
    var $FCTP_APP_STATUS;

    function FUS_CONN_TOWER_PA($FCTP_ID = null) {

        parent::DBObject("FUS_CONN_TOWER_PA", array("FCTP_ID"));
        $result = array();
        if (null != $FCTP_ID) {
            $this->FCTP_ID = $FCTP_ID;
            $result = $this->Load($this->FCTP_ID);
        }
        return $result;
    }

    function Load($FCTP_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCTP_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCTP_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCTP_ID);

        return $result;
    }

    function Delete($FCTP_ID = null) {
        if (null != $FCTP_ID) {
            $result = $this->DeleteByPK(array($FCTP_ID), $rowsDeleted);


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
                "FCTP_ID",
                "FCTP_QUOTE_NUMBER",
                "FCF_ID",
                "FCTP_REQ_ID",
                "FCTP_REMARKS",
                "FCTP_STATUS",
                "FCTP_CREATED_ON",
                "FCTP_CREATED_BY",
                "FCTP_UPDATED_BY",
                "FCTP_UPDATED_ON",
                "FCTP_APPROVED_BY",
                "FCTP_APPROVED_ON",
                "FCTP_APPROVED_REMARKS",
                "FCFB_ID",
				"FCTP_MAST_TYPE",
				"FCTP_MAST_HEIGHT",
				"FCTP_MAST_MODEL",
				"FCTP_APP_REMARKS",
				"FCTP_UPLOAD1",
				"FCTP_UPLOAD2",
				"FCTP_UPLOAD3",
				"FCTP_UPLOAD4",
				"FCTP_UPLOAD5","FCTP_APP_STATUS"
            );
        }
    }
    function gen_TAP_id($id = "",$length = -7) 
    {
        $Result= DB::ExecuteQuery("select max(FCTP_ID) as Total from FUS_CONN_TOWER_PA");
        $value = isset($Result[0]["TOTAL"])?$Result[0]["TOTAL"]:0;
        return $id . substr("0000000" . ($value + 1), $length); 
    }
    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }

}
