<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 24-10-2015
# DESCRIPTION  : CPM POP Type Master - Model Class file
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_POP_TYPE_MASTER extends DBObject {

    var $POP_TYPE_ID;
    var $POP_TYPE_CODE;
    var $POP_TYPE_NAME;
    var $POP_TYPE_DESC;
    var $UPDATED_BY;
    var $UPDATED_DT;

    function CPM_POP_TYPE_MASTER($POP_TYPE_ID = null) {

        parent::DBObject("CPM_POP_TYPE_MASTER", array("POP_TYPE_ID"));

        if (null != $POP_TYPE_ID) {
            $this->POP_TYPE_ID = $POP_TYPE_ID;
            $result = $this->Load($this->POP_TYPE_ID);
        }
        return $result;
    }

    function Load($POP_TYPE_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($POP_TYPE_ID))) {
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

        $result = $this->UpdateByPK(array($this->POP_TYPE_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->POP_TYPE_ID);

        return $result;
    }

    function Delete($POP_TYPE_ID = null) {
        if (null != $POP_TYPE_ID) {
            $result = $this->DeleteByPK(array($POP_TYPE_ID), $rowsDeleted);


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
                "POP_TYPE_ID",
                "POP_TYPE_CODE",
                "POP_TYPE_NAME",
                "POP_TYPE_DESC",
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
            'POP_TYPE_CODE' => 'POP Type Code',
            'POP_TYPE_NAME' => 'POP Type Name',
            'POP_TYPE_DESC' => 'POP Type Description',);
    }

    function validate() {

        $rules = array(
            'POP_TYPE_CODE' => 'Require',
            'POP_TYPE_NAME' => 'Require');

        $message = array(
            'POP_TYPE_CODE' => 'POP Type Code is required',
            'POP_TYPE_NAME' => 'POP Type Name is required');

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
