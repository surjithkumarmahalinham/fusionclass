 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-10-2014
# DESCRIPTION  : DOP_BW_UPGRADE_ISSUE_LINK

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class DOP_BW_UPGRADE_ISSUE_LINK extends DBObject {

     var $DBUIL_ID;
    var $DOP_LINK_DETAIL_ID;
    var $LINK_ID;
    var $SITE_CODE;
    var $ACTIVITY;
    var $IR_DATE;
    var $IR_DOC;
    var $DBUIL_CREATED_ON;
    var $DBUIL_CREATED_BY;
    var $DBUIL_UPDATED_ON;
    var $DBUIL_UPDATED_BY;
    var $DBUIL_ACTIVE_STATUS;
    var $DBUIL_CM_APPROVE_STATUS;
    var $DBUIL_CM_REMARKS;
    var $DBUIL_CM_CREATED_ON;
    var $DBUIL_CM_CREATED_BY;
    var $DBUIL_CM_UPDATED_ON;
    var $DBUIL_CM_UPDATED_BY;
    var $DBUIL_OPG_APPROVE_STATUS;
    var $DBUIL_OPG_REMARKS;
    var $DBUIL_OPG_CREATED_ON;
    var $DBUIL_OPG_CREATED_BY;
    var $DBUIL_OPG_UPDATED_ON;
    var $DBUIL_OPG_UPDATED_BY;
    var $DBUIL_ATTR1;
    var $DBUIL_ATTR2;
    var $DBUIL_ATTR3;

function DOP_BW_UPGRADE_ISSUE_LINK($DBUIL_ID = null) { 

        parent::DBObject("DOP.DOP_BW_UPGRADE_ISSUE_LINK", array("DBUIL_ID"));

        if (null != $DBUIL_ID) {
            $this->DBUIL_ID = $DBUIL_ID;
            $result = $this->Load($this->DBUIL_ID);
        }
        return $result;

    }

function Load($DBUIL_ID)
    {
        if ($loadedcbcusers = $this->LoadByPK(array($DBUIL_ID)))
        {
            $this->SetValuesToMembers($loadedcbcusers[0]);
            return true;
        }
        else
        {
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

        $result = $this->UpdateByPK(array($this->DBUIL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->DBUIL_ID);

        return $result;
    }

function Delete($DBUIL_ID = null) {
        if (null != $DBUIL_ID) {
            $result = $this->DeleteByPK(array($DBUIL_ID), $rowsDeleted);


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
    "DBUIL_ID",
    "DOP_LINK_DETAIL_ID",
    "LINK_ID",
    "SITE_CODE",
    "ACTIVITY",
    "IR_DATE",
    "IR_DOC",
    "DBUIL_CREATED_ON",
    "DBUIL_CREATED_BY",
    "DBUIL_UPDATED_ON",
    "DBUIL_UPDATED_BY",
    "DBUIL_ACTIVE_STATUS",
    "DBUIL_CM_APPROVE_STATUS",
    "DBUIL_CM_REMARKS",
    "DBUIL_CM_CREATED_ON",
    "DBUIL_CM_CREATED_BY",
    "DBUIL_CM_UPDATED_ON",
    "DBUIL_CM_UPDATED_BY",
    "DBUIL_OPG_APPROVE_STATUS",
    "DBUIL_OPG_REMARKS",
    "DBUIL_OPG_CREATED_ON",
    "DBUIL_OPG_CREATED_BY",
    "DBUIL_OPG_UPDATED_ON",
    "DBUIL_OPG_UPDATED_BY",
    "DBUIL_ATTR1",
    "DBUIL_ATTR2",
    "DBUIL_ATTR3",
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

 function validateRules(){
        return array(
    "required,DOP_LINK_DETAIL_ID,This field is required",
    "required,LINK_ID,This field is required",
    "required,SITE_CODE,This field is required",
    "required,ACTIVITY,This field is required",
    "required,IR_DATE,This field is required",
    "required,IR_DOC,This field is required",
    "required,DBUIL_CREATED_ON,This field is required",
    "required,DBUIL_CREATED_BY,This field is required",
    "required,DBUIL_UPDATED_ON,This field is required",
    "required,DBUIL_UPDATED_BY,This field is required",
    "required,DBUIL_ACTIVE_STATUS,This field is required",
    "required,DBUIL_CM_APPROVE_STATUS,This field is required",
    "required,DBUIL_CM_REMARKS,This field is required",
    "required,DBUIL_CM_CREATED_ON,This field is required",
    "required,DBUIL_CM_CREATED_BY,This field is required",
    "required,DBUIL_CM_UPDATED_ON,This field is required",
    "required,DBUIL_CM_UPDATED_BY,This field is required",
    "required,DBUIL_OPG_APPROVE_STATUS,This field is required",
    "required,DBUIL_OPG_REMARKS,This field is required",
    "required,DBUIL_OPG_CREATED_ON,This field is required",
    "required,DBUIL_OPG_CREATED_BY,This field is required",
    "required,DBUIL_OPG_UPDATED_ON,This field is required",
    "required,DBUIL_OPG_UPDATED_BY,This field is required",
    "required,DBUIL_ATTR1,This field is required",
    "required,DBUIL_ATTR2,This field is required",
    "required,DBUIL_ATTR3,This field is required",
 );
    }
}  