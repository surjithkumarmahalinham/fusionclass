<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 16-09-2014
# DESCRIPTION  : SIFY_DOP_DEMO
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');

class SIFY_DOP_DEMO extends DBObject {

    var $SDD_ID;
    var $SITE_CODE;
    var $SDD_START_DATE;
    var $SDD_END_DATE;
    var $SDD_BW;
    var $SDD_BW_UNIT;
    var $SDD_RAISED_BY;
    var $SDD_RAISED_ON;
    var $SDD_RAISE_REMARK;
    var $SDD_APPROVAL_STATUS;
    var $SDD_APPROVE_REMARK;
    var $SDD_APPROVED_BY;
    var $SDD_APPROVED_ON;
    var $SDD_ATTR1;
    var $SDD_ATTR2;
    var $SDD_ATTR3;
    var $SDD_ACTIVE_STATUS;
    var $SDD_CREATED_BY;
    var $SDD_CREATED_ON;
    var $SDD_UPDATED_BY;
    var $SDD_UPDATED_ON;
    var $SDD_EXT_BW;
    var $SDD_CPE_LINK_STATUS;
    var $SDD_CPE_LINK_REMARKS;

    function SIFY_DOP_DEMO($SDD_ID = null) {

        parent::DBObject("DOP.SIFY_DOP_DEMO", array("SDD_ID"));

        if (null != $SDD_ID) {
            $this->SDD_ID = $SDD_ID;
            $result = $this->Load($this->SDD_ID);
        }
        return $result;
    }

    function Load($SDD_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($SDD_ID))) {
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

        $result = $this->UpdateByPK(array($this->SDD_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDD_ID);

        return $result;
    }

    function Delete($SDD_ID = null) {
        if (null != $SDD_ID) {
            $result = $this->DeleteByPK(array($SDD_ID), $rowsDeleted);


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
                "SDD_ID",
                "SITE_CODE",
                "SDD_START_DATE",
                "SDD_END_DATE",
                "SDD_BW",
                "SDD_BW_UNIT",
                "SDD_RAISED_BY",
                "SDD_RAISED_ON",
                "SDD_RAISE_REMARK",
                "SDD_APPROVAL_STATUS",
                "SDD_APPROVE_REMARK",
                "SDD_APPROVED_BY",
                "SDD_APPROVED_ON",
                "SDD_ATTR1",
                "SDD_ATTR2",
                "SDD_ATTR3",
                "SDD_ACTIVE_STATUS",
                "SDD_CREATED_BY",
                "SDD_CREATED_ON",
                "SDD_UPDATED_BY",
                "SDD_UPDATED_ON",
                "SDD_EXT_BW",
                "SDD_CPE_LINK_STATUS",
                "SDD_CPE_LINK_REMARKS"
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
