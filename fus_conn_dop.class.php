<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 28.08.2012
# DESCRIPTION  : FUS_CONN_DOP
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_DOP extends DBObject
{
	var $FCD_ID;
	var $FCF_FEASIBILITY_ID;
	var $FCD_DATE;
	var $FCD_ATTR1;
	var $FCD_ATTR2;
	var $FCD_ATTR3;
	var $FCD_ATTR4;
	var $FCD_ATTR5;
	var $FCD_ATTR6;
	var $FCD_ATTR7;
	var $FCD_ATTR8;
	var $FCD_ATTR9;
	var $FCD_ATTR10;
	var $FCD_ATTR11;
	var $FCD_ATTR12;
	var $FCD_ATTR13;
	var $FCD_ATTR14;
	var $FCD_ATTR14A;
	var $FCD_ATTR15;
	var $FCD_ATTR15A;
	var $FCD_ATTR16;
	var $FCD_ATTR17;
	var $FCD_ATTR18;
	var $FCD_ATTR19;
	var $FCD_ATTR20;
	var $FCD_ATTR21;
	var $FCD_ATTR22;
	var $FCD_ATTR23;
	var $FCD_ATTR24;
	var $FCD_ATTR25;
	var $FCD_ATTR25A;
	var $FCD_ATTR26;
	var $FCD_ATTR27;
	var $FCD_ATTR27A;
	var $FCD_ATTR28;
	var $FCD_ATTR29;
	var $FCD_ATTR30;
	var $FCD_ATTR31;
	var $FCD_ATTR32;
	var $FCD_ATTR33;
	var $FCD_ATTR34;
	var $FCD_ATTR35;
	var $FCD_ATTR36;
	var $FCD_ATTR37;
	var $FCD_ATTR37A_1;
	var $FCD_ATTR37A_2;
	var $FCD_ATTR37A_3;
	var $FCD_ATTR37B_1;
	var $FCD_ATTR37B_2;
	var $FCD_ATTR37B_3;
	var $FCD_ATTR37C_1;
	var $FCD_ATTR37C_2;
	var $FCD_ATTR37C_3;
	var $FCD_ATTR37D_1;
	var $FCD_ATTR37D_2;
	var $FCD_ATTR37D_3;
	var $FCD_ATTR37E_1;
	var $FCD_ATTR37E_2;
	var $FCD_ATTR38;
	var $FCD_ATTR39;
	var $FCD_ATTR40;
	var $FCD_ATTR41;
	var $FCD_ATTR42;
	var $FCD_ATTR42A;
	var $FCD_ATTR42B;
	var $FCD_ATTR42C;
	var $FCD_ATTR43;
	var $FCD_ATTR44;
	var $FCD_ATTR45;
	var $FCD_ATTR46;
	var $FCD_ATTR47;
	var $FCD_ATTR48;
	var $FCD_ATTR49;
	var $FCD_ATTR49A;
	var $FCD_ATTR50;
	var $FCD_ATTR50A;
	var $FCD_ATTR51;
	var $FCD_ATTR52;
	var $FCD_ATTR53;
	var $FCD_ATTR54;
	var $FCD_ATTR55;
	var $FCD_ATTR56;
	var $FCD_ATTR57;
	var $FCD_ATTR58;
	var $FCD_ATTR59;
	var $FCD_ATTR60;
	var $FCD_ENG_NAME;
	var $FCD_ENG_MOBILE;
	var $FCD_MODIFIED_BY;
	var $FCD_MODIFIED_ON;
	var $FCD_ACTIVE_STATUS;
	var $FCD_PO_DATE;
	var $FCD_PO_PERSON_NAME;
	var $FCD_ATTR51A;
	var $FCD_ATTR55A;
	var $FCD_ANY_BROADBAND_SP; // Newly Added
	var $FCD_SERVICE_PROVIDER_NAME;
	var $FCD_CABLE_TV_OPERATOR;
	var $FCD_CTO_NAME;
	var $FCD_CONTACT_PERSON;
	var $FCD_CONTACT_NO;
	var $FCD_DISTANCE;
	var $FCD_CABLE_FROM_SIFY;
	var $FCD_AIRTEL_OPERATOR;
	var $FCD_AIRCEL_OPERATOR;
	var $FCD_RELIANCE_OPERATOR;
	var $FCD_TATA_OPERATOR;
	var $FCD_OTHER_OPERATOR_NAME;
	var $FCD_OTHER_OPERATOR;
	var $FCD_TYPE_OF_CONNECTIVITY;
	var $DOP_STATE;	   

	function FUS_CONN_DOP($FCD_ID=null)
	{
		parent::DBObject("FUS_CONN_DOP", array("FCD_ID"));

		if (null != $FCD_ID)
		{
			$this->FCD_ID = $FCD_ID;
			$result = $this->Load($this->FCD_ID);
		}

		return $result;
	}

	function Load($FCD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCD_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}


	function Insert()
	{

		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCD_ID);

		return $result;
	}


	function Delete($FCD_ID=null)
	{
		if (null != $FCD_ID)
		{
			$result = $this->DeleteByPK(array($FCD_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
				"FCD_ID",
				"FCF_FEASIBILITY_ID",
				"FCD_DATE",
				"FCD_ATTR1",
				"FCD_ATTR2",
				"FCD_ATTR3",
				"FCD_ATTR4",
				"FCD_ATTR5",
				"FCD_ATTR6",
				"FCD_ATTR7",
				"FCD_ATTR8",
				"FCD_ATTR9",
				"FCD_ATTR10",
				"FCD_ATTR11",
				"FCD_ATTR12",
				"FCD_ATTR13",
				"FCD_ATTR14",
				"FCD_ATTR14A",
				"FCD_ATTR15",
				"FCD_ATTR15A",
				"FCD_ATTR16",
				"FCD_ATTR17",
				"FCD_ATTR18",
				"FCD_ATTR19",
				"FCD_ATTR20",
				"FCD_ATTR21",
				"FCD_ATTR22",
				"FCD_ATTR23",
				"FCD_ATTR24",
				"FCD_ATTR25",
				"FCD_ATTR25A",
				"FCD_ATTR26",
				"FCD_ATTR27",
				"FCD_ATTR27A",
				"FCD_ATTR28",
				"FCD_ATTR29",
				"FCD_ATTR30",
				"FCD_ATTR31",
				"FCD_ATTR32",
				"FCD_ATTR33",
				"FCD_ATTR34",
				"FCD_ATTR35",
				"FCD_ATTR36",
				"FCD_ATTR37",
				"FCD_ATTR37A_1",
				"FCD_ATTR37A_2",
				"FCD_ATTR37A_3",
				"FCD_ATTR37B_1",
				"FCD_ATTR37B_2",
				"FCD_ATTR37B_3",
				"FCD_ATTR37C_1",
				"FCD_ATTR37C_2",
				"FCD_ATTR37C_3",
				"FCD_ATTR37D_1",
				"FCD_ATTR37D_2",
				"FCD_ATTR37D_3",
				"FCD_ATTR37E_1",
				"FCD_ATTR37E_2",
				"FCD_ATTR38",
				"FCD_ATTR39",
				"FCD_ATTR40",
				"FCD_ATTR41",
				"FCD_ATTR42",
				"FCD_ATTR42A",
				"FCD_ATTR42B",
				"FCD_ATTR42C",
				"FCD_ATTR43",
				"FCD_ATTR44",
				"FCD_ATTR45",
				"FCD_ATTR46",
				"FCD_ATTR47",
				"FCD_ATTR48",
				"FCD_ATTR49",
				"FCD_ATTR49A",
				"FCD_ATTR50",
				"FCD_ATTR50A",
				"FCD_ATTR51",
				"FCD_ATTR52",
				"FCD_ATTR53",
				"FCD_ATTR54",
				"FCD_ATTR55",
				"FCD_ATTR56",
				"FCD_ATTR57",
				"FCD_ATTR58",
				"FCD_ATTR59",
				"FCD_ATTR60",
				"FCD_ENG_NAME",
				"FCD_ENG_MOBILE",
				"FCD_MODIFIED_BY",
				"FCD_MODIFIED_ON",
				"FCD_ACTIVE_STATUS",
				"FCD_PO_DATE",
				"FCD_PO_PERSON_NAME",
				"FCD_ATTR51A",
				"FCD_ATTR55A",
				"FCD_ANY_BROADBAND_SP", // Added Newly
				"FCD_SERVICE_PROVIDER_NAME",
				"FCD_CABLE_TV_OPERATOR",
				"FCD_CTO_NAME",
				"FCD_CONTACT_PERSON",
				"FCD_CONTACT_NO",
				"FCD_DISTANCE",
				"FCD_CABLE_FROM_SIFY",
				"FCD_AIRTEL_OPERATOR",
				"FCD_AIRCEL_OPERATOR",
				"FCD_RELIANCE_OPERATOR",
				"FCD_TATA_OPERATOR",
				"FCD_OTHER_OPERATOR_NAME",
				"FCD_OTHER_OPERATOR",
				"FCD_TYPE_OF_CONNECTIVITY",
				"DOP_STATE"
			);
		}
	}


	function SetMemberValues($fieldValuesArray)
	{
		if (!empty($fieldValuesArray) > 0)
		{
			foreach ($fieldValuesArray as $field => $value)
			{
				$this->$field = $value;
			}
		}
	}

	function getCircle(){

		$arrCircle = array();
		$sqlCircle = "SELECT DISTINCT FCD_ATTR3 FROM FUS_CONN_DOP ORDER BY FCD_ATTR3";
		$res =  DB::ExecuteQuery($sqlCircle);
		foreach($res as $value){
			foreach($value as $val){
				$arrCircle[] = strtoupper($val);
			}			
		}
		return $arrCircle;
	}

	
	

	
}
?>