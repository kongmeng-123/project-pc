<%@ page import="java.sql.*" %>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1> MySQL Database Connection status </h1>
<h2> ທ ກົ້ງເມັ່ງ ທໍ່ 2cw2 </h2>

<%
String url = "jdbc:mysql://localhost:3306/student_db";
String user = "root";
String pass = "";

Connection conn = null;

try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    conn = DriverManager.getConnection(url, user, pass);
    out.println("Connected Successfully!");
} catch (Exception e) {
    out.println("Error: " + e.getMessage());
}
%>
       
    
</body>
</html>