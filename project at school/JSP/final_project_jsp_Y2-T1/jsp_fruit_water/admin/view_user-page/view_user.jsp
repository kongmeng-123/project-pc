<%@ page contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.sql.*" %>
<%@ page import="java.text.SimpleDateFormat" %>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; }
        th { background-color: #f8f9fa; padding: 15px; text-align: left; border-bottom: 2px solid #eee; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .product-img-td { width: 100px; }
        .product-img-td img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
        .btn-remove { color: white; background: #ff4d4d; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; }
        .date-text { color: #666; font-size: 0.85rem; }
        
        .row_table:nth-child(even) {
             background-color: #D9FFE8;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="../../image/Logo drink.png" alt="Store Logo">
        </div>
        <h1 class="cart-title">User information</h1>
    </header>

    <main class="product-list">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <%
                String url = "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
                String user = "root";
                String password = "Kuv#1234";

                try {
                    Class.forName("com.mysql.cj.jdbc.Driver");
                    Connection conn = DriverManager.getConnection(url, user, password);

                    String sql = "SELECT * FROM user_tb";
                    PreparedStatement ps = conn.prepareStatement(sql);
                    ResultSet rs = ps.executeQuery();

                    while (rs.next()) {
                        int user_Id = rs.getInt("id");
                        String user_name = rs.getString("user_name");
                        String user_email = rs.getString("user_email");
                        String user_gender = rs.getString("user_gender");
                        String user_password = rs.getString("user_password");
            %>
            <tr class="row_table">
                <td><strong><%= user_Id %></strong></td>
                <td><%= user_name %></td>
                <td><%= user_email %></td>
                <td><%= user_gender %></td>
                <td><%= user_password %></td>
            </tr>
            <%
                    }
                    rs.close();
                    ps.close();
                    conn.close();
                } catch (Exception e) {
                    out.println("<tr><td colspan='5'>Error: " + e.getMessage() + "</td></tr>");
                }
            %>

            </tbody>
        </table>
    </main>

    <footer class="bottom-nav">
        </footer>
</body>
</html>