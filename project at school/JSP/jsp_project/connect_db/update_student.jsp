<%@ page import="java.sql.*" %>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%
request.setCharacterEncoding("UTF-8");


String id = request.getParameter("id");
String fname = request.getParameter("fname");
String lname = request.getParameter("lname");
String gender = request.getParameter("gender");


String url = "jdbc:mysql://localhost:3306/student_db";
String user = "root";
String password = "";


try {
Class.forName("com.mysql.cj.jdbc.Driver");
Connection conn = DriverManager.getConnection(url, user, password);
PreparedStatement ps = conn.prepareStatement(
"UPDATE student_info_tb SET St_Fname=?, St_Lname=?, St_gender=? WHERE St_ID=?"
);
ps.setString(1, fname);
ps.setString(2, lname);
ps.setString(3, gender);
ps.setString(4, id);


int row = ps.executeUpdate();
ps.close(); conn.close();


if (row > 0) {
response.sendRedirect("list_student.jsp?msg=IdNotFound");

} else {
response.sendRedirect("list_student.jsp?msg=IdNotFound");
}
} catch (Exception e) {
out.println(e.getMessage());
}
%>