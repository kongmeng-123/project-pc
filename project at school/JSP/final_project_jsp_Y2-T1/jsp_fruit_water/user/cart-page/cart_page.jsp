<%@ page contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.sql.*" %>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="logo">
            <img src="../../image/Logo drink.png" alt="Store Logo">
        </div>
        <h1 class="cart-title">Shopping Cart</h1>
    </header>

    <!-- Scrollable Product List -->
    <main class="product-list">
        <%-- <div class="product-item"> --%>
           <%
						String url =
							"jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
						String user = "root";
						String password = "Kuv#1234";

						try {
							Class.forName("com.mysql.cj.jdbc.Driver");

							Connection conn = DriverManager.getConnection(url, user, password);
							PreparedStatement ps = conn.prepareStatement(
								"SELECT `OrderID`, name, price, image FROM order_tb INNER JOIN product_tb ON product_tb.Product_ID = order_tb.Product_ID;"
							);
							ResultSet rs = ps.executeQuery();
                        

							while (rs.next()) {
                                int orderId = rs.getInt("OrderID");
								String name = rs.getString("name");
								String image = rs.getString("image");   // ต้องเป็น image/xxx.jpg
								String price = rs.getString("price");
					%>

						<div class="product-item">
                            <img class="product-image" src="../../<%= image %>" alt="<%= name %>">
                            <div class="product-details">
                                <h3 class="product-name"><h3><%= name %></h3></h3>
                                <p class="product-price"><%= price %> kip</p>
                            </div>
                            <div class="quantity-control">
                                <button class="btn-minus">-</button>
                                <span class="quantity">1</span>
                                <button class="btn-plus">+</button>
                            </div>
                            <p class="item-total"><%= price %> kip</p>

                            <form action="delete_process.jsp" method="post">
                                <input type="hidden" name="orderId" value="<%= orderId %>">
                                <button type="submit" class="btn-remove">×</button>
                            </form>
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

        <%-- </div> --%>
        
    </main>

    <!-- Fixed Bottom Navigation -->
    <footer class="bottom-nav">
        <%
            int totalPrice = 0;

            try {
                Class.forName("com.mysql.cj.jdbc.Driver");
                Connection conn = DriverManager.getConnection(
                    "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8",
                    "root",
                    "Kuv#1234"
                );

                PreparedStatement ps = conn.prepareStatement(
                    "SELECT SUM(p.price) AS total_price " +
                    "FROM order_tb o " +
                    "JOIN product_tb p ON o.Product_ID = p.Product_ID"
                );

                ResultSet rs = ps.executeQuery();

                if (rs.next()) {
                    totalPrice = rs.getInt("total_price");
                }

                rs.close();
                ps.close();
                conn.close();
            } catch (Exception e) {
                totalPrice = 0;
            }
        %>

        <a href="../home-page/homepage.jsp" style="text-decoration: none;">
            <button class="btn-back">
                <span class="back-icon">←</span>
                <span>Back</span>
            </button>
        </a>
        
       
        <form action="buyNow.jsp" method="post">
            <button type="submit" class="btn-buy" onclick="buy()">Buy Now</button>
        </form>
        <div class="total-price">
            <span>Total: </span>
            <span class="total-amount"> <strong><%= totalPrice %> kip</strong></span>
        </div>
    </footer>
    <div class="opercity"></div>
    
<script>
    let blur = document.querySelector(".opercity")
    let success = document.querySelector(".success")
    function buy(){
        blur.style.display = "block"
        success.style.display = "block"
    }
</script>
</body>
</html>