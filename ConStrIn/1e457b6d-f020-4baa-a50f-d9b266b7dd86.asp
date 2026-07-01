string userID = userModel.username;
string passwd = userModel.password;

// Use a fixed, trusted connection string. User-supplied credentials must never be
// concatenated into the connection string (';' allows injecting extra keywords).
// Authenticate by validating the credentials via a parameterized query instead.
SqlConnection DBconn = new SqlConnection("Data Source=tcp:10.10.2.1,1434;Initial Catalog=mydb;Integrated Security=SSPI");
DBconn.Open();

using (SqlCommand cmd = new SqlCommand(
    "SELECT COUNT(*) FROM Users WHERE Username = @username AND PasswordHash = @password", DBconn))
{
    cmd.Parameters.Add("@username", SqlDbType.NVarChar).Value = userID;
    cmd.Parameters.Add("@password", SqlDbType.NVarChar).Value = passwd;

    int matches = (int)cmd.ExecuteScalar();
    bool authenticated = matches > 0;
}
