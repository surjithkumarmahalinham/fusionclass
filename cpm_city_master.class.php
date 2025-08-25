
<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 23-10-2015
# DESCRIPTION  : CPM City Management - Model class file
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_CITY_MASTER extends DBObject {

    var $TAP_CITY;
    var $CITY_ID;
    var $CITY_CODE;
    var $CITY_NAME;
    var $CITY_DESC;
    var $STATE_ID;
    var $UPDATED_BY;
    var $UPDATED_DT;
    var $REGION_NAME;
    var $STATE_NAME;

    function CPM_CITY_MASTER($CITY_ID = null) {

        parent::DBObject("CPM_CITY_MASTER", array("CITY_ID"));

        if (null != $CITY_ID) {
            $this->CITY_ID = $CITY_ID;
            $result = $this->Load($this->CITY_ID);
        }
        return $result;
    }

    function Load($CITY_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($CITY_ID))) {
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

        $result = $this->UpdateByPK(array($this->CITY_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->CITY_ID);

        return $result;
    }

    function Delete($CITY_ID = null) {
        if (null != $CITY_ID) {
            $result = $this->DeleteByPK(array($CITY_ID), $rowsDeleted);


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
                "TAP_CITY",
                "CITY_ID",
                "CITY_CODE",
                "CITY_NAME",
                "CITY_DESC",
                "STATE_ID",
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
            'CITY_CODE' => 'City Code',
            'CITY_NAME' => 'City Name',
            'CITY_DESC' => 'City Description',
            'STATE_ID' => 'State Name',);
    }

    function validate() {

        $rules = array(
            'CITY_CODE' => 'Require',
            'CITY_NAME' => 'Require',
            'STATE_ID' => 'Require',
            'REGION_NAME' => 'Require');

        $message = array(
            'CITY_CODE' => 'City Code is required',
            'CITY_NAME' => 'City Name is required',
            'REGION_NAME' => 'Region Name is required',
            'STATE_ID' => 'State Name is required',);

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
