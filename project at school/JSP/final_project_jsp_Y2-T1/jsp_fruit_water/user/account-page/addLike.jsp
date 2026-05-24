<%@ page import="java.sql.*" %>
<%
    String productId = request.getParameter("productId");

    String url = "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
    String user = "root";
    String password = "Kuv#1234";

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        Connection conn = DriverManager.getConnection(url, user, password);

        PreparedStatement ps = conn.prepareStatement(
            "INSERT INTO LIKE_tb (Product_ID) VALUES (?)"
        );
        ps.setInt(1, Integer.parseInt(productId));
        ps.executeUpdate();

        ps.close();
        conn.close();

        // redirect to CART PAGE
        response.sendRedirect("accountpage.jsp");

    } catch (Exception e) {
        out.println("Order Error: " + e.getMessage());
    }
%>
