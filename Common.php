<?
/* 
####
#### Common Functions
####
*/

function DefineLoginStyles () {
	print "<head>\n";
	print " <META HTTP-EQUIV=\"Pragma\" CONTENT=\"no-cache\">\n";
	print " <META HTTP-EQUIV=\"Expires\" CONTENT=\"-1\">\n";
	print "	<style type=\"text/css\">\n";
	print "		input.ButtonSml {width: 40;\n";
	print "			font-size: 8pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		input.Button {width: 60;\n";
	print "			font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		input.BorderBlue {border-color: blue;\n";
	print "			font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\";\n";
	print "			border-style: solid}\n";
	print "		input.BorderGray {border-color: gray;\n";
	print "			font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\";\n";
	print "			border-style: solid}\n";
	print "		tr.Text {font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		td.Title {font-size: 14pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		tr.Title {font-size: 14pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		tr.SmlTitle {font-size: 12pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		th.Title {font-size: 16pt;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		td.Text {font-size: 12pt;\n";
	print "			color: blue;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		tr.MsgTitle {font-size: 12;\n";
	print "			text-align: center;\n";
	print "			font-weight: bold;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		td.MsgTitle {font-size: 12;\n";
	print "			text-align: center;\n";
	print "			font-weight: bold;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		td.EditTitle {font-size: 12;\n";
	print "			text-align: left;\n";
	print "			font-weight: bold;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		td.EditText {font-size: 12;\n";
	print "			text-align: left;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		tr.MsgText {font-size: 8pt;\n";
	print "			color: blue;\n";
	print "			text-align: center;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		td.MsgText {font-size: 8pt;\n";
	print "			color: blue;\n";
	print "			text-align: center;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		textarea.Text {font-size: 8pt;\n";
	print "			color: blue;\n";
	print "			text-align: justify;\n";
	print "			font-family: \"Comic Sans MS\"}\n";
	print "		select.BorderBlue {border-color: blue;\n";
	print "			font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\";\n";
	print "			border-style: solid}\n";
	print "		option.BorderBlue {border-color: blue;\n";
	print "			font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\";\n";
	print "			border-style: solid}\n";
	print "		select.BorderGray {border-color: gray;\n";
	print "			font-size: 10pt;\n";
	print "			font-family: \"Comic Sans MS\";\n";
	print "			border-style: solid}\n";
	print "	</style>\n";
	print "</head>\n";

}

function NoCache() {
	header("Expires: Tue, 03 Jul 2001 06:00:00 GMT");
	header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
	header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
	header("Cache-Control: post-check=0, pre-check=0", false);
	header("Pragma: no-cache");
}

function DBConnect($P_DB) {
	$DB = mysqli_connect("127.0.0.1","root","NSS");
	mysqli_select_db($DB,$P_DB);
	return $DB;
}

function DBChange($P_DB,$P_NewDB) {
	mysqli_select_db($P_DB,$P_NewDB);
}

function DBDisconnect($P_DB) {
	mysqli_close($P_DB);
}

function DBCmd($P_DB,$P_Query) {
	$Result = mysqli_query($P_DB,$P_Query);
	return($Result);
}

function GatherInfo ($P_Exten) {
	
	$Exts = array();

	$DB = DBConnect("asterisk");
	$QString = "select name,description,mac from nss_conf where name like '%$P_Exten%' order by name";
	$Query = mysqli_query($DB,$QString);
	if (mysqli_num_rows($Query) > 0) {
		while($QRow = mysqli_fetch_array($Query)) {
			$Ext = $QRow["name"];
			$Exts[$Ext]["Location"] = $QRow["description"];
			$Exts[$Ext]["MAC"] = $QRow["mac"];
		}
	}
	DBDisconnect($DB);

	return $Exts;

}

function GetMboxes ($P_Context) {
    
	$DB = DBConnect("asterisk");
	$QString = "select mailbox,fullname from voicemail_conf where context='$P_Context' and fullname!='' order by fullname";
	$Query = mysqli_query($DB,$QString);
	if (mysqli_num_rows($Query) > 0) {
		while ($QRow = mysqli_fetch_array($Query)) {
		    $Mailbox = $QRow["mailbox"];
		    $Mboxes[$Mailbox] = $QRow["fullname"];
		}
	}
	DBDisconnect($DB);

	return $Mboxes;

}

function GetSelected () {
//	while (list ($Name, $Value) = each ($_POST)) {
	foreach ($_POST as $Name => $Value) {
		if (stristr($Name,"vSelect")) {
			$SFNum = preg_replace("/[a-z]+/i","",$Name);
			$Selected[$Name]=$SFNum;
		}
	}
        return $Selected;
}

function DisplayHeader ($P_Tab) {
	$USER = $_SESSION['USERNAME'];

	print "     <table width=100% cellspacing=0 cellpadding=0>\n";
	print "      <tr height=37 bgcolor=#a9a9a9>\n";
	print "       <td valign=bottom nowrap>\n";
	print "        <table width=100% cellspacing=0 cellpadding=0>\n";
	print "         <tr>\n";
	print "          <td valign=bottom>\n";
	print "           <input title=Status type=image src=images/tab_status.gif align=absmiddle Border=0 name=vStatus>\n";
        if (GetPriv($USER,"TAB_voicemail") == 1) {
		print "           <input title=Voicemail type=image src=images/tab_voicemail.gif align=absmiddle Border=0 name=vVoicemail>\n";
	}
	print "           <input title=Settings type=image src=images/tab_settings.gif align=absmiddle Border=0 name=vSettings>\n";
        if (GetPriv($USER,"TAB_buddies") == 1) {
		print "           <input title=Buddies type=image src=images/tab_buddies.gif align=absmiddle Border=0 name=vBuddies>\n";
	}
        if (GetPriv($USER,"TAB_directory") == 1) {
		print "           <input title=Directory type=image src=images/tab_directory.gif align=absmiddle Border=0 name=vDirectory>\n";
	}
        if (GetPriv($USER,"TAB_reports") == 1) {
		print "           <input title=Reports type=image src=images/tab_report.gif align=absmiddle Border=0 name=vReports>\n";
	}
        if (GetPriv($USER,"TAB_contacts") == 1) {
		print "           <input title=\"Speed Dial\" type=image src=images/tab_contacts.gif align=absmiddle Border=0 name=vContacts>\n";
	}
	print "          </td>\n";
	print "          <td align=right>\n";
	print "           <img src=images/logo.gif width=230 height=50  align=absmiddle>\n";
	print "          </td>\n";
	print "         </tr>\n";
	print "        </table>\n";
	print "       </td>\n";
	print "      </tr>\n";
	print "      <tr height=2 bgcolor=#183c8f>\n";
	print "       <td>\n";
	print "        <img src=images/transparent_line.gif width=800 height=2 border=0><br>\n";
	print "       </td>\n";
	print "      </tr>\n";
	print "      <tr height=5 bgcolor=#e9e9e9>\n";
	print "       <td>\n";
	print "        <table width=100%>\n";
	print "         <tr>\n";
	print "          <td>\n";
	print "           <input type=text style=\"border-style:none; border-width:0; background:#e9e9e9\" name=vTabTitle value=$P_Tab>\n";
	print "          </td>\n";
	print "          <td align=right>Logged in as <strong>".$USER."</strong> (<a href=Logout.php>Logout</a>)</td>\n";
	print "         </tr>\n";
	print "        </table>\n";
	print "       </td>\n";
	print "      </tr>\n";
	print "      <tr>\n";
	print "       <td bgcolor=#f5f5f5 height=8 style=\"background-image: url(images/shadow_gray.gif); background-repeat: repeat-x; border-right: #aaaaaa 1px solid;\">\n";
	print "        <img src=images/transparent_line.gif width=135 height=2 border=0><br>\n";
	print "       </td>\n";
	print "       <td height=8 style=\"background-image: url(images/shadow.gif); background-repeat: repeat-x;\" bgcolor=#ffffff></td>\n";
	print "      </tr>\n";
	print "     </table>\n";
}

function CallBuddy() {
        $USER = $_SESSION['USERNAME'];

	$DB = DBConnect("phoneinfo");
	$QString = "select * from buddies where user='$USER'";
	$Query = mysqli_query($DB,$QString);
	if (mysqli_num_rows($Query) > 0) {
		$QRow = mysqli_fetch_array($Query);
		$SOURCE = $QRow["sourcephone"];
	} else {
		$SOURCE = $USER;
	}
	DBChange("asterisk");
	$QString = "select * from nss_conf where username='$USER'";
	$Query = mysqli_query($DB,$QString);
	$QRow = mysqli_fetch_array($Query);
	$CALLERID = $QRow["callerid"];
	$CDR = $QRow["accountcode"];
	if (strlen($SOURCE) >= 7) {
		$QString = "select * from companys where cdr='$CDR'";
		$Query = mysqli_query($DB,$QString);
		$QRow = mysqli_fetch_array($Query);
		$CALLERID = $QRow["callback"];
	}
	DBDisconnect($DB);

	$Buddy = preg_replace("/-/i","",$_POST["vContactNumber"]);
	$Buddy = preg_replace("/ /i","",$Buddy);

	if (strlen($Buddy) >= 7) {
		$Buddy = "9".$Buddy;
	}
	$FP = fopen("/tmp/$USER", "w");
	fwrite($FP,"Channel: Local/$SOURCE@autoDIAL\n");
	fwrite($FP,"CallerID: $CALLERID\n");
	fwrite($FP,"Account: $CDR\n");
	fwrite($FP,"MaxRetries: 1\n");
	fwrite($FP,"RetryTime: 15\n");
	fwrite($FP,"WaitTime: 20\n");
	fwrite($FP,"context: localPHONES\n");
	fwrite($FP,"Extension: $Buddy\n");
	fwrite($FP,"Priority: 1\n");
	fclose($FP);
	exec("mv /tmp/$USER /var/spool/asterisk/outgoing");
}

function GetPriv($P_User,$P_Priv) {
	$DB = DBConnect("asterisk");
	$QString = "select $P_Priv from gui_privs where extension='$P_User'";
	$Query = mysqli_query($DB,$QString);
	if (mysqli_num_rows($Query) > 0) {
		$QRow = mysqli_fetch_array($Query);
		$Priv = $QRow["$P_Priv"];
	} else {
		$QString = "select $P_Priv from gui_privs where extension='default'";
		$Query = mysqli_query($DB,$QString);
		if (mysqli_num_rows($Query) > 0) {
			$QRow = mysqli_fetch_array($Query);
			$Priv = $QRow["$P_Priv"];
		} else {
			$Priv = 0;
		}
	}
	return ($Priv);
}

/*## Core AMI Functions ##*/
function AMgrConnect () {
        $Socket = stream_socket_client("tcp://127.0.0.1:5038", $errno, $errorMessage);
        if ($Socket === false) {
                return false;
        } else {
                fwrite($Socket, "Action: Login\r\n");
                fwrite($Socket, "UserName: admin\r\n");
                fwrite($Socket, "Secret: NSS%Admin\r\n\r\n");
		AMgrPurgeSocket($Socket,"message:",0);
                return $Socket;
        }
}

function AMgrDisconnect ($P_Socket) {
        fwrite($P_Socket, "Action: Logoff\r\n\r\n");
        AMgrPurgeSocket($P_Socket,"goodbye",0);
        fclose($P_Socket);
}

function AMgrPurgeSocket ($P_Socket,$P_Str_Match,$P_Print) {
	$Failsafe=1;
	stream_set_blocking ($P_Socket,FALSE);
        for (;;) {
		$Failsafe++;
                $Junk = fgets($P_Socket);
		if (preg_match("/$P_Str_Match/i","end")) {
			if ($Junk == "\r\n") {
				$Junk = fgets($P_Socket);
				break;
			}
		}
                if ($Failsafe > 10000) {
                        break;
                }
                if ($Junk == "\r\n\r\n") {
                        break;  
                }       
                if (preg_match("/$P_Str_Match/i",$Junk)) {
                        $Junk = fgets($P_Socket);
                        break;
		} else if (preg_match("/Response: +error/i",$Junk)) {
			break;
                } else {
                        if ($P_Print) {
                                print "$Junk";
                        }
                }
		usleep(500);
        }
}

function AMgrSIPShowPeer ($P_Ext) {
	
	$Exts = GatherInfo($P_Ext);
	$EXTInfoArray = array();

	$Socket = AMgrConnect();
	foreach ($Exts as $Ext => $EXTArray) {
		$EXTInfoArray[$Ext]["UserAgent"] = "";
		$EXTInfoArray[$Ext]["IP"] = "";
		$EXTInfoArray[$Ext]["Port"] = "";
		$EXTInfoArray[$Ext]["Status"] = "";
		$Begin = 0;

		if ($Socket != false) {
			fwrite($Socket, "Action: PJSIPShowEndpoint\r\n");
			fwrite($Socket, "Endpoint: $Ext\r\n\r\n");
			$Failsafe=1;
			for (;;) {
				$Failsafe++;
				$Junk = fgets($Socket);
				if ($Begin) {
					error_log($Junk);
					if (preg_match("/UserAgent: +(.+)$/i",$Junk,$Parse)) {
						error_log(print_r($Parse,true));
						$EXTInfoArray[$Ext]["UserAgent"] = trim($Parse[1]);
					} else if (preg_match("/Status: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["Status"] = trim($Parse[1]);
					} else if (preg_match("/ViaAddress: +(.+)$/i",$Junk,$Parse)) {
						$EXTInfoArray[$Ext]["IP"] = trim($Parse[1]);
					} else if (preg_match("/ListItems/i",$Junk)) {
						$Junk = fgets($Socket);
						break;
					}

				} else if (preg_match("/Response: +error/i",$Junk)) {
					break;
				} else {
					if (preg_match("/response *: +success/i",$Junk)) {
						$Begin = 1;
					}
				}
				if ($Failsafe > 10000) {
					break;
				}
				if ($Junk == "\r\n\r\n") {
					break;
				}
				usleep(500);
			}
		}

	}
	AMgrDisconnect($Socket);

	return($EXTInfoArray);

}

function AMgrQueuePause ($P_Agent) {
	
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: QueuePause\r\n");
		fwrite($Socket, "Interface: SIP/$P_Agent\r\n");
		fwrite($Socket, "Paused: 1\r\n\r\n");
		AMgrPurgeSocket($Socket,"end",0);
		AMgrDisconnect($Socket);
	}

}

function AMgrQueueUnpause ($P_Agent) {
	
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: QueuePause\r\n");
		fwrite($Socket, "Interface: SIP/$P_Agent\r\n");
		fwrite($Socket, "Paused: 0\r\n\r\n");
		AMgrPurgeSocket($Socket,"end",0);
		AMgrDisconnect($Socket);
	}

}

function AMgrGetQueueInfo ($P_Queue) {
                
        $AgentCNT = 0;
        $Info = array();
                
	$Socket = AMgrConnect();
	if ($Socket != false) {
		$DB = DBConnect("asterisk");
		fwrite($Socket, "Action: QueueStatus\r\n");
		fwrite($Socket, "Queue: $P_Queue\r\n\r\n");
               
		$Failsafe = 1; 
		for (;;) {
			$Failsafe++;
			$Junk = fgets($Socket);

			if (preg_match("/event: +queueparams/i",$Junk)) {
				for (;;) {
					if (preg_match("/calls: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["inqueue"] = "Calls currently in queue::".$Parse[1];
					} elseif (preg_match("/holdtime: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["holdtime"] = "Average time in queue::".$Parse[1];
					} elseif (preg_match("/completed: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["completed"] = "Number of answered calls::".$Parse[1];
					} elseif (preg_match("/abandoned: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["general"]["abandoned"] = "Number of abandoned calls::".$Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/event: +queuemember/i",$Junk)) {
				for (;;) {
					if (preg_match("/name: +PJSIP\/([0-9]+)/i",$Junk,$Parse)) {
						$AgentNumber = $Parse[1];
					} elseif (preg_match("/callstaken: +([0-9]+)/i",$Junk,$Parse)) {
						$QString2 = "select id from queue_log where event regexp 'CONNECT' and agent regexp '$AgentNumber' and time regexp '".date('Y-m-d')."' and queuename='".$P_Queue."'";
						$Query2 = mysqli_query($DB,$QString2);
						$Info["agent$AgentNumber"]["calls"] = mysqli_num_rows($Query2);
					} elseif (preg_match("/incall: +([0-9]+)/i",$Junk,$Parse)) {
						if ($Parse[1] == 1) {
							$Info["agent$AgentNumber"]["status"] = "in call";
						} else {
							$Info["agent$AgentNumber"]["status"] = "available";
						}
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/event: +queueentry/i",$Junk)) {
				for (;;) {
					if (preg_match("/position: +([0-9]+)/i",$Junk,$Parse)) {
						$Position = $Parse[1];
					} elseif (preg_match("/calleridnum: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["calleridnum"] = trim(substr($Parse[1],-10));
					} elseif (preg_match("/calleridname: +([^$]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["calleridname"] = trim(preg_replace("/^[^-]+-/i","",$Parse[1]));
					} elseif (preg_match("/wait: +([0-9]+)/i",$Junk,$Parse)) {
						$Info["caller$Position"]["wait"] = $Parse[1];
						break;
					}
					$Junk = fgets($Socket);
				}
			}
			if (preg_match("/Event: QueueStatusComplete/i",$Junk)) {
				break;
			}
			if ($Failsafe > 10000) {
				break;
			}
			usleep(500);
		}
		DBDisconnect($DB);
		AMgrDisconnect($Socket);
	}

        return($Info);
}

function AMgrGetQueueInfoOld ($P_Queue) {
                
        $AgentCNT = 0;
        $Info = array();
                
	$Socket = AMgrConnect();
	if ($Socket != false) {
		fwrite($Socket, "Action: Command\r\n");
		fwrite($Socket, "Command: queue show $P_Queue\r\n\r\n");
               
		$Failsafe = 1; 
		for (;;) {
			$Failsafe++;
			$Junk = fgets($Socket);
			if (preg_match("/has ([0-9]+) calls .+ \(([0-9]+)s holdtime.+\).+, C:([0-9]+), A:([0-9]+)/i",$Junk,$Parse)) {
				$Info["general"]["inqueue"] = "Calls currently in queue::".$Parse[1];
				$Info["general"]["holdtime"] = "Average time in queue::".$Parse[2];
				$Info["general"]["completed"] = "Number of answered calls::".$Parse[3];
				$Info["general"]["abandoned"] = "Number of abondoned calls::".$Parse[4];
			} elseif (preg_match("/SIP\/([^ ]+) .+\(([^)]+)\) +has taken +([^ ]+)/i",$Junk,$Parse)) {
				$Info[$Parse[1]]["status"] = $Parse[2];
				if ($Parse[3] == "no") {
					$Info[$Parse[1]]["calls"] = 0;
				} else {
					$Info[$Parse[1]]["calls"] = $Parse[3];
				}
				$AgentCNT++;
			} else if ($Failsafe > 10000) {
				break;
			} else if (preg_match("/Response: +error/i",$Junk)) {
				break;
			} elseif (preg_match("/end command/i",$Junk)) {
				$Junk = fgets($Socket);
				break;
			}
			if ($Failsafe > 10000) {
				break;
			}
			if ($Junk == "\r\n\r\n") {
				break;  
			}       
			usleep(500);
		}
		AMgrDisconnect($Socket);

		$Info["general"]["agentcnt"] = "Number of agents currently logged in to queue::".$AgentCNT;

		foreach ($Info as $Ext => $InfoArray) {
			if ($Ext == "general") {
				print "inqueue: ".$InfoArray["inqueue"]."\n";
				print "holdtime: ".$InfoArray["holdtime"]."\n";
				print "completed: ".$InfoArray["completed"]."\n";
				print "abandoned: ".$InfoArray["abandoned"]."\n";
			} else {
				print "agent $Ext calls: ".$InfoArray["calls"]."\n";
			}
		}
	}

        return($Info);
}

?>
