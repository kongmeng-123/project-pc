<%@ page import="java.sql.*" %>
<%
    String productId = request.getParameter("productId");
    String EX_ID = request.getParameter("EX_ID");

    String url = "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
    String user = "root";
    String password = "Kuv#1234";

    Connection conn = null;
    PreparedStatement psInsert = null;
    PreparedStatement psDelete = null;

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        conn = DriverManager.getConnection(url, user, password);

        // 🔐 START TRANSACTION
        conn.setAutoCommit(false);

        // 1️⃣ INSERT INTO bought_tb
        psInsert = conn.prepareStatement(
            "INSERT INTO bought_tb (Product_ID) VALUES (?)"
        );
        psInsert.setInt(1, Integer.parseInt(productId));
        psInsert.executeUpdate();

        // 2️⃣ DELETE FROM like_tb
        psDelete = conn.prepareStatement(
            "DELETE FROM express_tb WHERE EX_ID = ?"
        );
        psDelete.setInt(1, Integer.parseInt(EX_ID));
        psDelete.executeUpdate();

        // ✅ COMMIT
        conn.commit();

        // redirect กลับหน้าเดิม
        response.sendRedirect("accountpage.jsp");

    } catch (Exception e) {
        try {
            if (conn != null) conn.rollback(); // ❌ ยกเลิกทั้งหมด
        } catch (Exception ex) {}

        out.println("Error: " + e.getMessage());
    } finally {
        if (psInsert != null) psInsert.close();
        if (psDelete != null) psDelete.close();
        if (conn != null) conn.close();
    }
%>
