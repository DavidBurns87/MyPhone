<?
include_once ("./Common.php");

function WriteAuthForm() {
?>
<html>
 <head>
  <link href="login.css" rel="stylesheet">
  <script language=javascript src=javascripts.js></script>
 </head>
 <body leftmargin=0 topmargin=0 marginwidth=0 marginheight=0 bgcolor=#a9a9a9>
  <table width=100% cellspacing=0 cellpadding=0>
   <tr height=37 bgcolor=#a9a9a9>
    <td width=100% valign=bottom nowrap>
     <table width=100% cellspacing=0 cellpadding=0>
      <tr>
       <th align=left valign=middle>&nbsp;&nbsp;VoIP User Interface</th>
       <td align=right>
        <img src=images/logo.gif align=absmiddle width=230 height=50>
       </td>
      </tr>
     </table>
    </td>
   </tr>
   <tr height=2 bgcolor=#183c8f>
    <td>
     <img src=images/transparent_line.gif width=170 height=2 border=0><br>
    </td>
   </tr>
   <tr>
    <td bgcolor=#f5f5f5 colspan=1 height=8 width=135 style="background-image: url(images/shadow_gray.gif); background-repeat: repeat-x; border-right: #aaaaaa 1px solid;">
     <img src=images/transparent_line.gif width=135 height=2 border=0><br>
    </td>
    <td height=8 style="background-image: url(images/shadow.gif); background-repeat: repeat-x;" bgcolor=#ffffff></td>
   </tr>
  </table>
  <form action=AuthCGI.php method=post name=fmAuth>
   <table border=0 align=center>
    <tr>
     <td class=subheader colspan=2 align=center>Login Credentials</th>
    </tr>
    <tr>
     <th colspan=2 align=center><hr width=90%></th>
    </tr>
    <tr align=left>
     <td>Mailbox:</td>
     <td><input type=text id=idUser name=vUser size=10 maxlength=20></td>
    </tr>
    <tr align=left>
     <td>Voicemail Password:</td>
     <td><input type=password id=idPwd name=vPwd size=10 maxlength=12></td>
    </tr>
    <tr align=left>
     <td><br></td>
    </tr>
    <tr align=right>
     <td></td>
     <td><input type=submit id=idSubmit name=vSubmit value=Submit></td>
    </tr>
   </table>
   <script>fmAuth.vUser.select()</script>
   <script>fmAuth.vUser.focus()</script>
  </form>
 </body>
</html>
<?
}
?>
