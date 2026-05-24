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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #eee;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .product-img-td {
            width: 100px;
        }

        .product-img-td img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }

        .btn-remove {
            color: white;
            background: #ff4d4d;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            cursor: pointer;
        }

        .date-text {
            color: #666;
            font-size: 0.85rem;
        }

    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <img src="../../image/Logo drink.png" alt="Store Logo">
        </div>
        <h1 class="cart-title">Product expressing</h1>
    </header>

    <main class="product-list">
        <table>
            <thead>
                <tr style="width:100%">
                    <th style="width:6%">Product</th>
                    <th style="width:25%">Details</th>
                    <th style="width:20%">Order Date</th>
                    <th style="widht:10%">Total</th>
                    <th style="widht:25%">Order by</th>
                    <th style="width:10%">Action</th>
                </tr>
            </thead>
            <tbody>
                <%
                    String url = "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
                    String user = "root";
                    String password = "Kuv#1234";

                    // Formatter for the DATETIME column
                    SimpleDateFormat sdf = new SimpleDateFormat("dd/MM/yyyy HH:mm");

                    try {
                        Class.forName("com.mysql.cj.jdbc.Driver");
                        Connection conn = DriverManager.getConnection(url, user, password);
                        
                        // Updated SQL to include order_date
                        String sql = "SELECT e.EX_ID, e.user_order, p.name, p.price, p.image, e.order_date " +
                                     "FROM express_tb e " +
                                     "INNER JOIN product_tb p ON p.Product_ID = e.Product_ID";
                        
                        PreparedStatement ps = conn.prepareStatement(sql);
                        ResultSet rs = ps.executeQuery();

                        while (rs.next()) {
                            int orderId = rs.getInt("EX_ID");
                            String name = rs.getString("name");
                            String user_order = rs.getString("user_order");
                            String image = rs.getString("image");
                            String price = rs.getString("price");
                            
                            // Get the DATETIME from MySQL
                            Timestamp orderDate = rs.getTimestamp("order_date");
                            String displayDate = (orderDate != null) ? sdf.format(orderDate) : "-";
                %>
                <tr>
                    <td class="product-img-td">
                        <img src="../../<%= image %>" alt="<%= name %>">
                    </td>
                    <td>
                        <strong><%= name %></strong><br>
                        <small><%= price %> kip</small>
                    </td>
                    <td class="date-text">
                        <%= displayDate %>
                    </td>

                    <td><strong><%= price %> kip</strong></td>
                    <td><a helf="#"><strong><%= user_order %> </strong><a></td>

                    <td style="display:flex;gap:15px;margin-top:25px">
                        <form action="delete_process.jsp" method="post">
                            <input type="hidden" name="orderId" value="<%= orderId %>">
                            <button type="submit" class="btn-success btn-remove" style="background:#4ade80">✓</button>
                        </form>
                        <form action="delete_process.jsp" method="post">
                            <input type="hidden" name="orderId" value="<%= orderId %>">
                            <button type="submit" class="btn-remove">×</button>
                        </form>
                        <a><i class="fa-solid fa-pen"></i></a>
                    </td>
                </tr>
                <%
                        }
                        rs.close(); ps.close(); conn.close();
                    } catch (Exception e) {
                        out.println("<tr><td colspan='6'>Error: " + e.getMessage() + "</td></tr>");
                    }
                %>
            </tbody>
        </table>
    </main>
</body>
</html>