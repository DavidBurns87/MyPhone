<?
include_once ("./Common.php");

function DisplayBuddiesPage () {
	session_start();
	$USER = $_SESSION['USERNAME'];
	$ACTION = $_POST["vAction"];

	print "<head>\n";
	print " <link href=main.css rel=stylesheet>\n";
	print " <script type=text/javascript src=javascripts.js></script>\n";
	print "</head>\n";

	print "<body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9 onLoad=SetResizeFunction() onResize=SetResizeFunction()>\n";
	print " <form action=BuddiesCGI.php method=post name=fmTitle>\n";
	print "  <table width=100% cellspacing=0 cellpadding=0>\n";
	print "   <tr>\n";
	print "    <td>\n";
	DisplayHeader("Buddies");
	print "    </td>\n";
	print "   </tr>\n";
	print "   <tr>\n";
	print "    <td>\n";
	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr>\n";
	print "       <td width=20% valign=top>\n";
	DisplayActionBuddies();
	print "       </td>\n";
	print "       <td valign=top>\n";
	if ($ACTION == "AddBuddy") {
		DisplayAddBuddies();
	} else if ($ACTION == "EditBuddy") {
		DisplayEditBuddies();
	} else {
		DisplayBuddies();
	}
	print "       </td>\n";
	print "      </tr>\n";
	print "     </table>\n";
	print "    </td>\n";
	print "   </tr>\n";
	print "  </table>\n";
	print "  <input type=hidden name=vAction value=>\n";
	print "  <input type=hidden name=vWinHeight value=>\n";
	print " </form>\n";
	print "</body>\n";
}

function DisplayActionBuddies() {
	$USER = $_SESSION['USERNAME'];
	$ACTION = $_POST['vAction'];
	$DB = DBConnect("phoneinfo");
        $QString = "select * from buddies where user='$USER'";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                $QRow = mysqli_fetch_array($Query);
		$SOURCE = $QRow["sourcephone"];
	} else {
		$SOURCE = $USER;
	}
	DBDisconnect($DB);

	print "        <table align=left bgcolor=#f5f5f5 width=100% cellpadding=1 cellspacing=0 border=0>\n";
	print "         <tr>\n";
	print "          <td valign=top rowspan=2 width=100% style=\"padding: 5px; border-right: #aaaaaa 1px solid;\" bgcolor=#f5f5f5>\n";
	print "           <table cellpadding=3 cellspacing=0 border=0 width=100%>\n";
	print "            <tr>\n";
	print "             <td class=textMenuHeader>Actions</td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a href=javascript:SubmitAction('AddBuddy')>Add</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a href=javascript:SubmitAction('EditBuddy')>Edit</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a href=javascript:SubmitAction('DeleteBuddy')>Delete</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a>Source Number: </a><input type=text size=12 maxlength=12 name=vSource value=$SOURCE onKeyUp=javascript:SubmitAction('SetSource')>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMenuItem background=images/menu_line.gif>\n";
	print "              <a href=javascript:SubmitAction()>Refresh</a>\n";
	print "             </td>\n";
	print "            </tr>\n";
        print "            <tr>\n";
        print "             <td class=textMenuItem background=images/menu_line.gif>\n";
        print "              <a href=javascript:Help()>Help</a>\n";
        print "             </td>\n";
        print "            </tr>\n";
        print "            <tr>\n";
        print "             <td class=textMenuItem background=images/menu_line.gif><a>Search:</a>&nbsp\n";
	print "              <input type=text size=15 maxlength=80 name=vSearch onKeyUp=javascript:SubmitAction('SetSearch') value=$SEARCH>\n";
        print "             </td>\n";
        print "            </tr>\n";
	print "            <tr>\n";
	print "             <td class=textMeunItem background=images/menu_line.gif></td>\n";
	print "            </tr>\n";
	if ($ACTION == "AddBuddy" || $ACTION == "EditBuddy") {
		print "            <tr>\n";
		print "             <td align=right>\n";
		print "              <input type=submit name=vSubmit value=Submit>\n";
		print "             </td>\n";
		print "            </tr>\n";
	}
	print "            <tr>\n";
	print "             <td height=1000></td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}

function DisplayBuddies() {
	$USER = $_SESSION['USERNAME'];
	$SEARCH = $_POST["vSearch"];

	print "        <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "         <tr class=textSubHeaderDark>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td align=center bgcolor=#00438C class=textHeaderDark>\n";
	print "           <strong>Buddies</strong>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "          <td align=center>Buddy List</td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr bgcolor=#a5a5a5 class=textHeader>\n";
	print "             <td align=center width=5%><input type=checkbox id=idCheckAll onClick=javascript:SelectAll()></td>\n";
	print "             <td align=center width=20%>Name</td>\n";
	print "             <td align=center width=20%>Company</td>\n";
	print "             <td align=center width=15%>Home Phone</td>\n";
	print "             <td align=center width=15%>Work Phone</td>\n";
	print "             <td align=center width=15%>Cell Phone</td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <div id=ScrollArea style=\"overflow:auto;\" onScroll=SaveScroll()>\n";
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";

	$count = 1;
	$DB = DBConnect("asterisk");
        $QString = "select * from buddies where owner='$USER' and (contact like '%$SEARCH%' or home like '%$SEARCH%' or work like '%$SEARCH%' or cell like '%$SEARCH%' or company like '%$SEARCH%') order by contact";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                while ($QRow = mysqli_fetch_array($Query)) {
			$ID = $QRow["id"];
			$Contact = $QRow["contact"];
			$Company = $QRow["company"];
			$Home = $QRow["home"];
			$Work = $QRow["work"];
			$Cell = $QRow["cell"];
			$count++;
			if ($count%2 == 0) {
				print "            <tr bgcolor=#E5E5E5>\n";
			} else {
				print "            <tr bgcolor=#F5F5F5>\n";
			}
			print "             <td align=center width=5%><input id=idSelect$ID name=vSelect$ID type=checkbox></td>\n";
			print "             <td align=center width=20%>$Contact</td>\n";
			print "             <td align=center width=20%>$Company</td>\n";
			print "             <td align=center width=15%><a href=javascript:SetContact('$Home');javascript:SubmitAction('CallBuddy')>$Home</a></td>\n";
			print "             <td align=center width=15%><a href=javascript:SetContact('$Work');javascript:SubmitAction('CallBuddy')>$Work</a></td>\n";
			print "             <td align=center width=15%><a href=javascript:SetContact('$Cell');javascript:SubmitAction('CallBuddy')>$Cell</a></td>\n";
			print "            </tr>\n";
		}
	}
	DBDisconnect($DB);
	print "           </table>\n";
	print "           </div>\n";
	print "           <input type=hidden name=vContactNumber value=>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
}

function DisplayAddBuddies() {
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr class=textSubHeaderDark>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td align=center bgcolor=#00438C class=textHeaderDark>\n";
	print "              <strong>Buddies</strong>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "             <td align=center>Add Buddy</td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td>\n";
	print "              <table width=100% cellpadding=0 cellspacing=0 align=center>\n";
	print "               <tr bgcolor=#F5F5F5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Name:</font></td>\n";
	print "                <td><input type=text name=vContact size=30 maxlength=30></td>\n";
	print "               </tr>\n";
	print "               <tr bgcolor=#E5E5E5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Company:</font></td>\n";
	print "                <td><input type=text name=vCompany size=30 maxlength=30></td>\n";
	print "               </tr>\n";
	print "               <tr bgcolor=#F5F5F5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Home Phone:</font></td>\n";
	print "                <td><input type=text name=vHomePhone size=30 maxlength=30></td>\n";
	print "               </tr>\n"; 
	print "               <tr bgcolor=#E5E5E5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Work Phone:</font></td>\n";
	print "                <td><input type=text name=vWorkPhone size=30 maxlength=30></td>\n";
	print "               </tr>\n";
	print "               <tr bgcolor=#F5F5F5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Cell Phone:</font></td>\n";
	print "                <td><input type=text name=vCellPhone size=30 maxlength=30></td>\n";
	print "               </tr>\n";
	print "              </table>\n";
	print "             </td>\n";
	print "            </tr>\n"; 
	print "           </table>\n";
	print "           <input type=hidden name=vForm value=AddBuddy>\n";
}

function DisplayEditBuddies() {
	$USER = $_SESSION['USERNAME'];
	print "           <table width=100% cellpadding=0 cellspacing=0 align=left>\n";
	print "            <tr class=textSubHeaderDark>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td align=center bgcolor=#00438C class=textHeaderDark>\n";
	print "              <strong>Buddies</strong>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "            <tr bgcolor=#6d88ad class=textSubHeaderDark>\n";
	print "             <td align=center>Edit Buddy</td>\n";
	print "            </tr>\n";
	print "            <tr>\n";
	print "             <td>\n";
	print "              <table width=100% cellpadding=0 cellspacing=0 align=center>\n";
	print "               <tr bgcolor=#F5F5F5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Name:</font></td>\n";
	print "                <td>\n";
        print "                 <select name=vContact size=1 onChange=SubmitAction('EditBuddy')>\n";
	if (isset($_POST["vContact"])) {
		if ($_POST["vContact"] == "Select Buddy") {
			print "                  <option selected>Select Buddy</option>\n";
		}
	} else {
		print "                  <option selected>Select Buddy</option>\n";
	}
	$DB = DBConnect("asterisk");
        $QString = "select * from buddies where owner='$USER' order by contact";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                while ($QRow = mysqli_fetch_array($Query)) {
                        $Contact = $QRow["contact"];
			if ($Contact == $_POST[vContact]) {
				print "	                 <option selected>$Contact</option>\n";
			} else {
				print "	                 <option>$Contact</option>\n";
			}
                }
        }
	print "                 </select>\n";
	print "                </td>\n";
	print "               </tr>\n";
	$Buddy = $_POST["vContact"];
	$QString = "select * from buddies where contact='$Buddy'";
        $Query = mysqli_query($DB,$QString);
        if (mysqli_num_rows($Query) > 0) {
                while ($QRow = mysqli_fetch_array($Query)) {
			$Company = $QRow["company"];
			$Home = $QRow["home"];
			$Work = $QRow["work"];
			$Cell = $QRow["cell"];
		}
	}
	DBDisconnect($DB);
	print "               <tr bgcolor=#E5E5E5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Company:</font></td>\n";
	print "                <td><input type=text name=vCompany size=30 maxlength=30 value=\"$Company\">\n";
	print "               </tr>\n";
	print "               <tr bgcolor=#F5F5F5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Home Phone:</font></td>\n";
	print "                <td><input type=text name=vHomePhone size=30 maxlength=30 value=$Home>\n";
	print "               </tr>\n"; 
	print "               <tr bgcolor=#E5E5E5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Work Phone:</font></td>\n";
	print "                <td><input type=text name=vWorkPhone size=30 maxlength=30 value=$Work>\n";
	print "               </tr>\n";
	print "               <tr bgcolor=#F5F5F5>\n";
	print "                <td width=35%></td>\n";
	print "                <td width=10%>\n";
	print "                 <font class=textEditTitle>Cell Phone:</font></td>\n";
	print "                <td><input type=text name=vCellPhone size=30 maxlength=30 value=$Cell>\n";
	print "               </tr>\n";
	print "              </table>\n";
	print "             </td>\n";
	print "            </tr>\n";
	print "           </table>\n";
	print "           <input type=hidden name=vForm value=EditBuddy>\n";
}
?>
