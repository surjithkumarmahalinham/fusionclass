<?php

	/**
	 * Class for various System Page related operations
	 * 
	 * @author Gateway
	 * @package Feedisclosure
	 * 
	 */
	
	ob_start();
	/**
	 * HOMEPAGE indicates the system's root page
	 */
	define ('HOMEPAGE',1);
	/**
	 * MEMBER_PAGE indicates a page meant for registered members only
	 */
	define ('MEMBER_PAGE',2);
	
	/**
	 * GENERAL indicates a page meant for all site members with static contents
	 */
	define ('GENERAL',3);
	
	/**
	 * GENERAL indicates a page meant for all site members with menu navigations
	 */
	define ('GENERAL_WITH_NAVIGATION', 4);
	
	/**
	 * GENERAL indicates a page meant for all site members with dynamic contents
	 */
	define ('GENERAL_WITH_DYNAMIC', 5);

	include_once ($g_RootPath.'classes/httpdata.class.php');
	include_once ($g_RootPath.'classes/authenticate.class.php');
	include_once ($g_RootPath.'classes/i18n_classes/i18n.class.php');
	include_once ($g_RootPath.'classes/menu/menudatareader.class.php');
	include_once ($g_RootPath.'classes/menu/menurenderer.class.php');
	include_once ($g_RootPath.'classes/library/db/db.class.php');
	include_once ($g_RootPath.'classes/usersession.class.php');
	include_once ($g_RootPath.'classes/vendor.class.php');
	include_once ($g_RootPath.'classes/admin_permissions.class.php');
	include_once ($g_RootPath.'classes/prospect.class.php');
	
	/* temporarry commented following class for optimization as its not using system anywhere */
	//include_once ($g_RootPath.'classes/companyadmin.class.php');
	include_once ($g_RootPath.'classes/upload.class.php');
	//include_once ($g_RootPath.'classes/partnership.class.php');
	include_once ($g_RootPath.'classes/nonprofit_govt.class.php');
	include_once ($g_RootPath."classes/Smarty/Smarty.class.php");
	
	$smarty = new Smarty();
	ini_set("memory_limit","50M");

	/**
	 * Class related to various System Page related operations
	 * 
	 * @author Gateway
	 * @package Feedisclosure
	 * 
	 */	
	class LFPage
	{
		public static $profiletabs;
		public static $tabfiles;
		
		/**
		 * HttpRequest holds the data in $_POST,$_GET,$_SESSION & $_REQUEST
		 *
		 * @var object
		 */
		public static $formDataObj;
	
		/**
		 * Path to the themes folder relative to the system root
		 *
		 * @var string
		 */
		public static $themePath;
		
		/**
		 * Name of the default theme folder
		 *
		 * @var string
		 */
		public static $defaultTheme = 'default';
			
		/**
		 * Name of the default css file to be linked to the document
		 *
		 * @var string
		 */
		public static $css = 'default.css';
		
		/**
		 * Path to the folder containing image files, relative to the system root.
		 *
		 * @var string
		 */
		public static $imagePath;
		
		/**
		 * Database connection resurce
		 *
		 * @var resource
		 */
		public static $dbConnForThisPage = null;
			
		/**
		 * Current Page Type
		 *
		 * @var int
		 */
		public static $pageType;
	
		/**
		 * Current Dynamic page's type
		 *
		 * @var int
		 */
		public static $DynamicpageType=0;
			
		/**
		 * Title of the page to be displayed in browsers title bar
		 *
		 * @var string
		 */
		public static $title;
			
		/**
		 * Title to be shown within the page
		 *
		 * @var string
		 */
		public static $secondaryTitle;
		
		/**
		 * Text to be display on top part
		 *
		 * @var string
		 */
		public static $topText;
		
		/**
		 * Indicates whether to show view home image on vendor page
		 *
		 * @var boolean
		 */
		public static $homeImage = false;
			
		/**
		 * list of .js files to be linked other than the default one
		 *
		 * @var array
		 */
		public static $externalJsList = array();

		/**
		 * list of .css files to be linked other than the default one
		 *
		 * @var array
		 */
		public static $externalCssList = array();
		
		/**
		 * Embedded Javascript
		 *
		 * @var string
		 */
		public static $embeddedJs = null;
		
		/**
		 * path to the folder containing javascript scripts, relative to the sytem root
		 *
		 * @var string
		 */
		public static $jsPath;
	
		/**
		 * any error that occurs due to the user operations
		 *
		 * @var string
		 */
		public static $errorMessage;
		
		/**
		 * UserSession holds the information regarding logged in user
		 *
		 * @var object
		 */
		public static $loggedInUser;
		
		/**
		 * name of the menu that is to be displayed in the page
		 *
		 * @var string
		 */
		public static $menu = null;
		
		/**
		 * list of user types who can access the current page
		 *
		 * @var array
		 */
		public static $accessibleBy = array();
		
		/**
		 * Indicates if user is to be validated or not
		 *
		 * @var boolean
		 */
		public static $validateUser = true;
		
		/**
		 * Page Width
		 *
		 * @var string
		 */			
		public static $pageWidth = '800px';
		
		/**
		 * Indicates show Advertisement or not
		 *
		 * @var boolean
		 */		
		public static $showAdvertisement = true;
		
		/**
		 * Indicates show premium ad or not
		 *
		 * @var boolean
		 */		
		public static $showPremiumAd = false;
		
		/**
		 * Indicates show show left bar or not
		 *
		 * @var boolean
		 */		
		public static $showLeftBar = false;
		
		/**
		 * Indicates show quick quote or not
		 *
		 * @var boolean
		 */	
		public static $showQuickQuote = false;
		
		/**
		 * Header links
		 *
		 * @var array
		 */	
		public static $headerLinks = null;
		
		/**
		 * User details
		 *
		 * @var string
		 */	
		public static $userInfo = null;
		
		/**
		 * Indicates if session started or not
		 *
		 * @var boolean
		 */	
		public static $sessionStarted = false;
		
		/**
		 * Function name to be called on body onunload event
		 *
		 * @var string
		 */	
		public static $onUnload = '';
		
		/**
		 * Function name to be called on body onload event
		 *
		 * @var string
		 */
		public static $onLoad = '';
		
		/**
		 * Function name to be called on body onload event
		 *
		 * @var string
		 */
		public static $onLoad_2 = 'enableTooltips_new();';
		
		/**
		 * Popup Bubbles
		 *
		 * @var int
		 */
		public static $bubbles = null;
		
		/**
		 * Indicates Google Statistics enabled or not
		 *
		 * @var boolean
		 */
		public static $enableUrchinTracker = false;
		
		
		public static $class_auto = '';
	
		/**
		 * Indicates show side image 2 or not
		 *
		 * @var boolean
		 */
		public static $showSideImageTwo = false;
		
		/**
		 * Indicates Show side image or not
		 *
		 * @var boolean
		 */		
		public static $showSideImage = false;
		
		/**
		 * Indicates Show headers or not
		 *
		 * @var boolean
		 */		
		public static $showHeaders = false;
		
		/**
		 * Indicates Hide footers or not
		 *
		 * @var boolean
		 */	
		public static $hideFooters = false;
		
		/**
		 * Sidebar Image Name
		 *
		 * @var string
		 */	
		public static $sideImageName = "";
		
		/**
		 * Sidebar Image Name 1
		 *
		 * @var string
		 */	
		public static $sideImageNameTwo = "";
		
		/**
		 * Sidebar Image Name 2
		 *
		 * @var string
		 */	
		public static $sideImageName_2 = "";
		
		/**
		 * Sidebar Image Name 3
		 *
		 * @var string
		 */
		public static $sideImageName_3 = "";
		
		/**
		 * Default header class
		 *
		 * @var string
		 */
		public static $headerClass = "titlePage";
		
		/**
		 * Indicates user Consumer or not
		 *
		 * @var int
		 */
		public static $fromCons = 0;
		
		/**
		 * Image Width
		 *
		 * @var int
		 */
		public static $simg_width = "";
		
		/**
		 * Image Height
		 *
		 * @var int
		 */
		public static $simg_height = "";
	
		/**
		 * Default value to display Dynamic Sidebar
		 *
		 * @var boolean
		 */
		public static $showDynamicSideBar = false;
		
		/**
		 * Default Value to Display Footer
		 *
		 * @var boolean
		 */	
		public static $smartyPage = "index.tpl";
		
		/**
		 * Default Value to Display Footer
		 *
		 * @var boolean
		 */
		public static $showFooter = true;
		
		/**
		 * Stores Current Admin User's View Permission
		 *
		 * @var int
		 */
		public static $viewPermission;
			
		/**
		 * Stores Current Admin User's Add/Edit Permission
		 *
		 * @var int
		 */
		public static $modifyPermission;
			
		/**
		 * Stores Super Admin Status
		 *
		 * @var int
		 */
		public static $IsSuperAdmin;
		/**
		 * Stores Fee Disclosure Meta Keywords
		 *
		 * @var string
		 */
		public static $siteMetaKeywords = FEE_DISCLOSURE_META_KEYWORDS;
		
		/**
		 * Stores Fee Disclosure Meta Description
		 *
		 * @var string
		 */
		public static $siteMetaDescription = FEE_DISCLOSURE_META_DESCRIPTION;
	
		/**
		 * Shows the Top most Header, leftside bar and second level header according to the page type.
		 *
		 * @param string $title
		 * @param string $secondaryTitle
		 * @param boolean $withoutContent
		 * @param array $links
		 * @param string $secHeaderWidth
		 * @param string $header_space
		 */
		public static function showHeader($title,$secondaryTitle=null,$withoutContent = false,$links = null,$secHeaderWidth = '100%', $header_space = "")
		{
			global $g_RootPath,$smarty;
			self::$title = $title;
			self::$secondaryTitle = $secondaryTitle;
			self::$headerLinks = $links;
			if($withoutContent == false)
				self::$onLoad = "enableTooltips();";
			$smarty->assign("title",$title);
			$smarty->assign("secondaryTitle",$secondaryTitle);
			$smarty->assign("topText",stripslashes(self::$topText));
			$smarty->assign("headerLinks",$links);
			$smarty->assign('siteMetaKeywords',self::$siteMetaKeywords);
			$smarty->assign('siteMetaDescription',self::$siteMetaDescription);
			
			self::$errorMessage = HttpRequest::GetSessionParm('ERROR');
			$smarty->assign("onload",self::$onLoad);
			$smarty->assign("onload2",self::$onLoad_2);
			$smarty->assign("onunload",self::$onUnload);
			$smarty->assign("pageWidth",self::$pageWidth);
			$smarty->assign("withoutContent",$withoutContent);
			$smarty->assign("showFooter",self::$showFooter);
			$smarty->assign("class_auto",self::$class_auto);
			$file = $_SERVER['PHP_SELF'];
			$smarty->assign("beta_note",sprintf(I18n::Get('beta_note'), "'")) ;
			if (isset(self::$loggedInUser))
			{
				$smarty->assign("logged","1");
				$smarty->assign("usertype",self::$loggedInUser->UserType);
				
				if (USER_TYPE_ADMIN != self::$loggedInUser->UserType)
				$smarty->assign("userinfo",stripslashes(self::$userInfo->FirstName));
				else
				$smarty->assign("userinfo",I18n::Get('administrator'));
	
				$smarty->assign("welcome",I18n::Get('welcome'));
				$smarty->assign("menu_render",self::ShowMenu('logout_homelink',FOOTER_MENU_RENDERER));
				if (USER_TYPE_CONSUMER == self::$loggedInUser->UserType)
				$smarty->assign("topRight",self::ShowMenu('top_right_cons',FOOTER_MENU_RENDERER));
				else
				$smarty->assign("topRight",self::ShowMenu('top_right',FOOTER_MENU_RENDERER));
			}
			else
			{
				$smarty->assign("topRight",self::ShowMenu('top_right_not_logged_in',FOOTER_MENU_RENDERER));
			}
			$smarty->assign("filename",basename($file));
			switch (self::$pageType)
			{
				case HOMEPAGE:
					$smarty->assign("header",$smarty->fetch("header.tpl"));
					break;
				case MEMBER_PAGE:
					$smarty->assign("header",$smarty->fetch("header.tpl"));
					if(strpos($_SERVER['REQUEST_URI'],'fee_analyser_home') != "" && self::$fromCons == 0 )
					self::_getSideBar(true, $header_space);
					else
					self::_getSideBar(false, $header_space);
					break;
				case GENERAL:
					$smarty->assign("header",$smarty->fetch("header.tpl"));
					self::_getSideBar(false, $header_space);
					self::_getSideBarDynamic();
					break;
				case GENERAL_WITH_NAVIGATION:
					$smarty->assign("header",$smarty->fetch("header.tpl"));
					if(isset(self::$loggedInUser))
					{
						self::_getSideBarDynamic();
					}
					else
					{
						self::_getSideBar(false, $header_space);
					}
					break;
				case GENERAL_WITH_DYNAMIC:
					$smarty->assign("header",$smarty->fetch("header.tpl"));
					self::_getSideBarDynamic();
					break;
			}
	
		}
	
		/**
		 * Show Footer
		 *
		 * @param string $colspan
		 * @param boolean $withMenu
		 */
		public static function showFooter($colspan=1,$withMenu = true)
		{
			global $g_RootPath;
			global $g_RootPath_https,$smarty;
			$smarty->assign("pageWidth",self::$pageWidth);
			$smarty->assign("colspan",$colspan);
			$smarty->assign("withMenu",$withMenu);
			echo $smarty->display("footer.tpl");
		}
	
		/**
		 * This is a page initialization function. The following are its functions :
		 *
		 * - Start the session.
		 * - Get and store the submitted form's data, if any.
		 * - Set the Locale information.
		 * - Loading the vocabulary for the selected Locale.
		 * - Set the default sections of the messages*.xml files to be searched for various words.
		 * - Set the relative paths to various resources from the system root.
		 * - Get and Store the session object for the logged in user.
		 * - Set the menu, if any, to be displayed in the page.
		 * - Get and store error, if any, occured during the User's session.
		 * - Authenticate the user for login and page accessibility.
		 *
		 * @var int $pageType
		 * @access public
		 */
		public static function Initialize($pageType=MEMBER_PAGE)
		{
			global $g_RootPath;
			if( get_magic_quotes_gpc() )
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
			
			self::$pageType = $pageType;
			if (!self::$sessionStarted)
			{
				ini_set('session.gc_maxlifetime', 10);
				if (!session_id())
				session_start();
				self::$formDataObj = new HttpRequest();
			}
			self::$themePath = $g_RootPath.'resource/themes/';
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
			I18n::$language = $language;
			I18n::$country = $country;
			I18n::LoadVocabulary();
			I18n::SetSections(array('common','errors','vendor_menu'));
			self::$imagePath = self::$themePath.self::$defaultTheme."/images/".I18n::$currentLocale."/";
			self::$jsPath = $g_RootPath."resource/javascripts/";
			self::$dbConnForThisPage = DB::GetConnection();
			
			self::$loggedInUser = HttpRequest::GetSessionParm('USER_SESSION');
			
			if(isset(self::$loggedInUser))
			{
				switch (self::$loggedInUser->UserType)
				{
					case USER_TYPE_VENDOR:
					//case USER_TYPE_NONPROFIT_GOVT_USER:
						global $smarty;
						self::$menu = 'vendor_menu';
						I18n::SetSections(array('vendor_menu'));
						self::$userInfo = new Vendor();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						//Create tabs array
						$profiletabs['basic'] = 'Basic';
						$profiletabs['confidentialinformation'] = 'Confidential Information';
						$profiletabs['picture'] = 'Picture';
						$profiletabs['logo'] = 'Logo';
						
						//Create the array of files associated to each tab
						$tabfiles['basic'] = 'myProfile';
						$tabfiles['confidentialinformation'] = 'personalProfile';
						$tabfiles['picture'] = 'pictureProfile';
						$tabfiles['logo'] = 'logoProfile';
						
						$smarty->assign("profiletabs",$profiletabs);
						$smarty->assign("tabfiles",$tabfiles);
						break;
					case USER_TYPE_CONSUMER:
						global $smarty;
						self::$menu = 'consumer_menu';
						I18n::SetSections(array('consumer_menu'));
						self::$userInfo = new Prospect();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						//Create tabs array
						$profiletabs['basic'] = 'Basic';
						$profiletabs['confidentialinformation'] = 'Confidential Information';
						
						
						//Create the array of files associated to each tab
						$tabfiles['basic'] = 'myProfile';
						$tabfiles['confidentialinformation'] = 'personalProfile';
						
						
						$smarty->assign("profiletabs",$profiletabs);
						$smarty->assign("tabfiles",$tabfiles);
						break;
					case USER_TYPE_ADMIN:
						self::$menu = 'admin_menu';
						self::$showAdvertisement = false;
						I18n::SetSections(array('admin_menu'));
						break;
					case USER_TYPE_ORIGINATOR:
						global $smarty;
						self::$menu = 'originator_menu';
						I18n::SetSections(array('originator_menu'));
						self::$userInfo = new Vendor();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						
						//Create tabs array
						$profiletabs['basic'] = 'Basic';
						$profiletabs['confidentialinformation'] = 'Confidential Information';
						$profiletabs['picture'] = 'Picture';
						$profiletabs['logo'] = 'Logo';
						
						//Create the array of files associated to each tab
						$tabfiles['basic'] = 'myProfile';
						$tabfiles['confidentialinformation'] = 'personalProfile';
						$tabfiles['picture'] = 'pictureProfile';
						$tabfiles['logo'] = 'logoProfile';
						
						$smarty->assign("profiletabs",$profiletabs);
						$smarty->assign("tabfiles",$tabfiles);
						break;
					/* temporarry commented following class for optimization as its not using system anywhere */
					/*case USER_TYPE_COMPANY_ADMIN:
						self::$menu = 'company_admin_menu';
						self::$showAdvertisement = false;
						I18n::SetSections(array('company_admin_menu'));
						self::$userInfo = new CompanyAdmin();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						break;*/
					case USER_TYPE_FA_TECHNICIAN:
						self::$menu = 'ft_menu';
						self::$showAdvertisement = false;
						I18n::SetSections(array('ft_menu'));
						break;
					case VENDOR_CONTACT_ALL_RIGHTS:
						self::$menu = 'va_menu';
						I18n::SetSections(array('billing_history','vendor_menu'));
						self::$userInfo = new VenContact();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						break;
					case VENDOR_CONTACT_RESTRICTED_RIGHTS:
						self::$menu = 'vr_menu';
						I18n::SetSections(array('vendor_menu'));
						self::$userInfo = new VenContact();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						break;
					case BROKER_CONTACT_ALL_RIGHTS:
						self::$menu = 'ba_menu';
						I18n::SetSections(array('billing_history','vendor_menu'));
						self::$userInfo = new VenContact();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						break;
					case BROKER_CONTACT_RESTRICTED_RIGHTS:
						self::$menu = 'br_menu';
						I18n::SetSections(array('vendor_menu'));
						self::$userInfo = new VenContact();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						break;
					case USER_TYPE_PARTNERSHIP:
						self::$menu = 'partnership_menu';
						I18n::SetSections(array('partnership_menu'));
						self::$userInfo = new Partnership();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						break;
					case USER_TYPE_NONPROFIT_GOVT_USER:
						global $smarty;
						self::$menu = 'npgovt_menu';
						I18n::SetSections(array('npgovt_menu'));
						self::$userInfo = new Vendor();
						self::$userInfo->LoadByUserId(self::$loggedInUser->UserId);
						//Create tabs array
						$profiletabs['basic'] = 'Basic';
						$profiletabs['confidentialinformation'] = 'Confidential Information';
						$profiletabs['picture'] = 'Picture';
						$profiletabs['logo'] = 'Logo';
						
						//Create the array of files associated to each tab
						$tabfiles['basic'] = 'myProfile';
						$tabfiles['confidentialinformation'] = 'personalProfile';
						$tabfiles['picture'] = 'pictureProfile';
						$tabfiles['logo'] = 'logoProfile';
						
						$smarty->assign("profiletabs",$profiletabs);
						$smarty->assign("tabfiles",$tabfiles);
						break;
				}
			}
			self::$errorMessage = HttpRequest::GetSessionParm('ERROR');
			if (self::$validateUser)
			{
				if (self::$pageType == MEMBER_PAGE)
				{
					if (!isset(self::$loggedInUser) || self::$loggedInUser == null)
					{
						self::SetError(new Error(I18n::Get('invalid_access')));
						HttpRequest::Redirect();
					}
					else
					{
						if (!isset(self::$accessibleBy) || null == self::$accessibleBy || count(self::$accessibleBy) == 0)
						{
							HttpRequest::Redirect();
						}
						if (!in_array(self::$loggedInUser->UserType,self::$accessibleBy))
						{
							self::SetError(new Error("This feature is not available to you."));
							HttpRequest::Redirect(self::GetMemberHomepage());
						}
					}
				}
			}
			self::smarty_initialization();
		}
	
		/**
		 * Initialize User Session
		 */
		public static function InitializeSession()
		{
			ini_set('session.gc_maxlifetime', 4*60*60);
			session_start();
			self::$formDataObj = new HttpRequest();
			self::$sessionStarted = true;
		}
	
		/**
		 * Indicates Termination of Page with any clean-up needed.
		 *
		 */
		public static function Terminate()
		{
			I18n::UnLoadVocabulary();
			if (isset($GLOBALS["Configurations"]) &&
				isset($GLOBALS["Configurations"]["DBExecutionState"]) &&
				$GLOBALS["Configurations"]["DBExecutionState"]->HasConnection())
			{
				$conn = $GLOBALS["Configurations"]["DBExecutionState"]->mDbConnection->mConn;
				if($conn)
				{
					DB::CloseConnection($conn);
					$GLOBALS["Configurations"]["DBExecutionState"]->mDbConnection->mConn = null;
				}
			}
		}
		
		/**
		 * Generates menu for given menu name
		 *
		 * @param string $name
		 * @param string $renderer
		 * @param string $tophome
		 * @return string
		 */
		public static function ShowMenu($name,$renderer = DEFAULT_RENDERER,$tophome=null)
		{
			global $g_RootPath,$smarty;
			$currentMenu = $renderer;
			$menuReaderObj = new MenuDataReader($g_RootPath.'classes/menu/menustructure.xml');
			$AdminUserObj = HttpRequest::GetSessionParm('USER_SESSION');
			if($name == 'admin_menu' && isset($AdminUserObj->ParentUserId))
			{
				$AdminPermissionObj = new AdminPermissions();
				$AdminUserModules = $AdminPermissionObj->GetAvailableModules($AdminUserObj->UserId);
				$assignedPermissions = array();
				foreach ($AdminUserModules as $val)
				{
					array_push($assignedPermissions,$val['MenuID']);
				}
				$menu = $menuReaderObj->GetRestrictedMenu($name,$assignedPermissions);
			}
			else
			{
				$menu = $menuReaderObj->GetMenu($name);
			}
			$menu->SetSelected(self::GetSelectedItem($_SERVER['PHP_SELF'],$menu->GetId()));
			$tempMenu = $menu->GetItems();
			$smarty->assign("renderer",$renderer);
			$smarty->assign("menuitems",$menu->GetItems());
			$smarty->assign("currentMenu",$currentMenu);
			$smarty->assign("tophome",$tophome);
			if(LFPage::$loggedInUser)
				$smarty->assign("loggedInUser","1");
			else
				$smarty->assign("loggedInUser","0");
			return $smarty->fetch("menurender.tpl");
		}
	
		/**
		 * Show Child Menu for given menuid
		 *
		 * @param string $menuId
		 * @return int
		 */
		public static function ShowChildMenu($menuId)
		{
			global $g_RootPath;
			$menuReaderObj = new MenuDataReader($g_RootPath.'classes/menu/menustructure.xml');
			$menu = $menuReaderObj->GetChildMenu(self::GetSelectedItem($_SERVER['PHP_SELF'],$menuId));//,$menuId);
			$menu->SetSelected(self::GetSelectedItem($_SERVER['PHP_SELF'],$menu->GetId()));
			MenuRenderer::ShowMenu($menu);
			return $menu->getId();
		}
	
		/**
		 * Displays a page's inner heading with dotted top and bottom borders and light-blue background
		 *
		 * @param string $heading
		 * @param array $linksArray
		 * @param string $separator
		 * @param boolean $embedded
		 */
		public static function ShowInnerHeading($heading,$linksArray,$separator='&nbsp;&nbsp;',$embedded = false)
		{
			global $smarty;
			$smarty->assign("heading",$heading);
			if(is_array($heading))
				$smarty->assign("isLinksArray",true);
			$smarty->assign("linksArray",$linksArray);
			$smarty->assign("separator",$separator);
			$smarty->assign("embedded",$embedded);
			$smarty->assign("cnt_heading",count($heading));
			echo $smarty->fetch("inner_heading.tpl");
		}
		
		/**
		 * Show Extra Links on the page
		 *
		 * @param array $linksArray
		 * @param int $width
		 * @param string $separator
		 * @param boolean $embedded
		 */
		public static function ShowExtraLinks($linksArray,$width="5%",$separator='&nbsp;&nbsp;&nbsp;',$embedded = false)
		{
			if (count($linksArray) > 0)
			{
				$html .= "<td   valign='top' width='".$width."'>";
				foreach ($linksArray as $linkName => $linkHref)
				$links[] = "<a href='".$linkHref."' class='txt1'>".$linkName."</a>";
				$html .= implode($separator,$links);
				$html .= "&nbsp;</td>";
				echo  $html;
			}
		}
	
		/**
		 * Returns the ID of the currently selected menu item
		 *
		 * @param string $path
		 * @param string $menuId
		 * @return strings
		 */
		public static function GetSelectedItem($path,$menuId)
		{
			global $g_RootPath;
			$xml = simplexml_load_file($g_RootPath.'classes/menu/pageinfo.xml');
			if (null === $menuId)
			$itemIdList = $xml->xpath("//page[contains('".$path."',@path)]/menu_status/item_selected");
			else
			$itemIdList = $xml->xpath("//page[contains('".$path."',@path)]/menu_status/item_selected[@menu_id='".$menuId."']");
			return isset($itemIdList[0]) ? $itemIdList[0] : false;
		}
	
		/**
		 * Link CSS files
		 *
		 * @param array $cssFile
		 * @param string $linkTo Where File will be linked
		 * 
		 */
		public static function LinkCss($cssFile,$linkTo="tpl")
		{
			//echo "<link rel='stylesheet' type='text/css' href='".self::$themePath.self::$defaultTheme."/css/".$name."' />";
			if("tpl" == $linkTo)
			{
				if(is_array($cssFile))
				{
					foreach($cssFile as $cssFileName)
					{
						self::$externalCssList[] = $cssFileName;
					}
				}
				else 
				{
					self::$externalCssList[] = $cssFile;
				}
			}
			else 
			{
				echo "<link rel='stylesheet' type='text/css' href='".self::$themePath.self::$defaultTheme."/css/".$cssFile."' />";
			}
		}
	
		/**
		 * Link external JavaScript files
		 *
		 * @param array $script
		 */
		public static function AddExternalJavaScript($script,$linkTo="")
		{
			if($linkTo == "") {
				if(is_array($script))
				{
					foreach($script as $jsFileName)
					{
						self::$externalJsList[] = $jsFileName;
					}
				}
				else 
				{
					self::$externalJsList[] = $script;
				}
			}
			else 
				echo "<script type='text/javascript' language='javascript' src='".self::$jsPath.$script."' ></script>";
				
		}

		/**
		 * Used to embed any javascript in the document
		 *
		 * @param string $script
		 */
		public static function AddEmbeddedJavaScript($script="")
		{
			self::$embeddedJs = $script;
		}
	
		/**
		 * Renders the right side menu bar if needed
		 *
		 * @param boolean $empty
		 * @param string $header_space
		 */
		private static function _getSideBar($empty=false, $header_space="")
		{
			global $g_RootPath, $smarty;
			$arr = dirname($_SERVER['PHP_SELF']);
			$dir = explode('/',$arr);
			$pathName = array_reverse($dir);
			$smarty->assign("PathName",$pathName[0]);
			$smarty->assign("show_sidebar",true);
			$smarty->assign("cons_welcome",false);
			$smarty->assign("orig_welcome",false);
			$smarty->assign("vendor_welcome",false);
			$smarty->assign("admin_welcome",false);
			$smarty->assign("sidebar_key_benifits",false);
			$smarty->assign("sidebar_banners",true);
			$smarty->assign("sidebar_name_yourfees",false);
			$smarty->assign('download_logo',false);
			$smarty->assign("sidebar_vendorlinks",false);
			$smarty->assign("become_fm",false);
			if (isset(self::$loggedInUser) && USER_TYPE_ADMIN != self::$loggedInUser->UserType)
				$smarty->assign("sidebar_freddie_mac",true);
			else
				$smarty->assign("sidebar_freddie_mac",false);
		}
		
		/**
		 * Initialize Dynamic Sidebar variables
		 *
		 */
		private static function _getSideBarDynamic()
		{
			global $smarty;
			$smarty->assign("sidebar_vendor_join",false);
			$smarty->assign("sidebar_company_overview",false);
			$smarty->assign("sidebar_register",false);
			$smarty->assign("sidebar_login",false);
			$smarty->assign("sidebar_trial",false);
			$smarty->assign("sidebar_contactus_address",false);
			$smarty->assign("sidebar_key_benifits",false);
			$smarty->assign("sidebar_gotoourblog",false);
			$smarty->assign("sidebar_freddie_mac",false);
			$smarty->assign("sidebar_getquote",false);
			$smarty->assign("sidebar_mortgagage_calculater",false);
			$smarty->assign("show_sidebar",true);
			$smarty->assign("sidebar_banners",true);
			$smarty->assign("sidebar_join_member",false);
			$smarty->assign("sidebar_bundled_pricing",false);
			$smarty->assign("sidebar_name_yourfees",false);
			$smarty->assign("sidebar_vendorlinks",false);
		}
		
		/**
		 * Link Common Javascript files and CSS files
		 *
		 */
		public static function LinkCommonJs() 
		{
			global $g_RootPath;
			if(strpos($_SERVER['SCRIPT_FILENAME'],'index.php') != "" || strpos($_SERVER['SCRIPT_FILENAME'],'get_quote.php') != "" )
			{
				echo "<link href='".self::$themePath.self::$defaultTheme."/css/home.css' type='text/css' rel='stylesheet'/>";
				echo "<link href='".$g_RootPath."greybox/gb_styles.css' type='text/css' rel='stylesheet'/>";
			}
			else
			{
				echo "<link href='".self::$themePath.self::$defaultTheme."/css/".self::$css."' type='text/css' rel='stylesheet'/>";
				echo "<link href='".self::$themePath.self::$defaultTheme."/css/learn.css' type='text/css' rel='stylesheet'/>";
				echo "<link href='".self::$themePath.self::$defaultTheme."/css/qlist.css' type='text/css' rel='stylesheet'/>";
				echo "<link href='".self::$themePath.self::$defaultTheme."/css/menu.css' type='text/css' rel='stylesheet'/>";
				echo "<link href='".$g_RootPath."greybox/gb_styles.css' type='text/css' rel='stylesheet'/>";
			}
		}
	
		/**
		 * Get Common Header Contents
		 *
		 * @return string
		 */
		public static function GetCommonHeaderContent()
		{
			global $g_RootPath,$smarty;
			$file = $_SERVER['PHP_SELF'];
			$smarty->assign("beta_note",sprintf(I18n::Get('beta_note'), "'")) ;
			if (isset(self::$loggedInUser)) 
			{
				$smarty->assign("logged","1");
				$smarty->assign("usertype",self::$loggedInUser->UserType);
				if (USER_TYPE_ADMIN != self::$loggedInUser->UserType)
					$smarty->assign("userinfo",stripslashes(self::$userInfo->FirstName));
				else
					$smarty->assign("userinfo",I18n::Get('administrator'));
				$smarty->assign("welcome",I18n::Get('welcome'));
				$smarty->assign("menu_render",self::ShowMenu('logout_homelink',FOOTER_MENU_RENDERER));
			}
			$smarty->assign("filename",basename($file));
			return  $smarty->fetch("header.tpl");
		}
	
		/**
		 * Sets an error in the session
		 *
		 * @param object $errorObj
		 */
		public static function SetError($errorObj)
		{
			HttpRequest::SetSessionParm('ERROR',$errorObj->ToString());
		}
	
		/**
		 * Removes generated error from current session		
		 *  
		 */
		public static function RemoveError()
		{
			self::$errorMessage = null;
			HttpRequest::RemoveSessionParm('ERROR');
		}
	
		/**
		 * Get Homepage of the Logged in User
		 *
		 * @param string $withRootPath
		 * @return string
		 */
		public static function GetMemberHomepage($withRootPath=true)
		{
			global $g_RootPath;
			global $g_RootPath_https;
			$g_RootPath_https = HTTP_PROTOCOL.$_SERVER['HTTP_HOST'].SITE_FOLDER;
			$userSession = HttpRequest::GetSessionParm('USER_SESSION');
			if (null != $userSession)
			{
				switch ($userSession->UserType)
				{
					case USER_TYPE_VENDOR:
					case VENDOR_CONTACT_RESTRICTED_RIGHTS:
					case VENDOR_CONTACT_ALL_RIGHTS:
					//case USER_TYPE_NONPROFIT_GOVT_USER:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/vendor/welcome.php";
						break;
					case USER_TYPE_CONSUMER:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/consumer/welcome.php";
						break;
					case USER_TYPE_ADMIN:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/admin/welcome.php";
						break;
					case USER_TYPE_FA_TECHNICIAN:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/fa_technician/welcome.php";
						break;
					case USER_TYPE_ORIGINATOR:
					case BROKER_CONTACT_RESTRICTED_RIGHTS:
					case BROKER_CONTACT_ALL_RIGHTS:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/originator/welcome.php";
						break;
					case USER_TYPE_COMPANY_ADMIN:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/company_admin/welcome.php";
						break;
					case USER_TYPE_PARTNERSHIP:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/partners/welcome.php";
						break;
					case USER_TYPE_NONPROFIT_GOVT_USER:
						return (($withRootPath) ? $g_RootPath_https : "")."scripts/nonprofit_govtuser/welcome.php";
						break;
				}
			}
			else
			{
				return false;
			}
		}
		
		/**
		 * Show Button Panel for given criteria
		 *
		 * @param string $buttons
		 * @return string
		 */
		public static function ShowButtonPanel($buttons)
		{
			$html  = "<table  cellspacing='0' cellpadding='0' width='100%'><tr><td width='100%' align='center'><table >";
			$html .= "<tr>";
			foreach ($buttons as $buttonHtml)
			$html .= "<td>".$buttonHtml."</td>";
			$html .= "</tr>";
			$html .= "</table></td></tr></table>";
			return $html;
		}
		
		/**
		 * Show Button for given criteria
		 *
		 * @param string $caption
		 * @param string $url
		 * @param string $onClick
		 * @param string $id
		 * @param string $tabsheet
		 * @param string $onBlur
		 * @param string $color
		 * @param string $ext
		 * @return string
		 */
		public static function ShowButton($caption,$url,$onClick=null,$id=null,$tabsheet=false,$onBlur=null, $color = false, $ext="jpg")
		{
			global $smarty;
			$smarty->assign("color",$color);
			$smarty->assign("caption",$caption);
			$smarty->assign("url",$url);
			$smarty->assign("onClick",$onClick);
			$smarty->assign("tabsheet",$tabsheet);
			$smarty->assign("onBlur",$onBlur);
			$smarty->assign("id",$id);
			$smarty->assign("ext",$ext);
			return  $smarty->fetch("showbutton.tpl");
		}
	
		/**
		 * Show Tabsheet Button for given criteria
		 *
		 * @param string $caption
		 * @param string $url
		 * @param string $onClick
		 * @param string $id
		 * @param string $onBlur
		 * @return string
		 */
		public static function ShowTabsheetButton($caption,$url,$onClick=null,$id=null,$onBlur=null)
		{
			$html  = "<table class='btn' cellspacing=0 cellpadding=0 border=0><tr>";
			$html .= 	"<td width='5px' height='20px' background='".self::$imagePath."tabsheet/"."left_curve.jpg'></td>";
			$html .= 	"<td height='20px' background='".self::$imagePath.'tabsheet/'."back_tile.jpg'>";
			$html .= 		"<a ".((null != $id) ? "id='".$id."'" : "" )." class='btnLink' href='".$url."' ".((null != $onClick) ? 
			"onClick='".$onClick."'" : "" )." ".((null != $onBlur) ? "onBlur='".$onBlur."'" : "" )." >".$caption."</a>";
			$html .= 	"</td>";
			$html .= 	"<td width=5px height=20px background='".self::$imagePath.'tabsheet/'."right_curve.jpg'>";
			$html .= 	"</td>";
			$html .= "</tr></table>";
			return $html;
		}
	
		/**
		 * Get Permissions of given module for logged in Admin User.
		 * 
		 * @param string $MenuID
		 */
		public static function SetCurrentUserPermissions($MenuID)
		{
			global $g_RootPath;
			$CurrentUserObj = HttpRequest::GetSessionParm('USER_SESSION');
			self::$IsSuperAdmin = ($CurrentUserObj->UserLogin == 'admin') ? 1 : 0;
			if(isset($CurrentUserObj->ParentUserId))
			{
				$chkAdminPermissionObj = new AdminPermissions();
				$CurrentAdminUserPermissions = $chkAdminPermissionObj->GetAvailableModules($CurrentUserObj->UserId,$MenuID);
				self::$viewPermission = $CurrentAdminUserPermissions[0]['IsAllowView'];
				self::$modifyPermission = $CurrentAdminUserPermissions[0]['IsAllowModify'];
				if(count($CurrentAdminUserPermissions) <= 0 && self::$viewPermission == 0)
				{
					LFPage::SetError(new Error(I18n::Get('feature_not_available')));
					HttpRequest::Redirect($g_RootPath."scripts/admin/welcome.php");
				}
			}
		}
	
		/**
		 * Display Page Contents
		 *
		 * @param string $content
		 * @param boolean $footeWithMenu
		 */
		public static function display($content, $footeWithMenu = true)
		{
			global $g_RootPath, $smarty;
			$smarty->assign("content", $content);
			$smarty->assign("withMenu",$footeWithMenu);
			if(self::$hideFooters != true)
			$smarty->assign("footer", $smarty->fetch("footer.tpl"));
			$smarty->assign("enableUrchinTracker", self::$enableUrchinTracker);
			if(self::$pageType == GENERAL_WITH_DYNAMIC || self::$pageType == GENERAL || self::$showDynamicSideBar == true)
			{
				$smarty->assign("sidebar",$smarty->fetch("sidebar.tpl"));
			}
			else
				$smarty->assign("sidebar",$smarty->fetch("sidebar_member.tpl"));
			$smarty->assign("externalJsList",self::$externalJsList);
			$smarty->assign("externalCssList",self::$externalCssList);
			$smarty->display(self::$smartyPage);
			if (isset($GLOBALS["Configurations"]) &&
				isset($GLOBALS["Configurations"]["DBExecutionState"]) &&
				$GLOBALS["Configurations"]["DBExecutionState"]->HasConnection())
			{
				$conn = $GLOBALS["Configurations"]["DBExecutionState"]->mDbConnection->mConn;
				if($conn)
				{
					DB::CloseConnection($conn);
					$GLOBALS["Configurations"]["DBExecutionState"]->mDbConnection->mConn = null;
				}
			}
		}
	
		/**
		 * Display Header Contents
		 *
		 * @param string $content
		 * @param boolean $footeWithMenu
		 */
		public static function displayHeader($content="", $footeWithMenu = true)
		{
			global $g_RootPath, $smarty;
			self::$smartyPage = "header_index.tpl";
			$smarty->assign("withMenu",$footeWithMenu);
			$smarty->assign("enableUrchinTracker", self::$enableUrchinTracker);
			if(self::$pageType == GENERAL_WITH_DYNAMIC || self::$pageType == GENERAL || self::$showDynamicSideBar == true)
			{
				$smarty->assign("sidebar",$smarty->fetch("sidebar.tpl"));
	
			}
			else
			{
				$smarty->assign("sidebar",$smarty->fetch("sidebar_member.tpl"));
			}
			$smarty->display(self::$smartyPage);
		}
			
		/**
		 * Display Footer Contents
		 *
		 * @param string $content
		 * @param boolean $footeWithMenu
		 */
		public static function displayFooter($content = "", $footeWithMenu = true)
		{
			global $g_RootPath, $smarty;
			self::$smartyPage = "footer_index.tpl";
			if(!$smarty)
			{
				$g_RootPath = '../../';
				include_once ($g_RootPath."classes/Smarty/Smarty.class.php");
				$smarty = new Smarty();
			}
			$smarty->assign("show_sidebar",true);
			$smarty->assign("withMenu",$footeWithMenu);
			$smarty->assign("footer", $smarty->fetch("footer.tpl"));
			$smarty->assign("enableUrchinTracker", self::$enableUrchinTracker);
			echo $smarty->fetch(self::$smartyPage);
		}
	
		/**
		 * Initialize Smarty Variables
		 *
		 */
		public static function smarty_initialization()
		{
			global $g_RootPath, $smarty,$g_RootPath_https;
			$smarty->assign("g_RootPath",$g_RootPath);
			$smarty->assign("g_RootPath_https",$g_RootPath_https);
			$smarty->assign("themePath", self::$themePath);
			$smarty->assign("defaultTheme", self::$defaultTheme);
			$smarty->assign("jsPath", self::$jsPath);
			$smarty->assign("imagePath", self::$imagePath);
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
	function astrip($value)
	{
		$value = is_array($value) ?	array_map('astrip', $value) : $value = stripslashes($value);
		return $value;
	}

	/**
	 *  Class for Errors related operations
	 * 
	 * @author Gateway
	 * @package Feedisclosure
	 * 
	 */

	class Error
	{
		/**
		 * Error No
		 *
		 * @var int
		 */
		public $errNo;
		
		/**
		 * Error Message
		 *
		 * @var string
		 */
		public $errMsg;
		
		/**
		 * Error Description
		 *
		 * @var string
		 */
		public $errDesc;
	
		/**
		 * Class Constructor
		 *
		 * @param string $msg
		 * @param string $desc
		 * @param int $no
		 */		
		public function __construct($msg=null,$desc=null,$no=null)
		{
			$this->errNo = $no;
			$this->errMsg = $msg;
			$this->errDesc = $desc;
		}
	
		/**
		 * Get Custom String representation of given object
		 *
		 * @return string
		 */		
		public function ToString()
		{
			$msg  = '';
			if (null != $this->errNo)
			$msg .= $this->errNo.": ";
			if (null != $this->errMsg)
			$msg .= $this->errMsg;
			if (null != $this->errDesc)
			$msg .= "\\n".$this->errDesc;
			return $msg;
		}
	}
?>