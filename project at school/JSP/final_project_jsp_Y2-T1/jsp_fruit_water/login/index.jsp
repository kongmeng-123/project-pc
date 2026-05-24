<%@ page import="java.sql.*" %>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Beverage - Special Product Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- Banner -->
    <div class="banner">
        <p>Everything you want to drink, buy now</p>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <img src="../image/Logo drink.png" alt="Logo" class="logo">
            <nav class="nav">
                <a href="#">Home</a>
                <a href="#">About us</a>
                <a href="#">Contract</a>
            </nav>
        </div>
        <div class="phone">
            <span><i class="fa-solid fa-phone"></i></span>
            <span>+856 20 78928459</span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Hero Text -->

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Login Form -->
            <div class="login-form">
                <h2>Login</h2>
                <form method ="post" >
                    <div class="form-group">
                        <input type="text" name ="user_name" placeholder="Name/Gmail">
                    </div>
                    <div class="form-group">
                        <input type="password" id="password" name="user_password" placeholder="Password">
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="showPassword">
                        <label for="showPassword">see password</label>
                    </div>

                    <div class="button-group">
                        <button type="summit" class="btn btn-primary">Login</button>
                        <a href="../signup/signup_page.jsp"> <button type="button" class="btn btn-outline">Sign up</button></a>
                       
                    </div>
                    <a href="#" class="forgot-link">Forgot password</a>
                </form>
            </div>

            <!-- Product Showcase -->
            <div class="product-showcase">
					<div class="hero-image">
						<img alt="Fresh drinks" src="../image/many cups2.jpg" />
					</div>
					<div class="products-grid">
						<div class="product-card">
							<img alt="Strawberry Smoothie" src="../image/cup1.jpg" />
							<div class="product-info">
								<p>15.000 kip</p>
								<button class="btn btn-primary">buy</button>
							</div>
						</div>
						<div class="product-card">
							<img alt="Mojito" src="../image/cup2.jpg" />
							<div class="product-info">
								<p>15.000 kip</p>
								<button class="btn btn-primary">buy</button>
							</div>
						</div>
						<div class="product-card">
							<img alt="Blue Lagoon" src="../image/cup3.jpg" />
							<div class="product-info">
								<p>15.000 kip</p>
								<button class="btn btn-primary">buy</button>
							</div>
						</div>
					</div>
				</div>
        </div>
    </main>

    <script>
        // Toggle password visibility
        document.getElementById('showPassword').addEventListener('change', function() {
            const password = document.getElementById('password');
            password.type = this.checked ? 'text' : 'password';
        });
    </script>

<%-- <%
    String user_name = request.getParameter("user_name");
    session.setAttribute("user_name", user_name);
    response.sendRedirect("result.jsp");
%> --%>

<%
    String user_name     = request.getParameter("user_name");
    String user_password = request.getParameter("user_password");

    if(user_name != null && user_password != null){
        
        // 1. Check for Admin (Hardcoded)
        if(user_name.equals("admin") && user_password.equals("1234")) {
            session.setAttribute("user_name", "Administrator");
            session.setAttribute("role", "admin");
            response.sendRedirect("../admin/home-page/homepage.jsp"); // Change to your actual admin path
            return; // Stop further execution
        }

        // 2. Database connection for regular users
        String url  = "jdbc:mysql://localhost:3306/fruit_water?useSSL=false&serverTimezone=UTC";
        String user = "root";
        String pass = "Kuv#1234";

        Connection conn = null;
        PreparedStatement pst = null;
        ResultSet rs = null;

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");
            conn = DriverManager.getConnection(url, user, pass);

            String sql = "SELECT * FROM user_tb WHERE user_name = ? AND user_password = ?";

            pst = conn.prepareStatement(sql);
            pst.setString(1, user_name);
            pst.setString(2, user_password);
            rs = pst.executeQuery();

            if(rs.next()){
                // ✅ LOGIN SUCCESS (Regular User)
                session.setAttribute("user_name", user_name);
                session.setAttribute("role", "user");
                response.sendRedirect("../user/home-page/homepage.jsp");
            } else {
                // ❌ LOGIN FAILED
                %>
                <script>
                    alert("Invalid username or password");
                    window.location.href = "index.jsp"; // Redirect back to login
                </script>
                <%
            }
        } catch(Exception e){
            out.println("Error: " + e.getMessage());
        } finally {
            try{ if(rs != null) rs.close(); } catch(Exception e){}
            try{ if(pst != null) pst.close(); } catch(Exception e){}
            try{ if(conn != null) conn.close(); } catch(Exception e){}
        }
    }
%>
</body>
</html>