<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 13-10-2015
# DESCRIPTION  : CPM Node Master - Model File
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class CPM_NODE_MASTER extends DBObject {

    var $NODE_ID;
    var $SHIP_TO;
    var $ERP_CREATED_DATE;
    var $ERP_CREATED_FLAG;
    var $LOCATION_ID;
    var $NODE_CODE;
    var $NODE_NAME;
    var $ADDRESS1;
    var $ADDRESS2;
    var $ADDRESS3;
    var $CITY_ID;
    var $PINCODE;
    var $COLO_ID;
    var $LATTITUDE;
    var $LAT_DECIMAL;
    var $LAT_DEG;
    var $LONGITUDE;
    var $LONG_DECIMAL;
    var $LONG_DEG;
    var $UPDATED_BY;
    var $UPDATED_DT;

    function CPM_NODE_MASTER($NODE_ID = null) {

        parent::DBObject("CPM_NODE_MASTER", array("NODE_ID"));
        $result = $this;
        if (null != $NODE_ID) {
            $this->NODE_ID = $NODE_ID;
            $result = $this->Load($this->NODE_ID);
        }
        return $result;
    }

    function Load($NODE_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($NODE_ID))) {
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

        $result = $this->UpdateByPK(array($this->NODE_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->NODE_ID);

        return $result;
    }

    function Delete($NODE_ID = null) {
        if (null != $NODE_ID) {
            $result = $this->DeleteByPK(array($NODE_ID), $rowsDeleted);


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
                "NODE_ID",
                "SHIP_TO",
                "ERP_CREATED_DATE",
                "ERP_CREATED_FLAG",
                "LOCATION_ID",
                "NODE_CODE",
                "NODE_NAME",
                "ADDRESS1",
                "ADDRESS2",
                "ADDRESS3",
                "CITY_ID",
                "PINCODE",
                "COLO_ID",
                "LATTITUDE",
                "LAT_DECIMAL",
                "LAT_DEG",
                "LONGITUDE",
                "LONG_DECIMAL",
                "LONG_DEG",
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
            'NODE_CODE' => 'Node Code',
            'NODE_NAME' => 'Node Name',
            'ADDRESS1' => 'Address1',
            'ADDRESS2' => 'Address2',
            'ADDRESS3' => 'Address3',
            'CITY_ID' => 'City',
            'PINCODE' => 'PIN Code',
            'COLO_ID' => 'COLO Provider',
            'LATTITUDE' => 'Latitude',
            'LAT_DECIMAL' => 'Lat Dec',
            'LAT_DEG' => 'Lat Deg',
            'LONGITUDE' => 'Longitude',
            'LONG_DECIMAL' => 'Lng Dec',
            'LONG_DEG' => 'Lng Deg',);
    }

    function validate() {

        $rules = array(
            'NODE_CODE' => 'Require',
            'NODE_NAME' => 'Require',
            'ADDRESS1' => 'Require',
//            'ADDRESS2' => 'Require',
//            'ADDRESS3' => 'Require',
            'CITY_ID' => 'Require',
//            'PINCODE' => 'Require',
            'COLO_ID' => 'Require',
//            'LATTITUDE' => 'Require',
//            'LAT_DECIMAL' => 'Require',
//            'LAT_DEG' => 'Require',
//            'LONGITUDE' => 'Require',
//            'LONG_DECIMAL' => 'Require',
//            'LONG_DEG' => 'Require'
        );

        $message = array(
            'NODE_CODE' => 'Node Code is required',
            'NODE_NAME' => 'Node Name is required',
            'ADDRESS1' => 'Address1 is required',
            'ADDRESS2' => 'Address2 is required',
            'ADDRESS3' => 'Address3 is required',
            'CITY_ID' => 'City is required',
            'PINCODE' => 'PIN Code is required',
            'COLO_ID' => 'COLO Provider is required',
            'LATTITUDE' => 'Latitude is required',
            'LAT_DECIMAL' => 'Lat Dec is required',
            'LAT_DEG' => 'Lat Deg is required',
            'LONGITUDE' => 'Longitude is required',
            'LONG_DECIMAL' => 'Lng Dec is required',
            'LONG_DEG' => 'Lng Deg is required',);

        $objValidator = new Validator($rules, $message);
        //Custom validation after removing white spaces
        $nnode_name = preg_replace('/\s+/', '', strtolower($this->NODE_NAME));
        $chk_dup = array();
        if ($this->NODE_ID == '') {
            $chk_dup = $this->ExecuteQuery("SELECT regexp_replace(LOWER(CNM.NODE_NAME), '[[:space:]]*', '') AS DUP
                                                FROM CPM_NODE_MASTER CNM
                                                  WHERE regexp_replace(LOWER(CNM.NODE_NAME), '[[:space:]]*', '') = '$nnode_name'");
        }
        if (!$objValidator->isValid($this) || (isset($chk_dup[0]['DUP']) && $chk_dup[0]['DUP'] == $nnode_name)) {

            $errors = $objValidator->ErrorFields();
            if (!$objValidator->isValid($this)) {
                $err_msg = "<tr class='row' ><td align='center' colspan='2' style='color:red;'>You have total " . $objValidator->CountError() . " errors.</td></tr>";
            } else {
                $this->NODE_NAME = trim($this->NODE_NAME);
            }
            $err_msg .= "<tr class='row' ><td align='center' colspan='2' style='color:red;'>Node Name Already Exists!, Please check the credentials.</td></tr>";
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
