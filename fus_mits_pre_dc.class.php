<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SATHISH KUMAR R
# DATE		   : 11th OCT 2012
# DESCRIPTION  : FUS_MITS_PRE_DC CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITS_PRE_DC extends DBObject
{

		var $FMDC_ID;
		var $FMSD_ID;
		var $FMSD_DC_ID;
		var $FMDC_ATTR_1;
		var $FMDC_ATTR_2;
		var $FMDC_ATTR_3;
		var $FMDC_ATTR_4;
		var $FMDC_ATTR_5;
		var $FMDC_ATTR_6;
		var $FMDC_ATTR_7;
		var $FMDC_ATTR_8;
		var $FMDC_ATTR_9;
		var $FMDC_ATTR_10;
		var $FMDC_ATTR_11;
		var $FMDC_ATTR_12;
		var $FMDC_ATTR_13;
		var $FMDC_ATTR_14;
		var $FMDC_ATTR_15;
		var $FMDC_ATTR_16;
		var $FMDC_ATTR_17;
		var $FMDC_ATTR_18;
		var $FMDC_ATTR_19;
		var $FMDC_ATTR_20;
		var $FMDC_ACTIVE_STATUS;
		var $FMDC_ATTR_1_T;
		var $FMDC_ATTR_2_T;
		var $FMDC_ATTR_3_T;
		var $FMDC_ATTR_4_T;
		var $FMDC_ATTR_5_T;
		var $FMDC_ATTR_6_T;
		var $FMDC_ATTR_7_T;
		var $FMDC_ATTR_8_T;
		var $FMDC_ATTR_9_T;
		var $FMDC_ATTR_10_T;
		var $FMDC_ATTR_11_T;
		var $FMDC_ATTR_12_T;
		var $FMDC_ATTR_13_T;
		var $FMDC_ATTR_14_T;
		var $FMDC_ATTR_15_T;
		var $FMDC_ATTR_16_T;
		var $FMDC_ATTR_17_T;
		var $FMDC_ATTR_18_T;
		var $FMDC_ATTR_19_T;
		var $FMDC_ATTR_20_T;
		var $FMDC_CREATED_BY;
		var $FMDC_CREATED_ON;
		var $FMDC_MODIFIED_BY;
		var $FMDC_MODIFIED_ON;
		var $FMDC_TT_MODIFIED_BY;
		var $FMDC_TT_MODIFIED_ON;
		
	function FUS_MITS_PRE_DC($FMDC_ID=null)
	{
		parent::DBObject("FUS_MITS_PRE_DC", array("FMDC_ID"));

		if (null != $FMDC_ID)
		{
			$this->FMDC_ID = $FMDC_ID;
			$result = $this->Load($this->FMDC_ID);
		}

		return $result;
	}

	function Load($FMDC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMDC_ID)))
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

	
		//		if (!$success)	return false;
		//
		//		$this->FMDC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMDC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMDC_ID);

		return $result;
	}


	function Delete($FMDC_ID=null)
	{
		if (null != $FMDC_ID)
		{
			$result = $this->DeleteByPK(array($FMDC_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = trim($value);
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
				"FMDC_ID",
				"FMSD_ID",
				"FMSD_DC_ID",
				"FMDC_ATTR_1",
				"FMDC_ATTR_2",
				"FMDC_ATTR_3",
				"FMDC_ATTR_4",
				"FMDC_ATTR_5",
				"FMDC_ATTR_6",
				"FMDC_ATTR_7",
				"FMDC_ATTR_8",
				"FMDC_ATTR_9",
				"FMDC_ATTR_10",
				"FMDC_ATTR_11",
				"FMDC_ATTR_12",
				"FMDC_ATTR_13",
				"FMDC_ATTR_14",
				"FMDC_ATTR_15",
				"FMDC_ATTR_16",
				"FMDC_ATTR_17",
				"FMDC_ATTR_18",
				"FMDC_ATTR_19",
				"FMDC_ATTR_20",
				"FMDC_ATTR_1_T",
				"FMDC_ATTR_2_T",
				"FMDC_ATTR_3_T",
				"FMDC_ATTR_4_T",
				"FMDC_ATTR_5_T",
				"FMDC_ATTR_6_T",
				"FMDC_ATTR_7_T",
				"FMDC_ATTR_8_T",
				"FMDC_ATTR_9_T",
				"FMDC_ATTR_10_T",
				"FMDC_ATTR_11_T",
				"FMDC_ATTR_12_T",
				"FMDC_ATTR_13_T",
				"FMDC_ATTR_14_T",
				"FMDC_ATTR_15_T",
				"FMDC_ATTR_16_T",
				"FMDC_ATTR_17_T",
				"FMDC_ATTR_18_T",
				"FMDC_ATTR_19_T",
				"FMDC_ATTR_20_T",
				"FMDC_ACTIVE_STATUS",
				"FMDC_CREATED_BY",
				"FMDC_CREATED_ON",
				"FMDC_MODIFIED_BY",
				"FMDC_MODIFIED_ON",
				"FMDC_TT_MODIFIED_BY",
				"FMDC_TT_MODIFIED_ON"
			);

			//$this->fieldsArray = array("FMDC_ID","FBE_INV_NO");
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
	
	
	function DCType($id) {
			
		$DCType = array(
			1 => 'Space',
			2 => 'Rack',
			3 => 'Shared Rack',
			4 => 'Seating',
			5 => 'Power',
			6 => 'Other Services'
		);
		
		return $DCType[$id];
	}
	
}
?>