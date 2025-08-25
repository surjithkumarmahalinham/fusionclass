<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 16-10-2015
# DESCRIPTION  : CPM POP Master - Model File
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_POP_MASTER extends DBObject {

    var $BUILDING_HT;
    var $TOWER_HT;
    var $CONN_TERR_LOOP;
    var $ERP_CREATION_FLAG;
    var $INSTANCE_ID;
    var $ERP_CREATION_DATE;
    var $DECOMMISION_DT;
    var $POP_ID;
    var $POP_NAME;
    var $POP_DESC;
    var $POP_TYPE_ID;
    var $NODE_ID;
    var $SLO_CLASS;
    var $TIER_STATUS;
    var $FACILITYID;
    var $COMMISON_DT;
    var $UPDATED_BY;
    var $UPDATED_DT;
    var $NODE_NAME = '';
    var $upstream_pop = '';
    var $REQUEST_ID;
    var $LOC_ID;
    var $DECOMMISION_DESC;
    var $REMOVAL_TAC_ID;
    
    function CPM_POP_MASTER($POP_ID = null) {

        parent::DBObject("CPM_POP_MASTER", array("POP_ID"));
        $result = array();
        if (null != $POP_ID) {
            $this->POP_ID = $POP_ID;
            $result = $this->Load($this->POP_ID);
        }

        return $result;
    }

    function Load($POP_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($POP_ID))) {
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
        if (null == $valuesArray) {
            $tmpArray = $this->GetValuesFromFields();
            foreach ($tmpArray as $key => $val) {
                if (!empty($val))
                    $valuesArray[$key] = $val;
            }
        }

        $result = $this->UpdateByPK(array($this->POP_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->POP_ID);

        return $result;
    }

    function Delete($POP_ID = null) {
        if (null != $POP_ID) {
            $result = $this->DeleteByPK(array($POP_ID), $rowsDeleted);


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
                "BUILDING_HT",
                "TOWER_HT",
                "CONN_TERR_LOOP",
                "ERP_CREATION_FLAG",
                "INSTANCE_ID",
                "ERP_CREATION_DATE",
                "DECOMMISION_DT",
                "POP_ID",
                "POP_NAME",
                "POP_DESC",
                "POP_TYPE_ID",
                "NODE_ID",
                "SLO_CLASS",
                "TIER_STATUS",
                "FACILITYID",
                "COMMISON_DT",
                "UPDATED_BY",
                "UPDATED_DT",
                "REQUEST_ID",
                "LOC_ID",
                "DECOMMISION_DESC",
                "REMOVAL_TAC_ID"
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

    function labels() {
        return array(
            'BUILDING_HT' => 'Building Height',
            'TOWER_HT' => 'Tower Height',
            'DECOMMISION_DT' => 'Decommission Date',
            'POP_ID' => 'POP Name',
            'POP_NAME' => 'POP Name',
            'POP_DESC' => 'POP Desctiption',
            'POP_TYPE_ID' => 'POP Type',
            'NODE_ID' => 'Node',
            'TIER_STATUS' => 'Tier Status',
            'COMMISON_DT' => 'Commison Date',);
    }

    function validate() {

        $rules = array(
            'POP_TYPE_ID' => 'Require',
            'NODE_ID' => 'Require',
            'COMMISON_DT' => 'Require',);

        $message = array(
            'POP_TYPE_ID' => 'POP Type is required',
            'NODE_ID' => 'Node is required',
            'COMMISON_DT' => 'Commison Date is required',);

        $objValidator = new Validator($rules, $message);

        if (!$objValidator->isValid($this)) {
            $errors = $objValidator->ErrorFields();
            $err_msg = "<tr class='row' ><td align='center' colspan='2' style='color:red;'>You have total " . $objValidator->CountError() . " errors.</td></tr>";
            $err_msg .= "";
            foreach ($errors as $key => $var) {
                $err_msg .= "<tr class='row' ><td align='center' colspan='2' style='color:red;'>";
                $value = $objValidator->getErrors($var);
                if (is_array($value)) {
                    $err_msg .= implode(" * ", $value);
                } else {
                    $err_msg .= $value;
                }
            }
            $err_msg .= "</td></tr>";
            return $err_msg;
        } else {
            return true;
        }
    }

}
