<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : JUNE - 17TH 2009
# DESCRIPTION  : PAGE CLASS
############################################################################

define ('EDIT_MODE','E');
define ('ADD_MODE','A');
define ('DELETE_MODE','D');

if (!defined("G_PAGEUI_CONTROL_LABEL"))
	define("G_PAGEUI_CONTROL_LABEL", 0);

if (!defined("G_PAGEUI_CONTROL_LINK"))
	define("G_PAGEUI_CONTROL_LINK", 1);

if (!defined("G_PAGEUI_CONTROL_COMBO"))
	define("G_PAGEUI_CONTROL_COMBO", 2);

if (!defined("G_PAGEUI_CONTROL_BUTTON"))
	define("G_PAGEUI_CONTROL_BUTTON", 3);

if (!defined("G_PAGEUI_CONTROL_SUBMIT"))
	define("G_PAGEUI_CONTROL_SUBMIT", 4);

if (!defined("G_PAGEUI_CONTROL_RADIO"))
	define("G_PAGEUI_CONTROL_RADIO", 5);

if (!defined("G_PAGEUI_CONTROL_HIDDEN"))
	define("G_PAGEUI_CONTROL_HIDDEN", 6);

if (!defined("G_PAGEUI_CONTROL_CHECKBOX"))
	define("G_PAGEUI_CONTROL_CHECKBOX", 7);

if (!defined("G_PAGEUI_CONTROL_TEXT"))
	define("G_PAGEUI_CONTROL_TEXT", 8);

class Page
{
	var $PageTitle;

	var $mPageHeading;
	var $mPageHeaderControlDetails;
	var $mPageErrorMessage;
	var $mPageRootPath;

	function Page($rootPath=null, $mPageHeading=null)
	{
		$this->mPageRootPath = $rootPath;
		$this->mPageHeading = $mPageHeading;
	}

	function SetPageHeaderDetails($pageHeaderDetails)
	{
		$this->mPageHeaderControlDetails = $pageHeaderDetails;
	}

	/* Can be used as a static function also */
	function HTMLEncode($value)
	{
		return htmlentities($value, ENT_QUOTES);
	}

	function HTMLEncodeWithTruncation($value, $maxChars)
	{
		if ($maxChars < strlen($value))
			return Page::HTMLEncode(trim(substr($value, 0, $maxChars - 2)))."&#133";
		else return Page::HTMLEncode($value);
	}

	function ShowPageHead($pageHeaderDetails = null)
	{
		/*
		$pageHeaderDetails => Array - Each Element is a Group of Links/Controls in the same TD, with a seperator, and number of spaces between them
		Format
		[0] = > Array - GroupElement (for each TD)
				Format
				[0] => Seperator used between elements
				["align"] => alignment for td contents
				["width"] => td width in %age
				[1] => alignment for td contents
				[2] => td width in %age
				[3] => Array of controls - ControlDetails
						Array elements [0], [1] -
						Format
							[0] => Type (LINK | LABEL | COMBO | BUTTON | SUBMIT)
							[1] => Display Name	- (Valid for Link/Label/NormalButton/SubmitButton)
							[2] => Control Name - (Valid for Combo/NormalButton/SubmitButton)
							[3] => LinkHref for Link | Value Array for COMBO in the form
									[key] => Combo Option Value
									[value] => Combo Option Display Value
							[4] => OnClick for Link, Button, SubmitButton | OnChange for Combo
							[5] => Selected Value (that is Key) for Combo
							[6] => status values (readonly/disabled/or any additional html to be displayed)
							[7] => title (tooltip)
							[8] => Any icon
		*/

		if (null != $pageHeaderDetails)
			$this->SetPageHeaderDetails($pageHeaderDetails);

		$indent = "\n\t";
		if (null == $this->mPageHeaderControlDetails)
		{
			$headHTML = $this->mPageHeading;
		}
		else
		{
			$headHTML =
						$indent."<table width=100% border=0 cellpadding=0 cellspacing=0>".
						$indent."<tr>";

			//Generate the Page Title
			if(null != $this->mPageHeading && !empty($this->mPageHeading))
				$headHTML .=
							$indent."\t<td align=left nowrap width=50%>".$this->mPageHeading."</td>";

			//Generate the Extra details
			for ($idx=0; $idx<count($this->mPageHeaderControlDetails); $idx++)
			{
				$thisEntry = $this->mPageHeaderControlDetails[$idx];
				$headHTML .=
					$indent."\t<td nowrap align=".(null == $thisEntry[1] ? "right" : $thisEntry[1]).
								(null == $thisEntry[2] ? "" : " width=".$thisEntry[2]).">";

				if (0!=$idx)
					$headHTML .= "&nbsp;&nbsp;";

				for ($jidx=0; $jidx<count($thisEntry[3]); $jidx++)
				{
					$controlHTMLs = $this->GenerateControlHTML($thisEntry[3][$jidx]);
					$headHTML .= $controlHTMLs.$thisEntry[0];
				}

				$headHTML = trim($headHTML, $thisEntry[0]);
				$headHTML .= "</td>";
			}

			$headHTML .=
						$indent."</tr>".
						$indent."</table>";
		}

		echo $headHTML;
	}

	function ShowUIButton($caption, $action, $clickAction=null, $target=null)
	{
		echo "<table border=0 cellpadding=0 cellspacing=0><tr>".
				"<td class=button><a href='".$action."'".
					(null == $clickAction ? "" : " onclick=\"".$clickAction."\"").">".$caption."</a></td></tr></table>";
	}

	function ShowUISubmitButton($caption, $clickAction)
	{
		echo "<table border=0 cellpadding=0 cellspacing=0><tr><td><img src='".$this->mPageRootPath.
				"includes/images/btn_left.gif' height=18 width=6 border=0 align=absmiddle></td>".
				"<td class=button><input class=button type=submit ".
					(null == $clickAction ? "" : " onclick=\"".$clickAction."\"")." value='".$caption."'></td><td><img src='".$this->mPageRootPath.
				"includes/images/btn_right.gif' height=18 width=6 border=0 align=absmiddle></td></tr></table>";
	}

	function ShowUITable($tableCaption, $headerStructure, $contents, $noRecMessage, $sortLink, $extraLinks,$extraControls=null,$footerCtrls=null)
	{
		/*
			$headerStructure => Array - Format
						[0] => Column Display Name
						[1] => Data column name in the contentArray ($contents) (Also serves as the order by parameter)
						[2] => Allow Sort
						[3] => Extra HTML for the container TD/TH header
						[4] => Link on the element
						[5] => Extra params in the link
						[6] => Associative Array whose values will be used for display
			$extraLinks => Array - Format
						[0] => LinkSeperators
						[1] => Array(Substitution for parm 0, etc...)
						[2] => Array
							[0] => LinkHref, in the form fullpath/pagename?parm1=[0]&parm2=[1]
							[1] => LinkDisplayName, if any
							[2] => LinkIcon, if any
							[3] => Link Icon Alternate text for LinkIcon
							[4] => Link Icon Height
							[5] => Link Icon Width
							[6] => OnClick
						[3] => Array as above
			$conditions => Array - Format
					[0] => "data column name from the contents array on which the condition is to be applied"
					[1] => "data column name from the contents array whose value is to be checked in the condition i.e an operand"
					[2] => "operator i.e. LT for <, GT for >, EQ for =="
					[3] => "value to be compared with"
		*/
		global $PHP_SELF;

		if (false === strpos($sortLink, "?"))
			$sortLink = $sortLink."?";
		else $sortLink = $sortLink."&";

		$fieldsToDisplay = count($headerStructure);

		$indent = "\n\t";

		$tableHTML .=
					$indent."\t<table width=100% border=0 cellpadding=3 cellspacing=1 class=tbl>".
					$indent."\t<tr>".
					$indent."\t\t<td align=right width=65 nowrap=nowrap>&nbsp;sort by:&nbsp;</td>";

		for ($idx=0; $idx<$fieldsToDisplay; $idx++)
		{
			$tableHTML .=
					$indent."\t\t<th ".$headerStructure[$idx][3].">";

			// Check if sort allowed
			if ($headerStructure[$idx][2])
			{
				$tableHTML .=
					$indent."\t\t\t<a href='".$sortLink."orderby=".$headerStructure[$idx][1]."' class=hdr>".$headerStructure[$idx][0]."</a>".
					$indent."\t\t</th>";
			}
			else
			{
				$tableHTML .= $headerStructure[$idx][0]."</th>";
			}
		}
		$tableHTML .=
					$indent."\t</tr>";


		$linksHTML = null;

		if (null != $extraLinks)
		{
			$totalExtraLinks = count($extraLinks);
			$linksHTML = "";
			for ($linkIdx=2; $linkIdx < $totalExtraLinks; $linkIdx++)
			{
				if (2 < $linkIdx)
					$linksHTML .= $extraLinks[0];

				$linksHTML .=
					"<a href='".$extraLinks[$linkIdx][0]."'".($extraLinks[$linkIdx][6] ? " onClick='".$extraLinks[$linkIdx][6]."'" : "").">".
						($extraLinks[$linkIdx][1] ? $extraLinks[$linkIdx][1] : "").
						($extraLinks[$linkIdx][2] ? "<img src='".$this->mPageRootPath."themes/".$this->uiStyle."/images/".
							$extraLinks[$linkIdx][2]."' border=0 alt='".$extraLinks[$linkIdx][3]."'>" : "").
					"</a>";
			}

		}

		for ($idx=0; $idx<count($contents); $idx++)
		{
			$replacedLinks = "";
			$replacedCtrls = "";

			if ($linksHTML && $extraLinks[1])
			{
				$tempLinksHTML = $linksHTML;
				for ($parmIdx=0; $parmIdx < count($extraLinks[1]); $parmIdx++)
				{
					$replacedLinks = str_replace("[".$parmIdx."]", $contents[$idx][$extraLinks[1][$parmIdx]], $tempLinksHTML);
					$tempLinksHTML = $replacedLinks;
				}
			}
			else $replacedLinks = "&nbsp;";

			$tableHTML .=
					$indent."\t<tr>".
					$indent."\t\t<td align=right width=65 nowrap=nowrap>".$replacedLinks."&nbsp;</td>";

			for ($subIdx=0; $subIdx<$fieldsToDisplay; $subIdx++)
			{


				if (7 <= count($headerStructure[$subIdx]))
				{
					$value = $headerStructure[$subIdx][6][$contents[$idx][$headerStructure[$subIdx][1]]];
				}
				else $value = $contents[$idx][$headerStructure[$subIdx][1]];


				$tableHTML .=
					$indent."\t\t<td>".(null!=$headerStructure[$subIdx][4] ? "<a href='".str_replace("[0]", $contents[$idx][$headerStructure[$subIdx][5]], $headerStructure[$subIdx][4])."'>".stripslashes($value)."</a>": stripslashes($value))."</td>";
			}
			$tableHTML .=
					$indent."\t</tr>";
		}
		if (0 == $idx)
		{
				$tableHTML .=
					$indent."\t<tr>".
					$indent."\t\t<td align=center colspan=".($fieldsToDisplay+1).">No ".$noRecMessage." available</td>".
					$indent."\t</tr>";
		}

		$tableHTML .=
					$indent."\t<tr>".
					$indent."\t\t<td colspan=".($fieldsToDisplay+1).">&nbsp;";
					if(null != $footerCtrls)
					{
						for($idx = 0; $idx < count($footerCtrls) ; $idx++)
						{
							$tableHTML .= $indent.$this->GenerateControlHTML($footerCtrls[$idx]);
						}
					}

		$tableHTML .= $indent."</td>".
					$indent."\t</tr>".
					$indent."\t</table>";

		echo $tableHTML;
	}

	function SetPageTitle($title){
		$this->PageTitle=$title;
	}

	function GenerateControlHTML($htmlControlDetails)
	{
		/*
		Array ->
			[0] => Type (LINK | LABEL | COMBO | BUTTON | SUBMIT)
			[1] => Display Name	- (Valid for Link/Label/NormalButton/SubmitButton)
			[2] => Control Name - (Valid for Combo/NormalButton/SubmitButton)
			[3] => LinkHref for Link | Value Array for COMBO in the form
					[key] => Combo Option Value
					[value] => Combo Option Display Value
			[4] => OnClick for Link, Button, SubmitButton | OnChange for Combo
			[5] => Selected Value (that is Key) for Combo
			[6] => Status (that is, readonly | disabled, etc) for COMBO|BUTTON|SUBMIT,
				   If not provided, the status is assumed as the normal one
			[7] => title (tooltip)
			[8] => Any icon
		*/

		$returnHTML = "";
		switch($htmlControlDetails[0])
		{
			case G_PAGEUI_CONTROL_LABEL:
				$returnHTML = $htmlControlDetails[1];
				break;

			case G_PAGEUI_CONTROL_LINK:
				if(null != $htmlControlDetails[8])
				{
					$imgHTML="<img border=0 src='".$htmlControlDetails[8]."'></img>&nbsp;";
				}
				else
				{
					$imgHTML="";
				}

				$returnHTML = "<a href='".$htmlControlDetails[3]."'".
							(null == $htmlControlDetails[4] ? "" : " onclick='".$htmlControlDetails[4]."'").
							(null == $htmlControlDetails[7] ? "" : " title='".$htmlControlDetails[7]."'").">".$imgHTML.$htmlControlDetails[1]."</a>";
				break;

			case G_PAGEUI_CONTROL_COMBO:
				$returnHTML = "<select name=".$htmlControlDetails[2]." class=dropdown ".(null != $htmlControlDetails[6] ? $htmlControlDetails[6] : "").">";
				foreach($htmlControlDetails[3] as $key=>$value)
				{
					$returnHTML .=
						"<option value='".$key."' ".($key == $htmlControlDetails[5] ? "selected" : "").">".$value."</option>";
				}
				$returnHTML .=
						"</select>";
				break;

			case G_PAGEUI_CONTROL_BUTTON:
				$returnHTML = "<input type=button class=button name=".$htmlControlDetails[2]." value='".$htmlControlDetails[1]."' OnClick='".$htmlControlDetails[4]."' ".$htmlControlDetails[6].">";
				break;

			case G_PAGEUI_CONTROL_SUBMIT:
				$returnHTML = "<input type=submit class=button name=".$htmlControlDetails[2]." value='".$htmlControlDetails[1]."' OnClick='".$htmlControlDetails[4]."'>";
				break;

			case G_PAGEUI_CONTROL_RADIO:
				$returnHTML = "<input type=radio name=".$htmlControlDetails[2]." value='".$htmlControlDetails[3]."' onClick='".$htmlControlDetails[4]."'>";
				break;

			case G_PAGEUI_CONTROL_HIDDEN:
				$returnHTML = "<input type=hidden name=".$htmlControlDetails[2]." value='".$htmlControlDetails[3]."' >";
				break;
		}
		return $returnHTML;
	}

	function ShowSelectFromRange($controlName, $startRange, $endRange, $step, $showEmpty=false, $selectedValue=null, $status=null)
	{
		echo "<select name=".$controlName." id=".$controlName.(null != $status ? " ".$status : "").">";
		if ($showEmpty)
			echo "<option value=''".(null == $selectedValue || '' == $selectedValue ? " selected" : "").">--</option>";
		for ($idx=$startRange; $idx<=$endRange; $idx+=$step)
		{
			echo "<option value='".$idx."'".($idx == $selectedValue ? " selected" : "").">".$idx."</option>";
		}
		echo "</select>";
	}
	
	function ShowDropDownBox($controlName,$options,$selectedValue=null,$onChange=null,$style = null)
	{
		if(null == $onChange) echo "<select name=".$controlName." id=".$controlName." $style >";
		else echo "<select name=".$controlName." id=".$controlName." onChange=\"".$onChange.";\">";
		 
		foreach($options as $key=>$value)
		{
			echo "<option  value='".$value."' ".("$value" === "$selectedValue" ? "selected" : "").">".$value."</option>";
		}
		echo "</select>";
	}

	function ShowSelectFromArray($controlName, $options,$multiple=false, $showEmpty=false, $selectedValue=null, $status=null, $onChange=null, $cssStyle=null, $Style=null, $tabIndex=null,$disabled=false)
	{
//		I18n::SetSections(array('common'));
//		$valEmpty = I18n::Get('select');;


		//include css class
		if(null == $cssStyle)
			$css_style = "";
		else
			$css_style = "class='".$cssStyle."'";

		//include style property
		if(null == $Style)
			$style = "";
		else
			$style = "style='".$Style."'";

		//include tabindex
		if(null == $tabIndex)
			$tab_index = "";
		else
			$tab_index = " tabindex=".$tabIndex;
			
		if($multiple == true)
			$mul = "multiple";
		else 
			$mul = "";
			
		if($disabled == true)
			$dis = "disabled";
		else 
			$dis = "";
		
		
		//20050507 Changed to include onChange
		if(null == $onChange)
			echo "<select ".$css_style." ".$mul."  ".$dis."  ".$style." name=".$controlName." id=".$controlName.(null != $status ? $status : "")."".$tab_index." >";
		else
			echo "<select ".$css_style." ".$mul."  ".$dis."  ".$style." name=".$controlName." id=".$controlName.(null != $status ? $status : "")."".$tab_index." onChange=\"".$onChange.";\" >";

		if ($showEmpty)
			echo "<option value=''".(null == $selectedValue || '' == $selectedValue ? " selected" : "").">".$valEmpty."</option>";
		foreach($options as $key=>$value)
		{
			echo "<option  value='".$key."' ".("$key" === "$selectedValue" ? "selected" : "").">".$value."</option>";
		}
		echo "</select>";
	}

	/**** Use the below as static functions of the class **/
	function SetError($errorMessage)
	{
		if (Page::HasError())
			$_SESSION["UI"]["ErrorMessage"] .= "<BR>".$errorMessage;
		else
			$_SESSION["UI"]["ErrorMessage"] = $errorMessage;
	}
	function GetError()
	{
		if (Page::HasError())
			return $_SESSION["UI"]["ErrorMessage"];
		else return null;
	}
	function ClearError()
	{
		if (isset($_SESSION["UI"]) && isset($_SESSION["UI"]["ErrorMessage"]))
			unset($_SESSION["UI"]["ErrorMessage"]);
	}
	function HasError()
	{
		if (isset($_SESSION["UI"]) && isset($_SESSION["UI"]["ErrorMessage"]) && 0 < strlen($_SESSION["UI"]["ErrorMessage"]))
			return true;
		else return false;
	}
	function ShowError()
	{
		if (Page::HasError())
		{
			echo "<B>Error:</B> ".$_SESSION["UI"]["ErrorMessage"];
			Page::ClearError();
		}
	}

	function SetMessage($msg)
	{
		if (isset($_SESSION["UI"]) && isset($_SESSION["UI"]["Message"]) && 0 < strlen($_SESSION["UI"]["Message"]))
			$_SESSION["UI"]["Message"] .= "\\r\\n".$msg;
		else
			$_SESSION["UI"]["Message"] = $msg;
	}
	function ClearMessage()
	{
		if (isset($_SESSION["UI"]) && isset($_SESSION["UI"]["Message"]))
			unset($_SESSION["UI"]["Message"]);
	}
	function GetMessage()
	{
		if (isset($_SESSION["UI"]) && isset($_SESSION["UI"]["Message"]) && 0 < strlen($_SESSION["UI"]["Message"]))
			return $_SESSION["UI"]["Message"];
		else return null;
	}


	 function GetCurrentThemeBase()
	{
		Global $g_RootPath;
		return $g_RootPath."resource/themes/default/";
	}

	  function ShowFeaturesMenuItem($text, $isSelected=false, $url=null, $onclick=null)
	{
		$image_path = Page::GetCurrentThemeBase()."images/layout/";

		echo
		    "<table border=0 cellpadding=0 cellspacing=0 class=fmItem>".
		        "<tr><td><img src='".$image_path."fmenu-left.gif' border=0 width=4 height=27></td>".
		            "<td class=itemText><A href='".$url."'>".$text."</a></td>".
		            "<td><img src='".$image_path."fmenu-right.gif' border=0 width=4 height=27></td>".
				"</tr></table>";
	}

	 function StartPageBorder($horizontalAlign=null, $verticalAlign=null, $height="100%")
	{
		$image_path = Page::GetCurrentThemeBase()."images/";
?>
<table border=0 cellpadding=0 cellspacing=0 width=100%>
	<tr>
		<td width=24><img src="<?php echo $image_path?>innerpage-left-top.gif" height=13 width=24></td>
		<td width=99% valign=top>
			<table border=0 cellpadding=0 cellspacing=0 width=100%>
				<tr><td class=pgBorderBg><img src="<?php echo $image_path?>spacer.gif" height=6 width=1></td></tr>
			</table>
		</td>
		<td width=24 align=right><img src="<?php echo $image_path?>innerpage-right-top.gif" height=13 width=24></td>
	</tr>
	<tr><td height=<?php echo $height?>>
			<table border=0 cellpadding=0 cellspacing=0 width=8 height=100%>
				<tr><td><img src="<?php echo $image_path?>spacer.gif" height=1 width=3></td>
					<td class=pgBorderBg><img src="<?php echo $image_path?>spacer.gif" height=1 width=9></td>
				</tr>
			</table>
		</td>
		<td <?php echo (null == $horizontalAlign ? "" : " align=".$horizontalAlign).(null == $verticalAlign ? "" : " valign=".$verticalAlign)?>>
<?php
	}

	  function EndPageBorder($height="100%")
	{
		$image_path = Page::GetCurrentThemeBase()."images/";
?>
		</td>
		<td height=<?php echo $height?> align=right>
			<table border=0 cellpadding=0 cellspacing=0 width=8 height=100%>
				<tr><td class=pgBorderBg><img src="<?php echo $image_path?>spacer.gif" height=1 width=8></td>
					<td><img src="<?php echo $image_path?>spacer.gif" height=1 width=2></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td width=24 valign=bottom><img src="<?php echo $image_path?>innerpage-left-bottom.gif" height=13 width=24></td>
		<td width=99% valign=bottom>
			<table border=0 cellpadding=0 cellspacing=0 width=100%>
				<tr><td class=pgBorderBg><img src="<?php echo $image_path?>spacer.gif" height=6 width=1></td></tr>
				<tr><td><img src="<?php echo $image_path?>spacer.gif" height=1 width=1></td></tr>
			</table>
		</td>
		<td width=24 align=right><img src="<?php echo $image_path?>innerpage-right-bottom.gif" height=13 width=24></td>
	</tr>
</table>
<?php
	}

}
?>
