<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 22-10-2015
# DESCRIPTION  : CPM POP Management System
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_STATE_MASTER extends DBObject {

    var $STATE_ID;
    var $STATE_CODE;
    var $STATE_NAME;
    var $STATE_DESC;
    var $REGION_ID;
    var $UPDATED_BY;
    var $UPDATED_DT;

    function CPM_STATE_MASTER($STATE_ID = null) {

        parent::DBObject("CPM_STATE_MASTER", array("STATE_ID"));

        if (null != $STATE_ID) {
            $this->STATE_ID = $STATE_ID;
            $result = $this->Load($this->STATE_ID);
        }
        return $result;
    }

    function Load($STATE_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($STATE_ID))) {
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

        $result = $this->UpdateByPK(array($this->STATE_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->STATE_ID);

        return $result;
    }

    function Delete($STATE_ID = null) {
        if (null != $STATE_ID) {
            $result = $this->DeleteByPK(array($STATE_ID), $rowsDeleted);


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
                "STATE_ID",
                "STATE_CODE",
                "STATE_NAME",
                "STATE_DESC",
                "REGION_ID",
                "UPDATED_BY",
                "UPDATED_DT",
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
            'STATE_CODE' => 'State Code',
            'STATE_NAME' => 'State Name',
            'STATE_DESC' => 'State Desctiption',
            'REGION_ID' => 'Region Name',);
    }

    function validate() {

        $rules = array(
            'STATE_CODE' => 'Require',
            'STATE_NAME' => 'Require',
            'REGION_ID' => 'Require');

        $message = array(
            'STATE_CODE' => 'State Code is required',
            'STATE_NAME' => 'State Name is required',
            'REGION_ID' => 'Region Name is required');

        $objValidator = new Validator($rules, $message);
//Custom validation after removing white spaces
        $nnode_name = preg_replace('/\s+/', '', strtolower($this->STATE_NAME));
        $chk_dup = array();
        if ($this->STATE_ID == '') {
            $chk_dup = $this->ExecuteQuery("SELECT regexp_replace(LOWER(CNM.STATE_NAME), '[[:space:]]*', '') AS DUP
                                                FROM CPM_STATE_MASTER CNM
                                                  WHERE regexp_replace(LOWER(CNM.STATE_NAME), '[[:space:]]*', '') = '$nnode_name'");
        }
        if (!$objValidator->isValid($this) || (isset($chk_dup[0]['DUP']) && $chk_dup[0]['DUP'] == $nnode_name)) {
            $errors = $objValidator->ErrorFields();
            if (!$objValidator->isValid($this)) {
                $err_msg = "<tr class='row' ><td align='center' colspan='2' style='color:red;'>You have total " . $objValidator->CountError() . " errors.</td></tr>";
            } else {
                $this->STATE_NAME = trim($this->STATE_NAME);
            }
            $err_msg .= "<tr class='row' ><td align='center' colspan='2' style='color:red;'>State Name Already Exists!, Please check the credentials.</td></tr>";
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
