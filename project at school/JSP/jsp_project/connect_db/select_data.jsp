<%@ page import="java.sql.*" %>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<!DOCTYPE html>
<html>
<head>
    <title>Database Data</title>
</head>
<body>

<%
    Connection conn = null;
    Statement stmt = null;
    ResultSet rs = null;

    try {
        // 1. Load the Driver (Example for MySQL)
        Class.forName("com.mysql.cj.jdbc.Driver");

        // 2. Establish Connection (Change these to your actual credentials)
        String url = "jdbc:mysql://localhost:3306/student_db";
        String user = "root";
        String password = "";
        conn = DriverManager.getConnection(url, user, password);

        // 3. Create Statement
        stmt = conn.createStatement();
       
        // 4. Execute Query
        String sql = "SELECT St_ID, St_Fname, St_Lname FROM student_info_tb";
        rs = stmt.executeQuery(sql);
%>
        <h2>User List</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
            </tr>

<%
        // 5. Process and Display the ResultSet
        while(rs.next()){
            // Retrieve by column name or index
            int id = rs.getInt("St_ID");
            String first = rs.getString("St_Fname");
            String last = rs.getString("St_Lname");
%>
            <tr>
                <td><%= id %></td>
                <td><%= first %></td>
                <td><%= last %></td>
            </tr>
<%
        } // End of while loop
%>
        </table>
<%
    } catch (Exception e) {
        // Display any errors
        out.println("Database error: " + e.getMessage());
    } finally {
        // 7. Close Resources
        try { if(rs != null) rs.close(); } catch (SQLException ignore) {}
        try { if(stmt != null) stmt.close(); } catch (SQLException ignore) {}
        try { if(conn != null) conn.close(); } catch (SQLException ignore) {}
    }
%>

</body>
</html>