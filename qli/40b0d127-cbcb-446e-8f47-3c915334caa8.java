// Get username from parameters
String username = request.getParameter("username");
// Create a parameterized query so user input is bound, not concatenated
String query = "SELECT secret FROM Users WHERE (username = ? AND NOT role = 'admin')";
PreparedStatement statement = connection.prepareStatement(query);
statement.setString(1, username);
// Execute query and return the results
ResultSet result = statement.executeQuery();
