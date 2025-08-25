<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : FEASIBILITY CLASS
############################################################################
class HttpRequest
{

	private static $data;
	public $serializedData;

	#Class Constructor

	public function __construct()
	{
		$this->SetFormData();
	}

	# Get value for parameter stored in $_REQUEST. if $escaped is true, the returned value is first
	# escaped using addslashes function before returning
	# @param string $param
	# @param boolean $escaped
	# @return string

	public static function GetRequestParm($param,$escaped=false)
	{
		global $_SESSION;
		if (isset(self::$data["request"]))
		{
			if (array_key_exists($param, self::$data["request"]))
			return (($escaped) ? addslashes(self::$data["request"][$param]) : self::$data["request"][$param]);
			else
			return null;
		}
		else
		return null;
	}


	# Get value for parameter stored in $_POST. if $escaped is true, the returned value is first
	# escaped using addslashes function before returning

	# @param string $param
	# @param boolean $escaped
	# @return string

	public static function GetFormParm($param,$escaped=false)
	{
		global $_SESSION;
		global $data;
		if (isset(self::$data["post"]))
		{
			if (array_key_exists($param, self::$data["post"]))
			return (($escaped) ? addslashes(self::$data["post"][$param]) : self::$data["post"][$param]);
			else
			return null;
		}
		else
		return null;
	}


	# Get value for parameter stored in $_SESSION. if $escaped is true, the returned value is first
	# escaped using addslashes function before returning

	# @param string $param
	# @param boolean $escaped
	# @return string

	public static  function GetSessionParm($param,$escaped=false)
	{
		global $_SESSION;
		
		if (isset(self::$data["session"]))
		if (array_key_exists($param, self::$data["session"]))
		return (($escaped) ? addslashes(self::$data["session"][$param]) : self::$data["session"][$param]);
		else
		return null;
		else
		return null;
	}


	# sets a value in session

	# Set Value to a Session variable

	# @param string $param
	# @param string $value

	public static function SetSessionParm($param,$data)
	{
		global $_SESSION;

		$_SESSION[$param] = $data;
		self::$data["session"] = $_SESSION;
	}


	# Remove Given Session variable and unset its value

	# @param string $param
	# @return boolean

	public static  function RemoveSessionParm($param)
	{
		global $_SESSION;
		if (array_key_exists($param, self::$data["session"]))
		{
			unset($_SESSION[$param]);
			return true;
		}
		return false;
	}


	# Destroy Stored Session values

	# @param array $list

	public static  function DestroySession($list=null)
	{
		global $_SESSION;
		if(null == $list)
		{
			session_unset();
			session_destroy();
		}
		else
		{
			foreach($list as $sessionVarName){
				if(array_key_exists($sessionVarName,$_SESSION))
				{
					unset($_SESSION[$sessionVarName]);
					unset(self::$data["session"][$sessionVarName]);
				}
			}
		}

	}


	# Get the information from POST,GET,REQUEST and SESSION arrays and stores it in the object's data attribute

	# @param array $data

	public static function SetFormData($data = null)
	{
		global $_SESSION;
		if(null == $data)
		{
			self::$data["post"] = isset($_POST) ? $_POST : null;
			self::$data["get"] = isset($_GET) ? $_GET : null;
			self::$data["request"] = isset($_REQUEST) ? $_REQUEST : null;
			self::$data["session"] = isset($_SESSION) ? $_SESSION : null;
		}
		else
		{
			self::$data = $data;
		}
	}

	# Serializes the information stored in the object

	public static function SerializeData()
	{
		self::$serializedData = serialize(self::$data);
	}

	# Get Form object for given class
	# @param string $class
	# @return object

	public static function getFormObj($class)
	{
		$obj = new $class();
		$reflectionObj = new ReflectionClass($obj);
		$properties = $reflectionObj->getProperties();
		$sFormObj = self::$GetFormParm('sFormData');
		if (null != $sFormObj)
		$obj = unserialize($sFormObj);
		foreach ($properties as $property){
			$propName = $property->getName();
			if (null !== self::$GetFormParm($propName))
			if ($obj->$propName == null || ($obj->$propName != null && $obj->$propName != self::$GetFormParm($propName)))
			$obj->$propName = self::$GetFormParm($propName);

		}

		return $obj;
	}

	# Get Hidden Form Control for given value

	# @param string $sFormData
	# @return string

	public static function getFormDataCtrl($sFormData)
	{
		return "<input type='hidden' name='sFormData' value='".$sFormData."' />";
	}

	# Get Current Url based on given parameters
	# @param boolean $withQueryString
	# @return string

	public static function getCurrentUrl($withQueryString=true)
	{
		return ($withQueryString) ? $_SERVER['PHP_SELF'].'?'.$_SERVER['QUERY_STRING'] : $_SERVER['PHP_SELF'];
	}

	# Redirct to the Given Url
	#
	# @param string $url

	public static function Redirect($url = null)
	{
	 
		
		if (null != $url && $url){
			if (MEMBER_PAGE == $url){
				header('Location:'.FUSIONPAGE::GetMemberHomepage());
			}else{
				header('Location:'.LINK_PATH.$url);
			}
		}else{
			
			header('Location:'.LINK_PATH.'login.php');
		}
		exit;
	}
}
?>