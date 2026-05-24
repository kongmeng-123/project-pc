<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ page import="java.sql.*" %>
<%
    String productId = request.getParameter("productId");

    if (productId != null) {
        try {
            // Database connection details from your project [cite: 3, 10]
            Class.forName("com.mysql.cj.jdbc.Driver");
            Connection conn = DriverManager.getConnection(
                "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8", 
                "root", 
                "Kuv#1234"
            );

            // SQL to delete the product 
            String sql = "DELETE FROM product_tb WHERE Product_ID = ?";
            PreparedStatement ps = conn.prepareStatement(sql);
            ps.setString(1, productId);

            int rowsDeleted = ps.executeUpdate();

            ps.close();
            conn.close();

            if (rowsDeleted > 0) {
                // Success alert and redirect
                out.println("<script type='text/javascript'>");
                out.println("alert('Product deleted successfully!');");
                out.println("window.location.href='homepage.jsp';");
                out.println("</script>");
            } else {
                out.println("<script>alert('Error: Product not found.'); window.location.href='homepage.jsp';</script>");
            }

        } catch (Exception e) {
            out.println("<script>alert('Error: " + e.getMessage() + "'); window.location.href='homepage.jsp';</script>");
        }
    } else {
        response.sendRedirect("homepage.jsp");
    }
%>