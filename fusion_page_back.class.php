<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : FEASIBILITY CLASS
############################################################################


# Class related to various System Page related operations

class FUSIONPAGEBACK
{
	var $profiletabs;
	var $tabfiles;

	# HttpRequest holds the data in $_POST,$_GET,$_SESSION & $_REQUEST
	var $formDataObj;

	#Path to the themes folder relative to the system root
	var $themePath;

	# Name of the default theme folder
	var $defaultTheme = 'default';

	# Name of the default css file to be linked to the document
	var $css = 'default.css';

	#Path to the folder containing image files, relative to the system root.
	var $imagePath;

	# Database connection resurce
	var $dbConnForThisPage;

	#Current Page Type
	var $pageType;

	# Title of the page to be displayed in browsers title bar
	var $title;

	#Title to be shown within the page
	var $secondaryTitle;

	#Text to be display on top part
	var $topText;

	#list of .js files to be linked other than the default one
	var $externalJsList;

	#list of .css files to be linked other than the default one
	var $externalCssList = array();

	#Embedded Javascript
	var $embeddedJs = null;

	#path to the folder containing javascript scripts, relative to the sytem root
	var $jsPath;

	#any error that occurs due to the user operations
	var $errorMessage;

	#UserSession holds the information regarding logged in user
	var $loggedInUser;

	#name of the menu that is to be displayed in the page
	var $menu = null;

	#list of user types who can access the current page
	var $accessibleBy = array();

	#Indicates if user is to be validated or not
	var $validateUser;

	#Page Width
	var $pageWidth = '800px';

	#Indicates show show left bar or not
	var $showLeftBar = false;

	#User details
	var $userInfo = null;

	#Group details
	var $groupInfo = null;

	#module details
	var $moduleInfo = null;

	#Indicates if session started or not
	var $sessionStarted = false;

	#Function name to be called on body onunload event
	var $onUnload = '';

	#Function name to be called on body onload event
	var $onLoad;

	#ndicates Show headers or not
	var $showHeaders = false;

	#Indicates Hide footers or not
	var $hideFooters = false;

	#Default header class
	var $headerClass = "titlePage";

	#Default Value to Display Footer
	var $showFooter = true;

	#Stores Current Admin User's View Permission
	var $viewPermission;

	#Stores Current Admin User's Add/Edit Permission
	var $modifyPermission;

	#Stores Super Admin Status
	var $IsSuperAdmin;


	#$secHeaderWidth
	var $secHeaderWidth;

	function FUSIONPAGEBACK($pageType=HOMEPAGE){

		$this->validateUser = true;
		$this->accessibleBy = array();


		return $this->Initialize(HOMEPAGE);
	}

	# Shows the Top most Header, leftside bar and second level header according to the page type.
	# @param string $title
	# @param string $secondaryTitle
	# @param boolean $withoutContent
	# @param array $links
	# @param string $secHeaderWidth
	# @param string $header_space
	#
	function showHeader($title,$secondaryTitle=null,$onLoad)
	{
		global $g_RootPath;

		$this->title = $title;
		$this->secondaryTitle = $secondaryTitle;
		$this->headerLinks = $links;
		$this->onLoad = $onLoad;

		$this->errorMessage = HttpRequest::GetSessionParm('ERROR');

		$file = $_SERVER['PHP_SELF'];

		if (isset($this->loggedInUser))
		{




		}
		else
		{

		}

		switch ($this->pageType)
		{
			case HOMEPAGE:
				include_once(ROOTPATH."header.php");
				break;
			case MEMBER_PAGE:
				include_once(ROOTPATH."header.php");
				break;
			case GENERAL:
				include_once(ROOTPATH."header.php");
				break;

		}

		return $this;

	}

	#Show Footer
	function showFooter()
	{
		global $g_RootPath;
		include_once(ROOTPATH."footer.php");

	}

	function Initialize($pageType=HOMEPAGE)
	{


		global $g_RootPath;

		if( get_magic_quotes_gpc())
		{
			if( isset( $_GET ))
			{
				$_GET = astrip( $_GET );
			}
			if( isset( $_POST ) )
			{
				$_POST = astrip( $_POST );
			}
			if( isset( $_COOKIES ) )
			{
				$_COOKIES = astrip( $_COOKIES );
			}
			if( isset( $_REQUEST ) )
			{
				$_REQUEST = astrip( $_REQUEST );
			}
		}


		if (!$this->sessionStarted)
		{
			ini_set('session.gc_maxlifetime', 4*60*60);
			if (!session_id())
			session_start();
			$this->formDataObj = new HttpRequest();
		}

		//		$this->themePath = $g_RootPath.'resource/themes/';

		$country = HttpRequest::GetSessionParm('country');

		$language = HttpRequest::GetSessionParm('lang');

		if (null == $language)
		{
			$country = HttpRequest::GetRequestParm('country');
			$language = HttpRequest::GetRequestParm('lang');
		}

		if (null == $language)
		{
			$country = 'us';
			$language = 'en';
		}

		/*I18n::$language = $language;
		I18n::$country = $country;
		I18n::LoadVocabulary();
		I18n::SetSections(array('common','errors','vendor_menu'));*/

		//		$this->imagePath = $this->themePath.$this->defaultTheme."/images/".I18n::$currentLocale."/";

		//		FUSIONPAGE::$jsPath = $g_RootPath."js/";
		$this->jsPath = $g_RootPath."js/";
		$this->dbConnForThisPage = DB::OpenConnection();
		$this->pageType = $pageType;


		$this->loggedInUser = $this->formDataObj->data['session']['USER_SESSION'];

		 
		
		if(isset($this->loggedInUser))
		{
			switch ($this->loggedInUser->UserType)
			{
				case USER_TYPE_ADMIN:

					$objectMap 			= new FUS_GRP_MOD_USERMAPPING();
					$this->userInfo 	= $objectMap->LoadByUserId($this->loggedInUser->UserId);

					$objectGroup	 	=  new FUS_GROUP_MASTER();
					$this->groupInfo	= $objectGroup->LoadByGroupId($this->userInfo);

					$objectModule		=  new FUS_MODULE_MASTER();
					$this->moduleInfo	= $objectModule->LoadByModuleId($this->userInfo);
					break;

				case USER_TYPE_USER:
					$objectMap 			= new FUS_GRP_MOD_USERMAPPING();
					$this->userInfo 	= $objectMap->LoadByUserId($this->loggedInUser->UserId);
					
					$objectGroup	 	=  new FUS_GROUP_MASTER();
					$this->groupInfo	= $objectGroup->LoadByGroupId($this->userInfo);
					HttpRequest::SetSessionParm("GROUP_INFO_".$this->loggedInUser->UserId,$this->groupInfo);

					$objectModule		=  new FUS_MODULE_MASTER();
					$this->moduleInfo	= $objectModule->LoadByModuleId($this->userInfo);
					HttpRequest::SetSessionParm("MODULE_INFO_".$this->loggedInUser->UserId,$this->moduleInfo);
					
					break;
			}
		}



		$this->errorMessage = HttpRequest::GetSessionParm('ERROR');


		if ($this->validateUser)
		{
			if ($this->pageType == MEMBER_PAGE)
			{
				if (!isset($this->loggedInUser) || $this->loggedInUser == null)
				{
					$this->SetError(new Error('invalid access'));
					HttpRequest::Redirect();
				}
				else
				{
					if (!isset($this->accessibleBy) || null == $this->accessibleBy || count($this->accessibleBy) == 0)
					{
						HttpRequest::Redirect();
					}
					if (!in_array($this->loggedInUser->UserType,$this->accessibleBy))
					{
						$this->SetError(new Error("This feature is not available to you."));
//						HttpRequest::Redirect(FUSIONPAGEBACK::GetMemberHomepage());
					}
				}
			}
		}


		var_dump($this->pageType);


	}
 
	

	function InitializeSession()
	{
		ini_set('session.gc_maxlifetime', 4*60*60);
		session_start();
		$this->formDataObj = new HttpRequest();
		$this->sessionStarted = true;
	}


	function LinkCss($cssFile)
	{
		echo "<link rel='stylesheet' type='text/css' href='".ROOTPATH."css/".$cssFile."' />";



	}


	function LinkCommonJs($yui=true)
	{
		//COMMON CSS FILE INCLUDED
		echo	'<script type="text/javascript" src="'.JSPATH.'common.js"></script>';
		echo	'<script type="text/javascript" src="'.JSPATH.'valiadtion.js"></script>';



	}

	function LinkCommonCss($yui=true)
	{

		//COMMON CSS FILE INCLUDED
		echo 	'<link rel="stylesheet" type="text/css" href="'.CSSPATH.'NiftyLayout.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.CSSPATH.'fusion_style.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.CSSPATH.'niftyCorners.css" />';

	}

	function LinkCommonYUI()
	{

		//YUI CSS AND JS FILE INCLUDED

		echo 	'<link rel="stylesheet" type="text/css" href="../yui/build/fonts/fonts-min.css" />';
		echo	'<link rel="stylesheet" type="text/css" href="../yui/build/autocomplete/assets/skins/sam/autocomplete.css" />';
		echo	'<link rel="stylesheet" type="text/css" href="../yui/build/datatable/assets/skins/sam/datatable.css" />';

		echo	'<script type="text/javascript" src="../yui/build/yahoo-dom-event/yahoo-dom-event.js"></script>';
		echo	'<script type="text/javascript" src="../yui/build/connection/connection-min.js"></script>';
		echo	'<script type="text/javascript" src="../yui/build/json/json-min.js"></script>';
		echo	'<script type="text/javascript" src="../yui/build/autocomplete/autocomplete-min.js"></script>';
		echo	'<script type="text/javascript" src="../yui/build/element/element-beta-min.js"></script>';
		echo	'<script type="text/javascript" src="../yui/build/datasource/datasource-beta-min.js"></script>';
		echo	'<script type="text/javascript" src="../yui/build/datatable/datatable-beta-min.js"></script>';


	}

	function SetError($errorObj)
	{
		HttpRequest::SetSessionParm('ERROR',$errorObj->ToString());
	}

	function RemoveError()
	{
		$this->errorMessage = null;
		HttpRequest::RemoveSessionParm('ERROR');
	}

	function GetMemberHomepage($withRootPath=true)
	{
		global $g_RootPath;
		$userSession = HttpRequest::GetSessionParm('USER_SESSION');
		if (null != $userSession)
		{
			switch ($userSession->UserType)
			{
				case USER_TYPE_ADMIN:				 
					return ROOTPATH."mod_caf/index.php";
					break;
				case USER_TYPE_USER:
					return ROOTPATH."mod_caf/index.php";
					break;
					 
			}
		}
		else
		{
			return false;
		}
	}





}

?>
<?php

/**
	 * Un-quote given string 
	 *
	 * @param string $value
	 * @return string
	 */
//function astrip($value)
//{
//	$value = is_array($value) ?	array_map('astrip', $value) : $value = stripslashes($value);
//	return $value;
//}

/**
	 *  Class for Errors related operations
	 * 
	 * @author Gateway
	 * @package Feedisclosure
	 * 
	 */

//class Error
//{
//	/**
//		 * Error No
//		 *
//		 * @var int
//		 */
//	var $errNo;
//
//	/**
//		 * Error Message
//		 *
//		 * @var string
//		 */
//	var $errMsg;
//
//	/**
//		 * Error Description
//		 *
//		 * @var string
//		 */
//	var $errDesc;
//
//	/**
//		 * Class Constructor
//		 *
//		 * @param string $msg
//		 * @param string $desc
//		 * @param int $no
//		 */
//	function Error($msg=null,$desc=null,$no=null)
//	{
//		$this->errNo = $no;
//		$this->errMsg = $msg;
//		$this->errDesc = $desc;
//	}
//
//	/**
//		 * Get Custom String representation of given object
//		 *
//		 * @return string
//		 */
//	function ToString()
//	{
//		$msg  = '';
//		if (null != $this->errNo)
//		$msg .= $this->errNo.": ";
//		if (null != $this->errMsg)
//		$msg .= $this->errMsg;
//		if (null != $this->errDesc)
//		$msg .= "\\n".$this->errDesc;
//		return $msg;
//	}
//}
?>