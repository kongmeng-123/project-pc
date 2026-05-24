<%@ page import="java.sql.*" %>
<%
    String productId = request.getParameter("productId");
    String user_name = (String) session.getAttribute("user_name");

    // Safety check: Don't proceed if user isn't logged in or product is missing
    if (productId == null || user_name == null) {
        response.sendRedirect("login.jsp");
        return;
    }

    String url = "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
    String user = "root";
    String password = "Kuv#1234";

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        Connection conn = DriverManager.getConnection(url, user, password);

        // Make sure table name is correct (express_tb or order_tb?)
        String sql = "INSERT INTO order_tb (Product_ID, user_order) VALUES (?, ?)";
        PreparedStatement ps = conn.prepareStatement(sql);
        
        ps.setInt(1, Integer.parseInt(productId));
        ps.setString(2, user_name); // Fixed: changed from setInt to setString
        
        ps.executeUpdate();

        ps.close();
        conn.close();

        response.sendRedirect("accountpage.jsp");

    } catch (Exception e) {
        out.println("Order Error: " + e.getMessage());
        e.printStackTrace(); // This helps you see the full error in your server logs
    }
%>