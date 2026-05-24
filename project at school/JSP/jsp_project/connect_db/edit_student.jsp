
<%@ page import="java.sql.*" %>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ແກ້ໄຂຂໍ້ມູນນັກຮຽນ</title>
</head>
<body>
<%
    String id = request.getParameter("id");
    String url = "jdbc:mysql://localhost:3306/student_db";
    String user = "root";
    String password = "";

    String fname = "", lname = "", gender = "";

    if (id != null) {
        Class.forName("com.mysql.cj.jdbc.Driver");
        Connection conn = DriverManager.getConnection(url, user, password);
        PreparedStatement ps = conn.prepareStatement(
            "SELECT * FROM student_info_tb WHERE St_ID = ?"
        );
        ps.setString(1, id);
        ResultSet rs = ps.executeQuery();
        if (rs.next()) {
            fname = rs.getString("St_Fname");
            lname = rs.getString("St_Lname");
            gender = rs.getString("St_gender");
        }
        rs.close(); ps.close(); conn.close();
    }
%>

<h2>✏️ ແກ້ໄຂນັກຮຽນ</h2>
<form action="update_student.jsp" method="post">
    <input type="hidden" name="id" value="<%= id %>">

    ຊື່: <input type="text" name="fname" value="<%= fname %>" required><br><br>
    ນາມສະກຸນ: <input type="text" name="lname" value="<%= lname %>" required><br><br>
    ເພດ: <input type="text" name="gender" value="<%= gender %>" required><br><br>

    <button type="submit">ບັນທຶກ</button>
</form>
</body>
</html>
