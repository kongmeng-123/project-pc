<%@ page import="java.sql.*" %>
<%
    String orderId = request.getParameter("orderId");

    String url = "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
    String user = "root";
    String password = "Kuv#1234";

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        Connection conn = DriverManager.getConnection(url, user, password);

        PreparedStatement ps = conn.prepareStatement(
            "DELETE FROM order_tb WHERE OrderID = ?"
        );
        ps.setInt(1, Integer.parseInt(orderId));
        ps.executeUpdate();

        ps.close();
        conn.close();

        // redirect back to cart page
        response.sendRedirect("cart_page.jsp");

    } catch (Exception e) {
        out.println("Delete Error: " + e.getMessage());
    }
%>
