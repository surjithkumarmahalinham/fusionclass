<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 24-10-2015
# DESCRIPTION  : CPM Colo Provider master
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_COLO_PR_MASTER extends DBObject {

    var $COLO_ID;
    var $COLO_CODE;
    var $COLO_NAME;
    var $COLO_DESC;
    var $UPDATED_BY;
    var $UPDATED_DT;

    function CPM_COLO_PR_MASTER($COLO_ID = null) {

        parent::DBObject("CPM.CPM_COLO_PR_MASTER", array("COLO_ID"));

        if (null != $COLO_ID) {
            $this->COLO_ID = $COLO_ID;
            $result = $this->Load($this->COLO_ID);
        }
        return $result;
    }

    function Load($COLO_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($COLO_ID))) {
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

        $result = $this->UpdateByPK(array($this->COLO_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->COLO_ID);

        return $result;
    }

    function Delete($COLO_ID = null) {
        if (null != $COLO_ID) {
            $result = $this->DeleteByPK(array($COLO_ID), $rowsDeleted);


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
                "COLO_ID",
                "COLO_CODE",
                "COLO_NAME",
                "COLO_DESC",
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
            'COLO_CODE' => 'Colo Provider Code',
            'COLO_NAME' => 'Colo Provider Name',
            'COLO_DESC' => 'Colo Provider Description',);
    }

    function validate() {

        $rules = array(
            'COLO_CODE' => 'Require',
            'COLO_NAME' => 'Require');

        $message = array(
            'COLO_CODE' => 'Colo Provider Code is required',
            'COLO_NAME' => 'Colo Provider Name is required');

        $objValidator = new Validator($rules, $message);

        if (!$objValidator->isValid($this)) {
            $errors = $objValidator->ErrorFields();
            $err_msg = "<tr class='row' ><td align='center' colspan='2' style='color:red; font-weight:bold;'>You have total " . $objValidator->CountError() . " error(s).</td></tr>";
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
