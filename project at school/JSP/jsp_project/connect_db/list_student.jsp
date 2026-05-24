<%@ page import="java.sql.*" %>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ລາຍຊື່ນັກຮຽນ (Student List)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        table { width: 90%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .action-link { text-decoration: none; margin-right: 10px; padding: 5px 10px; border-radius: 3px; }
        .delete-link { color: white; background-color: #dc3545; }
        .edit-link { color: white; background-color: #007bff; }
        .add-button { display: inline-block; padding: 10px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 10px; }
    </style>
</head>
<body>

    <h2>🎓 ລາຍຊື່ນັກຮຽນທັງໝົດ</h2>
    <a href="add_student.jsp" class="add-button">ເພີ່ມນັກຮຽນໃໝ່</a>
    
    <%
        // ຮັບຂໍ້ຄວາມຈາກ URL ທີ່ສົ່ງມາຫຼັງຈາກການລຶບ/ແກ້ໄຂ
        String message = request.getParameter("msg");
        if (message != null) {
            if (message.equals("DeleteSuccess")) {
                out.println("<p class='success'>✅ ລຶບຂໍ້ມູນນັກຮຽນສຳເລັດແລ້ວ!</p>");
            } else if (message.equals("IdNotFound")) {
                out.println("<p class='error'>❌ ບໍ່ພົບ ID ນັກຮຽນທີ່ຈະລຶບ.</p>");
            } else if (message.equals("IdMissing")) {
                out.println("<p class='error'>❌ ຂໍ້ຜິດພາດ: ບໍ່ມີ ID ນັກຮຽນຖືກສົ່ງມາ.</p>");
            }
            // ທ່ານສາມາດເພີ່ມກໍລະນີອື່ນໆເຊັ່ນ: EditSuccess ໄດ້ຢູ່ທີ່ນີ້
        }
    %>

    <%
        // 1. ຂໍ້ມູນເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
        String url = "jdbc:mysql://localhost:3306/student_db"; // ປັບປຸງ DB Name (ຖ້າຈຳເປັນ)
        String user = "root";
        String password = "";
        
        // 2. SQL Query: ປັບປຸງ Table Name ແລະ Column Names
        String sql = "SELECT St_ID, St_Fname,St_Lname,St_gender from student_info_tb"; 

        try {
             // ໂຫຼດ Driver (ສຳລັບຄວາມເຂົ້າກັນໄດ້ກັບລະບົບເກົ່າ)
            Class.forName("com.mysql.cj.jdbc.Driver");
            
            // ໃຊ້ try-with-resources ເພື່ອຈັດການ Connection ແລະ Statement
            try (Connection conn = DriverManager.getConnection(url, user, password);
                Statement stmt = conn.createStatement();
                ResultSet rs = stmt.executeQuery(sql)) {

                if (!rs.isBeforeFirst()) {
                    // ກວດສອບວ່າ ResultSet ວ່າງຫຼືບໍ່
                    out.println("<p>ຍັງບໍ່ມີຂໍ້ມູນນັກຮຽນໃນຖານຂໍ້ມູນ.</p>");
                } else {
    %>
                <table>
                    <thead>
                        <tr>
                            <th>ລະຫັດ (ID)</th>
                            <th>ຊື່ນັກຮຽນ (Name)</th>
                            <th>ເພດ (Gender)</th>
                            <th>ສາຂາຮຽນ (Major)</th>
                            <th>ການປະຕິບັດງານ (Action)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <%
                            // 3. Loop ເອົາຂໍ້ມູນມາສະແດງ
                            while (rs.next()) {
                                // ປັບປຸງຊື່ຕົວແປ ແລະຊື່ Column ໃຫ້ເປັນຂອງນັກຮຽນ
                                String studentId = rs.getString("St_ID"); // St_ID ມັກຈະເປັນ String
                                String studentName = rs.getString("St_Fname");
                                String studentGender = rs.getString("St_Lname"); 
                                String studentMajor = rs.getString("St_gender"); 
                        %>
                                <tr>
                                    <td><%= studentId %></td>
                                    <td><%= studentName %></td>
                                    <td><%= studentGender %></td>
                                    <td><%= studentMajor %></td>
                                    <td>
                                        <a href="edit_student.jsp?id=<%= studentId %>" class="action-link edit-link">ແກ້ໄຂ</a>
                                        
                                        <a href="delete_data.jsp?studentId=<%= studentId %>" class="action-link delete-link" 
                                            onclick="return confirm('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບນັກຮຽນ ID: <%= studentId %>?');">ລຶບ</a>
                                    </td>
                                </tr>
                        <%
                            } // ສິ້ນສຸດ while loop
                        %>
                    </tbody>
                </table>
    <%
                } // ສິ້ນສຸດ else block (ມີຂໍ້ມູນ)

            } catch (SQLException e) {
                out.println("<p class='error'>❌ ຂໍ້ຜິດພາດຖານຂໍ້ມູນ: ບໍ່ສາມາດເຊື່ອມຕໍ່ ຫຼື ດຶງຂໍ້ມູນໄດ້.</p>");
                out.println("<pre>" + e.getMessage() + "</pre>");
                e.printStackTrace();
            }
        } catch (ClassNotFoundException e) {
            out.println("<p class='error'>❌ ຂໍ້ຜິດພາດ Driver: MySQL JDBC Driver ບໍ່ພົບ. ກະລຸນາເພີ່ມ Connector Jar.</p>");
            e.printStackTrace();
        }
    %>

</body>
</html>