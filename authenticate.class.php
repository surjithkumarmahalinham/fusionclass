<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 22 2009
# DESCRIPTION  : USER AUTHENTICATION CLASS
############################################################################
class Authenticator
{

	private $db = null;

	/**
	     * Constructor
	     */
	public function __construct()
	{
		$this->db = new DBObject('FUS_USER_APPMASTER', array('FUA_USERID'));
	}
	# Checks if user exists for given user name and password with either Active or Grace status.

	public function Authenticate($userName)
	{
		
		$fields = '';
		$condition = "upper(FUA_LOGINNAME)='".strtoupper($userName)."' AND FUA_STATUS='Y'";

		$result = $this->db->SelectRows($fields,$condition);

		
		if (!$result)
		{
			 
			return 'ERROR';
		}

		$userRecords = $result; 

		$userObj = new FUS_USER_APPMASTER($userRecords[0]['FUA_USERID']);
		
		$userSessionObj 				= new UserSession();
		$userSessionObj->UserId 		= $userObj->FUA_USERID;
                $userSessionObj->UserLogin 		= strtolower($userName);		
		$userSessionObj->UserName 		= $userObj->FUA_FULLNAME;
		$userSessionObj->UserStatus 	= $userObj->FUA_STATUS;
		$userSessionObj->UserType 		= $userObj->FUA_USERTYPE_ID;
		$userSessionObj->UserLocation 	= $userObj->getCityName($userObj->FUA_LOCATIONID);
		$userSessionObj->UserEmailId 	= trim($userObj->FUA_EMAIL);
		$userSessionObj->UserRegion 	= $userObj->getRegionName($userObj->FUA_REGION);
		$userSessionObj->UserRegionId 	= $userObj->FUA_REGION;
		$userSessionObj->partnerId 		= $userObj->FUA_PARTNER_NUMBER;
		if($userObj->FUA_CIRCLE != ''){
			$userSessionObj->Circle 		= $userObj->FUA_CIRCLE;	 
		}

		return $userSessionObj;


	}

   public function AD_Authenticate($userName,$userId) {
        $fields = '';
        $condition = "(upper(FUA_LOGINNAME)='" . strtoupper($userName) . "'  OR FUA_USERID = '".$userId."') AND FUA_STATUS='Y'";

        $result = $this->db->SelectRows($fields, $condition);


        if (!$result) {

            return 'ERROR';
        } 
        $userRecords = $result;

        $userObj = new FUS_USER_APPMASTER($userRecords[0]['FUA_USERID']);
		

          $userSessionObj = new UserSession();
        $userSessionObj->UserId = $userObj->FUA_USERID;
        $userSessionObj->UserLogin = strtolower($userObj->FUA_LOGINNAME);
        $userSessionObj->UserName = $userObj->FUA_FULLNAME;
        $userSessionObj->UserStatus = $userObj->FUA_STATUS;
        $userSessionObj->UserType = $userObj->FUA_USERTYPE_ID;
        $userSessionObj->UserLocation = $userObj->getCityName($userObj->FUA_LOCATIONID);
        $userSessionObj->UserEmailId = trim($userObj->FUA_EMAIL);
        $userSessionObj->UserRegion = $userObj->getRegionName($userObj->FUA_REGION);
        $userSessionObj->UserRegionId = $userObj->FUA_REGION;
        $userSessionObj->partnerId = $userObj->FUA_PARTNER_NUMBER;
        if ($userObj->FUA_CIRCLE != '') {
            $userSessionObj->Circle = $userObj->FUA_CIRCLE;
        }  
        return $userSessionObj;
    }


	# Checks whether User is Logged in or not

	public static function IsUserLoggedIn()
	{
		$userSession = HttpRequest::GetSessionParm('USER_SESSION');
		if (null == $userSession)
		{
			return false;
		}
		return true;
	}


	# Authenticate Login By User Name

	public  function AuthenticateLogin($userName)
	{
		$fields = '';
		$condition = "";
		$result = $this->db->SelectRows();
		$userRecords = $result;
		if (count($userRecords) !== 1)
		{
			return new Error(I18n::Get('invalid_user'));
		}
	}
}
?>