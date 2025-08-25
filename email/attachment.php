<?php

	$uploaddir = './attachment/';
	define("ZERO_FILESIZE",0);
	
	$option = "";
	$filenamestr = "";
	$jsfilenamestr = "";

	if (isset($_POST['attachFile'])) 
	{
		if("" !=  trim($_FILES['attachment']['name']))
		{
				if (is_uploaded_file($_FILES['attachment']['tmp_name']))
				{
						$filenamestr = $_POST['hiddenFileName'];
						$jsfilenamestr = $_POST['hiddenJSFileName'];
						
						$uploadfile = $uploaddir . $_FILES['attachment']['name'];
						
						if (move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadfile)) 
						{
							if (ZERO_FILESIZE != filesize($uploaddir.$_FILES['attachment']['name']))
							{
						/*		print "<script language=\"javascript\">";
								print "alert('File size is 0 bytes, it looks like invalid file')";
								print "</script>";
							}
							else
							{  */
								$filenamestr .= $_FILES['attachment']['name']." [". filesize($uploaddir.$_FILES['attachment']['name'])." bytes]"."|";
								$jsfilenamestr .= $_FILES['attachment']['name'].",";
								$filesArray = explode("|", $filenamestr);
					
								for ($i=0; $i<count($filesArray); $i++)
								{
									$option .= "<option value='". $i ."'>". $filesArray[$i] ."</option>";
								}
							}
						} 
						else 
						{
							print "File upload error\n";
						}
				}
		}
	}
	
?>

<html>
	<head>
		<title>Attachment</title>
		<script language="javascript" type="text/javascript">
			function UpdateFile()
			{
				var frmName = document.frmAttachment;
				var ListCtrl = frmName.listfile;
				var dataStr = "";
				var dataJsStr = "";
				var filearray = new Array();
				
				RemoveItemsFromList(ListCtrl);
				for (j = 0; j < (ListCtrl.options.length - 1); j++) 
				{
					dataStr = dataStr + ListCtrl.options[j].text + "|";
					bracketPosn = ListCtrl.options[j].text.indexOf("[");
					dataJsStr = dataJsStr + ListCtrl.options[j].text.substr(0, bracketPosn-1) + ","; 
					//alert(dataStr);
				}
				dataStr = dataStr.substr(0, dataStr.length - 1);	
				dataJsStr = dataJsStr.substr(0, dataJsStr.length);	
				frmName.hiddenFileName.value = dataStr;
				frmName.hiddenJSFileName.value = dataJsStr;
			}

			function RemoveItemsFromList(fromCtrl) 
			{
				var i = 0;
				var j;
				var k = 0;
			
				while (i < (fromCtrl.options.length - k)) 
				{
					if (fromCtrl.options[i].selected) 
					{
						// remove the item
						for (j = i; j < (fromCtrl.options.length - 1); j++) 
						{
							fromCtrl.options[j].text = fromCtrl.options[j+1].text;
							fromCtrl.options[j].value = fromCtrl.options[j+1].value;
							fromCtrl.options[j].selected = fromCtrl.options[j+1].selected;
						}
						k++;
					} else 
					{
						i++;
					}
				}
				for (i = 0; i < k; i++) 
				{
					fromCtrl.options[fromCtrl.options.length - 1] = null;
				}
			}
			
		
		</script>
	</head>
	
	<body>

			<form name="frmAttachment" action="attachment.php" method="post" enctype="multipart/form-data">
					<table border="0" bgcolor="#eeeeee" width="100%" height="227">
						<tr>
							<td width="70" align="right" valign="top">Attachment: </td>
							<td valign="middle">
								<input type="file" name="attachment">
							</td>
						</tr>
						
						<tr valign="top">
							<td width="70" align="right" valign="top">&nbsp;</td>
							<td valign="top">
								<input type="submit" name="attachFile" value="Attach" onClick=' return attachment.value!=""?true:false; '>
							</td>
						</tr>
						
						<tr valign="top">
							<td width="70" height="104" align="right" valign="top">&nbsp;</td>
							<td valign="top">
								<select name="listfile" size="6" style="width: 225;" multiple>
									<?php echo $option ?>
								</select>
								<input type="button" name="btnRemove" value="Remove" onClick="javascript: UpdateFile();">
							</td>
						</tr>
						<tr valign="top">
							<td width="70" align="right" valign="top">&nbsp;</td>
							<td valign="top">&nbsp;</td>
						</tr>
						<tr valign="top">
							<td valign="top" align="center" colspan="2">
								<script language="javascript" type="text/javascript">
									function CloseWin()
									{
										var str = document.frmAttachment.hiddenJSFileName.value; //'<?php echo $jsfilenamestr; ?>';
										window.opener.document.frmMail.Files.value = str.substr(0, str.length-1);
										window.close();
									}
								</script>
								<input type="button" onClick="CloseWin();" value="Done">
							</td>
						</tr>
			  </table>
				<input type="hidden" name="hiddenFileName" value='<?php echo $filenamestr; ?>'>
				<input type="hidden" name="hiddenJSFileName" value='<?php echo $jsfilenamestr; ?>'>
		</form>
		
	</body>

</html>