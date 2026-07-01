Const LDAP_SERVER = "ldap.example"
userName = Request.QueryString("user")
if( userName = "" ) then
	Response.Write("Invalid request. Please specify a valid user name")
	Response.End()
end if
' Validate the user name to prevent LDAP injection: allow only a safe
' character set (letters, digits, underscore, dot, hyphen).
Dim validUser, ch, k
validUser = True
If Len(CStr(userName)) = 0 Then validUser = False
For k = 1 To Len(CStr(userName))
	ch = Mid(CStr(userName), k, 1)
	If Not ((ch >= "A" And ch <= "Z") Or (ch >= "a" And ch <= "z") Or (ch >= "0" And ch <= "9") Or ch = "_" Or ch = "." Or ch = "-") Then
		validUser = False
	End If
Next
If Not validUser Then
	Response.Write("Invalid request. Please specify a valid user name")
	Response.End()
End If
filter = "(uid=" + CStr(userName) + ")" ' searching for the user entry
Set ldapObj = Server.CreateObject("IPWorksASP.LDAP")
ldapObj.ServerName = LDAP_SERVER
ldapObj.DN = "ou=people,dc=spilab,dc=com"
'Setting the search filter
ldapObj.SearchFilter = filter
ldapObj.Search
While ldapObj.NextResult = 1
	Response.Write("<p>")
	Response.Write("<b><i>User information for: " +
	Server.HTMLEncode(ldapObj.AttrValue(0)) + "</i></b><br>")
	For i = 0 To ldapObj.AttrCount -1
		Response.Write("<b>" + Server.HTMLEncode(ldapObj.AttrType(i)) +"</b>: " +
		Server.HTMLEncode(ldapObj.AttrValue(i)) + "<br>" )
	Next
	Response.Write("</p>")
Wend
Response.Write("<b>" + Server.HTMLEncode(ldapObj.AttrType(i)) +"</b>: " +
Server.HTMLEncode(ldapObj.AttrValue(i)) + "<br>" )
