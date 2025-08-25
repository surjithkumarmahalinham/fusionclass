<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 23-10-2015
# DESCRIPTION  : CPM Service Master - Model file
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_SERV_MASTER extends DBObject {

    var $SERV_ID;
    var $SERV_CODE;
    var $SERV_NAME;
    var $SERV_DESC;
    var $UPDATED_BY;
    var $UPDATED_DT;

    function CPM_SERV_MASTER($SERV_ID = null) {

        parent::DBObject("CPM.CPM_SERV_MASTER", array("SERV_ID"));

        if (null != $SERV_ID) {
            $this->SERV_ID = $SERV_ID;
            $result = $this->Load($this->SERV_ID);
        }
        return $result;
    }

    function Load($SERV_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($SERV_ID))) {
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

        $result = $this->UpdateByPK(array($this->SERV_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SERV_ID);

        return $result;
    }

    function Delete($SERV_ID = null) {
        if (null != $SERV_ID) {
            $result = $this->DeleteByPK(array($SERV_ID), $rowsDeleted);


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
                "SERV_ID",
                "SERV_CODE",
                "SERV_NAME",
                "SERV_DESC",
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
            'SERV_CODE' => 'Service Code',
            'SERV_NAME' => 'Service Name',
            'SERV_DESC' => 'Service Description');
    }

    function validate() {

        $rules = array(
            'SERV_CODE' => 'Require',
            'SERV_NAME' => 'Require');

        $message = array(
            'SERV_CODE' => 'Service Code is required',
            'SERV_NAME' => 'Service Name is required');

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
