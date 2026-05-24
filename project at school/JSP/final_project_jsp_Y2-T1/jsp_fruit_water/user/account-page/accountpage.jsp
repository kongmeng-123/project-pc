<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Page - Shop Dashboard</title>
  <meta name="description" content="Your personal shopping dashboard - view products, manage your account">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="styles.css" rel="stylesheet" />
</head>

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
            "SELECT COUNT(*) FROM order_tb"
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
    // session
    String user_name = (String) session.getAttribute("user_name");
%>

<body>
  <!-- Sidebar Navigation -->
  <aside class="sidebar">
    <nav>
      <ul class="nav-menu">
        <li>
          <button class="nav-item active">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Account</span>
          </button>
        </li>
        <li>
          <a href="../home-page/homepage.jsp" style="text-decoration: none;">
            <button class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span>Home</span>
          </button>
          </a>
          
        </li>
        <li>
          <button class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <span>Like</span>
          </button>
        </li>
        <li>
          <button class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span>Bought</span>
          </button>
        </li>
        <li>
          <button class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
            </svg>
            <span>Express</span>
          </button>
        </li>
        <li>
          <button class="nav-item">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Setting</span>
          </button>
        </li>
        <li>
          <form action="deleteSession.jsp" method="post">
            <button class="nav-item" type ="submit">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Log out</span>
          </button>
          </form>
          
        </li>
      </ul>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <!-- Account Header -->
    <header class="account-header">
      <div class="user-info">
        <div class="avatar">
          <div class="avatar-placeholder">V</div>
        </div>
        <div class="user-details">
          <h2><b><%= user_name %></b></h2>
          <p>Balance: <span class="balance">1,000,000 Kip</span></p>
        </div>
      </div>
      <div class="header-actions">
        <button class="icon-btn">
          <a href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
        </button>

        <button class="icon-btn">
          <a href="../cart-page/cart_page.jsp" class="cart" style="position:relative;">
            <i class="fa-solid fa-cart-plus"></i>

            <% if (cartCount > 0) { %>
              <span id="cart-badge" style="
              position: absolute;
              top: -10px;
              right: -8px;
              width: 16px;
              height: 16px;
              background-color: #4ade80;
              color: white;
              font-size: 0.625rem;
              border-radius: 50%;
              display: flex;
              align-items: center;
              justify-content: center;
              font-weight: 500;
              ">
                <p id="choice"><%= cartCount %></p>
              </span>
            <% } %>
          </a>
        </button>
      </div>
    </header>

    <!-- Expressing Products Section -->
    <section class="product-section">
      <h3 class="section-title">Expressing</h3>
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
								"SELECT EX.EX_ID, p.Product_ID, p.name, p.price, p.image FROM express_tb as EX inner join product_tb as p on EX.Product_ID = p.Product_ID"
							);
							ResultSet rs = ps.executeQuery();

							while (rs.next()) {
                int productId = rs.getInt("Product_ID");
                int EX_ID = rs.getInt("EX_ID");
								String name = rs.getString("name");
								String image = rs.getString("image");   // ต้องเป็น image/xxx.jpg
								String price = rs.getString("price");
					%>

						<div class="product-card">
							<img src="../../<%= image %>"  alt="<%= name %>">
							<h3><%= name %></h3>
							<p><%= price %> kip</p>

              <div class="btn_submit" style="display:flex;justify-content: space-evenly; align-items: center;">
                <form action="bought.jsp" method="post">
                  <input type="hidden" name="productId" value="<%= productId %>">
                  <input type="hidden" name="EX_ID" value="<%= EX_ID %>">
                  <button type="submit" id="order_btn">Got it</button>
                  
                </form>
                <form action="addLike.jsp" method="post">
                  <input type="hidden" name="productId" value="<%= productId %>">
                  <button type="submit" id="order_btn" style="padding: 5px; background:none;border:1px solid black; color:green">Like</button>
                  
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
    </section>

    <!-- Like Products Section -->
    <section class="product-section">
      <h3 class="section-title">Like</h3>
      <div class="product-grid">
      <%
						

						try {
							Class.forName("com.mysql.cj.jdbc.Driver");

							Connection conn = DriverManager.getConnection(url, user, password);
							PreparedStatement ps = conn.prepareStatement(
								"SELECT l.LIKE_ID, p.Product_ID, p.name, p.price, p.image FROM like_tb as l inner join product_tb as p on l.Product_ID = p.Product_ID"
							);
							ResultSet rs = ps.executeQuery();

							while (rs.next()) {
                int productId = rs.getInt("Product_ID");
                int like_Id = rs.getInt("LIKE_ID");
								String name = rs.getString("name");
								String image = rs.getString("image");   // ต้องเป็น image/xxx.jpg
								String price = rs.getString("price");
					%>

						<div class="product-card">
							<img src="../../<%= image %>"  alt="<%= name %>">
							<h3><%= name %></h3>
							<p><%= price %> kip</p>

							<div class="btn_submit" style="display:flex;justify-content: space-evenly; align-items: center;">
                <form action="addOrder.jsp" method="post">
                  <input type="hidden" name="productId" value="<%= productId %>">
                  <button type="submit" id="order_btn">Order</button>
                  
                </form>
                <form action="disLike.jsp" method="post">
                  <input type="hidden" name="like_Id" value="<%= like_Id %>">
                  <button type="submit" id="order_btn" style="padding: 5px; background:red;border:1px solid black; color:green">Like</button>
                  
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
    </section>

    <!-- Bought Products Section -->
    <section class="product-section">
      <h3 class="section-title">Bought</h3>
      <div class="product-grid">
       <%
						

						try {
							Class.forName("com.mysql.cj.jdbc.Driver");

							Connection conn = DriverManager.getConnection(url, user, password);
							PreparedStatement ps = conn.prepareStatement(
								"SELECT B.B_ID, p.Product_ID, p.name, p.price, p.image FROM bought_tb as B inner join product_tb as p on B.Product_ID = p.Product_ID"
							);
							ResultSet rs = ps.executeQuery();

							while (rs.next()) {
                int productId = rs.getInt("Product_ID");
                int B_ID = rs.getInt("B_ID");
								String name = rs.getString("name");
								String image = rs.getString("image");   // ต้องเป็น image/xxx.jpg
								String price = rs.getString("price");
					%>

						<div class="product-card">
							<img src="../../<%= image %>"  alt="<%= name %>">
							<h3><%= name %></h3>
							<p><%= price %> kip</p>
							<div class="btn_submit" style="display:flex;justify-content: space-evenly; align-items: center;">
                <form action="addOrder.jsp" method="post">
                  <input type="hidden" name="productId" value="<%= productId %>">
                  <button type="submit" id="order_btn">Order</button>
                  
                </form>
                <form action="addLike.jsp" method="post">
                  <input type="hidden" name="productId" value="<%= productId %>">
                  <button type="submit" id="order_btn" style="padding: 5px; background:none;border:1px solid black; color:green">Like</button>
                  
                </form>
                <form action="delete_bought.jsp" method="post">
                  <input type="hidden" name="B_ID" value="<%= B_ID %>">
                  <button type="submit" id="order_btn" style="padding: 5px; background:red;border:1px solid black; color:green">Del</button>
                  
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
    </section>
  </main>
</body>
</html>
