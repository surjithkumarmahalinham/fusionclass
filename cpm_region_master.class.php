<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 23-10-2015
# DESCRIPTION  : CPM Region Master - model file
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_REGION_MASTER extends DBObject {

    var $REGION_ID;
    var $REGION_CODE;
    var $REGION_NAME;
    var $REGION_DESC;
    var $UPDATED_BY;
    var $UPDATED_DT;

    function CPM_REGION_MASTER($REGION_ID = null) {

        parent::DBObject("CPM_REGION_MASTER", array("REGION_ID"));

        if (null != $REGION_ID) {
            $this->REGION_ID = $REGION_ID;
            $result = $this->Load($this->REGION_ID);
        }
        return $result;
    }

    function Load($REGION_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($REGION_ID))) {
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

        $result = $this->UpdateByPK(array($this->REGION_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->REGION_ID);

        return $result;
    }

    function Delete($REGION_ID = null) {
        if (null != $REGION_ID) {
            $result = $this->DeleteByPK(array($REGION_ID), $rowsDeleted);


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
                "REGION_ID",
                "REGION_CODE",
                "REGION_NAME",
                "REGION_DESC",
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
            'REGION_CODE' => 'Region Code',
            'REGION_NAME' => 'Region Name');
    }

    function validate() {

        $rules = array(
            'REGION_CODE' => 'Require',
            'REGION_NAME' => 'Require');

        $message = array(
            'REGION_CODE' => 'Region Code is required',
            'REGION_NAME' => 'Region Name is required');

        $objValidator = new Validator($rules, $message);
        //Custom validation after removing white spaces
        $nnode_name = preg_replace('/\s+/', '', strtolower($this->REGION_NAME));
        $chk_dup = array();
        if ($this->REGION_ID == '') {
            $chk_dup = $this->ExecuteQuery("SELECT regexp_replace(LOWER(CNM.REGION_NAME), '[[:space:]]*', '') AS DUP
                                                FROM CPM_REGION_MASTER CNM
                                                  WHERE regexp_replace(LOWER(CNM.REGION_NAME), '[[:space:]]*', '') = '$nnode_name'");
        }
        if (!$objValidator->isValid($this) || (isset($chk_dup[0]['DUP']) && $chk_dup[0]['DUP'] == $nnode_name)) {
            $errors = $objValidator->ErrorFields();
            if (!$objValidator->isValid($this)) {
                $err_msg = "<tr class='row' ><td align='center' colspan='2' style='color:red;'>You have total " . $objValidator->CountError() . " errors.</td></tr>";
            } else {
                $this->REGION_NAME = trim($this->REGION_NAME);
            }
            $err_msg .= "<tr class='row' ><td align='center' colspan='2' style='color:red;'>Region Name Already Exists!, Please check the credentials.</td></tr>";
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
