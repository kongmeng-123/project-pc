<%@ page import="java.sql.*" %>
<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%
    String id = request.getParameter("studentId"); // ຮັບ id ຈາກ URL
    
    // ຂໍ້ມູນເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
    String url = "jdbc:mysql://localhost:3306/student_db";
    String user = "root";
    String password = "";

    if (id != null && !id.isEmpty()) {
        // ໃຊ້ try-with-resources ເພື່ອຄວາມປອດໄພແລະຄວາມສະອາດຂອງໂຄດ
        try {
            Class.forName("com.mysql.cj.jdbc.Driver");
            
            try (Connection conn = DriverManager.getConnection(url, user, password)) {
                
                // ✅ ແກ້ໄຂ 1: ປ່ຽນ 'id' ເປັນ 'St_ID' ໃຫ້ກົງກັບຖານຂໍ້ມູນຂອງທ່ານ
                String sql = "DELETE FROM student_info_tb WHERE St_ID = ?";
                
                try (PreparedStatement pstmt = conn.prepareStatement(sql)) {
                    pstmt.setString(1, id);

                    // 4. Execute
                    int rowCount = pstmt.executeUpdate();

                    if (rowCount > 0) {
                        // ລຶບສຳເລັດ
                        response.sendRedirect("list_student.jsp?msg=DeleteSuccess");
                    } else {
                        // ບໍ່ພົບ ID
                        response.sendRedirect("list_student.jsp?msg=IdNotFound");
                    }
                }
            }
            
        } catch (Exception e) {
            out.println("Error deleting record: " + e.getMessage());
            e.printStackTrace(); // ພິມ error ລົງ console ເພື່ອ debug
        }
    } else {
        response.sendRedirect("list_student.jsp?msg=IdMissing");

    }
%>