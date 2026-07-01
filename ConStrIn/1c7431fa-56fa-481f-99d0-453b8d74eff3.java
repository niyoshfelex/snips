try
{
Class.forName("com.mysql.jdbc.Driver").newInstance();
String selectedDB = request.getParameter("selectedDB");
if (selectedDB == null || !selectedDB.matches("^[A-Za-z0-9_]+$")) {
	throw new SQLException("Invalid database name");
}
String url = "jdbc:mysql://10.12.1.34/" + selectedDB;
conn = DriverManager.getConnection(url, username, password);
doUnitWork();
}
catch(ClassNotFoundException cnfe)
{
//
}
catch(SQLException se)
{
  //
}
catch(InstantiationException ie)
{
  //
}
finally
{
 // manage conn
}
       
