<%@ page import="java.sql.*" %>
 <%@ page language="java" contentType="text/html; charset=UTF-8"
    pageEncoding="UTF-8"%>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1> MySQL Database Connection status </h1>
<% 
    
    String dbURL ="jdbc:mysql://localhost:3306/testdb";
    String username ="root";
    String password ="password";
   try {
       Class.forName("com.mysql.cj.jdbc.Driver");
       java.sql.Connection conn = java.sql.DriverManager.getConnection(dbURL, username, password);
       if (conn != null) {
        out.println("Successfully connected to the MySQL database testdb");
       } else {
        out.println ("<h2>Failed: connect is null</h2>");
       }
       }
    catch (notfoundexception e) {
       out.println("<h2>JDBC Driver not found</h2>");
       }
%>
       
    
</body>
</html>