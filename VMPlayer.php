<?
        $DATE = $_GET["DATE"];
        $FROM = $_GET["FROM"];
        $LEN = $_GET["LEN"];
        $FILE = $_GET["FNAME"];

        print "<head>\n";
        print " <META HTTP-EQUIV=\"Pragma\" CONTENT=\"no-cache\">\n";
        print " <META HTTP-EQUIV=\"Expires\" CONTENT=\"-1\">\n";
        print " <link href=main.css rel=stylesheet>\n";
        print "</head>\n";

        print "<html>\n";
        print "  <table>\n";
	if (preg_match("/msie/i",$_SERVER["HTTP_USER_AGENT"])) {
                print "   <tr>\n";
                print "    <td><b>Date:</b></td><td>$DATE</td><td></td>\n";
                print "   </tr>\n";
                print "   <tr>\n";
                print "    <td><b>From:</b></td><td>$FROM</td><td></td>\n";
                print "   </tr>\n";
                print "   <tr>\n";
                print "    <td><b>Duration:</b></td><td>$LEN</td><td></td>\n";
                print "   </tr>\n";
		print "   <tr>\n";
		print "    <td valign=middle><b>Voicemail: </b></td>\n";
		print "    <td align=left>\n";
		print "     <OBJECT id=\"VIDEO\" width=\"200\" height=\"30\"\n";
		print "      CLASSID=\"CLSID:6BF52A52-394A-11d3-B153-00C04F79FAA6\"\n";
		print "      type=\"application/x-oleobject\">\n";
		print "      <PARAM NAME=\"URL\" VALUE=$FILE>\n";
		print "      <PARAM NAME=\"SendPlayStateChangeEvents\" VALUE=\"False\">\n";
		print "      <PARAM NAME=\"AutoStart\" VALUE=\"False\">\n";
		print "      <PARAM name=\"uiMode\" value=\"full\">\n";
		print "      <PARAM name=\"ShowControls\" value=\"True\">\n";
		print "      <PARAM name=\"PlayCount\" value=\"1\">\n";
		print "     </OBJECT>\n";
		print "    </td>\n";
		print "    <td></td>\n";
		print "   </tr>\n";
	} else {
                print "   <tr>\n";
                print "    <td><b>Date:</b></td><td>$DATE</td><td></td>\n";
                print "   </tr>\n";
                print "   <tr>\n";
                print "    <td><b>Type:</b></td><td>".$QueryTypes[$QTYPE]."</td><td></td>\n";
                print "   </tr>\n";
                print "   <tr>\n";
                print "    <td><b>Conversation:</b>&nbsp&nbsp</td><td><b>$AGENT</b> and <b>$PEER</b></td><td></td>\n";
                print "   </tr>\n";
                print "   <tr colspan=3>\n";
                print "    <td></td>\n";
                print "   </tr valign=middle>\n";
                print "    <td><b>Recording: </b></td>\n";
                print "    <td>\n";
                print "     <audio controls>\n";
                print "      <source src=$FILE type=audio/wav>\n";
                print "     </audio>\n";
                print "    </td>\n";
                print "    <td>\n";
                print "     <input type=submit value=Save>\n";
                print "    </td>\n";
                print "   </tr>\n";
	}
        print "  </table>\n";
	print "  <input type=hidden name=FNAME value=$FILE>\n";
        print "</html>\n";
?>
