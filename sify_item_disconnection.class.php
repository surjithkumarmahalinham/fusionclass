<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Sridhar Panneerselvam
# DATE	       : 24/10/2009
# DESCRIPTION  : FUS_CONNECTIVITY_MAIL_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class SIFY_ITEM_DISCONNECTION extends DBObject
{

	var $INSTANCE_ID;
	var $INSTANCE_NUMBER;
	var $EXTERNAL_REFERENCE;
	var $QUANTITY;
	var $UNIT_OF_MEASURE;
	var $INSTANCE_STATUS_ID;
	var $INSTANCE_TYPE_CODE;
	var $ACTIVE_START_DATE;
	var $ACTIVE_END_DATE;
	var $LOCATION_TYPE_CODE;
	var $LOCATION_ID;
	var $LAST_OE_ORDER_LINE_ID;
	var $INSTALL_DATE;
	var $CREATION_COMPLETE_FLAG;
	var $CONTEXT;
	var $ATTRIBUTE1;
	var $ATTRIBUTE2;
	var $ATTRIBUTE3;
	var $ATTRIBUTE4;
	var $ATTRIBUTE5;
	var $ATTRIBUTE6;
	var $ATTRIBUTE7;
	var $ATTRIBUTE8;
	var $ATTRIBUTE9;
	var $ATTRIBUTE10;
	var $ATTRIBUTE11;
	var $ATTRIBUTE12;
	var $ATTRIBUTE13;
	var $ATTRIBUTE14;
	var $ATTRIBUTE15;
	var $CREATED_BY;
	var $CREATION_DATE;
	var $LAST_UPDATED_BY;
	var $LAST_UPDATE_DATE;
	var $REQUEST_ID;
	var $PROGRAM_APPLICATION_ID;
	var $PROGRAM_ID;
	var $PROGRAM_UPDATE_DATE;
	var $LAST_PURGE_DATE;
	var $CAPITALIZATION_STATUS;
	var $INSTALLBASE_STATUS;

	function SIFY_ITEM_DISCONNECTION($INSTANCE_ID=null)
	{
		parent::DBObject("SIFY_ITEM_DISCONNECTION", array("INSTANCE_ID"));
		$result = null;
		if (null != $INSTANCE_ID)
		{
			$this->INSTANCE_ID = $INSTANCE_ID;
			$result = $this->Load($this->INSTANCE_ID);
		}

		return $result;
	}

	function Load($INSTANCE_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($INSTANCE_ID)))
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
		//		$this->INSTANCE_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->INSTANCE_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->INSTANCE_ID);

		return $result;
	}


	function Delete($INSTANCE_ID=null)
	{
		if (null != $INSTANCE_ID)
		{
			$result = $this->DeleteByPK(array($INSTANCE_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"INSTANCE_ID",
			"INSTANCE_NUMBER",
			"EXTERNAL_REFERENCE",
			"QUANTITY",
			"UNIT_OF_MEASURE",
			"INSTANCE_STATUS_ID",
			"INSTANCE_TYPE_CODE",
			"ACTIVE_START_DATE",
			"ACTIVE_END_DATE",
			"LOCATION_TYPE_CODE",
			"LOCATION_ID",
			"LAST_OE_ORDER_LINE_ID",
			"INSTALL_DATE",
			"CREATION_COMPLETE_FLAG",
			"CONTEXT",
			"ATTRIBUTE1",
			"ATTRIBUTE2",
			"ATTRIBUTE3",
			"ATTRIBUTE4",
			"ATTRIBUTE5",
			"ATTRIBUTE6",
			"ATTRIBUTE7",
			"ATTRIBUTE8",
			"ATTRIBUTE9",
			"ATTRIBUTE10",
			"ATTRIBUTE11",
			"ATTRIBUTE12",
			"ATTRIBUTE13",
			"ATTRIBUTE14",
			"ATTRIBUTE15",
			"CREATED_BY",
			"CREATION_DATE",
			"LAST_UPDATED_BY",
			"LAST_UPDATE_DATE",
			"REQUEST_ID",
			"PROGRAM_APPLICATION_ID",
			"PROGRAM_ID",
			"PROGRAM_UPDATE_DATE",
			"LAST_PURGE_DATE",
			"CAPITALIZATION_STATUS",
			"INSTALLBASE_STATUS"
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


	function getList($fields,$tables,$contion)
	{

		$query="select $fields from  $tables  where  $contion ";	 
		return DB::ExecuteQuery($query);
	}
	public function VIEW_RESULT($instance_id,$link_id){

		$query 		= "SELECT * FROM SIFY_ITEM_DISCONNECTION WHERE  INSTANCE_ID='".$instance_id."' and EXTERNAL_REFERENCE='".$link_id."' AND ATTRIBUTE1='PERMANANT DISCONNECTION' AND INSTALLBASE_STATUS='EXPIRED'";
		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval) {
			$this->ConnlinkResult->{$akey} = $aval;
		}

		return 	$this->ConnlinkResult;
	}

	function getFCIID($link_id, $head_id)
	{
		//$query="select FCI_ID from FUS_CONN_IMPL where FCI_LINKID='".$link_id."' and FCI_HEADER_ID='".$head_id."'";
		$query="select FCI_ID from FUS_CONN_IMPL where FCI_LINKID='".$link_id."' and fci_active_status in ('Y','IDISC')";
		return DB::ExecuteQuery($query);
	}
	function getFID($fci_id)
	{
		$query="select FCIC_ID from FUS_CONN_IMPL_CPE where FCI_ID='".$fci_id."'";
		return DB::ExecuteQuery($query);
	}

}
?>