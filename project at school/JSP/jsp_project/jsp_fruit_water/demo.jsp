<%@ page contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.sql.*" %>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Products</title>

    <style>
        .product-card {
            width: 220px;
            padding: 15px;
            margin: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            display: inline-block;
        }
        .product-card img {
            width: 100%;
            height: 300px;
        }
        button {
            padding: 8px 16px;
            background: #22c55e;
            color: white;
            border: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<%
    String url =
        "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
    String user = "root";
    String password = "";

    try {
        Class.forName("com.mysql.cj.jdbc.Driver");

        Connection conn = DriverManager.getConnection(url, user, password);
        PreparedStatement ps = conn.prepareStatement(
            "SELECT name, price, image FROM product_tb"
        );
        ResultSet rs = ps.executeQuery();

        while (rs.next()) {
            String name = rs.getString("name");
            String image = rs.getString("image");   // ต้องเป็น image/xxx.jpg
            String price = rs.getString("price");
%>

    <div class="product-card">
        <img src="<%= image %>" alt="<%= name %>">
        <h3><%= name %></h3>
        <p><%= price %> đ</p>
        <button>Order</button>
    </div>

<%
        }

        rs.close();
        ps.close();
        conn.close();

    } catch (Exception e) {
        out.println("<h3>Error:</h3>" + e.getMessage());
    }
%>

</body>
</html>
