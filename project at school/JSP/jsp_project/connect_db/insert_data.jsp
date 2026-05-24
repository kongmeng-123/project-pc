<%@ page import="java.sql.*" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Student</title>
</head>
<body>

<form action="insert_data.jsp" method="post">
    Student ID: <input type="text" name="St_ID"><br>
    First Name: <input type="text" name="St_Fname"><br>
    Last Name: <input type="text" name="St_Lname"><br>
    Gender: <input type="text" name="St_gender"><br>
    Birthdate (YYYY-MM-DD): <input type="date" name="St_birthdate"><br>
    Telephone: <input type="text" name="St_Tel"><br>
    <input type="submit" value="Insert">
</form>

<%
String St_ID        = request.getParameter("St_ID");
String St_Fname     = request.getParameter("St_Fname");
String St_Lname     = request.getParameter("St_Lname");
String St_gender    = request.getParameter("St_gender");
String St_birthdate = request.getParameter("St_birthdate");
String St_Tel       = request.getParameter("St_Tel");

// Run DB code only after form submission
if (St_ID != null) {

    String url = "jdbc:mysql://localhost:3306/student_db";
    String user = "root";
    String pass = "";

    Connection conn = null;
    PreparedStatement pst = null;

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        conn = DriverManager.getConnection(url, user, pass);
        out.println("Connected Successfully!<br>");

        String sql = "INSERT INTO student_info_tb (St_ID, St_Fname, St_Lname, St_gender, St_birthdate, St_Tel) " +
                     "VALUES (?, ?, ?, ?, ?, ?)";

        pst = conn.prepareStatement(sql);
        pst.setString(1, St_ID);
        pst.setString(2, St_Fname);
        pst.setString(3, St_Lname);
        pst.setString(4, St_gender);
        pst.setString(5, St_birthdate);
        pst.setString(6, St_Tel);

        int row = pst.executeUpdate();

        if(row > 0){
            out.println("Student inserted successfully!");
        } else {
            out.println("Insert failed.");
        }

    } catch(Exception e) {
        out.println("Error: " + e.getMessage());
    } finally {
        try { if(pst != null) pst.close(); } catch(Exception ex) {}
        try { if(conn != null) conn.close(); } catch(Exception ex) {}
    }
}
%>

</body>
</html>
