
<%@ page contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ page import="java.sql.*" %>
<%
    // ===== CART COUNT (ADDED) =====
    int cartCount = 0;
    try {
        Class.forName("com.mysql.cj.jdbc.Driver");
        Connection connCount = DriverManager.getConnection(
            "jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8",
            "root",
            "Kuv#1234"
        );

        PreparedStatement psCount = connCount.prepareStatement(
            "SELECT COUNT(*) FROM express_tb"
        );
        ResultSet rsCount = psCount.executeQuery();

        if (rsCount.next()) {
            cartCount = rsCount.getInt(1);
        }

        rsCount.close();
        psCount.close();
        connCount.close();
    } catch (Exception e) {
        cartCount = 0;
    }
%>

<!doctype html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta content="width=device-width,initial-scale=1" name="viewport" />
		<title>Special Product Page</title>
		<link href="styles.css" rel="stylesheet" />
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	</head>

	<body>
		
			<div class="top-banner">
				<p>Everything you want to drink, buy now</p>
			</div>
			<nav class="navbar">
				<div class="logo">
					<img alt="Logo" src="../../image/Logo drink.png" />
				</div>
				<ul class="nav-links">
					<li>
						<a href="#home">Home</a>
					</li>
					<li>
						<a href="#about">About us</a>
					</li>
					<li>
						<a href="#contact">Contract</a>
					</li>
				</ul>
				<div class="icon_nav">
					<a href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
					<a href="../order-page/order_page.jsp" class="cart">
						<span id="amount_choice" 
							style="<%= cartCount == 0 ? "display:none;" : "" %>;right:93px">
							<p id="choice"><%= cartCount %></p>

						</span>
						<i class="fa-solid fa-cart-plus"></i>
					</a>
					<a href="../view_user-page/view_user.jsp"><i class="fa-regular fa-circle-user"></i></a>
                    <a href="../addproduct-page/addproduct.jsp"><i class="fa-solid fa-plus"></i></a>
                    <a href="../../login/index.jsp"><i class="fa-solid fa-arrow-right-from-bracket"></i></a>

				</div>
			</nav>
			<div class="hero-content">
				<p class="hero-subtitle">We ready to service you</p>
				<h1 class="hero-title">Special product page</h1>
				<div class="hero-image">
					<img alt="Colorful juices and fruits" src="../../image/many cups3.jpg" />
				</div>
			</div>
		
		<div class="product-section">
			<div class="product-grid-container">
				<div class="product-grid">
					<%
						String url =
							"jdbc:mysql://localhost:3306/fruit_water?useUnicode=true&characterEncoding=UTF-8";
						String user = "root";
						String password = "Kuv#1234";

						try {
							Class.forName("com.mysql.cj.jdbc.Driver");

							Connection conn = DriverManager.getConnection(url, user, password);
							PreparedStatement ps = conn.prepareStatement(
								"SELECT Product_ID, name, price, image FROM product_tb"
							);
							ResultSet rs = ps.executeQuery();

							while (rs.next()) {
								int productId = rs.getInt("Product_ID");
								String name = rs.getString("name");
								String image = rs.getString("image");   // ต้องเป็น image/xxx.jpg
								String price = rs.getString("price");
					%>

						<div class="product-card">
							<img class="product-image" src="../../<%= image %>" alt="<%= name %>">
							<h3><%= name %></h3>
							<p><%= price %> kip</p>
                            
							<div class="btn_submit" style="display:flex;justify-content: space-evenly; align-items: center;">
								<form action="../Edit/edit_product_infor.jsp" method="post">
									<input type="hidden" name="productId" value="<%= productId %>">
									<button type="submit" id="order_btn">Edit</button>
									
								</form>
								
								</form>
								<form action="deleteProduct.jsp" method="post">
									<input type="hidden" name="productId" value="<%= productId %>">
									<button type="submit" id="order_btn" style="padding: 5px; background:none;border:1px solid black; color:green">Del</button>
								</form>
							</div>
							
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
				</div>
			</div>
			<div class="sidebar-box">
				<h2>Promotions</h2>
				<div class="featured-content">
					<img alt="Featured" src="../../image/cup9.jpg" />
					<div class="promotion_box">
						<h3>Pineapple</h3>
						<del class="price p_old">14,000 đ</del>
						<p class="price">10,000 đ</p>
						<button class="order-btn">Order</button>
					</div>
				</div>
			</div>
		</div>
		<div class="contact-section">
			<div class="intro-box">
				<h2>About Our Shop</h2>
				<p>We provide the freshest and most delicious fruit drinks and smoothies. All our products are made from 100% natural ingredients with no artificial preservatives.</p>
			</div>
			<div class="contact-box">
				<h2>Contact Us</h2>
				<p>Address: 123 Juice Street, Fresh City</p>
				<p>Phone: +856 2078928459</p>
				<p>Email: kongmengthor660@gmail.com</p>
			</div>
		</div>


	</body>
</html>
