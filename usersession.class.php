<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : USER SESSION CLASS
############################################################################


define('USER_TYPE_ADMIN','ADMIN');
define('USER_TYPE_USER','USER'); 

class UserSession
{

	var $UserId;
	var $UserLogin;
	var $UserType;
	var $UserStatus;
	var $ParentUserId;
	var $homePage;
	var $Locale;
	var $UserRegion; 
	var $UserRegionId; 
	var $UserEmailId;
	var $UserName;
    var $UserLocation;
    var $partnerId;
    var $Circle;


	# Constructor 
	# @param int $userId
	# @param string $userLogin
	# @param string $userType
	# @param string $userStatus
	# @param int $parentUserId
	# @return UserSession

	public  function UserSession($userId=null, $userLogin=null, $userType=null, $userStatus=null, $parentUserId=null,$RegionName=null,$RegionId=null,$UserEmailId=null)
	{
		$this->UserId = $userId;
		$this->UserLogin = $userLogin;
		$this->UserType =  $userType;
		$this->UserStatus = $userStatus;
		$this->ParentUserId = $parentUserId;
		$this->UserRegion = $RegionName;		 
		$this->UserRegionId = $RegionId;		 
		$this->UserEmailId = $UserEmailId;		 
		$this->Locale = "en-US";
		$this->UserName = '';
        $this->UserLocation = '';
        $this->partnerId = '';
        $this->Circle = '';
	}

	public function GetUserId()
	{
		return $this->UserId;
	}


	# Check whether Userlogin is emply or not

	public function HasValue()
	{
		if (0 < strlen(trim($this->UserLogin)))
		return true;
		else
		return false;
	}


	# Check whether Userlogin is valid or not

	public function IsValid()
	{
		if (0 < strlen(trim($this->UserLogin)))
		return true;
		else
		return false;
	}
}
?>