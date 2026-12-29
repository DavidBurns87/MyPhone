// FILENAME: javascripts.js
// AUTHOR: Scott Cechovic
// CREATED: 06/08/2004

function HideSave() {
	document.getElementById('idSave').style.visibility = "hidden"
}

function SetResizeFunction() {
//	document.fmTitle.vWinHeight.value = document.body.clientHeight - 120
	document.getElementById('ScrollArea').style.height = document.body.clientHeight - 200
}

function SetScrollY() {
	re = /ScrollY=([0-9]+)/
	value = re.exec(document.cookie)
	document.getElementById('ScrollArea').scrollTop = value[1]
}

function SaveScroll() {
	var time = new Date((new Date()).getTime() + 86400)
	var cookie = 'ScrollY=' + document.getElementById('ScrollArea').scrollTop + '; expires=' + time.toGMTString()
	document.cookie = cookie
}

function ValidateEmail() {
        if (document.fmCompose.vEmail.value == "") {
                alert ('ERROR: e-mail address must not be blank!!')
                return false
        }
        return true
}

function SubmitBody() {
	parent.frBody.fmBody.submit()
}

function CheckReportType(ReportType) {
	if (ReportType == "Summary") {
		if (document.fmTitle.vDetailedReport.checked && document.fmTitle.vSummaryReport.checked) {
			document.fmTitle.vDetailedReport.checked = false
		}
	} else {
		if (document.fmTitle.vSummaryReport.checked && document.fmTitle.vSummaryReport.checked) {
			document.fmTitle.vSummaryReport.checked = false
		}
	}
}

function CheckExpression() {
	if (document.fmTitle.vQuery.value == "regex") {
		document.fmTitle.vAgent.disabled = true
		document.fmTitle.vPeer.disabled = true
	} else {
		document.fmTitle.vAgent.disabled = false
		document.fmTitle.vPeer.disabled = false
	}
}

function CheckSourcePhone() {
	if (document.fmTitle.vRptCompany.value == "All") {
		if (document.fmTitle.vSourceNum.value != "") {
			document.fmTitle.phone.disabled = true
		} else {
			document.fmTitle.phone.disabled = false
		}
	} else {
		if (document.fmTitle.phone.value != "") {
			document.fmTitle.vDestination.disabled = false
			if (document.fmTitle.vDestination.value == "Select Phone") {
				document.fmTitle.vDestination.value = ""
			}
		} else {
			document.fmTitle.vDestination.disabled = true
			document.fmTitle.vDestination.value = "Select Phone"
		}
	}
}

function SubmitAction(Action) {
	document.fmTitle.vAction.value = Action
	document.fmTitle.submit()
}

function SetContact(Contact) {
	document.fmTitle.vContactNumber.value = Contact
}

function ReportReset() {
	document.fmTitle.vRptCompany.value = "Select Company"
	document.fmTitle.submit()
}

function Help() {
	alert("Display help text here")
}

function CheckForMsg() {
	Found=false
	for (i=0; i<document.fmTitle.length; i++) {
		if (document.fmTitle.elements[i].id.indexOf("idSelect") >= 0) {
			re = /^idSelect(.*)$/
			if (re.exec (document.fmTitle.elements[i].id)) {
				Found=true
				i=document.fmTitle.length;
			}
		}
	}
	if (!Found) {
		alert ('No msg checked')
	}
}

function SelectAll() {
	for (i=0; i<document.fmTitle.length; i++) {
		if (document.fmTitle.elements[i].id.indexOf("idSelect") >= 0) {
			re = /^idSelect(.*)$/
			ReArray = re.exec (document.fmTitle.elements[i].id)
			ID = ReArray[1]
			if (document.fmTitle.idCheckAll.checked) {
				eval("document.fmTitle.idSelect" + ID + ".checked = \"true\"")
			} else {
				eval("document.fmTitle.idSelect" + ID + ".checked = \"\"")
			}
		}
	}
}

function ForwardMsgs() {
	if (parent.frAction.idForward.disabled == false) {
		parent.frBody.fmBody.vState.value = "ForwardMsgs"
		parent.frBody.fmBody.vFwdMbox.value = parent.frAction.fmAction.vFwdMbox.value
		SubmitBody()
		SubmitAction()
	}
}

function EmailMsgs() {
	if (parent.frAction.idEmail.disabled == false) {
		parent.frBody.fmBody.vState.value = "EmailMsgs";
		SubmitBody()
		SubmitAction()
	}
}

function DeleteMsgs() {
	if (parent.frAction.idDelete.disabled == false) {
		parent.frBody.fmBody.vState.value = "DeleteMsgs";
		SubmitBody()
		SubmitAction()
	}
}

function SaveMsgs() {
	if (parent.frAction.idSave.disabled == false) {
		parent.frBody.fmBody.vState.value = "SaveMsgs";
		SubmitBody()
		SubmitAction()
	}
}

function DeleteMsg(MSG) {
	parent.frBody.fmBody.vState.value = "DeleteMsg";
	parent.frBody.fmBody.vMsgNum.value = MSG;
	SubmitBody()
}

function SaveMsg(MSG) {
	parent.frBody.fmBody.vState.value = "SaveMsg";
	parent.frBody.fmBody.vMsgNum.value = MSG;
	SubmitBody()
}

function StatusRefresh() {
	SubmitBody()
}

function OpenPlayer(Date,QType,Agent,Peer,Filename) {
	PlayerWindow=window.open("./Player.php?CALLDATE="+Date+"&QTYPE="+QType+"&AGENT="+Agent+"&PEER="+Peer+"&FNAME="+Filename, "Player", "location=no,width=450,height=100,left=50,top=50")
	PlayerWindow.focus()
}

function OpenVMPlayer(Date,From,Len,Filename) {
        PlayerWindow=window.open("./VMPlayer.php?DATE="+Date+"&FROM="+From+"&LEN="+Len+"&FNAME="+Filename, "Player", "location=no,width=450,height=50,left=50,top=50")
        PlayerWindow.focus()
}

function OpenMailPopup(ArgString) {
	MailWindow=window.open("./ComposeEmail.php?ARGS="+ArgString, "MailWindow", "width=400,height=300,left=50,top=50")
	MailWindow.focus()
}

function CheckPWD() {
	re = /^([0-9]+)/
	bad = /[a-z|A-Z]+/

	if (bad.exec(fmTitle.vPass.value)) {
		alert ('ERROR: Passwords must only contain numbers')
		Pass = re.exec(fmTitle.vPass.value)
		fmTitle.vPass.value = Pass[1]
	}
}

function CheckSelect() {
	re = /.+::([0-9]+)/

	Lines = re.exec(parent.frBody.fmBody.vPhone.value)
	value = Lines[1]
	for (i=1; i<=2; i++) {
		eval("fmBody.idLine"+i+".disabled = \"\"")
		eval("fmBody.idLine"+i+".disabled = \"\"")
	}
	if (value > 0) {
		eval("fmBody.idLine"+value+".disabled = \"true\"")
	}
	fmBody.vLine[value].checked = true
}

function EditUser(User) {
	parent.frBody.fmBody.vBackState.value = parent.frBody.fmBody.vState.value
	parent.frBody.fmBody.vState.value = "EditUser:"+User
	SubmitBody()
}

function AddUser() {
	parent.frBody.fmBody.vBackState.value = parent.frBody.fmBody.vState.value
	parent.frBody.fmBody.vState.value = "AddUser"
	SubmitBody()
}

function UserManagement() {
	parent.frAction.fmAction.vState.value = "UserManagement"
	parent.frBody.fmBody.vState.value = "UserManagement"
	SubmitAction()
	SubmitBody()
}

function Tab(Tab) {
	ChgTitle(Tab)
	parent.frAction.fmAction.vState.value = Tab
	parent.frBody.fmBody.vState.value = Tab
	SubmitAction()
	SubmitBody()
}

function ChgTitle(Title) {
	parent.frTitle.vTabTitle.value = Title
}

function OpenHelp(File, Height) {
    HelpWindow=window.open("help/"+File+".hlp","Help","width=600,height="+Height+",left=50,top=50,scrollbars=yes,resizable=yes")
    HelpWindow.focus()
}

function OpenSiteWindow() {
	site = parent.frAction.fmAction.vLoc.value
//	SiteWindow=window.open("http://"+site+"/phonemgr", site, "width=700,height=550,left=50,top=50")
	X = screen.width - 50;
	Y = screen.height - 75;
	SiteWindow=window.open("http://"+site+"/phonemgr","Scott","left=0,top=0,width="+X+",height="+Y+",resizable=yes")
	SiteWindow.focus()
	parent.frAction.fmAction.vLoc.value = "localhost"
}

function BodyOnSubmit() {
	parent.frBody.fmBody.onsubmit()
}

function SetBodyNextScreen(NextScreen) {
	parent.frBody.fmBody.vNextScreen.value = NextScreen
	SubmitBody()
}

function SetActionNextButtons(NextButtons) {
	parent.frAction.fmAction.vNextButtons.value = NextButtons
	SubmitAction()
}

function SetReboot() {
	if (parent.frBody.fmBody.vReboot) {
		parent.frBody.fmBody.vReboot.checked = true
	}
}

function SetSearchString(String) {
	fmTitle.vSearch.focus()
	document.fmTitle.vSearch.value = String
}

function SetSourceString(String) {
	fmTitle.vSource.focus()
	document.fmTitle.vSource.value = String
}

function SetPhone(Ext) {
	fmBody.vPhoneExt.value = Ext
	SubmitBody()
}

function Highlight(Name) {
	eval("fmBody."+Name+".focus()")
	eval("fmBody."+Name+".select()")
}

function UpperCase() {
	re = /([A-Z])([A-Z]+) +([A-Z])([A-Z]+)/
	re2 = /([A-Z])([A-Z]+) ([A-Z])[.]* +([A-Z])([A-Z]+)/
	fmBody.vCIDName.value = fmBody.vCIDName.value.toUpperCase()
	if (fmBody.vVM.checked == true) {
		nformat = false
		if (re.exec(fmBody.vCIDName.value)) {
			NameArray=re.exec(fmBody.vCIDName.value)
			nformat = "2part"
		} else if (re2.exec(fmBody.vCIDName.value)) {
			NameArray=re2.exec(fmBody.vCIDName.value)
			nformat = "3part"
		}
		if (nformat) {
			fi = NameArray[1]
			fil = fi.toLowerCase()
			fn = NameArray[2].toLowerCase()
			li = NameArray[3]
			lil = li.toLowerCase()
			ln = NameArray[4].toLowerCase()
			if (nformat == "3part") {
				mi = NameArray[3]
				mil = mi.toLowerCase()
				li = NameArray[4]
				lil = li.toLowerCase()
				ln = NameArray[5].toLowerCase()
				fmBody.vVMEmail.value = fil+fn+"."+mil+"."+lil+ln+"@adtran.com"
			} else {
				fmBody.vVMEmail.value = fil+fn+"."+lil+ln+"@adtran.com"
			}
		} else {
			fmBody.vVMEmail.value = ""
		}
	}
}

function CheckExt() {
	ext = /^[0-9]+$|^$/
	fix = /[0-9]+/
	secret = /^[0-9][0-9][0-9][0-9]/
	if (window.event.keyCode == 13) {
		window.event.keyCode = 0
	} else if (!ext.exec(fmBody.vname.value)) {
		alert ("ERROR: extension must be numeric value!")
		fmBody.vname.value = fix.exec(fmBody.vname.value)
	} else {
		if (fmBody.vmailbox.checked == true) {
			fmBody.vVMpassword.value = secret.exec(fmBody.vname.value)
			fmBody.vVMpassword1.value = secret.exec(fmBody.vname.value)
		}
	}
	fmBody.vsecret.value = "sip" + secret.exec(fmBody.vname.value)
	fmBody.vcidnum.value = secret.exec(fmBody.vname.value)
}

function IgnoreEnter() {
	if (window.event.keyCode == 13) {
		window.event.keyCode = 0
	}
}

function PlaySound(sound) {
	var thissound=document.getElementById(sound)
	thissound.Play();
}

function Resize() {
//        ScrollArea.style.height=window.innerHeight - 120
}

function ChangeOrder(Value) {
        id = "idSpdButton" + Value
        var NewPOS = document.getElementById(id).options[document.getElementById(id).selectedIndex].value
        var Action = "order"+Value+":"+NewPOS
        document.fmTitle.vAction.value = Action
        document.fmTitle.submit()
}

function CheckQuery() {
        re = /[a-zA-Z0-9]+Q/
        if (re.exec(document.fmTitle.vQuery.value)) {
                StartTimer()
        } else {
                document.getElementById('ScrollArea').style.height = document.body.clientHeight - 200
        }
}

function StartTimer() {
    document.getElementById("idTimeoutHandler").value = setInterval("Refresh()",10000)
}

function StopTimer() {
    clearInterval(document.getElementById("idTimeoutHandler").value)
}

function Refresh() {
    document.fmTitle.submit()
}
