<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 24-06-2015
# DESCRIPTION  : FUS_CONN_DOMAIN_CLASI
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class FUS_CONN_DOMAIN_CLASI extends DBObject {

    var $FCDC_MODIFIED_ON;
    var $DB_STATUS;
    var $STATUS1;
    var $STATUS2;
    var $FCDC_MODIFIED_BY;
    var $FCDC_CREATED_BY;
    var $FCDC_CREATED_ON;
    var $FCDC_ACTIVE_STATUS;
    var $FCDC_PROJECT_STATUS;
    var $FCDC_ID;
    var $FCDC_DOMAIN_RESPONSIBLE;
    var $FCDC_DOMAIN_CLASIFICATION;

    function FUS_CONN_DOMAIN_CLASI($FCDC_ID = null) {

        parent::DBObject("FUS_CONN_DOMAIN_CLASI", array("FCDC_ID"));
        $result = $this;
        if (null != $FCDC_ID) {
            $this->FCDC_ID = $FCDC_ID;
            $result = $this->Load($this->FCDC_ID);
        }
        return $result;
    }

    function Load($FCDC_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCDC_ID))) {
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
        $result = $this->UpdateByPK(array($this->FCDC_ID), $valuesArray, $rowsUpdated);
        if (!$result)
            return false;
        $this->Load($this->FCDC_ID);

        return $result;
    }

    function Delete($FCDC_ID = null) {
        if (null != $FCDC_ID) {
            $result = $this->DeleteByPK(array($FCDC_ID), $rowsDeleted);

            if (!$result)
                return false;
            return $result;
        }
    }

    function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = strtoupper($value);
        }
    }

    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FCDC_ID",
                "DB_STATUS",
                "STATUS1",
                "STATUS2",
                "FCDC_MODIFIED_BY",
                "FCDC_CREATED_BY",
                "FCDC_CREATED_ON",
                "FCDC_ACTIVE_STATUS",
                "FCDC_PROJECT_STATUS",
                "FCDC_MODIFIED_ON",
                "FCDC_DOMAIN_RESPONSIBLE",
                "FCDC_DOMAIN_CLASIFICATION",
            );
        }
    }

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = strtoupper($value);
            }
        }
    }

    function labels() {
        return array(
            'FCDC_PROJECT_STATUS' => 'Project Status',
            'FCDC_DOMAIN_RESPONSIBLE' => 'Domain Responsible',
            'FCDC_DOMAIN_CLASIFICATION' => 'Domain Classification',
            'DB_STATUS' => 'DB Status');
    }

    function validate() {

        $rules = array(
            'FCDC_PROJECT_STATUS' => 'Require',
            'FCDC_DOMAIN_RESPONSIBLE' => 'Require',
            'FCDC_DOMAIN_CLASIFICATION' => 'Require',
            'DB_STATUS' => 'Require');

        $message = array(
            'FCDC_PROJECT_STATUS' => 'Project Status is required',
            'FCDC_DOMAIN_RESPONSIBLE' => 'Domain Responsible is required',
            'FCDC_DOMAIN_CLASIFICATION' => 'Domain Classification is required',
            'DB_STATUS' => 'DB Status required');

        //Check for duplicate records
        $result = $this->ExecuteQuery("select NVL(count(FCDC_ID),0) as total from FUS_CONN_DOMAIN_CLASI where FCDC_DOMAIN_RESPONSIBLE='" . $this->FCDC_DOMAIN_RESPONSIBLE . "' AND FCDC_DOMAIN_CLASIFICATION='" . $this->FCDC_DOMAIN_CLASIFICATION . "'  AND FCDC_PROJECT_STATUS = '" . $this->FCDC_PROJECT_STATUS . "'   AND DB_STATUS = '" . $this->DB_STATUS . "'");

        if (isset($result[0]['TOTAL']) && $result[0]['TOTAL'] > 0) {
            if ($this->FCDC_ID != '') {
                return 'No Changes in the record Yet!';
            } else {
                return "Record Already Exists!";
            }
        }
        //Normal validations
        $objValidator = new Validator($rules, $message);

        if (!$objValidator->isValid($this)) {
            $errors = $objValidator->ErrorFields();
            $err_msg = "You have total " . $objValidator->CountError() . " errors.";
            $err_msg .= "<br/><hr/>";
            foreach ($errors as $key => $var) {
                // $err_msg .= "For the field <b>$var</b> errors are: ";
                $value = $objValidator->getErrors($var);
                if (is_array($value))
                    $err_msg .= implode(" * ", $value);
                else
                    $err_msg .= $value;
                $err_msg .= "<br/>";
            }
            $err_msg .= "<hr/>";
            return $err_msg;
        } else {
            return true;
        }
    }

}
