<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 20-05-2020
# DESCRIPTION  : FUS_CONN_PO_BULK

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_ST_COMMON_MASTERS extends DBObject {
	var $ID;
	var $NAME;
	var $STATUS = 'Y';
	var $ITEM_COUNT = 0;
	var $IS_USED = 0;
	var $MAPPED_NAME;
	var $primaryKey;
	
	function FUS_ST_COMMON_MASTERS($TABLENAME, $primaryKey = "ID", $ID = null) {
		$this->tableName = $TABLENAME;
        parent::DBObject($TABLENAME, array($primaryKey));
        $result = array();
        if (null != $ID) {
            $this->ID = $ID;
            $result = $this->Load($this->ID);
        }
        return $result;

    }

	function Load($ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return $loadedcbcusers[0];
		}
		else
		{
			return false;
		}
	}
	
	function getById($ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($ID)))
		{
			return $loadedcbcusers[0];
		}
		else
		{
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
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->ID);

        return $result;
    }

	function Delete($ID = null) {
        if (null != $ID) {
            $result = $this->DeleteByPK(array($ID), $rowsDeleted);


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
			"ID",
			"NAME",
			"STATUS", 
			"ITEM_COUNT",
			"IS_USED"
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
    function getdatabyid($ID = null) {
		$quary="Select * from ".$this->tableName." where ID='$ID'";
		//print_r($quary);
		//exit;
        $res= DB::ExecuteQuery($quary);
		if(count($res)){
			$res = $res[0];
		}
		return $res;
      }
	  
    function getList($fields = array('ID', 'NAME'), $conditions  = array('STATUS' => 'Y'), $isCaseUpper = 0) {
		$whereClause = "";
		$strWhere = array();
		foreach($conditions as $fieldName => $fieldValue){
			$strWhere[] = $fieldName." = '".$fieldValue."'";
		}
		if(count($strWhere)){
			$whereClause = " WHERE ".implode(" AND ", $strWhere);
		}
		$fromCluase = "*";	
		if(count($fields)){
			$fromCluase = " ".implode(", ", $fields);
		}		
       $quary="Select $fromCluase from ".$this->tableName." ".$whereClause;
	   
        $res= DB::ExecuteQuery($quary);
		$listArr = array();
		foreach($res as $data){
			if($isCaseUpper){
				$listArr[$data[$fields[0]]] = strtoupper($data[$fields[1]]);
			} else {
				$listArr[$data[$fields[0]]] = $data[$fields[1]];
			}
		}
		return $listArr;
      }	  

    function getAll($conditions  = array()) {
			$whereClause = "";
		$strWhere = array();
		foreach($conditions as $fieldName => $fieldValue){
			$strWhere[] = $fieldName." = '".$fieldValue."'";
		}
		if(count($strWhere)){
			$whereClause = " WHERE ".implode(" AND ", $strWhere);
		}
        $quary="Select * from ".$this->tableName." ".$whereClause;
        $res= DB::ExecuteQuery($quary);
		return $res;
      }	  
}