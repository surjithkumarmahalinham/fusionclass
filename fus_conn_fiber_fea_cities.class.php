<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 26-02-2015
# DESCRIPTION  : FUS_CONN_FIBER_FEA_CITIES
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class FUS_CONN_FIBER_FEA_CITIES extends DBObject {

    var $FCFC_ID;
    var $FCFC_NAME;
    var $FCFC_LABEL;
    var $FCFC_ATTR1;
    var $FCFC_ACTIVE_STATUS;
    var $FCFC_CREATED_BY;
    var $FCFC_CREATED_ON;
    var $FCFC_UPDATED_BY;
    var $FCFC_UPDATED_ON;

    function FUS_CONN_FIBER_FEA_CITIES($FCFC_ID = null) {

        parent::DBObject("FUS_CONN_FIBER_FEA_CITIES", array("FCFC_ID"));

        if (null != $FCFC_ID) {
            $this->FCFC_ID = $FCFC_ID;
            $result = $this->Load($this->FCFC_ID);
        }
        return $result;
    }

    function Load($FCFC_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCFC_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCFC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCFC_ID);

        return $result;
    }

    function Delete($FCFC_ID = null) {
        if (null != $FCFC_ID) {
            $result = $this->DeleteByPK(array($FCFC_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

    function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = trim($value);
        }
    }

    function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
                "FCFC_ID",
                "FCFC_NAME",
                "FCFC_LABEL",
                "FCFC_ATTR1",
                "FCFC_ACTIVE_STATUS",
                "FCFC_CREATED_BY",
                "FCFC_CREATED_ON",
                "FCFC_UPDATED_BY",
                "FCFC_UPDATED_ON",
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
            'FCFC_NAME' => 'City Name',
            'FCFC_LABEL' => 'City Label',);
    }

    function validate() {

        $rules = array(
            'FCFC_NAME' => 'Require',
            'FCFC_LABEL' => 'Require',);

        $message = array(
            'FCFC_NAME' => 'City Name is required',
            'FCFC_LABEL' => 'City Label is required',);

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

/*    function getFeasCities() {
        $arr = $this->SelectRows('FCFC_NAME', "FCFC_ACTIVE_STATUS = 'Y'");

        $retArr = array();
        foreach ($arr as $val) {
            $retArr[] = $val['FCFC_NAME'];
        }
        return $retArr;
    }  */

    /*function getFeasCities() {
        
            $query = "SELECT
                            b.fus_state,
                            a.fcfc_name
                        FROM
                            fus_conn_fiber_fea_cities a
                            INNER JOIN FUS_CITY_STATE_REGION b ON a.fcfc_name = b.fus_city
                            WHERE b.FUS_STATUS = 'Y'
                        ORDER BY
                            a.fcfc_name,
                            b.fus_state ASC";
            
            return DB::ExecuteQuery($query);
            
        }*/
        function getFeasCities() {
            $arr = $this->SelectRows('FCFC_NAME', "FCFC_ACTIVE_STATUS = 'Y'");
    
            $retArr = array();
            foreach ($arr as $val) {
                $retArr[] = $val['FCFC_NAME'];
            }
            return $retArr;
        }
    
        function getAllFiberFeasCities(){
            $query = "SELECT
                            b.fus_state,
                            a.fcfc_name
                        FROM
                            fus_conn_fiber_fea_cities a
                            INNER JOIN FUS_CITY_STATE_REGION b ON upper(a.fcfc_name) = upper(b.fus_city)
                            WHERE B.FUS_STATUS = 'Y'
                        ORDER BY
                            a.fcfc_name,
                            b.fus_state ASC";
            
            return DB::ExecuteQuery($query); 
        }
        
}
