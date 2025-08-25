<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 26-JUN-2014
# DESCRIPTION  : FUS_TOWER_IMPL
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_TOWER_IMPL extends DBObject {

    var $FTW_VENDOR_NAME;
    var $FTW_VENDOR_CITY;
    var $FTW_SHIP_TO_ADDR;
    var $FTW_START_DATE;
    var $FTW_END_DATE;
    var $FTW_VENDOR_ADDRESS;
    var $FTW_VENDOR_STATE;
    var $FTW_VENDOR_PIN;
    var $FTW_VENDOR_COUNTRY;
    var $FTW_ID;
    var $FCI_ID;
    var $FTW_VENDOR_CODE;
    var $FTW_PO_NO;
    var $FTW_WO_NUMBER;
    var $FTW_DATE;
    var $FTW_BATCH_NO;
    var $FTW_BATCH_DATE;
    var $FTW_ACTIVE_STATUS;
    var $FTW_REMARKS;
    var $FTW_LINK_ID;
    var $FTW_BATCH_REMARKS;
    var $FTW_CREATED_BY;
    var $FTW_NOTES;
	var $FTW_MASTER_TYPE;
	var $FTW_MASTER_HEIGHT;
    var $FTW_REVISION_NO;

    function FUS_TOWER_IMPL($FTW_ID = null) {

        parent::DBObject("FUS_TOWER_IMPL", array("FTW_ID"));

        if (null != $FTW_ID) {
            $this->FTW_ID = $FTW_ID;
            $result = $this->Load($this->FTW_ID);
        }
        return $result;
    }
    function Load($FTW_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FTW_ID))) {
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

        $result = $this->UpdateByPK(array($this->FTW_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FTW_ID);

        return $result;
    }
    function Delete($FTW_ID = null) {
        if (null != $FTW_ID) {
            $result = $this->DeleteByPK(array($FTW_ID), $rowsDeleted);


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
                "FTW_ID",
                "FTW_VENDOR_NAME",                
                "FTW_SHIP_TO_ADDR",
                "FTW_START_DATE",
                "FTW_END_DATE",
                "FTW_VENDOR_ADDRESS",
                "FTW_VENDOR_STATE",
                "FTW_VENDOR_PIN",
                "FTW_VENDOR_COUNTRY",
                "FTW_VENDOR_CITY",
                "FCI_ID",
                "FTW_VENDOR_CODE",
                "FTW_PO_NO",
                "FTW_WO_NUMBER",
                "FTW_DATE",
                "FTW_BATCH_NO",
                "FTW_BATCH_DATE",
                "FTW_ACTIVE_STATUS",
                "FTW_REMARKS",
                "FTW_LINK_ID",
                "FTW_BATCH_REMARKS",
                "FTW_CREATED_BY",
                "FTW_NOTES",
				"FTW_MASTER_HEIGHT",
				"FTW_MASTER_TYPE",
                "FTW_REVISION_NO"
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