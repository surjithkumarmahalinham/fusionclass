<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan
# DATE	       : 26-JUN-2014
# DESCRIPTION  : FUS_TOWER_ITEMS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_TOWER_ITEMS extends DBObject
{
    var $FTI_ID;
    var $FTW_ID;
    var $FTI_PO_NO;
    var $FTI_VERSION;
    var $FTI_ITEM_CODE;
    var $FTI_ITEM_DESC;
    var $FTI_ACTIVE_STATUS;

    function FUS_TOWER_ITEMS($FTI_ID = null) {
        parent::DBObject("FUS_TOWER_ITEMS", array("FTI_ID"));

        if (null != $FTI_ID) {
            $this->FTI_ID = $FTI_ID;
            $result = $this->Load($this->FTI_ID);
        }

        return $result;
    }

    function Load($FTI_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FTI_ID))) {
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
        {
            $valuesArray = $this->GetValuesFromFields();
        }
        $result = $this->UpdateByPK(array($this->FTI_ID), $valuesArray, $rowsUpdated);
        if (!$result)
        {
            return false;
        }
        $this->Load($this->FTI_ID);

        return $result;
    }
    function Delete($FTI_ID = null) {
        if (null != $FTI_ID) {
            $result = $this->DeleteByPK(array($FTI_ID), $rowsDeleted);
            if (!$result)
            {
                return false;
            }
            return $result;
        }
    }
    function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = trim($value);
        }
    }
    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FTI_ID",
                "FTW_ID",
                "FTI_PO_NO",
                "FTI_VERSION",
                "FTI_ITEM_CODE",
                "FTI_ITEM_DESC",
                "FTI_ACTIVE_STATUS"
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