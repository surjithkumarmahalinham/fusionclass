<?php
include_once(ROOTPATH."classes/i18n_classes/i18n.class.php");
class OperationError
{
	const ERR_DB_CONN_FAILED = "ERR_DB_CONN_FAILED";
	const ERR_DB_NOT_FOUND = "ERR_DB_NOT_FOUND";
	const ERR_DB_EXECUTING_QRY = "ERR_DB_EXECUTING_QRY";

	// No Transaction/Connection exists for Commit/Rollback
	// Implies that a Rollback or Commit was called without starting a transaction
	const ERR_DB_NO_TRANS_FOR_COMMIT_ROLLBK = "ERR_DB_NO_TRANS_FOR_COMMIT_ROLLBK";

	const ERR_DB_NO_PK_FOR_OPERATION = "ERR_DB_NO_PK_FOR_OPERATION";
	const ERR_DB_NO_DATA_FOUND_BY_PK = "ERR_DB_NO_DATA_FOUND_BY_PK";

	private $mErrorCode;
	private $mErrorMessage;

	function __construct()
	{
	}

	function __destruct()
	{
	}

	function SetError($errorCode, $errorMessage=null, $additionalParams=null)
	{
		$this->mErrorCode = $errorCode;
		$this->mErrorMessage = I18N::GetErrorMsg($errorCode).($errorMessage ? " - ".$errorMessage : "");
		if ($additionalParams)
			$this->mErrorMessage = str_replace("{0}", $additionalParams, $this->mErrorMessage);
	}

	function GetErrorDescription()
	{
		 return $this->mErrorMessage;
	}
}
?>
