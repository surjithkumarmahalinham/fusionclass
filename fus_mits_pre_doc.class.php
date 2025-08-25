
<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 22-NOV-2011
# DESCRIPTION  : FUS_MITS_PRE_DOC CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_MITS_PRE_DOC extends DBObject
{
	
	var $FMPD_ID;
	var $FMPD_NAME;
	var $FMPD_FILENAME;
	var $FMPD_MIMETYPE;
	var $FMPD_DOCUMENT;
	var $FMPD_RECEIVED;
	var $FMPD_REMARKS;
	var $FMPD_MODIFIED_BY;
	var $FMPD_MODIFIED_ON;
	var $FMS_ID;
	var $FMPD_CREATED_BY;
	var $FMPD_CREATED_ON;
	var $FMPD_ACTIVE_STATUS;
	var $FMLM_ID;
	var $FMPD_TEAM_STATUS;

	function FUS_MITS_PRE_DOC($FMPD_ID=null)
	{
		parent::DBObject("FUS_MITS_PRE_DOC", array("FMPD_ID"));

		if (null != $FMPD_ID)
		{
			$this->FMPD_ID = $FMPD_ID;
			$result = $this->Load($this->FMPD_ID);
		}

		return $result;
	}

	function Load($FMPD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMPD_ID)))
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

		$result = $this->UpdateByPK(array($this->FMPD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMPD_ID);

		return $result;
	}


	function Delete($FMPD_ID=null)
	{
		if (null != $FMPD_ID)
		{
			$result = $this->DeleteByPK(array($FMPD_ID),$rowsDeleted);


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
				"FMPD_ID",
				"FMPD_NAME",
				"FMPD_FILENAME",
				"FMPD_MIMETYPE",
				"FMPD_DOCUMENT",
				"FMPD_RECEIVED",
				"FMPD_REMARKS",
				"FMPD_MODIFIED_BY",
				"FMPD_MODIFIED_ON",
				"FMS_ID",
				"FMPD_CREATED_BY",
				"FMPD_CREATED_ON",
				"FMPD_ACTIVE_STATUS",
				"FMLM_ID",
				"FMPD_TEAM_STATUS"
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

	public function InsertAttachment($i,$fmsId,$particulars,$remarks,$createdBy,$createdOn,$levelId)
	{	
	
		$ImageFileName = $_FILES['DOC_FILE']['tmp_name'][$i];	 
		$fileName = $_FILES['DOC_FILE']['name'][$i];
		$fileSize = $_FILES['DOC_FILE']['size'][$i];
		$fileType = $_FILES['DOC_FILE']['type'][$i];
		$ImageFile = fopen($ImageFileName,"rb");		 
		$Image = fread($ImageFile,filesize($ImageFileName));	
		$new_remarks = $this->sysdate()." | ".oracleRemoveSlashes($remarks)." ^||^ ";

		$insertedId = $this->GetSequenceValue();
		//echo "insert id =>".$insertedId."<br>";
		$col_type = $this->getDataType();
		$ATTACHMENT_ID = $insertedId;	

		$query = "insert into FUS_MITS_PRE_DOC (FMPD_ID, FMPD_NAME, FMPD_FILENAME, FMPD_MIMETYPE, FMPD_DOCUMENT,  FMPD_REMARKS, FMS_ID,FMPD_CREATED_BY,FMPD_CREATED_ON,FMPD_MODIFIED_BY,FMPD_MODIFIED_ON,FMPD_ACTIVE_STATUS,FMPD_RECEIVED,FMLM_ID) values('$insertedId','$particulars','$fileName','$fileType',EMPTY_BLOB(),'$new_remarks','$fmsId','$createdBy','$createdOn','$createdBy','$createdOn','Y','Y','$levelId') returning FMPD_DOCUMENT into :FMPD_DOCUMENT";


		$OraDB= DB::OpenConnection();			
		$Stmt = oci_parse($OraDB,$query);		 
		$Blob = oci_new_descriptor($OraDB,OCI_D_LOB);
		 
		oci_bind_by_name($Stmt, ":FMPD_ID",$ATTACHMENT_ID);
		oci_bind_by_name($Stmt, ":FMPD_DOCUMENT", $Blob, -1, OCI_B_BLOB);
		oci_execute($Stmt,OCI_DEFAULT);
	
		$Blob->save($Image);
			 
		oci_commit($OraDB);
		$Blob->close() ;
		oci_close($OraDB);
		fclose($ImageFile);	

		if ($result === false) return $result;
		else return $insertedId;

		//$result->mResultObject = $insertedId;
		
	}

	/*public function openAttachment($sql)		
	{
		//print_pre($sql);exit;
		OCIFetchInto('',$sql, OCI_ASSOC+OCI_RETURN_LOBS);
		$result = $sql[0]['FMPD_DOCUMENT'];
		$mime   = $sql[0]['FMPD_MIMETYPE'];
		$filename = $sql[0]['FMPD_FILENAME'];
		
		//print_pre($sql);exit;
		header("Content-type: ".$mime);		 
		header("Content-Disposition: attachment; filename=".$filename);
		print $result;
		//OCIFreeStatement($stmt);		 
	    //OCILogoff($conn);	
	}*/

	public function UpdateAttachment($i,$fmsId,$fmpdId,$particulars,$remarks,$createdBy,$createdOn,$levelId)
	{	
	
		$ImageFileName = $_FILES['DOC_FILE']['tmp_name'][$i];	 
		$fileName = $_FILES['DOC_FILE']['name'][$i];
		$fileSize = $_FILES['DOC_FILE']['size'][$i];
		$fileType = $_FILES['DOC_FILE']['type'][$i];
		$ImageFile = fopen($ImageFileName,"rb");		 
		$Image = fread($ImageFile,filesize($ImageFileName));	
		$new_remarks = $this->sysdate()." | ".oracleRemoveSlashes($remarks)." ^||^ ";

		$insertedId = $this->GetSequenceValue();
		//echo "insert id =>".$insertedId."<br>";
		$col_type = $this->getDataType();
		$ATTACHMENT_ID = $insertedId;

		if($fileName != ''){
		$FMPD_FILENAME = ",FMPD_FILENAME='".$fileName."', FMPD_MIMETYPE='".$fileType."',FMPD_DOCUMENT=EMPTY_BLOB()";
		$FMPD_BLOB	=  " returning FMPD_DOCUMENT into :FMPD_DOCUMENT";
		}else{
		$FMPD_FILENAME = "";
		$FMPD_BLOB	=	"";
		}		

		 $query = "Update FUS_MITS_PRE_DOC set FMPD_NAME='".$particulars."',FMPD_REMARKS='".$new_remarks."',FMS_ID='".$fmsId."',FMPD_MODIFIED_BY='".$createdBy."', FMPD_MODIFIED_ON='".$createdOn."',FMPD_RECEIVED='Y',FMLM_ID='".$levelId."'$FMPD_FILENAME where FMPD_ID='".$fmpdId."'$FMPD_BLOB";	

		$OraDB= DB::OpenConnection();			
		$Stmt = oci_parse($OraDB,$query);		 
		$Blob = oci_new_descriptor($OraDB,OCI_D_LOB);
		 
		oci_bind_by_name($Stmt, ":FMPD_ID",$ATTACHMENT_ID);
		oci_bind_by_name($Stmt, ":FMPD_DOCUMENT", $Blob, -1, OCI_B_BLOB);
		oci_execute($Stmt,OCI_DEFAULT);
	
		$Blob->save($Image);
			 
		oci_commit($OraDB);
		$Blob->close() ;
		oci_close($OraDB);
		fclose($ImageFile);	

		if ($result === false) return $result;
		else return $insertedId;

		//$result->mResultObject = $insertedId;
		
	}

}
?>